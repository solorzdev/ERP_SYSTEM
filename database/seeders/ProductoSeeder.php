<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder de Productos
 * 
 * Crea productos de ejemplo para el inventario.
 */
class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::first();

        $productos = [
            // Computadoras
            [
                'codigo' => 'PROD-000001',
                'nombre' => 'Laptop Dell XPS 15',
                'descripcion' => 'Laptop de alto rendimiento, Intel i7, 16GB RAM, 512GB SSD',
                'categoria_id' => Categoria::where('codigo', 'COMP')->first()->id,
                'stock_actual' => 15,
                'stock_minimo' => 5,
                'stock_maximo' => 30,
                'unidad_medida' => 'unidad',
                'precio_compra' => 1200.00,
                'precio_venta' => 1599.00,
                'ubicacion' => 'Almacén A - Estante 1',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000002',
                'nombre' => 'Desktop HP ProDesk 600',
                'descripcion' => 'PC de escritorio, Intel i5, 8GB RAM, 256GB SSD',
                'categoria_id' => Categoria::where('codigo', 'COMP')->first()->id,
                'stock_actual' => 8,
                'stock_minimo' => 3,
                'stock_maximo' => 15,
                'unidad_medida' => 'unidad',
                'precio_compra' => 650.00,
                'precio_venta' => 899.00,
                'ubicacion' => 'Almacén A - Estante 2',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            
            // Periféricos
            [
                'codigo' => 'PROD-000003',
                'nombre' => 'Mouse Logitech MX Master 3',
                'descripcion' => 'Mouse inalámbrico ergonómico',
                'categoria_id' => Categoria::where('codigo', 'PERIF')->first()->id,
                'stock_actual' => 45,
                'stock_minimo' => 20,
                'stock_maximo' => 100,
                'unidad_medida' => 'unidad',
                'precio_compra' => 75.00,
                'precio_venta' => 99.99,
                'ubicacion' => 'Almacén B - Estante 1',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000004',
                'nombre' => 'Teclado Mecánico Corsair K70',
                'descripcion' => 'Teclado mecánico RGB, switches Cherry MX',
                'categoria_id' => Categoria::where('codigo', 'PERIF')->first()->id,
                'stock_actual' => 3,
                'stock_minimo' => 10,
                'stock_maximo' => 50,
                'unidad_medida' => 'unidad',
                'precio_compra' => 120.00,
                'precio_venta' => 159.99,
                'ubicacion' => 'Almacén B - Estante 1',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000005',
                'nombre' => 'Monitor Dell 27" 4K',
                'descripcion' => 'Monitor 27 pulgadas, resolución 4K, IPS',
                'categoria_id' => Categoria::where('codigo', 'PERIF')->first()->id,
                'stock_actual' => 12,
                'stock_minimo' => 5,
                'stock_maximo' => 25,
                'unidad_medida' => 'unidad',
                'precio_compra' => 350.00,
                'precio_venta' => 499.00,
                'ubicacion' => 'Almacén A - Estante 3',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            
            // Redes
            [
                'codigo' => 'PROD-000006',
                'nombre' => 'Router TP-Link Archer AX50',
                'descripcion' => 'Router WiFi 6, dual band, 4 antenas',
                'categoria_id' => Categoria::where('codigo', 'REDES')->first()->id,
                'stock_actual' => 18,
                'stock_minimo' => 8,
                'stock_maximo' => 40,
                'unidad_medida' => 'unidad',
                'precio_compra' => 85.00,
                'precio_venta' => 119.99,
                'ubicacion' => 'Almacén B - Estante 2',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000007',
                'nombre' => 'Switch Gigabit 24 puertos',
                'descripcion' => 'Switch no administrable, 24 puertos Gigabit Ethernet',
                'categoria_id' => Categoria::where('codigo', 'REDES')->first()->id,
                'stock_actual' => 6,
                'stock_minimo' => 3,
                'stock_maximo' => 15,
                'unidad_medida' => 'unidad',
                'precio_compra' => 180.00,
                'precio_venta' => 249.00,
                'ubicacion' => 'Almacén B - Estante 2',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000008',
                'nombre' => 'Cable de Red Cat6 305m',
                'descripcion' => 'Bobina de cable UTP Cat6, 305 metros',
                'categoria_id' => Categoria::where('codigo', 'REDES')->first()->id,
                'stock_actual' => 1,
                'stock_minimo' => 5,
                'stock_maximo' => 20,
                'unidad_medida' => 'bobina',
                'precio_compra' => 95.00,
                'precio_venta' => 129.00,
                'ubicacion' => 'Almacén C - Piso',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            
            // Oficina
            [
                'codigo' => 'PROD-000009',
                'nombre' => 'Resma Papel A4',
                'descripcion' => 'Resma de 500 hojas papel bond A4',
                'categoria_id' => Categoria::where('codigo', 'OFIC')->first()->id,
                'stock_actual' => 150,
                'stock_minimo' => 50,
                'stock_maximo' => 300,
                'unidad_medida' => 'resma',
                'precio_compra' => 4.50,
                'precio_venta' => 6.99,
                'ubicacion' => 'Almacén C - Estante 1',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000010',
                'nombre' => 'Bolígrafo BIC Cristal',
                'descripcion' => 'Caja de 50 bolígrafos azules',
                'categoria_id' => Categoria::where('codigo', 'OFIC')->first()->id,
                'stock_actual' => 80,
                'stock_minimo' => 30,
                'stock_maximo' => 150,
                'unidad_medida' => 'caja',
                'precio_compra' => 8.00,
                'precio_venta' => 12.50,
                'ubicacion' => 'Almacén C - Estante 1',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],

            // Componentes
            [
                'codigo' => 'PROD-000011',
                'nombre' => 'Memoria RAM DDR4 8GB',
                'descripcion' => 'Módulo de memoria RAM DDR4 8GB 3200MHz',
                'categoria_id' => Categoria::where('codigo', 'COMP-P')->first()->id,
                'stock_actual' => 2,
                'stock_minimo' => 15,
                'stock_maximo' => 50,
                'unidad_medida' => 'unidad',
                'precio_compra' => 35.00,
                'precio_venta' => 49.99,
                'ubicacion' => 'Almacén A - Caja Seguridad',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'codigo' => 'PROD-000012',
                'nombre' => 'Disco SSD 1TB NVMe',
                'descripcion' => 'Disco de estado sólido M.2 NVMe 1TB',
                'categoria_id' => Categoria::where('codigo', 'COMP-P')->first()->id,
                'stock_actual' => 22,
                'stock_minimo' => 10,
                'stock_maximo' => 40,
                'unidad_medida' => 'unidad',
                'precio_compra' => 85.00,
                'precio_venta' => 119.00,
                'ubicacion' => 'Almacén A - Caja Seguridad',
                'activo' => true,
                'created_by' => $superAdmin->id,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}