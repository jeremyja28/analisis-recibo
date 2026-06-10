<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that index route returns the main form.
     */
    public function test_index_route_renders_successfully(): void
    {
        $response = $this->get(route('expenses.index'));

        $response->assertStatus(200);
        $response->assertViewIs('expenses.index');
    }

    /**
     * Test analyze route with invalid upload.
     */
    public function test_analyze_route_requires_image(): void
    {
        $response = $this->post(route('expenses.analyze'), [
            'receipt' => 'not-an-image',
        ]);

        $response->assertSessionHasErrors(['receipt']);
    }

    /**
     * Test analyze route with a mocked Gemini API response.
     */
    public function test_analyze_route_mocks_gemini_api_successfully(): void
    {
        // Mocking the Gemini API call using Http::fake
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => '{"title": "Supermercado Progreso", "amount": 25.40, "date": "2026-05-12", "category": "Comida"}',
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Creating a dummy image in memory
        $file = UploadedFile::fake()->image('receipt.jpg');

        $response = $this->post(route('expenses.analyze'), [
            'receipt' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('expenses.confirm');
        $response->assertViewHas('extracted', [
            'title' => 'Supermercado Progreso',
            'amount' => 25.40,
            'date' => '2026-05-12',
            'category' => 'Comida',
        ]);
    }

    /**
     * Test store route inserts record into database.
     */
    public function test_store_route_saves_expense_to_database(): void
    {
        $data = [
            'title' => 'Walmart',
            'amount' => 42.50,
            'date' => '2026-05-15',
            'category' => 'Comida',
        ];

        $response = $this->post(route('expenses.store'), $data);

        $response->assertRedirect(route('expenses.index'));
        $response->assertSessionHas('success', 'Gasto guardado correctamente.');

        $this->assertDatabaseHas('expenses', [
            'title' => 'Walmart',
            'amount' => 42.50,
            'date' => '2026-05-15 00:00:00',
            'category' => 'Comida',
        ]);
    }
}
