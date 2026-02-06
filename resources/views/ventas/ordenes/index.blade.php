@extends('layouts.app')

@section('title', 'Órdenes de Venta')

@section('content')
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Órdenes de Venta</h1>
            <p class="mt-1 text-sm text-gray-600">Gestión de órdenes de venta</p>
        </div>
        @can('ventas.create')
        <a href="{{ route('ventas.ordenes.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Orden
        </a>
        @endcan
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-6 mb-6">
        <x-stat-card title="Total" :value="number_format($estadisticas['total'])" color="primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Confirmadas" :value="number_format($estadisticas['confirmadas'])" color="blue">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Pendientes" :value="number_format($estadisticas['pendientes'])" color="yellow">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Facturadas" :value="number_format($estadisticas['facturadas'])" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Monto Total" :value="'$' . number_format($estadisticas['monto_total'], 2)" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Por Cobrar" :value="'$' . number_format($estadisticas['por_cobrar'], 2)" color="red">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>
    </div>

    <!-- Filtros -->
    <div class="bg-white shadow rounded-lg mb-6 p-4">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar..." 
                   class="rounded-md border-gray-300 shadow-sm">
            
            <select name="estado" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Todos los estados</option>
                <option value="borrador" {{ request('estado') === 'borrador' ? 'selected' : '' }}>Borrador</option>
                <option value="confirmada" {{ request('estado') === 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="en_preparacion" {{ request('estado') === 'en_preparacion' ? 'selected' : '' }}>En Preparación</option>
                <option value="enviada" {{ request('estado') === 'enviada' ? 'selected' : '' }}>Enviada</option>
                <option value="entregada" {{ request('estado') === 'entregada' ? 'selected' : '' }}>Entregada</option>
                <option value="facturada" {{ request('estado') === 'facturada' ? 'selected' : '' }}>Facturada</option>
            </select>

            <select name="estado_pago" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Estado de pago</option>
                <option value="pendiente" {{ request('estado_pago') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="parcial" {{ request('estado_pago') === 'parcial' ? 'selected' : '' }}>Parcial</option>
                <option value="pagado" {{ request('estado_pago') === 'pagado' ? 'selected' : '' }}>Pagado</option>
            </select>

            <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="rounded-md border-gray-300 shadow-sm">

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-md">Buscar</button>
                <a href="{{ route('ventas.ordenes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pago</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($ordenes as $orden)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $orden->numero }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $orden->cliente->nombre_display }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $orden->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($orden->total, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $orden->estado_badge }}-100 text-{{ $orden->estado_badge }}-800">
                            {{ ucfirst(str_replace('_', ' ', $orden->estado)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $orden->estado_pago_badge }}-100 text-{{ $orden->estado_pago_badge }}-800">
                            {{ ucfirst($orden->estado_pago) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('ventas.ordenes.show', $orden) }}" class="text-primary-600 hover:text-primary-900 mr-3">Ver</a>
                        @can('ventas.edit')
                        @if($orden->estado === 'borrador')
                        <a href="{{ route('ventas.ordenes.edit', $orden) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                        @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">No se encontraron órdenes de venta</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($ordenes->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200">
            {{ $ordenes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection