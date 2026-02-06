@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reportes y Análisis</h1>
        <p class="mt-1 text-sm text-gray-600">Vista general del desempeño del negocio</p>
    </div>

    <!-- Estadísticas Principales -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        {{-- <x-stat-card title="Total Productos" :value="number_format($estadisticas['total_productos'])" color="primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </x-stat-card> 

        <x-stat-card title="Total Clientes" :value="number_format($estadisticas['total_clientes'])" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </x-stat-card> 

        <x-stat-card title="Valor Inventario" :value="'$' . number_format($estadisticas['valor_inventario'], 2)" color="purple">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Ventas del Mes" :value="'$' . number_format($estadisticas['ventas_mes'], 2)" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
        </x-stat-card> --}}
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Productos -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 5 Productos Más Vendidos</h3>
            {{-- <div class="space-y-3">
                @forelse($topProductos as $producto)
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</p>
                        <p class="text-xs text-gray-500">{{ $producto->codigo }}</p>
                    </div>
                    <span class="text-sm font-semibold text-primary-600">{{ number_format($producto->total_vendido) }} unidades</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                @endforelse
            </div> --}}
        </div>

        <!-- Top Clientes -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 5 Mejores Clientes</h3>
            {{-- <div class="space-y-3">
                @forelse($topClientes as $cliente)
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $cliente->nombre_display }}</p>
                        <p class="text-xs text-gray-500">{{ $cliente->codigo }}</p>
                    </div>
                    <span class="text-sm font-semibold text-green-600">${{ number_format($cliente->total_comprado, 2) }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                @endforelse
            </div> --}}
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Productos Bajo Stock -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">⚠️ Productos con Stock Bajo</h3>
            {{-- <div class="space-y-3">
                @forelse($productosBajoStock as $producto)
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</p>
                        <p class="text-xs text-gray-500">Mínimo: {{ $producto->stock_minimo }}</p>
                    </div>
                    <span class="text-sm font-semibold text-red-600">{{ $producto->stock_actual }} unidades</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">✅ Todos los productos tienen stock suficiente</p>
                @endforelse
            </div> --}}
        </div>

        <!-- Ventas por Categoría -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ventas por Categoría</h3>
            {{-- <div class="space-y-3">
                @forelse($ventasPorCategoria as $categoria)
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-900">{{ $categoria->nombre }}</p>
                    <span class="text-sm font-semibold text-blue-600">${{ number_format($categoria->total_ventas, 2) }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                @endforelse
            </div> --}}
        </div>
    </div>
</div>
@endsection