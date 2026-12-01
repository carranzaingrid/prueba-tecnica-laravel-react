<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\MovimientoStock;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    // Filtros, orden y paginación se resuelven en el servidor
    public function index(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('sku', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->boolean('bajo_stock')) {
            $query->where('stock', '<=', Producto::STOCK_BAJO);
        }

        // Lista blanca: nunca ordenar por una columna que venga directo del usuario
        $columnasPermitidas = ['nombre', 'sku', 'precio', 'stock', 'created_at'];
        $orden = in_array($request->orden, $columnasPermitidas) ? $request->orden : 'nombre';
        $direccion = $request->direccion === 'desc' ? 'desc' : 'asc';
        $porPagina = min(max((int) $request->input('por_pagina', 10), 1), 50);

        return $query->orderBy($orden, $direccion)->paginate($porPagina);
    }

    public function show(Producto $producto)
    {
        return $producto;
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $stockInicial = (int) $request->input('stock', 0);

        $producto = DB::transaction(function () use ($request, $stockInicial) {
            $producto = Producto::create([
                'sku' => $request->sku,
                'nombre' => $request->nombre,
                'precio' => $request->precio,
                'stock' => $stockInicial,
                'estado' => $request->input('estado', Producto::ACTIVO),
            ]);

            // Si nace con stock, queda registrado como entrada
            if ($stockInicial > 0) {
                MovimientoStock::create([
                    'producto_id' => $producto->id,
                    'usuario_id' => $request->user()->id,
                    'tipo' => MovimientoStock::ENTRADA,
                    'cantidad' => $stockInicial,
                    'motivo' => 'Stock inicial',
                    'fecha' => now(),
                ]);
            }

            return $producto;
        });

        return response()->json($producto, 201);
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return $producto;
    }

    // Eliminación lógica (SoftDeletes)
    public function destroy(Producto $producto): JsonResponse
    {
        $producto->delete();

        return response()->json(['message' => 'Producto eliminado.']);
    }
}