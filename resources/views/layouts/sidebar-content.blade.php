<?php
/**
 * Contenido del Sidebar - Menú de navegación principal
 * 
 * Este componente contiene la estructura del menú lateral del ERP
 * con navegación dinámica basada en permisos de usuario.
 * 
 * @var \App\Models\User $user - Usuario autenticado
 */
?>

<!-- Logo -->
<div class="flex h-16 shrink-0 items-center border-b border-white/10">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-lg flex items-center justify-center shadow-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </div>
        <div>
            <h1 class="text-lg font-bold text-white">ERP System</h1>
            <p class="text-xs text-gray-400">Gestión Empresarial</p>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="flex flex-1 flex-col mt-6">
    <ul role="list" class="flex flex-1 flex-col gap-y-7">
        <!-- Sección Principal -->
        <li>
            <ul role="list" class="-mx-2 space-y-1">
                <!-- Dashboard -->
                <li>
                    <a href="{{ route('dashboard') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                              {{ request()->routeIs('dashboard') 
                                  ? 'bg-sidebar-active text-white shadow-lg' 
                                  : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Dashboard
                    </a>
                </li>

                <!-- Inventarios -->
                @can('inventarios.view')
                <li x-data="{ open: {{ request()->routeIs('inventarios.*') || request()->routeIs('categorias.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="group flex w-full items-center gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                                   {{ request()->routeIs('inventarios.*') || request()->routeIs('categorias.*')
                                       ? 'bg-sidebar-active text-white' 
                                       : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        Inventarios
                        <svg :class="open ? 'rotate-90' : ''" class="ml-auto h-5 w-5 shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                        <li>
                            <a href="{{ route('inventarios.index') }}" 
                               class="block rounded-md py-2 pl-9 pr-2 text-sm leading-6 transition-all duration-200
                                      {{ request()->routeIs('inventarios.*') ? 'text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-sidebar-hover' }}">
                                Productos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categorias.index') }}" 
                               class="block rounded-md py-2 pl-9 pr-2 text-sm leading-6 transition-all duration-200
                                      {{ request()->routeIs('categorias.*') ? 'text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-sidebar-hover' }}">
                                Categorías
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                <!-- RRHH -->
                @can('rrhh.view')
                <li x-data="{ open: {{ request()->routeIs('empleados.*') || request()->routeIs('departamentos.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="group flex w-full items-center gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                                   {{ request()->routeIs('empleados.*') || request()->routeIs('departamentos.*')
                                       ? 'bg-sidebar-active text-white' 
                                       : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        Recursos Humanos
                        <svg :class="open ? 'rotate-90' : ''" class="ml-auto h-5 w-5 shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                        <li>
                            <a href="{{ route('empleados.index') }}" 
                               class="block rounded-md py-2 pl-9 pr-2 text-sm leading-6 transition-all duration-200
                                      {{ request()->routeIs('empleados.*') ? 'text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-sidebar-hover' }}">
                                Empleados
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('departamentos.index') }}" 
                               class="block rounded-md py-2 pl-9 pr-2 text-sm leading-6 transition-all duration-200
                                      {{ request()->routeIs('departamentos.*') ? 'text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-sidebar-hover' }}">
                                Departamentos
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                <!-- Ventas -->
                @can('ventas.view')
                <li>
                    <a href="{{ route('ventas.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                              {{ request()->routeIs('ventas.*') 
                                  ? 'bg-sidebar-active text-white' 
                                  : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                        Ventas
                    </a>
                </li>
                @endcan

                <!-- Compras -->
                @can('compras.view')
                <li>
                    <a href="{{ route('compras.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                              {{ request()->routeIs('compras.*') 
                                  ? 'bg-sidebar-active text-white' 
                                  : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        Compras
                    </a>
                </li>
                @endcan

                <!-- Reportes -->
                @can('reportes.view')
                <li>
                    <a href="{{ route('reportes.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                              {{ request()->routeIs('reportes.*') 
                                  ? 'bg-sidebar-active text-white' 
                                  : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        Reportes
                    </a>
                </li>
                @endcan
            </ul>
        </li>

        <!-- Sección de Configuración -->
        <li class="mt-auto">
            <div class="text-xs font-semibold leading-6 text-gray-400 uppercase tracking-wider mb-2">
                Configuración
            </div>
            <ul role="list" class="-mx-2 space-y-1">
                @can('usuarios.view')
                <li>
                    <a href="{{ route('users.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-all duration-200
                              {{ request()->routeIs('users.*') 
                                  ? 'bg-sidebar-active text-white' 
                                  : 'text-gray-300 hover:text-white hover:bg-sidebar-hover' }}">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        Usuarios
                    </a>
                </li>
                @endcan
            </ul>
        </li>
    </ul>
</nav>