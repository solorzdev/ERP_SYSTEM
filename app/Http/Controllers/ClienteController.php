<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::with('creador')
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('clasificacion')) {
            $query->porClasificacion($request->clasificacion);
        }

        $clientes = $query->paginate(15)->withQueryString();

        // Estadísticas
        $estadisticas = [
            'total' => Cliente::count(),
            'activos' => Cliente::activos()->count(),
            'personas' => Cliente::porTipo('persona')->count(),
            'empresas' => Cliente::porTipo('empresa')->count(),
        ];

        return view('ventas.clientes.index', compact('clientes', 'estadisticas'));
    }

    public function create()
    {
        return view('ventas.clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:persona,empresa',
            'nombre_completo' => 'required|string|max:255',
            'razon_social' => 'nullable|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'rfc' => 'nullable|string|max:13|unique:clientes,rfc',
            'curp' => 'nullable|string|max:18',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'sitio_web' => 'nullable|url|max:255',
            'direccion' => 'nullable|string',
            'ciudad' => 'nullable|string|max:100',
            'estado_direccion' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'pais' => 'nullable|string|max:100',
            'limite_credito' => 'nullable|numeric|min:0',
            'dias_credito' => 'nullable|integer|min:0',
            'descuento_general' => 'nullable|numeric|min:0|max:100',
            'condicion_pago' => 'required|in:contado,credito,ambas',
            'clasificacion' => 'required|in:A,B,C,D',
            'vendedor_asignado' => 'nullable|string|max:100',
            'zona' => 'nullable|string|max:100',
            'notas' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['fecha_registro'] = now();

        $cliente = Cliente::create($validated);

        return redirect()
            ->route('ventas.clientes.show', $cliente)
            ->with('success', 'Cliente creado exitosamente.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['cotizaciones', 'ordenesVenta', 'creador']);

        return view('ventas.clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('ventas.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:persona,empresa',
            'nombre_completo' => 'required|string|max:255',
            'razon_social' => 'nullable|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'rfc' => 'nullable|string|max:13|unique:clientes,rfc,' . $cliente->id,
            'curp' => 'nullable|string|max:18',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'sitio_web' => 'nullable|url|max:255',
            'direccion' => 'nullable|string',
            'ciudad' => 'nullable|string|max:100',
            'estado_direccion' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'pais' => 'nullable|string|max:100',
            'limite_credito' => 'nullable|numeric|min:0',
            'dias_credito' => 'nullable|integer|min:0',
            'descuento_general' => 'nullable|numeric|min:0|max:100',
            'condicion_pago' => 'required|in:contado,credito,ambas',
            'clasificacion' => 'required|in:A,B,C,D',
            'vendedor_asignado' => 'nullable|string|max:100',
            'zona' => 'nullable|string|max:100',
            'notas' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $cliente->update($validated);

        return redirect()
            ->route('ventas.clientes.show', $cliente)
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->ordenesVenta()->count() > 0) {
            return back()->with('error', 'No se puede eliminar el cliente porque tiene órdenes de venta asociadas.');
        }

        $cliente->delete();

        return redirect()
            ->route('ventas.clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }

    public function cambiarEstado(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'estado' => 'required|in:activo,inactivo,suspendido',
        ]);

        $cliente->update(['estado' => $validated['estado']]);

        return back()->with('success', 'Estado del cliente actualizado.');
    }
}