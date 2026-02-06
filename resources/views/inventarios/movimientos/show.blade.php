@extends('layouts.app')

@section('title', 'Detalle de Movimiento')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <a href="{{ route('movimientos.index') }}" class="text-primary-600 hover:text-primary-800 flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a Movimientos
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Detalle del Movimiento</h1>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <p class="text-gray-500">Vista de detalle en desarrollo...</p>
    </div>
</div>
@endsection