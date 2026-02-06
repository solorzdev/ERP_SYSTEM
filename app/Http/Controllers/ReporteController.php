<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\OrdenVenta;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $estadisticas = [
            'total_productos' => Producto::count(),
            'total_clientes' => Cliente::count(),
            'total_cotizaciones' => Cotizacion::count(),
            'total_ordenes' => OrdenVenta::count(),
            'valor_inventario' => Producto::sum(DB::raw('precio_venta * stock_actual')),
            'ventas_mes' => OrdenVenta::whereMonth('created_at', now()->month)->sum('total'),
            'productos_bajo_stock' => Producto::whereRaw('stock_actual <= stock_minimo')->count(),
            'clientes_activos' => Cliente::where('estado', 'activo')->count(),
        ];

        // Top 5 productos más vendidos
        $topProductos = Producto::select('productos.*', DB::raw('COALESCE(SUM(orden_venta_detalles.cantidad), 0) as total_vendido'))
            ->leftJoin('orden_venta_detalles', 'productos.id', '=', 'orden_venta_detalles.producto_id')
            ->groupBy('productos.id')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        // Top 5 clientes
        $topClientes = Cliente::select('clientes.*', DB::raw('COALESCE(SUM(ordenes_venta.total), 0) as total_comprado'))
            ->leftJoin('ordenes_venta', 'clientes.id', '=', 'ordenes_venta.cliente_id')
            ->groupBy('clientes.id')
            ->orderByDesc('total_comprado')
            ->limit(5)
            ->get();

        // Productos con bajo stock
        $productosBajoStock = Producto::whereRaw('stock_actual <= stock_minimo')
            ->orderBy('stock_actual', 'asc')
            ->limit(10)
            ->get();

        // Ventas por categoría
        $ventasPorCategoria = Categoria::select('categorias.nombre', DB::raw('COALESCE(SUM(orden_venta_detalles.total), 0) as total_ventas'))
            ->leftJoin('productos', 'categorias.id', '=', 'productos.categoria_id')
            ->leftJoin('orden_venta_detalles', 'productos.id', '=', 'orden_venta_detalles.producto_id')
            ->groupBy('categorias.id', 'categorias.nombre')
            ->orderByDesc('total_ventas')
            ->get();

        return view('reportes.index', compact(
            'estadisticas',
            'topProductos',
            'topClientes',
            'productosBajoStock',
            'ventasPorCategoria'
        ));
    }
}