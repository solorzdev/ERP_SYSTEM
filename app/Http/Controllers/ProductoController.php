<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Controller ProductoController
 * 
 * Gestiona las operaciones CRUD para productos del inventario.
 * Incluye control de stock, movimientos y alertas.
 */
class ProductoController extends Controller
{
    /**
     * Mostrar listado de productos
     */
    public function index(Request $request)
    {
        $query = Producto::with('categoria');

        // Búsqueda
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        // Filtro por categoría
        if ($request->filled('categoria_id')) {
            $query->porCategoria($request->categoria_id);
        }

        // Filtro por estado de stock
        if ($request->filled('stock_estado')) {
            switch ($request->stock_estado) {
                case 'critico':
                    $query->stockCritico();
                    break;
                case 'bajo':
                    $query->stockBajo();
                    break;
                case 'normal':
                    $query->whereRaw('stock_actual >= stock_minimo');
                    break;
            }
        }

        // Filtro por estado activo/inactivo
        if ($request->filled('activo')) {
            $query->where('activo', $request->activo === 'si');
        }

        // Ordenamiento
        $ordenarPor = $request->get('ordenar_por', 'nombre');
        $ordenarDir = $request->get('ordenar_dir', 'asc');
        
        if ($ordenarPor === 'categoria') {
            $query->join('categorias', 'productos.categoria_id', '=', 'categorias.id')
                  ->orderBy('categorias.nombre', $ordenarDir)
                  ->select('productos.*');
        } else {
            $query->orderBy($ordenarPor, $ordenarDir);
        }

        $productos = $query->paginate(15)->withQueryString();

        // Obtener categorías para el filtro
        $categorias = Categoria::activas()->orderBy('nombre')->get();

        // Estadísticas rápidas
        $stats = [
            'total' => Producto::count(),
            'stock_critico' => Producto::stockCritico()->count(),
            'stock_bajo' => Producto::stockBajo()->count(),
            'valor_total' => Producto::sum(DB::raw('stock_actual * precio_compra')),
        ];

        return view('inventarios.productos.index', compact('productos', 'categorias', 'stats'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $categorias = Categoria::activas()->orderBy('nombre')->get();
        
        // Generar código automático
        $ultimoProducto = Producto::latest('id')->first();
        $nuevoCodigo = 'PROD-' . str_pad(($ultimoProducto ? $ultimoProducto->id + 1 : 1), 6, '0', STR_PAD_LEFT);

        return view('inventarios.productos.create', compact('categorias', 'nuevoCodigo'));
    }

    /**
     * Almacenar nuevo producto
     */
    public function store(Request $request)
    {
        // Validación
        $validated = $request->validate([
            'codigo' => 'required|string|max:50|unique:productos,codigo',
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:1000',
            'categoria_id' => 'required|exists:categorias,id',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'stock_maximo' => 'nullable|numeric|min:0|gte:stock_minimo',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0|gte:precio_compra',
            'ubicacion' => 'nullable|string|max:100',
            'fecha_vencimiento' => 'nullable|date|after:today',
            'activo' => 'boolean',
        ], [
            'codigo.required' => 'El código del producto es obligatorio.',
            'codigo.unique' => 'Ya existe un producto con este código.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'stock_actual.required' => 'El stock actual es obligatorio.',
            'stock_minimo.required' => 'El stock mínimo es obligatorio.',
            'stock_maximo.gte' => 'El stock máximo debe ser mayor o igual al stock mínimo.',
            'precio_compra.required' => 'El precio de compra es obligatorio.',
            'precio_venta.required' => 'El precio de venta es obligatorio.',
            'precio_venta.gte' => 'El precio de venta debe ser mayor o igual al precio de compra.',
            'fecha_vencimiento.after' => 'La fecha de vencimiento debe ser posterior a hoy.',
        ]);

        DB::beginTransaction();
        try {
            // Agregar usuario que crea el producto
            $validated['created_by'] = Auth::id();

            // Crear producto
            $producto = Producto::create($validated);

            // Registrar movimiento inicial si hay stock
            if ($producto->stock_actual > 0) {
                MovimientoInventario::create([
                    'producto_id' => $producto->id,
                    'tipo' => 'entrada',
                    'cantidad' => $producto->stock_actual,
                    'stock_anterior' => 0,
                    'stock_nuevo' => $producto->stock_actual,
                    'motivo' => 'Inventario inicial',
                    'observaciones' => 'Creación del producto en el sistema',
                    'user_id' => Auth::id(),
                    'fecha_movimiento' => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('inventarios.index')
                ->with('success', 'Producto creado exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al crear el producto: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar un producto específico
     */
    public function show(Producto $inventario)
    {
        // Cargar relaciones
        $inventario->load([
            'categoria', 
            'creador', 
            'actualizador',
            'movimientos' => function($query) {
                $query->with('usuario')->latest('fecha_movimiento')->limit(20);
            }
        ]);

        // Estadísticas del producto
        $stats = [
            'total_entradas' => $inventario->movimientos()->where('tipo', 'entrada')->sum('cantidad'),
            'total_salidas' => $inventario->movimientos()->where('tipo', 'salida')->sum('cantidad'),
            'ultimo_movimiento' => $inventario->movimientos()->latest('fecha_movimiento')->first(),
        ];

        return view('inventarios.productos.show', compact('inventario', 'stats'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Producto $inventario)
    {
        $categorias = Categoria::activas()->orderBy('nombre')->get();
        return view('inventarios.productos.edit', compact('inventario', 'categorias'));
    }

    /**
     * Actualizar producto
     */
    public function update(Request $request, Producto $inventario)
    {
        // Validación
        $validated = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'codigo')->ignore($inventario->id),
            ],
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:1000',
            'categoria_id' => 'required|exists:categorias,id',
            'stock_minimo' => 'required|numeric|min:0',
            'stock_maximo' => 'nullable|numeric|min:0|gte:stock_minimo',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0|gte:precio_compra',
            'ubicacion' => 'nullable|string|max:100',
            'fecha_vencimiento' => 'nullable|date|after:today',
            'activo' => 'boolean',
        ], [
            'codigo.unique' => 'Ya existe un producto con este código.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'stock_maximo.gte' => 'El stock máximo debe ser mayor o igual al stock mínimo.',
            'precio_venta.gte' => 'El precio de venta debe ser mayor o igual al precio de compra.',
        ]);

        try {
            // Agregar usuario que actualiza
            $validated['updated_by'] = Auth::id();

            // Actualizar producto (sin modificar stock_actual)
            $inventario->update($validated);

            return redirect()
                ->route('inventarios.show', $inventario)
                ->with('success', 'Producto actualizado exitosamente.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar producto (soft delete)
     */
    public function destroy(Producto $inventario)
    {
        try {
            // Verificar si tiene movimientos
            if ($inventario->movimientos()->count() > 0) {
                return back()->with('warning', 'El producto tiene movimientos registrados. Se ha marcado como inactivo en lugar de eliminarlo.');
            }

            $inventario->delete();

            return redirect()
                ->route('inventarios.index')
                ->with('success', 'Producto eliminado exitosamente.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Ajustar stock del producto
     */
    public function ajustarStock(Request $request, Producto $inventario)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|numeric|min:0.01',
            'motivo' => 'required|string|max:100',
            'observaciones' => 'nullable|string|max:500',
            'documento_referencia' => 'nullable|string|max:50',
        ]);

        DB::beginTransaction();
        try {
            $stockAnterior = $inventario->stock_actual;
            
            // Calcular nuevo stock
            if ($validated['tipo'] === 'entrada') {
                $stockNuevo = $stockAnterior + $validated['cantidad'];
            } else {
                // Verificar que hay suficiente stock
                if ($stockAnterior < $validated['cantidad']) {
                    return back()->with('error', 'Stock insuficiente para realizar esta salida.');
                }
                $stockNuevo = $stockAnterior - $validated['cantidad'];
            }

            // Actualizar stock del producto
            $inventario->update(['stock_actual' => $stockNuevo]);

            // Registrar movimiento
            MovimientoInventario::create([
                'producto_id' => $inventario->id,
                'tipo' => $validated['tipo'],
                'cantidad' => $validated['cantidad'],
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $validated['motivo'],
                'observaciones' => $validated['observaciones'] ?? null,
                'documento_referencia' => $validated['documento_referencia'] ?? null,
                'user_id' => Auth::id(),
                'fecha_movimiento' => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('inventarios.show', $inventario)
                ->with('success', 'Stock ajustado exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al ajustar el stock: ' . $e->getMessage());
        }
    }
}