<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Solo administrador (aquí irán productos, inventario y dashboard)
    Route::middleware('rol:administrador')->group(function () {
        Route::get('/prueba-admin', fn () => ['ok' => 'eres administrador']);
    });
});