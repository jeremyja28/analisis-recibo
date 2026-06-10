<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analizador de Recibos Inteligente - Gemini API</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="h-full font-sans text-slate-800 antialiased flex flex-col">

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-900/80 backdrop-blur-md transition-all duration-300">
        <div class="flex flex-col items-center space-y-6 max-w-md text-center p-6">
            <!-- Spinner -->
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 rounded-full border-4 border-t-indigo-500 border-r-transparent border-b-indigo-500 border-l-transparent animate-spin"></div>
                <div class="absolute inset-2 rounded-full border-4 border-t-transparent border-r-pink-500 border-b-transparent border-l-pink-500 animate-spin" style="animation-direction: reverse; animation-duration: 1.5s;"></div>
                <div class="absolute inset-4 rounded-full bg-slate-800 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold text-white">Procesando Recibo</h3>
                <p class="text-slate-300 text-sm">Leyendo la imagen en memoria y enviándola a Google Gemini para la extracción de datos...</p>
            </div>
            <div class="inline-flex items-center px-4 py-2 font-medium text-xs text-indigo-300 bg-indigo-50/10 rounded-full border border-indigo-500/30 animate-pulse">
                Analizando con IA...
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <main class="flex-grow py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-8">
            
            <!-- Header -->
            <div class="text-center space-y-3">
                <div class="inline-flex items-center space-x-2 bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold tracking-wide uppercase">
                    <span>Power by Gemini 1.5 Flash</span>
                </div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight sm:text-5xl">
                    Escáner de <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Gastos Inteligente</span>
                </h1>
                <p class="max-w-xl mx-auto text-slate-500 text-base sm:text-lg">
                    Sube una imagen de tu recibo o factura. La inteligencia artificial extraerá los datos en tiempo real sin almacenar archivos en nuestro servidor.
                </p>
            </div>

            <!-- Session Messages -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-start space-x-3 shadow-sm transition-all duration-350">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-emerald-900">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl flex items-start space-x-3 shadow-sm transition-all duration-350">
                    <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-rose-900">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl space-y-1 shadow-sm">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-sm font-bold text-rose-900">Errores de Validación:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-700 pl-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Upload Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
                <form id="uploadForm" action="{{ route('expenses.analyze') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    
                    <!-- File Drag Area -->
                    <div class="relative group border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-xl p-8 transition-all duration-200 bg-slate-50/50 hover:bg-indigo-50/10 flex flex-col items-center justify-center cursor-pointer">
                        <input id="receiptInput" type="file" name="receipt" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required onchange="handleFileSelected(this)">
                        
                        <div class="p-4 bg-white rounded-full shadow-md group-hover:scale-110 transition-transform duration-200 text-indigo-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <p class="text-sm font-semibold text-slate-700">Selecciona o arrastra una imagen</p>
                            <p class="text-xs text-slate-500 mt-1">Soporta PNG, JPG o WEBP (máx. 4MB)</p>
                        </div>

                        <!-- Selected File Preview Container -->
                        <div id="filePreviewContainer" class="hidden mt-4 flex items-center space-x-3 bg-white p-2 rounded-lg border border-slate-200 shadow-sm max-w-full">
                            <svg class="w-5 h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span id="fileName" class="text-xs font-medium text-slate-700 truncate max-w-[200px]">nombre-archivo.jpg</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-150 transform active:scale-95 cursor-pointer">
                            <span>Analizar con IA</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- List of Expenses -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Gastos Registrados</h2>
                    <span class="text-xs text-slate-500 font-medium bg-slate-100 px-2 py-1 rounded-full">
                        Total: {{ isset($expenses) ? $expenses->count() : 0 }}
                    </span>
                </div>

                <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
                    @if(isset($expenses) && $expenses->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-left">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Fecha</th>
                                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Comercio</th>
                                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Categoría</th>
                                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Monto</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($expenses as $expense)
                                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                                {{ $expense->date ? $expense->date->format('d/m/Y') : 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">
                                                {{ $expense->title }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-55/10 text-indigo-700">
                                                    {{ $expense->category }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900 text-right">
                                                ${{ number_format((float)$expense->amount, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center space-y-3">
                            <div class="inline-flex p-3 bg-slate-50 rounded-full text-slate-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-slate-500">No hay gastos guardados todavía.</div>
                            <p class="text-xs text-slate-400 max-w-xs mx-auto">Sube un recibo en la sección de arriba para comenzar a registrar tus gastos.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <!-- Simple JS to show loading -->
    <script>
        function handleFileSelected(input) {
            const container = document.getElementById('filePreviewContainer');
            const nameEl = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                const file = input.files[0];
                nameEl.textContent = file.name;
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }

        document.getElementById('uploadForm').addEventListener('submit', function() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
        });
    </script>
</body>
</html>
