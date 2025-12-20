<?php
/**
 * Vista Dashboard Principal
 * 
 * Muestra el panel de control con widgets de estadísticas,
 * gráficos y accesos rápidos según los permisos del usuario.
 * 
 * @var \App\Models\User $user - Usuario autenticado
 */
?>

@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('header')
    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
        Bienvenido, {{ Auth::user()->name }}
    </h2>
    <p class="mt-1 text-sm text-gray-500">
        Aquí encontrarás un resumen general de tu ERP
    </p>
@endsection

@section('content')
    <!-- Grid de Estadísticas -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        
        @can('inventarios.view')
        <!-- Total Productos -->
        <x-stat-card 
            title="Total Productos" 
            value="{{ number_format(150) }}"
            color="primary"
            trend="increase"
            trendValue="+12%"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </x-stat-card>
        @endcan

        @can('ventas.view')
        <!-- Ventas del Mes -->
        <x-stat-card 
            title="Ventas del Mes" 
            value="$45,280"
            color="green"
            trend="increase"
            trendValue="+23%"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </x-stat-card>
        @endcan

        @can('compras.view')
        <!-- Compras Pendientes -->
        <x-stat-card 
            title="Compras Pendientes" 
            value="{{ number_format(23) }}"
            color="yellow"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </x-stat-card>
        @endcan

        @can('rrhh.view')
        <!-- Total Empleados -->
        <x-stat-card 
            title="Total Empleados" 
            value="{{ number_format(87) }}"
            color="blue"
            trend="increase"
            trendValue="+5"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </x-stat-card>
        @endcan
    </div>

    <!-- Grid de Gráficos y Alertas -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-8">
        
        @can('ventas.view')
        <!-- Gráfico de Ventas -->
        <x-card title="Ventas de los Últimos 7 Días">
            <div class="h-80">
                <canvas id="salesChart"></canvas>
            </div>
        </x-card>
        @endcan

        @can('inventarios.view')
        <!-- Alertas de Stock Bajo -->
        <x-card title="Alertas de Inventario">
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">Stock Crítico</p>
                            <p class="text-xs text-red-600 mt-1">15 productos por debajo del stock mínimo</p>
                        </div>
                    </div>
                    <a href="{{ route('inventarios.index') }}?filter=low_stock" class="text-sm font-medium text-red-600 hover:text-red-800">
                        Ver detalles →
                    </a>
                </div>

                <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-yellow-800">Stock Bajo</p>
                            <p class="text-xs text-yellow-600 mt-1">28 productos requieren reabastecimiento</p>
                        </div>
                    </div>
                    <a href="{{ route('inventarios.index') }}?filter=restock" class="text-sm font-medium text-yellow-600 hover:text-yellow-800">
                        Ver detalles →
                    </a>
                </div>

                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">Stock Normal</p>
                            <p class="text-xs text-green-600 mt-1">107 productos con stock adecuado</p>
                        </div>
                    </div>
                    <a href="{{ route('inventarios.index') }}" class="text-sm font-medium text-green-600 hover:text-green-800">
                        Ver todos →
                    </a>
                </div>
            </div>
        </x-card>
        @endcan
    </div>

    <!-- Accesos Rápidos -->
    <x-card title="Accesos Rápidos" class="mb-8">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            
            @can('inventarios.create')
            <a href="{{ route('inventarios.create') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg hover:shadow-md transition-all duration-200 border border-primary-200 hover:border-primary-300">
                <svg class="h-8 w-8 text-primary-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-sm font-medium text-primary-900 text-center">Nuevo Producto</span>
            </a>
            @endcan

            @can('ventas.create')
            <a href="{{ route('ventas.create') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-lg hover:shadow-md transition-all duration-200 border border-green-200 hover:border-green-300">
                <svg class="h-8 w-8 text-green-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span class="text-sm font-medium text-green-900 text-center">Nueva Venta</span>
            </a>
            @endcan

            @can('compras.create')
            <a href="{{ route('compras.create') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg hover:shadow-md transition-all duration-200 border border-yellow-200 hover:border-yellow-300">
                <svg class="h-8 w-8 text-yellow-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span class="text-sm font-medium text-yellow-900 text-center">Nueva Compra</span>
            </a>
            @endcan

            @can('rrhh.view')
            <a href="{{ route('empleados.index') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg hover:shadow-md transition-all duration-200 border border-blue-200 hover:border-blue-300">
                <svg class="h-8 w-8 text-blue-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span class="text-sm font-medium text-blue-900 text-center">Empleados</span>
            </a>
            @endcan

            @can('reportes.view')
            <a href="{{ route('reportes.index') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg hover:shadow-md transition-all duration-200 border border-purple-200 hover:border-purple-300">
                <svg class="h-8 w-8 text-purple-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-sm font-medium text-purple-900 text-center">Reportes</span>
            </a>
            @endcan

            @can('usuarios.view')
            <a href="{{ route('users.index') }}" class="group relative flex flex-col items-center p-4 bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg hover:shadow-md transition-all duration-200 border border-gray-200 hover:border-gray-300">
                <svg class="h-8 w-8 text-gray-600 mb-2 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-sm font-medium text-gray-900 text-center">Configuración</span>
            </a>
            @endcan
        </div>
    </x-card>

    <!-- Actividad Reciente -->
    @can('reportes.view')
    <x-card title="Actividad Reciente">
        <div class="flow-root">
            <ul role="list" class="-mb-8">
                <li>
                    <div class="relative pb-8">
                        <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                <div>
                                    <p class="text-sm text-gray-900">Nueva venta registrada <span class="font-medium">#VEN-001</span></p>
                                </div>
                                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                    <time datetime="2024-12-19">Hace 2 horas</time>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                
                <li>
                    <div class="relative pb-8">
                        <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                <div>
                                    <p class="text-sm text-gray-900">Nuevo producto agregado <span class="font-medium">Laptop Dell XPS 15</span></p>
                                </div>
                                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                    <time datetime="2024-12-19">Hace 5 horas</time>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <li>
                    <div class="relative pb-8">
                        <div class="relative flex space-x-3">
                            <div>
                                <span class="h-8 w-8 rounded-full bg-yellow-500 flex items-center justify-center ring-8 ring-white">
                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                <div>
                                    <p class="text-sm text-gray-900">Alerta de stock bajo en <span class="font-medium">5 productos</span></p>
                                </div>
                                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                    <time datetime="2024-12-19">Hace 1 día</time>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </x-card>
    @endcan
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
/**
 * Gráfico de Ventas de los Últimos 7 Días
 * Utiliza Chart.js para renderizar un gráfico de líneas
 */
document.addEventListener('DOMContentLoaded', function() {
    const salesChart = document.getElementById('salesChart');
    
    if (salesChart) {
        new Chart(salesChart, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
                datasets: [{
                    label: 'Ventas ($)',
                    data: [4200, 5100, 4800, 6200, 7100, 5800, 6500],
                    borderColor: 'rgb(14, 165, 233)',
                    backgroundColor: 'rgba(14, 165, 233, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush