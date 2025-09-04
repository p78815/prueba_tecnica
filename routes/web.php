<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PublicacionController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {
    // Usuarios
    Route::get('/usuarios', [UsuarioController::class, 'index']);
    Route::get('/usuarios/create', [UsuarioController::class, 'create']);
    Route::post('/usuarios', [UsuarioController::class, 'store']);
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit']);
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);

    // Publicaciones
    Route::get('/publicaciones', [PublicacionController::class, 'index']);
    Route::get('/publicaciones/create', [PublicacionController::class, 'create']);
    Route::post('/publicaciones', [PublicacionController::class, 'store']);
    Route::get('/publicaciones/{id}/edit', [PublicacionController::class, 'edit']);
    Route::put('/publicaciones/{id}', [PublicacionController::class, 'update']);
    Route::delete('/publicaciones/{id}', [PublicacionController::class, 'destroy']);

    // AJAX para cambio de estado
    Route::patch('/publicaciones/{id}/estado', [PublicacionController::class, 'cambiarEstado']);
});
