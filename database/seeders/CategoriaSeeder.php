<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/**
 * Seeder de Categorías
 * 
 * Crea categorías de ejemplo para el inventario.
 */
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Electrónica',
                'codigo' => 'ELECT',
                'descripcion' => 'Productos electrónicos y tecnológicos',
                'activo' => true,
            ],
            [
                'nombre' => 'Computadoras',
                'codigo' => 'COMP',
                'descripcion' => 'Laptops, desktops y accesorios informáticos',
                'activo' => true,
            ],
            [
                'nombre' => 'Periféricos',
                'codigo' => 'PERIF',
                'descripcion' => 'Mouse, teclados, monitores',
                'activo' => true,
            ],
            [
                'nombre' => 'Redes',
                'codigo' => 'REDES',
                'descripcion' => 'Routers, switches, cables de red',
                'activo' => true,
            ],
            [
                'nombre' => 'Oficina',
                'codigo' => 'OFIC',
                'descripcion' => 'Material de oficina y papelería',
                'activo' => true,
            ],
            [
                'nombre' => 'Mobiliario',
                'codigo' => 'MOBIL',
                'descripcion' => 'Escritorios, sillas, archiveros',
                'activo' => true,
            ],
            [
                'nombre' => 'Componentes',
                'codigo' => 'COMP-P',
                'descripcion' => 'Componentes de hardware (RAM, discos, procesadores)',
                'activo' => true,
            ],
            [
                'nombre' => 'Software',
                'codigo' => 'SOFT',
                'descripcion' => 'Licencias de software',
                'activo' => true,
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}