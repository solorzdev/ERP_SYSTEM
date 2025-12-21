<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MovimientoInventarioController;
use Illuminate\Support\Facades\Route;

/**
 * Rutas Web del ERP
 * 
 * Todas las rutas están protegidas por autenticación
 * y utilizan middleware de permisos de Spatie
 */

// Ruta pública de bienvenida - Redirige al login
Route::get('/', function () {
    return redirect()->route('login');
});

// ============================================
// RUTAS PROTEGIDAS POR AUTENTICACIÓN
// ============================================
Route::middleware('auth')->group(function () {

    // ============================================
    // DASHBOARD
    // ============================================
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ============================================
    // PERFIL DE USUARIO
    // ============================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // MÓDULO DE INVENTARIOS
    // ============================================
    Route::middleware('permission:inventarios.view')->group(function () {

        // === RUTAS DE PRODUCTOS ===
        // INDEX (listado)
        Route::get('inventarios', [ProductoController::class, 'index'])->name('inventarios.index');

        // CREATE (formulario de creación) - DEBE IR ANTES DE SHOW
        Route::middleware('permission:inventarios.create')->group(function () {
            Route::get('inventarios/create', [ProductoController::class, 'create'])->name('inventarios.create');
            Route::post('inventarios', [ProductoController::class, 'store'])->name('inventarios.store');
        });

        // SHOW (detalle de producto)
        Route::get('inventarios/{inventario}', [ProductoController::class, 'show'])->name('inventarios.show');

        // EDIT (formulario de edición)
        Route::middleware('permission:inventarios.edit')->group(function () {
            Route::get('inventarios/{inventario}/edit', [ProductoController::class, 'edit'])->name('inventarios.edit');
            Route::put('inventarios/{inventario}', [ProductoController::class, 'update'])->name('inventarios.update');
            Route::post('inventarios/{inventario}/ajustar-stock', [ProductoController::class, 'ajustarStock'])->name('inventarios.ajustar-stock');
        });

        // DELETE (eliminar)
        Route::middleware('permission:inventarios.delete')->group(function () {
            Route::delete('inventarios/{inventario}', [ProductoController::class, 'destroy'])->name('inventarios.destroy');
        });

        // === RUTAS DE CATEGORÍAS ===
        // INDEX (listado)
        Route::get('categorias', [CategoriaController::class, 'index'])->name('categorias.index');

        // CREATE (formulario de creación) - DEBE IR ANTES DE SHOW
        Route::middleware('permission:inventarios.create')->group(function () {
            Route::get('categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
            Route::post('categorias', [CategoriaController::class, 'store'])->name('categorias.store');
        });

        // SHOW (detalle de categoría)
        Route::get('categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');

        // EDIT (formulario de edición)
        Route::middleware('permission:inventarios.edit')->group(function () {
            Route::get('categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
            Route::put('categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
        });

        // DELETE (eliminar)
        Route::middleware('permission:inventarios.delete')->group(function () {
            Route::delete('categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
        });

        // === RUTAS DE MOVIMIENTOS DE INVENTARIO ===
        // INDEX (listado)
        Route::get('movimientos', [MovimientoInventarioController::class, 'index'])->name('movimientos.index');

        // CREATE (formulario de creación) - DEBE IR ANTES DE SHOW
        Route::middleware('permission:inventarios.create')->group(function () {
            Route::get('movimientos/create', [MovimientoInventarioController::class, 'create'])->name('movimientos.create');
            Route::post('movimientos', [MovimientoInventarioController::class, 'store'])->name('movimientos.store');
        });

        // SHOW (detalle de movimiento)
        Route::get('movimientos/{movimiento}', [MovimientoInventarioController::class, 'show'])->name('movimientos.show');

        // Ruta AJAX para obtener movimientos de un producto
        Route::get('productos/{producto}/movimientos', [MovimientoInventarioController::class, 'porProducto'])
            ->name('productos.movimientos');
    });

    // ============================================
    // MÓDULO DE RRHH (Placeholder)
    // ============================================
    Route::middleware('permission:rrhh.view')->group(function () {
        Route::get('/empleados', function () {
            return view('rrhh.empleados.index');
        })->name('empleados.index');

        Route::get('/departamentos', function () {
            return view('rrhh.departamentos.index');
        })->name('departamentos.index');
    });

    // ============================================
    // MÓDULO DE VENTAS (Placeholder)
    // ============================================
    Route::middleware('permission:ventas.view')->group(function () {
        Route::get('/ventas', function () {
            return view('ventas.index');
        })->name('ventas.index');

        Route::middleware('permission:ventas.create')->group(function () {
            Route::get('/ventas/create', function () {
                return view('ventas.create');
            })->name('ventas.create');
        });
    });

    // ============================================
    // MÓDULO DE COMPRAS (Placeholder)
    // ============================================
    Route::middleware('permission:compras.view')->group(function () {
        Route::get('/compras', function () {
            return view('compras.index');
        })->name('compras.index');

        Route::middleware('permission:compras.create')->group(function () {
            Route::get('/compras/create', function () {
                return view('compras.create');
            })->name('compras.create');
        });
    });

    // ============================================
    // MÓDULO DE REPORTES (Placeholder)
    // ============================================
    Route::middleware('permission:reportes.view')->group(function () {
        Route::get('/reportes', function () {
            return view('reportes.index');
        })->name('reportes.index');
    });

    // ============================================
    // GESTIÓN DE USUARIOS (Placeholder)
    // ============================================
    Route::middleware('permission:usuarios.view')->group(function () {
        Route::get('/users', function () {
            return view('users.index');
        })->name('users.index');
    });
});

// Incluir rutas de autenticación de Breeze
require __DIR__ . '/auth.php';
