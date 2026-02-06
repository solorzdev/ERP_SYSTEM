@extends('layouts.app')

@section('title', 'Movimientos de Inventario')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Movimientos de Inventario</h1>
        <p class="mt-1 text-sm text-gray-600">Historial de entradas y salidas de productos</p>
    </div>

    <!-- Filtros -->
    <div class="bg-white shadow rounded-lg mb-6 p-4">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <input type="text" name="buscar" placeholder="Buscar producto..." 
                   class="rounded-md border-gray-300 shadow-sm">
            
            <select name="tipo" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Todos los tipos</option>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
                <option value="ajuste">Ajuste</option>
            </select>

            <input type="date" name="fecha" class="rounded-md border-gray-300 shadow-sm">

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-md">Buscar</button>
                <a href="{{ route('movimientos.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">No hay movimientos registrados</p>
                            <p class="text-gray-400 text-sm mt-1">Los movimientos aparecerán cuando modifiques el stock</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection