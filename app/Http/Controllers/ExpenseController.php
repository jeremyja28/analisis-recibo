<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Expense;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Muestra el formulario para subir el recibo y la lista de gastos.
     */
    public function index(): View
    {
        $expenses = Expense::latest()->get();

        return view('expenses.index', compact('expenses'));
    }

    /**
     * Analiza la imagen del recibo usando la API de Gemini en memoria.
     */
    public function analyze(Request $request): View|RedirectResponse
    {
        $request->validate([
            'receipt' => ['required', 'image', 'max:4096'], // Máximo 4MB
        ]);

        $file = $request->file('receipt');
        if (!$file) {
            return back()->with('error', 'No se pudo cargar el archivo.');
        }

        $mimeType = $file->getMimeType();
        $base64Data = base64_encode(file_get_contents($file->getRealPath()));

        $apiKey = config('services.gemini.key');
        $baseUrl = config('services.gemini.base_url');

        $model = config('services.gemini.model', 'gemini-flash-latest');

        if (empty($apiKey)) {
            return back()->with('error', 'La API Key de Gemini no está configurada.');
        }

        try {
            // Se realiza la petición HTTP POST a la API de Gemini
            // Construimos el payload enviando la imagen en Base64 al vuelo (inlineData) sin guardarla en el servidor.
            $response = Http::timeout(30)
                ->post("{$baseUrl}/models/{$model}:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => 'Analiza este recibo. Devuelve un JSON estrictamente con esta estructura: {"title": "string", "amount": float, "date": "YYYY-MM-DD", "category": "string"}. Si no detectas la fecha, usa null.',
                                ],
                                [
                                    'inlineData' => [
                                        'mimeType' => $mimeType,
                                        'data' => $base64Data,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if ($response->failed()) {
                throw new Exception('La llamada a la API de Gemini falló con estado: ' . $response->status() . '. Respuesta: ' . $response->body());
            }

            $responseData = $response->json();
            $text = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';

            if (empty($text)) {
                throw new Exception('La respuesta de Gemini no contiene texto.');
            }

            // Limpieza del JSON por si acaso retorna bloques markdown de código (e.g. ```json ... ```)
            $cleanJson = preg_replace('/^```(?:json)?\s*|```\s*$/i', '', trim($text));
            $data = json_decode($cleanJson, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('La respuesta no contiene un JSON válido: ' . json_last_error_msg());
            }

            $extracted = [
                'title' => $data['title'] ?? '',
                'amount' => isset($data['amount']) ? (float) $data['amount'] : 0.00,
                'date' => $data['date'] ?? null,
                'category' => $data['category'] ?? '',
            ];

            return view('expenses.confirm', compact('extracted'));

        } catch (Exception $e) {
            logger()->error('Error al analizar recibo con Gemini: ' . $e->getMessage());

            return back()->with('error', 'No se pudo analizar el recibo. Intenta con una foto más clara.');
        }
    }

    /**
     * Guarda los datos validados y confirmados por el usuario.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['nullable', 'date'],
            'category' => ['required', 'string', 'max:255'],
        ]);

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Gasto guardado correctamente.');
    }
}
