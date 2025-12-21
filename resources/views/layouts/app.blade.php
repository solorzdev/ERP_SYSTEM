<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ERP System') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        <!-- Sidebar para desktop -->
        @include('layouts.sidebar')

        <!-- Área principal -->
        <div class="lg:pl-64 flex flex-col min-h-screen">
            
            <!-- Top Navigation -->
            @include('layouts.topbar')

            <!-- Page Content -->
            <main class="flex-1">
                <div class="py-6">
                    <!-- Page Header -->
                    @if(View::hasSection('header') || View::hasSection('breadcrumbs') || View::hasSection('header-actions'))
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                            <!-- Breadcrumbs -->
                            @hasSection('breadcrumbs')
                                <nav class="flex mb-4" aria-label="Breadcrumb">
                                    <ol class="flex items-center space-x-2">
                                        @yield('breadcrumbs')
                                    </ol>
                                </nav>
                            @endif

                            <!-- Header con acciones -->
                            <div class="md:flex md:items-center md:justify-between">
                                <div class="flex-1 min-w-0">
                                    @hasSection('header')
                                        @yield('header')
                                    @else
                                        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                                            @yield('page-title', 'Dashboard')
                                        </h2>
                                    @endif
                                </div>
                                @hasSection('header-actions')
                                    <div class="mt-4 flex md:mt-0 md:ml-4">
                                        @yield('header-actions')
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Flash Messages -->
                    @if (session('success') || session('error') || session('warning') || session('info'))
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                            @include('components.alerts')
                        </div>
                    @endif

                    <!-- Main Content -->
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        @yield('content')
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <p class="text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
                    </p>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>