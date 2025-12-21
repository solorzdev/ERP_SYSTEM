<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Database Seeder Principal
 * 
 * Ejecuta todos los seeders en el orden correcto
 * para poblar la base de datos con datos de ejemplo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeders de autenticación y permisos
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
        ]);

        // Seeders del módulo de inventarios
        $this->call([
            CategoriaSeeder::class,
            ProductoSeeder::class,
            MovimientoInventarioSeeder::class,
        ]);

        $this->command->info('✅ Base de datos poblada exitosamente con datos de ejemplo.');
    }
}