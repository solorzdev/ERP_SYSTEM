@extends('layouts.app')

@section('title', 'Cotizaciones')

@section('content')
<div class="py-6">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Cotizaciones</h1>
            <p class="mt-1 text-sm text-gray-600">Gestión de cotizaciones de venta</p>
        </div>
        @can('ventas.create')
        <a href="{{ route('ventas.cotizaciones.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Cotización
        </a>
        @endcan
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5 mb-6">
        <x-stat-card title="Total" :value="number_format($estadisticas['total'])" color="primary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Borradores" :value="number_format($estadisticas['borradores'])" color="secondary">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Enviadas" :value="number_format($estadisticas['enviadas'])" color="blue">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Aceptadas" :value="number_format($estadisticas['aceptadas'])" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>

        <x-stat-card title="Monto Total" :value="'$' . number_format($estadisticas['monto_total'], 2)" color="green">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>
    </div>

    <!-- Filtros -->
    <div class="bg-white shadow rounded-lg mb-6 p-4">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar..." 
                   class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            
            <select name="estado" class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="">Todos los estados</option>
                <option value="borrador" {{ request('estado') === 'borrador' ? 'selected' : '' }}>Borrador</option>
                <option value="enviada" {{ request('estado') === 'enviada' ? 'selected' : '' }}>Enviada</option>
                <option value="aceptada" {{ request('estado') === 'aceptada' ? 'selected' : '' }}>Aceptada</option>
                <option value="rechazada" {{ request('estado') === 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                <option value="vencida" {{ request('estado') === 'vencida' ? 'selected' : '' }}>Vencida</option>
            </select>

            <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" 
                   class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">Buscar</button>
                <a href="{{ route('ventas.cotizaciones.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Limpiar</a>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vencimiento</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($cotizaciones as $cotizacion)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $cotizacion->numero }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $cotizacion->cliente->nombre_display }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $cotizacion->fecha->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $cotizacion->fecha_vencimiento->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($cotizacion->total, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $cotizacion->estado_badge }}-100 text-{{ $cotizacion->estado_badge }}-800">
                            {{ ucfirst($cotizacion->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('ventas.cotizaciones.show', $cotizacion) }}" class="text-primary-600 hover:text-primary-900 mr-3">Ver</a>
                        @can('ventas.edit')
                        @if($cotizacion->estado === 'borrador')
                        <a href="{{ route('ventas.cotizaciones.edit', $cotizacion) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                        @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">No se encontraron cotizaciones</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($cotizaciones->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200">
            {{ $cotizaciones->links() }}
        </div>
        @endif
    </div>
</div>
@endsection