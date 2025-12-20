<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Módulos del sistema
        $modules = [
            'inventarios',
            'rrhh',
            'compras',
            'ventas',
            'produccion',
            'finanzas',
            'crm',
            'reportes',
            'usuarios',
        ];

        // Acciones CRUD
        $actions = ['view', 'create', 'edit', 'delete'];

        // Crear permisos para cada módulo
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::create(['name' => "{$module}.{$action}"]);
            }
        }

        // Crear roles
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $admin = Role::create(['name' => 'Admin']);
        $gerente = Role::create(['name' => 'Gerente']);
        $empleado = Role::create(['name' => 'Empleado']);

        // Super Admin: todos los permisos
        $superAdmin->givePermissionTo(Permission::all());

        // Admin: todos excepto gestión de usuarios
        $adminPermissions = Permission::where('name', 'not like', 'usuarios.%')->get();
        $admin->givePermissionTo($adminPermissions);

        // Gerente: ver todo, editar operaciones
        $gerentePermissions = Permission::whereIn('name', [
            'inventarios.view', 'inventarios.edit',
            'rrhh.view',
            'compras.view', 'compras.create', 'compras.edit',
            'ventas.view', 'ventas.create', 'ventas.edit',
            'produccion.view', 'produccion.create', 'produccion.edit',
            'finanzas.view',
            'crm.view', 'crm.create', 'crm.edit',
            'reportes.view',
        ])->get();
        $gerente->givePermissionTo($gerentePermissions);

        // Empleado: solo ver información básica
        $empleadoPermissions = Permission::whereIn('name', [
            'inventarios.view',
            'ventas.view',
            'crm.view',
            'reportes.view',
        ])->get();
        $empleado->givePermissionTo($empleadoPermissions);
    }
}