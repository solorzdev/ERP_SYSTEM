<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Controller MovimientoInventarioController
 * 
 * Gestiona el historial y reportes de movimientos de inventario.
 * Proporciona trazabilidad completa de entradas y salidas.
 */
class MovimientoInventarioController extends Controller
{
    /**
     * Mostrar listado de movimientos
     */
    public function index(Request $request)
    {
        $query = MovimientoInventario::with(['producto.categoria', 'usuario']);

        // Filtro por producto
        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }

        // Filtro por tipo de movimiento
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por motivo
        if ($request->filled('motivo')) {
            $query->where('motivo', 'like', '%' . $request->motivo . '%');
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_movimiento', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_movimiento', '<=', $request->fecha_fin);
        }

        // Filtro por usuario
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Búsqueda por documento de referencia
        if ($request->filled('buscar')) {
            $query->where('documento_referencia', 'like', '%' . $request->buscar . '%');
        }

        // Ordenamiento
        $ordenarPor = $request->get('ordenar_por', 'fecha_movimiento');
        $ordenarDir = $request->get('ordenar_dir', 'desc');
        $query->orderBy($ordenarPor, $ordenarDir);

        $movimientos = $query->paginate(20)->withQueryString();

        // Obtener productos para el filtro
        $productos = Producto::activos()
            ->orderBy('nombre')
            ->select('id', 'nombre', 'codigo')
            ->get();

        // Estadísticas del período
        $stats = $this->calcularEstadisticas($request);

        return view('inventarios.movimientos.index', compact('movimientos', 'productos', 'stats'));
    }

    /**
     * Mostrar formulario para crear movimiento
     */
    public function create(Request $request)
    {
        // Si viene con producto pre-seleccionado
        $productoId = $request->get('producto_id');
        $producto = null;
        
        if ($productoId) {
            $producto = Producto::with('categoria')->find($productoId);
        }

        $productos = Producto::activos()
            ->with('categoria')
            ->orderBy('nombre')
            ->get();

        return view('inventarios.movimientos.create', compact('productos', 'producto'));
    }

    /**
     * Almacenar nuevo movimiento
     */
    public function store(Request $request)
    {
        // Validación
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|numeric|min:0.01',
            'motivo' => 'required|string|max:100',
            'observaciones' => 'nullable|string|max:500',
            'documento_referencia' => 'nullable|string|max:50',
            'fecha_movimiento' => 'nullable|date|before_or_equal:today',
        ], [
            'producto_id.required' => 'Debe seleccionar un producto.',
            'producto_id.exists' => 'El producto seleccionado no existe.',
            'tipo.required' => 'Debe seleccionar el tipo de movimiento.',
            'tipo.in' => 'El tipo de movimiento debe ser entrada o salida.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.min' => 'La cantidad debe ser mayor a 0.',
            'motivo.required' => 'El motivo del movimiento es obligatorio.',
            'fecha_movimiento.before_or_equal' => 'La fecha del movimiento no puede ser futura.',
        ]);

        DB::beginTransaction();
        try {
            $producto = Producto::findOrFail($validated['producto_id']);
            $stockAnterior = $producto->stock_actual;
            
            // Calcular nuevo stock
            if ($validated['tipo'] === 'entrada') {
                $stockNuevo = $stockAnterior + $validated['cantidad'];
            } else {
                // Verificar que hay suficiente stock
                if ($stockAnterior < $validated['cantidad']) {
                    return back()
                        ->withInput()
                        ->with('error', "Stock insuficiente. Stock actual: {$stockAnterior} {$producto->unidad_medida}");
                }
                $stockNuevo = $stockAnterior - $validated['cantidad'];
            }

            // Actualizar stock del producto
            $producto->update([
                'stock_actual' => $stockNuevo,
                'updated_by' => Auth::id()
            ]);

            // Crear movimiento
            $movimiento = MovimientoInventario::create([
                'producto_id' => $validated['producto_id'],
                'tipo' => $validated['tipo'],
                'cantidad' => $validated['cantidad'],
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $validated['motivo'],
                'observaciones' => $validated['observaciones'] ?? null,
                'documento_referencia' => $validated['documento_referencia'] ?? null,
                'user_id' => Auth::id(),
                'fecha_movimiento' => $validated['fecha_movimiento'] ?? now(),
            ]);

            DB::commit();

            return redirect()
                ->route('movimientos.show', $movimiento)
                ->with('success', 'Movimiento registrado exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al registrar el movimiento: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar un movimiento específico
     */
    public function show(MovimientoInventario $movimiento)
    {
        $movimiento->load(['producto.categoria', 'usuario']);
        
        return view('inventarios.movimientos.show', compact('movimiento'));
    }

    /**
     * Calcular estadísticas de movimientos
     */
    private function calcularEstadisticas(Request $request)
    {
        $query = MovimientoInventario::query();

        // Aplicar mismos filtros de fecha
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_movimiento', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_movimiento', '<=', $request->fecha_fin);
        }

        return [
            'total_movimientos' => (clone $query)->count(),
            'total_entradas' => (clone $query)->where('tipo', 'entrada')->count(),
            'total_salidas' => (clone $query)->where('tipo', 'salida')->count(),
            'cantidad_entradas' => (clone $query)->where('tipo', 'entrada')->sum('cantidad'),
            'cantidad_salidas' => (clone $query)->where('tipo', 'salida')->sum('cantidad'),
        ];
    }

    /**
     * Exportar movimientos a Excel/PDF (implementar según necesidad)
     */
    public function exportar(Request $request)
    {
        // TODO: Implementar exportación
        return back()->with('info', 'Función de exportación en desarrollo.');
    }

    /**
     * Obtener movimientos de un producto vía AJAX
     */
    public function porProducto(Producto $producto)
    {
        $movimientos = $producto->movimientos()
            ->with('usuario')
            ->latest('fecha_movimiento')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'movimientos' => $movimientos,
            'stock_actual' => $producto->stock_actual,
        ]);
    }
}