<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EncuestaSatisfaccionController;

/**
 * Las rutas conectan una URL con un método de un Controlador.
 * Cuando el usuario visita una URL, Laravel busca aquí qué hacer.
 */

// Si el usuario entra a la raíz "/", lo redirigimos al formulario "/encuestas"
Route::redirect('/', '/encuestas');

// GET /encuestas - Muestra el formulario (método create)
Route::get('/encuestas', [EncuestaSatisfaccionController::class, 'create'])
    ->name('encuestas.create');

// POST /encuestas - Recibe/guarda los datos del formulario (store)
Route::post('/encuestas', [EncuestaSatisfaccionController::class, 'store'])
    ->name('encuestas.store');

// GET /encuestas/lista - Muestra el listado de reseñas (index)
Route::get('/encuestas/lista', [EncuestaSatisfaccionController::class, 'index'])
    ->name('encuestas.index');
