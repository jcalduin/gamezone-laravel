<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoController;

// Ruta para mostrar la tabla de videojuegos
Route::get('/', [VideojuegoController::class, 'index'])->name('juegos.index');

// Ruta para mostrar el formulario
Route::get('/crear', [VideojuegoController::class, 'create'])->name('juegos.create');

// Ruta para recibir los datos y guardar
Route::post('/guardar', [VideojuegoController::class, 'store'])->name('juegos.store');

// Ruta para eliminar un juego (recibe el ID)
Route::delete('/eliminar/{id}', [VideojuegoController::class, 'destroy'])->name('juegos.destroy');