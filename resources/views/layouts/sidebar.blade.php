<!-- Sidebar móvil con overlay (Alpine.js) -->
<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <!-- Overlay para móvil -->
    <div 
        x-show="sidebarOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/80 lg:hidden z-40"
        @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar móvil -->
    <div 
        x-show="sidebarOpen"
        x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-sidebar-bg lg:hidden"
    >
        @include('layouts.sidebar-content')
    </div>

    <!-- Sidebar desktop -->
    <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-64 lg:flex-col">
        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-sidebar-bg px-6 pb-4">
            @include('layouts.sidebar-content')
        </div>
    </div>

    <!-- Botón para abrir sidebar en móvil (se incluye en topbar) -->
    <button 
        @click="sidebarOpen = true" 
        type="button" 
        class="lg:hidden -m-2.5 p-2.5 text-gray-700"
        id="mobile-menu-button"
    >
        <span class="sr-only">Abrir menú</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>
</div>