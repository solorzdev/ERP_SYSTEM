@extends('layouts.app')

@section('title', 'Facturas')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Facturas</h1>
        <p class="mt-1 text-sm text-gray-600">Gestión de facturas de venta</p>
    </div>

    <div class="bg-white shadow rounded-lg p-12">
        <div class="text-center">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Módulo en Desarrollo</h3>
            <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
                La gestión de facturas estará disponible próximamente. Por ahora puedes explorar las otras secciones del sistema.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ route('ventas.ordenes.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                    Ir a Órdenes de Venta
                </a>
                <a href="{{ route('ventas.clientes.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Ver Clientes
                </a>
            </div>
        </div>
    </div>
</div>
@endsection