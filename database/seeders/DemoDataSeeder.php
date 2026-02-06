<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use App\Models\OrdenVenta;
use App\Models\OrdenVentaDetalle;
use App\Models\MovimientoInventario;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario para auditoría
        $user = User::first();

        // ============================================
        // CATEGORÍAS
        // ============================================
        $categorias = [
            ['nombre' => 'Electrónica', 'descripcion' => 'Productos electrónicos y tecnológicos'],
            ['nombre' => 'Ropa', 'descripcion' => 'Prendas de vestir y accesorios'],
            ['nombre' => 'Alimentos', 'descripcion' => 'Productos alimenticios'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar'],
            ['nombre' => 'Deportes', 'descripcion' => 'Equipamiento deportivo'],
        ];

        foreach ($categorias as $cat) {
            Categoria::create([
                'nombre' => $cat['nombre'],
                'descripcion' => $cat['descripcion'],
                'activo' => true,
            ]);
        }

        // ============================================
        // PRODUCTOS
        // ============================================
        $productos = [
            // Electrónica
            ['categoria_id' => 1, 'codigo' => 'PROD-00001', 'nombre' => 'Laptop HP 15"', 'descripcion' => 'Laptop HP Core i5, 8GB RAM, 256GB SSD', 'precio_compra' => 8000, 'precio_venta' => 12000, 'stock_actual' => 15, 'stock_minimo' => 5],
            ['categoria_id' => 1, 'codigo' => 'PROD-00002', 'nombre' => 'Mouse Logitech', 'descripcion' => 'Mouse inalámbrico ergonómico', 'precio_compra' => 150, 'precio_venta' => 300, 'stock_actual' => 50, 'stock_minimo' => 10],
            ['categoria_id' => 1, 'codigo' => 'PROD-00003', 'nombre' => 'Teclado Mecánico', 'descripcion' => 'Teclado mecánico RGB', 'precio_compra' => 500, 'precio_venta' => 900, 'stock_actual' => 25, 'stock_minimo' => 8],
            
            // Ropa
            ['categoria_id' => 2, 'codigo' => 'PROD-00004', 'nombre' => 'Playera Polo', 'descripcion' => 'Playera polo 100% algodón', 'precio_compra' => 120, 'precio_venta' => 250, 'stock_actual' => 100, 'stock_minimo' => 20],
            ['categoria_id' => 2, 'codigo' => 'PROD-00005', 'nombre' => 'Jeans Levis', 'descripcion' => 'Pantalón de mezclilla', 'precio_compra' => 400, 'precio_venta' => 800, 'stock_actual' => 60, 'stock_minimo' => 15],
            
            // Alimentos
            ['categoria_id' => 3, 'codigo' => 'PROD-00006', 'nombre' => 'Café Premium 1kg', 'descripcion' => 'Café de grano premium', 'precio_compra' => 180, 'precio_venta' => 320, 'stock_actual' => 40, 'stock_minimo' => 10],
            ['categoria_id' => 3, 'codigo' => 'PROD-00007', 'nombre' => 'Galletas Chocolate', 'descripcion' => 'Paquete de galletas 500g', 'precio_compra' => 25, 'precio_venta' => 45, 'stock_actual' => 200, 'stock_minimo' => 50],
            
            // Hogar
            ['categoria_id' => 4, 'codigo' => 'PROD-00008', 'nombre' => 'Juego de Sábanas', 'descripcion' => 'Sábanas matrimoniales', 'precio_compra' => 300, 'precio_venta' => 600, 'stock_actual' => 30, 'stock_minimo' => 10],
            ['categoria_id' => 4, 'codigo' => 'PROD-00009', 'nombre' => 'Toallas Set x3', 'descripcion' => 'Set de 3 toallas', 'precio_compra' => 150, 'precio_venta' => 300, 'stock_actual' => 45, 'stock_minimo' => 15],
            
            // Deportes
            ['categoria_id' => 5, 'codigo' => 'PROD-00010', 'nombre' => 'Balón Fútbol', 'descripcion' => 'Balón profesional #5', 'precio_compra' => 200, 'precio_venta' => 400, 'stock_actual' => 20, 'stock_minimo' => 5],
        ];

        foreach ($productos as $prod) {
            Producto::create(array_merge($prod, [
                'estado' => 'activo',
                'created_by' => $user->id,
            ]));
        }

        // ============================================
        // CLIENTES
        // ============================================
        $clientes = [
            [
                'tipo' => 'empresa',
                'nombre_completo' => 'Distribuidora ABC',
                'razon_social' => 'Distribuidora ABC S.A. de C.V.',
                'rfc' => 'DABC900101ABC',
                'email' => 'ventas@abc.com',
                'telefono' => '5551234567',
                'ciudad' => 'Ciudad de México',
                'estado_direccion' => 'CDMX',
                'limite_credito' => 50000,
                'dias_credito' => 30,
                'clasificacion' => 'A',
                'condicion_pago' => 'credito',
            ],
            [
                'tipo' => 'persona',
                'nombre_completo' => 'Juan Pérez García',
                'rfc' => 'PEGJ850615XYZ',
                'email' => 'juan.perez@email.com',
                'telefono' => '5559876543',
                'ciudad' => 'Guadalajara',
                'estado_direccion' => 'Jalisco',
                'limite_credito' => 10000,
                'dias_credito' => 15,
                'clasificacion' => 'B',
                'condicion_pago' => 'ambas',
            ],
            [
                'tipo' => 'empresa',
                'nombre_completo' => 'Comercializadora XYZ',
                'razon_social' => 'Comercializadora XYZ S.A.',
                'rfc' => 'CXYZ950201DEF',
                'email' => 'contacto@xyz.com',
                'telefono' => '5556781234',
                'ciudad' => 'Monterrey',
                'estado_direccion' => 'Nuevo León',
                'limite_credito' => 30000,
                'dias_credito' => 45,
                'clasificacion' => 'A',
                'condicion_pago' => 'credito',
            ],
            [
                'tipo' => 'persona',
                'nombre_completo' => 'María González López',
                'rfc' => 'GOLM900312ABC',
                'email' => 'maria.gonzalez@email.com',
                'telefono' => '5554567890',
                'ciudad' => 'Puebla',
                'estado_direccion' => 'Puebla',
                'limite_credito' => 5000,
                'clasificacion' => 'C',
                'condicion_pago' => 'contado',
            ],
        ];

        $clientesCreados = [];
        foreach ($clientes as $cli) {
            $clientesCreados[] = Cliente::create(array_merge($cli, [
                'estado' => 'activo',
                'created_by' => $user->id,
            ]));
        }

        // ============================================
        // COTIZACIONES
        // ============================================
        $cotizacion1 = Cotizacion::create([
            'cliente_id' => $clientesCreados[0]->id,
            'fecha' => now()->subDays(10),
            'fecha_vencimiento' => now()->addDays(5),
            'dias_validez' => 15,
            'vendedor' => 'Super Admin',
            'forma_pago' => 'Crédito 30 días',
            'estado' => 'enviada',
            'created_by' => $user->id,
        ]);

        // Detalles cotización 1
        CotizacionDetalle::create([
            'cotizacion_id' => $cotizacion1->id,
            'producto_id' => 1,
            'descripcion' => 'Laptop HP 15"',
            'cantidad' => 5,
            'precio_unitario' => 12000,
            'impuesto' => 16,
        ]);

        CotizacionDetalle::create([
            'cotizacion_id' => $cotizacion1->id,
            'producto_id' => 2,
            'descripcion' => 'Mouse Logitech',
            'cantidad' => 10,
            'precio_unitario' => 300,
            'impuesto' => 16,
        ]);

        $cotizacion1->calcularTotales();

        // Cotización 2
        $cotizacion2 = Cotizacion::create([
            'cliente_id' => $clientesCreados[1]->id,
            'fecha' => now()->subDays(5),
            'fecha_vencimiento' => now()->addDays(10),
            'dias_validez' => 15,
            'vendedor' => 'Super Admin',
            'estado' => 'aceptada',
            'created_by' => $user->id,
        ]);

        CotizacionDetalle::create([
            'cotizacion_id' => $cotizacion2->id,
            'producto_id' => 4,
            'descripcion' => 'Playera Polo',
            'cantidad' => 20,
            'precio_unitario' => 250,
            'impuesto' => 16,
        ]);

        $cotizacion2->calcularTotales();

        // ============================================
        // ÓRDENES DE VENTA
        // ============================================
        $orden1 = OrdenVenta::create([
            'cliente_id' => $clientesCreados[0]->id,
            'cotizacion_id' => $cotizacion2->id,
            'fecha' => now()->subDays(3),
            'fecha_entrega_estimada' => now()->addDays(7),
            'forma_pago' => 'credito',
            'estado' => 'confirmada',
            'estado_pago' => 'pendiente',
            'vendedor' => 'Super Admin',
            'created_by' => $user->id,
        ]);

        OrdenVentaDetalle::create([
            'orden_venta_id' => $orden1->id,
            'producto_id' => 1,
            'descripcion' => 'Laptop HP 15"',
            'cantidad' => 3,
            'precio_unitario' => 12000,
            'impuesto' => 16,
        ]);

        OrdenVentaDetalle::create([
            'orden_venta_id' => $orden1->id,
            'producto_id' => 3,
            'descripcion' => 'Teclado Mecánico',
            'cantidad' => 5,
            'precio_unitario' => 900,
            'impuesto' => 16,
        ]);

        $orden1->calcularTotales();

        // Orden 2
        $orden2 = OrdenVenta::create([
            'cliente_id' => $clientesCreados[2]->id,
            'fecha' => now()->subDays(1),
            'fecha_entrega_estimada' => now()->addDays(5),
            'forma_pago' => 'transferencia',
            'estado' => 'en_preparacion',
            'estado_pago' => 'parcial',
            'monto_pagado' => 5000,
            'vendedor' => 'Super Admin',
            'created_by' => $user->id,
        ]);

        OrdenVentaDetalle::create([
            'orden_venta_id' => $orden2->id,
            'producto_id' => 6,
            'descripcion' => 'Café Premium 1kg',
            'cantidad' => 50,
            'precio_unitario' => 320,
            'impuesto' => 16,
        ]);

        $orden2->calcularTotales();

        $this->command->info('✅ Datos de demostración creados exitosamente!');
        $this->command->info('📊 ' . Categoria::count() . ' categorías');
        $this->command->info('📦 ' . Producto::count() . ' productos');
        $this->command->info('👥 ' . Cliente::count() . ' clientes');
        $this->command->info('📄 ' . Cotizacion::count() . ' cotizaciones');
        $this->command->info('🛒 ' . OrdenVenta::count() . ' órdenes de venta');
    }
}