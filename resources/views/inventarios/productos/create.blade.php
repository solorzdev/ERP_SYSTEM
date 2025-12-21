<?php
/**
 * Vista: Crear Producto
 * 
 * Formulario para registrar un nuevo producto en el inventario.
 */
?>

@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('page-title', 'Nuevo Producto')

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
    <li class="text-sm font-medium text-gray-900">Nuevo Producto</li>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <x-card>
            <form action="{{ route('inventarios.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Información Básica -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                        Información Básica
                    </h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Código -->
                        <div>
                            <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">
                                Código del Producto <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="codigo" 
                                   id="codigo" 
                                   value="{{ old('codigo', $nuevoCodigo) }}"
                                   required
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('codigo') border-red-300 @enderror">
                            @error('codigo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Código único del producto (ej: PROD-000001)</p>
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Categoría <span class="text-red-500">*</span>
                            </label>
                            <select name="categoria_id" 
                                    id="categoria_id" 
                                    required
                                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('categoria_id') border-red-300 @enderror">
                                <option value="">Seleccionar categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nombre -->
                        <div class="sm:col-span-2">
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                                Nombre del Producto <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="nombre" 
                                   id="nombre" 
                                   value="{{ old('nombre') }}"
                                   required
                                   maxlength="200"
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('nombre') border-red-300 @enderror">
                            @error('nombre')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="sm:col-span-2">
                            <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                                Descripción
                            </label>
                            <textarea name="descripcion" 
                                      id="descripcion" 
                                      rows="3"
                                      maxlength="1000"
                                      class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('descripcion') border-red-300 @enderror">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Control de Stock -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                        Control de Stock
                    </h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
                        <!-- Stock Actual -->
                        <div>
                            <label for="stock_actual" class="block text-sm font-medium text-gray-700 mb-1">
                                Stock Actual <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="stock_actual" 
                                   id="stock_actual" 
                                   value="{{ old('stock_actual', 0) }}"
                                   step="0.01"
                                   min="0"
                                   required
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('stock_actual') border-red-300 @enderror">
                            @error('stock_actual')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock Mínimo -->
                        <div>
                            <label for="stock_minimo" class="block text-sm font-medium text-gray-700 mb-1">
                                Stock Mínimo <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="stock_minimo" 
                                   id="stock_minimo" 
                                   value="{{ old('stock_minimo', 0) }}"
                                   step="0.01"
                                   min="0"
                                   required
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('stock_minimo') border-red-300 @enderror">
                            @error('stock_minimo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock Máximo -->
                        <div>
                            <label for="stock_maximo" class="block text-sm font-medium text-gray-700 mb-1">
                                Stock Máximo
                            </label>
                            <input type="number" 
                                   name="stock_maximo" 
                                   id="stock_maximo" 
                                   value="{{ old('stock_maximo') }}"
                                   step="0.01"
                                   min="0"
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('stock_maximo') border-red-300 @enderror">
                            @error('stock_maximo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unidad de Medida -->
                        <div>
                            <label for="unidad_medida" class="block text-sm font-medium text-gray-700 mb-1">
                                Unidad <span class="text-red-500">*</span>
                            </label>
                            <select name="unidad_medida" 
                                    id="unidad_medida" 
                                    required
                                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('unidad_medida') border-red-300 @enderror">
                                <option value="unidad" {{ old('unidad_medida') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                <option value="caja" {{ old('unidad_medida') == 'caja' ? 'selected' : '' }}>Caja</option>
                                <option value="paquete" {{ old('unidad_medida') == 'paquete' ? 'selected' : '' }}>Paquete</option>
                                <option value="kg" {{ old('unidad_medida') == 'kg' ? 'selected' : '' }}>Kilogramo</option>
                                <option value="litro" {{ old('unidad_medida') == 'litro' ? 'selected' : '' }}>Litro</option>
                                <option value="metro" {{ old('unidad_medida') == 'metro' ? 'selected' : '' }}>Metro</option>
                                <option value="bobina" {{ old('unidad_medida') == 'bobina' ? 'selected' : '' }}>Bobina</option>
                                <option value="resma" {{ old('unidad_medida') == 'resma' ? 'selected' : '' }}>Resma</option>
                            </select>
                            @error('unidad_medida')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Información de Precios -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                        Información de Precios
                    </h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Precio de Compra -->
                        <div>
                            <label for="precio_compra" class="block text-sm font-medium text-gray-700 mb-1">
                                Precio de Compra <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-lg shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" 
                                       name="precio_compra" 
                                       id="precio_compra" 
                                       value="{{ old('precio_compra', 0) }}"
                                       step="0.01"
                                       min="0"
                                       required
                                       class="block w-full rounded-lg border-gray-300 pl-7 pr-12 focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('precio_compra') border-red-300 @enderror">
                            </div>
                            @error('precio_compra')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Precio de Venta -->
                        <div>
                            <label for="precio_venta" class="block text-sm font-medium text-gray-700 mb-1">
                                Precio de Venta <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-lg shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" 
                                       name="precio_venta" 
                                       id="precio_venta" 
                                       value="{{ old('precio_venta', 0) }}"
                                       step="0.01"
                                       min="0"
                                       required
                                       class="block w-full rounded-lg border-gray-300 pl-7 pr-12 focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('precio_venta') border-red-300 @enderror">
                            </div>
                            @error('precio_venta')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500" id="margen-info"></p>
                        </div>
                    </div>
                </div>

                <!-- Información Adicional -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">
                        Información Adicional
                    </h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Ubicación -->
                        <div>
                            <label for="ubicacion" class="block text-sm font-medium text-gray-700 mb-1">
                                Ubicación en Almacén
                            </label>
                            <input type="text" 
                                   name="ubicacion" 
                                   id="ubicacion" 
                                   value="{{ old('ubicacion') }}"
                                   maxlength="100"
                                   placeholder="Ej: Almacén A - Estante 1"
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('ubicacion') border-red-300 @enderror">
                            @error('ubicacion')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha de Vencimiento -->
                        <div>
                            <label for="fecha_vencimiento" class="block text-sm font-medium text-gray-700 mb-1">
                                Fecha de Vencimiento
                            </label>
                            <input type="date" 
                                   name="fecha_vencimiento" 
                                   id="fecha_vencimiento" 
                                   value="{{ old('fecha_vencimiento') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm @error('fecha_vencimiento') border-red-300 @enderror">
                            @error('fecha_vencimiento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="sm:col-span-2">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="activo" 
                                       id="activo" 
                                       value="1"
                                       {{ old('activo', true) ? 'checked' : '' }}
                                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="activo" class="ml-2 block text-sm text-gray-900">
                                    Producto activo
                                </label>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Los productos inactivos no aparecerán en ventas ni reportes.</p>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('inventarios.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-150">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-150">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Producto
                    </button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
<script>
/**
 * Cálculo automático del margen de ganancia
 */
document.addEventListener('DOMContentLoaded', function() {
    const precioCompra = document.getElementById('precio_compra');
    const precioVenta = document.getElementById('precio_venta');
    const margenInfo = document.getElementById('margen-info');

    function calcularMargen() {
        const compra = parseFloat(precioCompra.value) || 0;
        const venta = parseFloat(precioVenta.value) || 0;

        if (compra > 0) {
            const margen = ((venta - compra) / compra * 100).toFixed(2);
            const ganancia = (venta - compra).toFixed(2);
            
            if (margen >= 0) {
                margenInfo.textContent = `Margen: ${margen}% (Ganancia: $${ganancia})`;
                margenInfo.className = 'mt-1 text-xs text-green-600';
            } else {
                margenInfo.textContent = `Margen: ${margen}% (Pérdida: $${Math.abs(ganancia)})`;
                margenInfo.className = 'mt-1 text-xs text-red-600';
            }
        } else {
            margenInfo.textContent = '';
        }
    }

    precioCompra.addEventListener('input', calcularMargen);
    precioVenta.addEventListener('input', calcularMargen);
    calcularMargen();
});
</script>
@endpush