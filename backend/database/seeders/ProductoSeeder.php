<?php

namespace Database\Seeders;

use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('rol', 'administrador')->firstOrFail();

        $catalogo = [
            // Camisetas llanas de algodón (cuello redondo)
            ['Camiseta algodón blanca', 4.50, 120],
            ['Camiseta algodón negra', 4.80, 110],
            ['Camiseta algodón azul marino', 4.80, 90],
            ['Camiseta algodón roja', 4.80, 75],
            ['Camiseta algodón gris jaspe', 5.00, 80],
            ['Camiseta algodón verde esmeralda', 4.90, 60],
            ['Camiseta algodón amarilla', 4.90, 55],

            // Camisetas polo llanas
            ['Polo piqué blanca', 8.50, 70],
            ['Polo piqué negra', 8.90, 65],
            ['Polo piqué azul marino', 8.90, 60],
            ['Polo piqué roja', 8.90, 40],
            ['Polo piqué celeste', 8.90, 35],

            // Camisetas poliéster para sublimación
            ['Camiseta poliéster blanca (sublimación)', 5.20, 100],
            ['Polo poliéster blanca (sublimación)', 9.40, 50],

            // Servicios y materiales de personalización
            ['Servicio de bordado (logo pequeño)', 3.50, 200],
            ['Servicio de estampado en vinil textil', 2.80, 200],
            ['Servicio de sublimación (diseño completo)', 4.50, 150],
            ['Hilo de bordado (cono, colores surtidos)', 6.50, 30],
            ['Papel de sublimación (paquete 100 hojas)', 18.00, 12],
            ['Vinil textil (rollo 50cm x 5m)', 24.00, 4],
        ];

        foreach ($catalogo as $i => [$nombre, $precio, $stock]) {
            $producto = Producto::create([
                'sku' => sprintf('SKU-%04d', $i + 1),
                'nombre' => $nombre,
                'precio' => $precio,
                'stock' => $stock,
                'estado' => Producto::ACTIVO,
            ]);

            // Que el stock inicial tenga su movimiento de entrada (trazabilidad)
            MovimientoStock::create([
                'producto_id' => $producto->id,
                'usuario_id' => $admin->id,
                'tipo' => MovimientoStock::ENTRADA,
                'cantidad' => $stock,
                'motivo' => 'Stock inicial',
                'fecha' => now(),
            ]);
        }
    }
}