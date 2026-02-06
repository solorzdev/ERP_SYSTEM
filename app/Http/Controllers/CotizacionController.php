<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Cotizacion::with(['cliente', 'creador'])
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('numero', 'like', "%{$request->buscar}%")
                  ->orWhereHas('cliente', function($q2) use ($request) {
                      $q2->where('nombre_completo', 'like', "%{$request->buscar}%")
                         ->orWhere('razon_social', 'like', "%{$request->buscar}%");
                  });
            });
        }

        if ($request->filled('estado')) {
            $query->porEstado($request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        $cotizaciones = $query->paginate(15)->withQueryString();

        // Estadísticas
        $estadisticas = [
            'total' => Cotizacion::count(),
            'borradores' => Cotizacion::porEstado('borrador')->count(),
            'enviadas' => Cotizacion::porEstado('enviada')->count(),
            'aceptadas' => Cotizacion::porEstado('aceptada')->count(),
            'monto_total' => Cotizacion::sum('total'),
        ];

        return view('ventas.cotizaciones.index', compact('cotizaciones', 'estadisticas'));
    }

    public function create()
    {
        $clientes = Cliente::activos()->orderBy('nombre_completo')->get();
        $productos = Producto::activos()->orderBy('nombre')->get();

        return view('ventas.cotizaciones.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'dias_validez' => 'required|integer|min:1',
            'vendedor' => 'nullable|string|max:100',
            'forma_pago' => 'nullable|string|max:100',
            'terminos_condiciones' => 'nullable|string',
            'notas' => 'nullable|string',
            'descuento' => 'nullable|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio_unitario' => 'required|numeric|min:0',
            'productos.*.descuento' => 'nullable|numeric|min:0',
            'productos.*.impuesto' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::beginTransaction();
        try {
            $cotizacion = Cotizacion::create([
                'cliente_id' => $validated['cliente_id'],
                'fecha' => $validated['fecha'],
                'fecha_vencimiento' => now()->addDays($validated['dias_validez']),
                'dias_validez' => $validated['dias_validez'],
                'vendedor' => $validated['vendedor'] ?? Auth::user()->name,
                'forma_pago' => $validated['forma_pago'],
                'terminos_condiciones' => $validated['terminos_condiciones'],
                'notas' => $validated['notas'],
                'descuento' => $validated['descuento'] ?? 0,
                'estado' => 'borrador',
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['productos'] as $productoData) {
                $producto = Producto::find($productoData['producto_id']);
                
                $cotizacion->detalles()->create([
                    'producto_id' => $producto->id,
                    'descripcion' => $producto->nombre,
                    'cantidad' => $productoData['cantidad'],
                    'precio_unitario' => $productoData['precio_unitario'],
                    'descuento' => $productoData['descuento'] ?? 0,
                    'impuesto' => $productoData['impuesto'] ?? 16,
                ]);
            }

            $cotizacion->calcularTotales();

            DB::commit();

            return redirect()
                ->route('ventas.cotizaciones.show', $cotizacion)
                ->with('success', 'Cotización creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al crear la cotización: ' . $e->getMessage());
        }
    }

    public function show(Cotizacion $cotizacion)
    {
        $cotizacion->load(['cliente', 'detalles.producto', 'creador']);

        return view('ventas.cotizaciones.show', compact('cotizacion'));
    }

    public function edit(Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            return back()->with('error', 'Solo se pueden editar cotizaciones en estado borrador.');
        }

        $cotizacion->load('detalles.producto');
        $clientes = Cliente::activos()->orderBy('nombre_completo')->get();
        $productos = Producto::activos()->orderBy('nombre')->get();

        return view('ventas.cotizaciones.edit', compact('cotizacion', 'clientes', 'productos'));
    }

    public function update(Request $request, Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            return back()->with('error', 'Solo se pueden editar cotizaciones en estado borrador.');
        }

        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'dias_validez' => 'required|integer|min:1',
            'vendedor' => 'nullable|string|max:100',
            'forma_pago' => 'nullable|string|max:100',
            'terminos_condiciones' => 'nullable|string',
            'notas' => 'nullable|string',
            'descuento' => 'nullable|numeric|min:0',
        ]);

        $cotizacion->update([
            ...$validated,
            'fecha_vencimiento' => now()->addDays($validated['dias_validez']),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('ventas.cotizaciones.show', $cotizacion)
            ->with('success', 'Cotización actualizada exitosamente.');
    }

    public function destroy(Cotizacion $cotizacion)
    {
        if (!in_array($cotizacion->estado, ['borrador', 'rechazada', 'vencida'])) {
            return back()->with('error', 'No se puede eliminar esta cotización.');
        }

        $cotizacion->delete();

        return redirect()
            ->route('ventas.cotizaciones.index')
            ->with('success', 'Cotización eliminada exitosamente.');
    }

    public function cambiarEstado(Request $request, Cotizacion $cotizacion)
    {
        $validated = $request->validate([
            'estado' => 'required|in:enviada,aceptada,rechazada',
        ]);

        $cotizacion->update(['estado' => $validated['estado']]);

        return back()->with('success', 'Estado de la cotización actualizado.');
    }

    public function convertirOrden(Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'aceptada') {
            return back()->with('error', 'Solo se pueden convertir cotizaciones aceptadas.');
        }

        return redirect()
            ->route('ventas.ordenes.create', ['cotizacion_id' => $cotizacion->id])
            ->with('info', 'Creando orden de venta desde cotización.');
    }
}