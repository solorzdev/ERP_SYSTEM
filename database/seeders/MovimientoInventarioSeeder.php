<?php

namespace Database\Seeders;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

/**
 * Seeder de Movimientos de Inventario
 * 
 * Crea movimientos de ejemplo para demostrar el historial del inventario.
 */
class MovimientoInventarioSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::first();
        $productos = Producto::all();

        // Crear movimientos iniciales (el stock actual ya está en los productos)
        foreach ($productos as $producto) {
            // Movimiento inicial de entrada
            MovimientoInventario::create([
                'producto_id' => $producto->id,
                'tipo' => 'entrada',
                'cantidad' => $producto->stock_actual,
                'stock_anterior' => 0,
                'stock_nuevo' => $producto->stock_actual,
                'motivo' => 'Inventario inicial',
                'observaciones' => 'Carga inicial del inventario en el sistema',
                'user_id' => $superAdmin->id,
                'fecha_movimiento' => now()->subDays(30),
            ]);
        }

        // Crear algunos movimientos adicionales de ejemplo
        $movimientosEjemplo = [
            // Entradas
            [
                'producto_id' => Producto::where('codigo', 'PROD-000003')->first()->id, // Mouse
                'tipo' => 'entrada',
                'cantidad' => 25,
                'motivo' => 'Compra a proveedor',
                'observaciones' => 'Pedido #PO-2024-001',
                'documento_referencia' => 'PO-2024-001',
                'fecha_movimiento' => now()->subDays(15),
            ],
            [
                'producto_id' => Producto::where('codigo', 'PROD-000009')->first()->id, // Papel
                'tipo' => 'entrada',
                'cantidad' => 100,
                'motivo' => 'Compra a proveedor',
                'observaciones' => 'Reabastecimiento mensual',
                'documento_referencia' => 'PO-2024-002',
                'fecha_movimiento' => now()->subDays(10),
            ],
            
            // Salidas
            [
                'producto_id' => Producto::where('codigo', 'PROD-000001')->first()->id, // Laptop
                'tipo' => 'salida',
                'cantidad' => 3,
                'motivo' => 'Venta',
                'observaciones' => 'Venta a cliente corporativo',
                'documento_referencia' => 'VEN-2024-025',
                'fecha_movimiento' => now()->subDays(8),
            ],
            [
                'producto_id' => Producto::where('codigo', 'PROD-000003')->first()->id, // Mouse
                'tipo' => 'salida',
                'cantidad' => 12,
                'motivo' => 'Venta',
                'observaciones' => 'Venta retail',
                'documento_referencia' => 'VEN-2024-026',
                'fecha_movimiento' => now()->subDays(5),
            ],
            [
                'producto_id' => Producto::where('codigo', 'PROD-000011')->first()->id, // RAM
                'tipo' => 'salida',
                'cantidad' => 8,
                'motivo' => 'Uso interno',
                'observaciones' => 'Upgrade de equipos del departamento de IT',
                'documento_referencia' => null,
                'fecha_movimiento' => now()->subDays(3),
            ],
            [
                'producto_id' => Producto::where('codigo', 'PROD-000004')->first()->id, // Teclado
                'tipo' => 'salida',
                'cantidad' => 5,
                'motivo' => 'Venta',
                'observaciones' => 'Pedido especial',
                'documento_referencia' => 'VEN-2024-027',
                'fecha_movimiento' => now()->subDays(2),
            ],
            
            // Ajustes de inventario
            [
                'producto_id' => Producto::where('codigo', 'PROD-000008')->first()->id, // Cable
                'tipo' => 'salida',
                'cantidad' => 2,
                'motivo' => 'Ajuste de inventario',
                'observaciones' => 'Producto dañado en almacén',
                'documento_referencia' => 'AJ-2024-001',
                'fecha_movimiento' => now()->subDays(1),
            ],
        ];

        foreach ($movimientosEjemplo as $movimientoData) {
            $producto = Producto::find($movimientoData['producto_id']);
            $stockAnterior = $producto->stock_actual;
            
            // Calcular nuevo stock según el tipo de movimiento
            if ($movimientoData['tipo'] === 'entrada') {
                $stockNuevo = $stockAnterior + $movimientoData['cantidad'];
            } else {
                $stockNuevo = $stockAnterior - $movimientoData['cantidad'];
            }

            // Crear el movimiento
            MovimientoInventario::create([
                'producto_id' => $movimientoData['producto_id'],
                'tipo' => $movimientoData['tipo'],
                'cantidad' => $movimientoData['cantidad'],
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $movimientoData['motivo'],
                'observaciones' => $movimientoData['observaciones'],
                'documento_referencia' => $movimientoData['documento_referencia'] ?? null,
                'user_id' => $superAdmin->id,
                'fecha_movimiento' => $movimientoData['fecha_movimiento'],
            ]);

            // NO actualizamos el stock real aquí porque ya está establecido en ProductoSeeder
            // Esto es solo para crear historial de ejemplo
        }
    }
}