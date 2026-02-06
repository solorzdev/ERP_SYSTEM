<?php

namespace App\Http\Controllers;

use App\Models\OrdenVenta;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Cotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdenVentaController extends Controller
{
    public function index(Request $request)
    {
        $query = OrdenVenta::with(['cliente', 'creador'])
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

        if ($request->filled('estado_pago')) {
            $query->porEstadoPago($request->estado_pago);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        $ordenes = $query->paginate(15)->withQueryString();

        // Estadísticas
        $estadisticas = [
            'total' => OrdenVenta::count(),
            'confirmadas' => OrdenVenta::porEstado('confirmada')->count(),
            'pendientes' => OrdenVenta::pendientes()->count(),
            'facturadas' => OrdenVenta::porEstado('facturada')->count(),
            'monto_total' => OrdenVenta::sum('total'),
            'por_cobrar' => OrdenVenta::where('estado_pago', '!=', 'pagado')->sum('total'),
        ];

        return view('ventas.ordenes.index', compact('ordenes', 'estadisticas'));
    }

    public function create(Request $request)
    {
        $clientes = Cliente::activos()->orderBy('nombre_completo')->get();
        $productos = Producto::activos()->orderBy('nombre')->get();
        
        $cotizacion = null;
        if ($request->filled('cotizacion_id')) {
            $cotizacion = Cotizacion::with('detalles.producto')->findOrFail($request->cotizacion_id);
        }

        return view('ventas.ordenes.create', compact('clientes', 'productos', 'cotizacion'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'cotizacion_id' => 'nullable|exists:cotizaciones,id',
            'fecha' => 'required|date',
            'fecha_entrega_estimada' => 'nullable|date|after_or_equal:fecha',
            'forma_pago' => 'required|in:contado,credito,transferencia,tarjeta',
            'vendedor' => 'nullable|string|max:100',
            'direccion_envio' => 'nullable|string',
            'metodo_envio' => 'nullable|string|max:100',
            'costo_envio' => 'nullable|numeric|min:0',
            'notas_internas' => 'nullable|string',
            'notas_cliente' => 'nullable|string',
            'referencia_cliente' => 'nullable|string|max:100',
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
            $orden = OrdenVenta::create([
                'cliente_id' => $validated['cliente_id'],
                'cotizacion_id' => $validated['cotizacion_id'] ?? null,
                'fecha' => $validated['fecha'],
                'fecha_entrega_estimada' => $validated['fecha_entrega_estimada'],
                'forma_pago' => $validated['forma_pago'],
                'estado_pago' => 'pendiente',
                'vendedor' => $validated['vendedor'] ?? Auth::user()->name,
                'direccion_envio' => $validated['direccion_envio'],
                'metodo_envio' => $validated['metodo_envio'],
                'costo_envio' => $validated['costo_envio'] ?? 0,
                'notas_internas' => $validated['notas_internas'],
                'notas_cliente' => $validated['notas_cliente'],
                'referencia_cliente' => $validated['referencia_cliente'],
                'descuento' => $validated['descuento'] ?? 0,
                'estado' => 'borrador',
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['productos'] as $productoData) {
                $producto = Producto::find($productoData['producto_id']);
                
                $orden->detalles()->create([
                    'producto_id' => $producto->id,
                    'descripcion' => $producto->nombre,
                    'cantidad' => $productoData['cantidad'],
                    'precio_unitario' => $productoData['precio_unitario'],
                    'descuento' => $productoData['descuento'] ?? 0,
                    'impuesto' => $productoData['impuesto'] ?? 16,
                ]);
            }

            $orden->calcularTotales();

            if ($orden->cotizacion_id) {
                $cotizacion = Cotizacion::find($orden->cotizacion_id);
                $cotizacion->update([
                    'estado' => 'convertida',
                    'orden_venta_id' => $orden->id
                ]);
            }

            DB::commit();

            return redirect()
                ->route('ventas.ordenes.show', $orden)
                ->with('success', 'Orden de venta creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al crear la orden de venta: ' . $e->getMessage());
        }
    }

    public function show(OrdenVenta $orden)
    {
        $orden->load(['cliente', 'cotizacion', 'detalles.producto', 'creador']);

        return view('ventas.ordenes.show', compact('orden'));
    }

    public function edit(OrdenVenta $orden)
    {
        if ($orden->estado !== 'borrador') {
            return back()->with('error', 'Solo se pueden editar órdenes en estado borrador.');
        }

        $orden->load('detalles.producto');
        $clientes = Cliente::activos()->orderBy('nombre_completo')->get();
        $productos = Producto::activos()->orderBy('nombre')->get();

        return view('ventas.ordenes.edit', compact('orden', 'clientes', 'productos'));
    }

    public function update(Request $request, OrdenVenta $orden)
    {
        if ($orden->estado !== 'borrador') {
            return back()->with('error', 'Solo se pueden editar órdenes en estado borrador.');
        }

        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'fecha_entrega_estimada' => 'nullable|date|after_or_equal:fecha',
            'forma_pago' => 'required|in:contado,credito,transferencia,tarjeta',
            'vendedor' => 'nullable|string|max:100',
            'direccion_envio' => 'nullable|string',
            'metodo_envio' => 'nullable|string|max:100',
            'costo_envio' => 'nullable|numeric|min:0',
            'notas_internas' => 'nullable|string',
            'notas_cliente' => 'nullable|string',
            'referencia_cliente' => 'nullable|string|max:100',
            'descuento' => 'nullable|numeric|min:0',
        ]);

        $orden->update([
            ...$validated,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('ventas.ordenes.show', $orden)
            ->with('success', 'Orden de venta actualizada exitosamente.');
    }

    public function destroy(OrdenVenta $orden)
    {
        if (!in_array($orden->estado, ['borrador', 'cancelada'])) {
            return back()->with('error', 'No se puede eliminar esta orden de venta.');
        }

        $orden->delete();

        return redirect()
            ->route('ventas.ordenes.index')
            ->with('success', 'Orden de venta eliminada exitosamente.');
    }

    public function confirmar(OrdenVenta $orden)
    {
        if ($orden->estado !== 'borrador') {
            return back()->with('error', 'Solo se pueden confirmar órdenes en borrador.');
        }

        $orden->confirmar();

        return back()->with('success', 'Orden de venta confirmada exitosamente.');
    }

    public function cambiarEstado(Request $request, OrdenVenta $orden)
    {
        $validated = $request->validate([
            'estado' => 'required|in:confirmada,en_preparacion,lista_envio,enviada,entregada,facturada,cancelada',
        ]);

        $orden->update(['estado' => $validated['estado']]);

        return back()->with('success', 'Estado de la orden actualizado.');
    }

    public function registrarPago(Request $request, OrdenVenta $orden)
    {
        $validated = $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'referencia' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $orden->registrarPago($validated['monto']);

            DB::commit();

            return back()->with('success', 'Pago registrado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar el pago: ' . $e->getMessage());
        }
    }
}