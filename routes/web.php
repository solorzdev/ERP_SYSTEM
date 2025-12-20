<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/**
 * Rutas Web del ERP
 * 
 * Todas las rutas están protegidas por autenticación
 * y utilizan el middleware de permisos de Spatie
 */

// Ruta pública de bienvenida
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulos del ERP (placeholder routes - se implementarán en los siguientes pasos)
    
    // Inventarios
    Route::middleware('permission:inventarios.view')->group(function () {
        Route::get('/inventarios', fn() => view('inventarios.index'))->name('inventarios.index');
        Route::get('/inventarios/create', fn() => view('inventarios.create'))->name('inventarios.create')->middleware('permission:inventarios.create');
        Route::get('/categorias', fn() => view('categorias.index'))->name('categorias.index');
    });

    // RRHH
    Route::middleware('permission:rrhh.view')->group(function () {
        Route::get('/empleados', fn() => view('empleados.index'))->name('empleados.index');
        Route::get('/departamentos', fn() => view('departamentos.index'))->name('departamentos.index');
    });

    // Ventas
    Route::middleware('permission:ventas.view')->group(function () {
        Route::get('/ventas', fn() => view('ventas.index'))->name('ventas.index');
        Route::get('/ventas/create', fn() => view('ventas.create'))->name('ventas.create')->middleware('permission:ventas.create');
    });

    // Compras
    Route::middleware('permission:compras.view')->group(function () {
        Route::get('/compras', fn() => view('compras.index'))->name('compras.index');
        Route::get('/compras/create', fn() => view('compras.create'))->name('compras.create')->middleware('permission:compras.create');
    });

    // Reportes
    Route::middleware('permission:reportes.view')->group(function () {
        Route::get('/reportes', fn() => view('reportes.index'))->name('reportes.index');
    });

    // Gestión de Usuarios
    Route::middleware('permission:usuarios.view')->group(function () {
        Route::get('/users', fn() => view('users.index'))->name('users.index');
    });
});

require __DIR__.'/auth.php';