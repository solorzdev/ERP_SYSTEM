<?php
/**
 * Componente Card - Tarjeta de contenido
 * 
 * @param string $title - Título opcional de la tarjeta
 * @param string $padding - Padding personalizado (default: 'p-6')
 * @param bool $noPadding - Remover padding completamente
 */
?>

@props([
    'title' => null,
    'padding' => 'p-6',
    'noPadding' => false
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-sm border border-gray-200']) }}>
    @if($title)
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
    </div>
    @endif
    
    <div class="{{ $noPadding ? '' : $padding }}">
        {{ $slot }}
    </div>
</div>