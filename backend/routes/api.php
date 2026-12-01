<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovimientoStockController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Administrador y operador: consulta
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/{producto}', [ProductoController::class, 'show']);

    // Solo administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::post('/productos', [ProductoController::class, 'store']);
        Route::put('/productos/{producto}', [ProductoController::class, 'update']);
        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy']);

        Route::post('/productos/{producto}/entradas', [MovimientoStockController::class, 'entrada']);
        Route::get('/movimientos', [MovimientoStockController::class, 'index']);
    });
});