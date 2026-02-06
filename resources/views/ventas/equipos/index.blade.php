@extends('layouts.app')

@section('title', 'Equipos de Ventas')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Equipos de Ventas</h1>
        <p class="mt-1 text-sm text-gray-600">Gestión de equipos y asignación de vendedores</p>
    </div>

    <div class="bg-white shadow rounded-lg p-12">
        <div class="text-center">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Módulo en Desarrollo</h3>
            <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
                La gestión de equipos de ventas estará disponible próximamente. Podrás asignar vendedores, definir territorios y gestionar comisiones.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ route('ventas.ordenes.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                    Ir a Órdenes de Venta
                </a>
                <a href="{{ route('ventas.cotizaciones.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Ver Cotizaciones
                </a>
            </div>
        </div>
    </div>
</div>
@endsection