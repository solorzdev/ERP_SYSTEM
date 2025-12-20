<?php
/**
 * Componente Stat Card - Widget de estadística para dashboard
 * 
 * @param string $title - Título de la estadística
 * @param string $value - Valor principal a mostrar
 * @param string $icon - Nombre del icono (heroicon)
 * @param string $color - Color del tema (primary, green, red, yellow, blue)
 * @param string $trend - Tendencia opcional (increase, decrease)
 * @param string $trendValue - Valor de la tendencia
 */
?>

@props([
    'title',
    'value',
    'icon' => 'chart-bar',
    'color' => 'primary',
    'trend' => null,
    'trendValue' => null
])

@php
$colorClasses = [
    'primary' => 'bg-primary-500 text-white',
    'green' => 'bg-green-500 text-white',
    'red' => 'bg-red-500 text-white',
    'yellow' => 'bg-yellow-500 text-white',
    'blue' => 'bg-blue-500 text-white',
];

$iconClass = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-gray-600 uppercase tracking-wider">{{ $title }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $value }}</p>
            
            @if($trend && $trendValue)
            <div class="mt-2 flex items-center text-sm">
                @if($trend === 'increase')
                <svg class="w-4 h-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                </svg>
                <span class="text-green-600 font-medium">{{ $trendValue }}</span>
                @else
                <svg class="w-4 h-4 text-red-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1V9a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586 3.707 5.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 9.414 14.586 13H12z" clip-rule="evenodd"/>
                </svg>
                <span class="text-red-600 font-medium">{{ $trendValue }}</span>
                @endif
                <span class="text-gray-500 ml-1">vs mes anterior</span>
            </div>
            @endif
        </div>
        
        <div class="ml-4">
            <div class="inline-flex items-center justify-center p-3 rounded-lg {{ $iconClass }} shadow-lg">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>