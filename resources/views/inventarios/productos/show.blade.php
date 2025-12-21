<?php
/**
 * Vista: Detalle de Producto
 * 
 * Muestra toda la información del producto, historial de movimientos
 * y permite ajustar el stock (entrada/salida).
 */
?>

@extends('layouts.app')

@section('title', $inventario->nombre)

@section('page-title', $inventario->nombre)

@section('breadcrumbs')
    <li class="flex items-center">
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-500">Dashboard</a>
        <svg class="flex-shrink-0 h-5 w-5 text-gray-300 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z"/>
        </svg>
    </li>
    <li class="flex items-center">
        <a href="{{ route('inventarios.index') }}" class="text-gray-400 hover:text-gray-500">Inventario</a>
        <svg class="flex-shrink-0 h-5 w-5 text-gray-300 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z"/>
        </svg>
    </li>
    <li class="text-sm font-medium text-gray-900">{{ Str::limit($inventario->nombre, 30) }}</li>
@endsection

@section('header-actions')
    <div class="flex items-center space-x-3">
        @can('inventarios.edit')
        <a href="{{ route('inventarios.edit', $inventario) }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-150">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Editar
        </a>

        <button type="button"
                @click="$refs.ajustarStockModal.classList.remove('hidden')"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-150">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
            Ajustar Stock
        </button>
        @endcan
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Columna Principal -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Información General -->
            <x-card title="Información General">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Código</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $inventario->codigo }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Categoría</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                {{ $inventario->categoria->nombre }}
                            </span>
                        </dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $inventario->nombre }}</dd>
                    </div>

                    @if($inventario->descripcion)
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Descripción</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $inventario->descripcion }}</dd>
                    </div>
                    @endif

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Ubicación</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $inventario->ubicacion ?? 'No especificada' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Unidad de Medida</dt>
                        <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $inventario->unidad_medida }}</dd>
                    </div>

                    @if($inventario->fecha_vencimiento)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Fecha de Vencimiento</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $inventario->fecha_vencimiento->format('d/m/Y') }}</dd>
                    </div>
                    @endif

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Estado</dt>
                        <dd class="mt-1">
                            @if($inventario->activo)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Inactivo
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </x-card>

            <!-- Información de Stock -->
            <x-card title="Control de Stock">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                        <dt class="text-sm font-medium text-blue-800">Stock Actual</dt>
                        <dd class="mt-2 text-3xl font-bold text-blue-900">
                            {{ number_format($inventario->stock_actual, 2) }}
                        </dd>
                        <dd class="text-xs text-blue-700 mt-1">{{ $inventario->unidad_medida }}</dd>
                    </div>

                    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-4 border border-yellow-200">
                        <dt class="text-sm font-medium text-yellow-800">Stock Mínimo</dt>
                        <dd class="mt-2 text-3xl font-bold text-yellow-900">
                            {{ number_format($inventario->stock_minimo, 2) }}
                        </dd>
                        <dd class="text-xs text-yellow-700 mt-1">{{ $inventario->unidad_medida }}</dd>
                    </div>

                    @if($inventario->stock_maximo)
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                        <dt class="text-sm font-medium text-green-800">Stock Máximo</dt>
                        <dd class="mt-2 text-3xl font-bold text-green-900">
                            {{ number_format($inventario->stock_maximo, 2) }}
                        </dd>
                        <dd class="text-xs text-green-700 mt-1">{{ $inventario->unidad_medida }}</dd>
                    </div>
                    @endif
                </div>

                <!-- Estado del Stock -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    @if($inventario->stock_critico)
                        <div class="rounded-lg bg-red-50 p-4 border border-red-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">¡Stock Crítico!</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>El stock actual está por debajo del 50% del stock mínimo. Se requiere reabastecimiento urgente.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($inventario->stock_bajo)
                        <div class="rounded-lg bg-yellow-50 p-4 border border-yellow-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Stock Bajo</h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>El stock actual está por debajo del stock mínimo. Considera realizar un pedido de reabastecimiento.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="rounded-lg bg-green-50 p-4 border border-green-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Stock Normal</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        <p>El stock actual está dentro de los niveles óptimos.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- Información de Precios -->
            <x-card title="Información de Precios">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Precio de Compra</dt>
                        <dd class="mt-2 text-2xl font-bold text-gray-900">
                            ${{ number_format($inventario->precio_compra, 2) }}
                        </dd>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <dt class="text-sm font-medium text-gray-500">Precio de Venta</dt>
                        <dd class="mt-2 text-2xl font-bold text-gray-900">
                            ${{ number_format($inventario->precio_venta, 2) }}
                        </dd>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                        <dt class="text-sm font-medium text-green-800">Margen de Ganancia</dt>
                        <dd class="mt-2 text-2xl font-bold text-green-900">
                            {{ number_format($inventario->margen_ganancia, 2) }}%
                        </dd>
                        <dd class="text-xs text-green-700 mt-1">
                            Ganancia: ${{ number_format($inventario->precio_venta - $inventario->precio_compra, 2) }}
                        </dd>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                        <dt class="text-sm font-medium text-blue-800">Valor del Inventario</dt>
                        <dd class="mt-2 text-2xl font-bold text-blue-900">
                            ${{ number_format($inventario->valor_inventario, 2) }}
                        </dd>
                        <dd class="text-xs text-blue-700 mt-1">
                            Stock actual × Precio compra
                        </dd>
                    </div>
                </dl>
            </x-card>

            <!-- Historial de Movimientos -->
            <x-card title="Historial de Movimientos Recientes">
                @if($inventario->movimientos->count() > 0)
                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        @foreach($inventario->movimientos as $index => $movimiento)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        @if($movimiento->tipo === 'entrada')
                                        <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4"/>
                                            </svg>
                                        </span>
                                        @else
                                        <span class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center ring-8 ring-white">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                            </svg>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm text-gray-900">
                                                <span class="font-semibold capitalize">{{ $movimiento->tipo }}</span> de 
                                                <span class="font-bold">{{ number_format($movimiento->cantidad, 2) }} {{ $inventario->unidad_medida }}</span>
                                            </p>
                                            <p class="mt-0.5 text-sm text-gray-500">
                                                Motivo: {{ $movimiento->motivo }}
                                            </p>
                                            @if($movimiento->observaciones)
                                            <p class="mt-0.5 text-xs text-gray-500">
                                                {{ $movimiento->observaciones }}
                                            </p>
                                            @endif
                                            <p class="mt-0.5 text-xs text-gray-400">
                                                Stock: {{ number_format($movimiento->stock_anterior, 2) }} → {{ number_format($movimiento->stock_nuevo, 2) }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-gray-400">
                                                Por: {{ $movimiento->usuario->name }}
                                            </p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                            <time datetime="{{ $movimiento->fecha_movimiento }}">
                                                {{ $movimiento->fecha_movimiento->format('d/m/Y H:i') }}
                                            </time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                @if($inventario->movimientos->count() >= 20)
                <div class="mt-6 text-center">
                    <a href="{{ route('movimientos.index', ['producto_id' => $inventario->id]) }}" 
                       class="text-sm font-medium text-primary-600 hover:text-primary-500">
                        Ver historial completo →
                    </a>
                </div>
                @endif
                @else
                <div class="text-center py-6">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">No hay movimientos registrados</p>
                </div>
                @endif
            </x-card>
        </div>

        <!-- Columna Lateral -->
        <div class="space-y-6">
            
            <!-- Estadísticas Rápidas -->
            <x-card title="Estadísticas">
                <dl class="space-y-4">
                    <div class="flex justify-between items-center">
                        <dt class="text-sm text-gray-500">Total Entradas</dt>
                        <dd class="text-sm font-semibold text-green-600">
                            {{ number_format($stats['total_entradas'], 2) }} {{ $inventario->unidad_medida }}
                        </dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-sm text-gray-500">Total Salidas</dt>
                        <dd class="text-sm font-semibold text-red-600">
                            {{ number_format($stats['total_salidas'], 2) }} {{ $inventario->unidad_medida }}
                        </dd>
                    </div>
                    @if($stats['ultimo_movimiento'])
                    <div class="pt-4 border-t border-gray-200">
                        <dt class="text-sm text-gray-500 mb-2">Último Movimiento</dt>
                        <dd class="text-xs text-gray-600">
                            <p class="font-semibold">{{ ucfirst($stats['ultimo_movimiento']->tipo) }}</p>
                            <p>{{ $stats['ultimo_movimiento']->fecha_movimiento->diffForHumans() }}</p>
                        </dd>
                    </div>
                    @endif
                </dl>
            </x-card>

            <!-- Información de Auditoría -->
            <x-card title="Información del Sistema">
                <dl class="space-y-3 text-sm">
                    @if($inventario->creador)
                    <div>
                        <dt class="text-gray-500">Creado por</dt>
                        <dd class="text-gray-900 font-medium">{{ $inventario->creador->name }}</dd>
                        <dd class="text-gray-500 text-xs">{{ $inventario->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    @endif

                    @if($inventario->actualizador)
                    <div class="pt-3 border-t border-gray-200">
                        <dt class="text-gray-500">Actualizado por</dt>
                        <dd class="text-gray-900 font-medium">{{ $inventario->actualizador->name }}</dd>
                        <dd class="text-gray-500 text-xs">{{ $inventario->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    @endif
                </dl>
            </x-card>

        </div>
    </div>

    <!-- Modal: Ajustar Stock -->
    @can('inventarios.edit')
    <div x-ref="ajustarStockModal" class="hidden fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="$refs.ajustarStockModal.classList.add('hidden')"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('inventarios.ajustar-stock', $inventario) }}" method="POST">
                    @csrf
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-primary-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                    Ajustar Stock
                                </h3>
                                
                                <div class="space-y-4">
                                    <!-- Tipo de Movimiento -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Movimiento</label>
                                        <div class="grid grid-cols-2 gap-3">
                                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none">
                                                <input type="radio" name="tipo" value="entrada" class="sr-only" checked>
                                                <span class="flex flex-1">
                                                    <span class="flex flex-col">
                                                        <span class="block text-sm font-medium text-gray-900">Entrada</span>
                                                        <span class="mt-1 flex items-center text-sm text-gray-500">Agregar stock</span>
                                                    </span>
                                                </span>
                                                <svg class="h-5 w-5 text-primary-600 hidden" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </label>

                                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none">
                                                <input type="radio" name="tipo" value="salida" class="sr-only">
                                                <span class="flex flex-1">
                                                    <span class="flex flex-col">
                                                        <span class="block text-sm font-medium text-gray-900">Salida</span>
                                                        <span class="mt-1 flex items-center text-sm text-gray-500">Reducir stock</span>
                                                    </span>
                                                </span>
                                                <svg class="h-5 w-5 text-primary-600 hidden" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Cantidad -->
                                    <div>
                                        <label for="cantidad" class="block text-sm font-medium text-gray-700">Cantidad</label>
                                        <input type="number" 
                                               name="cantidad" 
                                               id="cantidad" 
                                               step="0.01" 
                                               min="0.01" 
                                               required
                                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                        <p class="mt-1 text-xs text-gray-500">Stock actual: {{ number_format($inventario->stock_actual, 2) }} {{ $inventario->unidad_medida }}</p>
                                    </div>

                                    <!-- Motivo -->
                                    <div>
                                        <label for="motivo" class="block text-sm font-medium text-gray-700">Motivo</label>
                                        <select name="motivo" 
                                                id="motivo" 
                                                required
                                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            <option value="">Seleccionar motivo</option>
                                            <option value="Compra">Compra</option>
                                            <option value="Venta">Venta</option>
                                            <option value="Ajuste de inventario">Ajuste de inventario</option>
                                            <option value="Devolución">Devolución</option>
                                            <option value="Uso interno">Uso interno</option>
                                            <option value="Producto dañado">Producto dañado</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>

                                    <!-- Observaciones -->
                                    <div>
                                        <label for="observaciones" class="block text-sm font-medium text-gray-700">Observaciones</label>
                                        <textarea name="observaciones" 
                                                  id="observaciones" 
                                                  rows="2"
                                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                                    </div>

                                    <!-- Documento de Referencia -->
                                    <div>
                                        <label for="documento_referencia" class="block text-sm font-medium text-gray-700">Documento de Referencia</label>
                                        <input type="text" 
                                               name="documento_referencia" 
                                               id="documento_referencia" 
                                               placeholder="Ej: PO-2024-001, VEN-025"
                                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" 
                                class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-primary-600 text-base font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirmar Ajuste
                        </button>
                        <button type="button" 
                                @click="$refs.ajustarStockModal.classList.add('hidden')"
                                class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
@endsection

@push('scripts')
<script>
/**
 * Manejo de selección de tipo de movimiento (entrada/salida)
 */
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="tipo"]');
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            // Remover selección visual de todos
            radioButtons.forEach(r => {
                const parent = r.closest('label');
                const checkmark = parent.querySelector('svg');
                parent.classList.remove('border-primary-600', 'ring-2', 'ring-primary-600');
                checkmark.classList.add('hidden');
            });
            
            // Agregar selección visual al seleccionado
            if (this.checked) {
                const parent = this.closest('label');
                const checkmark = parent.querySelector('svg');
                parent.classList.add('border-primary-600', 'ring-2', 'ring-primary-600');
                checkmark.classList.remove('hidden');
            }
        });
    });
    
    // Trigger inicial
    const checkedRadio = document.querySelector('input[name="tipo"]:checked');
    if (checkedRadio) {
        checkedRadio.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush