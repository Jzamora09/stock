<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirigir /dashboard al formulario de ventas
Route::get('/dashboard', function () {
    return redirect()->route('ventas.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rutas de perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas para ventas
    Route::get('/ventas/nueva', [VentaController::class, 'crearFormulario'])->name('ventas.formulario');
    Route::post('/ventas/guardar', [VentaController::class, 'realizarVenta'])->name('ventas.guardar');

    // Ruta para listar las ventas registradas
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
});

require __DIR__.'/auth.php';
