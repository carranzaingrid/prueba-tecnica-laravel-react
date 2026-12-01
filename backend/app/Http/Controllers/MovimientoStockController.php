<?php

namespace App\Http\Controllers;

use App\Http\Requests\EntradaStockRequest;
use App\Models\MovimientoStock;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoStockController extends Controller
{
    // Historial de movimientos con filtros y paginación
    public function index(Request $request)
    {
        $query = MovimientoStock::with(['producto:id,sku,nombre', 'usuario:id,nombre']);

        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $porPagina = min(max((int) $request->input('por_pagina', 10), 1), 50);

        return $query->orderByDesc('fecha')->orderByDesc('id')->paginate($porPagina);
    }

    // Registrar una entrada de inventario
    public function entrada(EntradaStockRequest $request, Producto $producto): JsonResponse
    {
        $movimiento = DB::transaction(function () use ($request, $producto) {
            // Bloquea la fila: dos entradas simultáneas no se pisan
            $bloqueado = Producto::lockForUpdate()->findOrFail($producto->id);

            // increment() ejecuta "stock = stock + n" en SQL, sin leer y escribir en PHP
            $bloqueado->increment('stock', $request->cantidad);

            return MovimientoStock::create([
                'producto_id' => $bloqueado->id,
                'usuario_id' => $request->user()->id,
                'tipo' => MovimientoStock::ENTRADA,
                'cantidad' => $request->cantidad,
                'motivo' => $request->motivo,
                'fecha' => now(),
            ]);
        });

        return response()->json([
            'movimiento' => $movimiento,
            'stock_actual' => $producto->fresh()->stock,
        ], 201);
    }
}