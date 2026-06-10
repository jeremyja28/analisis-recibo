<?php

declare(strict_types=1);

use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

// Ruta principal para mostrar el formulario y la lista de gastos
Route::get('/', [ExpenseController::class, 'index'])->name('expenses.index');

// Ruta para procesar el recibo (imagen) en memoria
Route::post('/expenses/analyze', [ExpenseController::class, 'analyze'])->name('expenses.analyze');

// Ruta para confirmar y guardar el gasto en la base de datos
Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
