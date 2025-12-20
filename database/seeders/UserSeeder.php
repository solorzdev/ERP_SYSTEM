<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Administrador',
            'email' => 'superadmin@erp.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('Super Admin');

        // Admin
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@erp.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('Admin');

        // Gerente
        $gerente = User::create([
            'name' => 'Gerente General',
            'email' => 'gerente@erp.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $gerente->assignRole('Gerente');

        // Empleado
        $empleado = User::create([
            'name' => 'Empleado Demo',
            'email' => 'empleado@erp.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $empleado->assignRole('Empleado');
    }
}