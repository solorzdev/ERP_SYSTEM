{{-- Contenido del Sidebar - ERP System --}}

<div class="flex h-full flex-col" x-data="{ 
    expandedMenu: localStorage.getItem('expandedMenu') || null,
    toggleMenu(menu) {
        if (this.expandedMenu === menu) {
            this.expandedMenu = null;
            localStorage.removeItem('expandedMenu');
        } else {
            this.expandedMenu = menu;
            localStorage.setItem('expandedMenu', menu);
        }
    }
}">
    
    <!-- Logo y Nombre del Sistema -->
    <div class="flex h-16 shrink-0 items-center border-b border-gray-700/50">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 w-full">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-600 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white">ERP System</h1>
                <p class="text-xs text-gray-400">Gestión Empresarial</p>
            </div>
        </a>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex flex-1 flex-col mt-5">
        <ul role="list" class="flex flex-1 flex-col gap-y-1">
            
            {{-- DASHBOARD --}}
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                          {{ request()->routeIs('dashboard') 
                             ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30' 
                             : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <x-icon name="home" class="h-5 w-5" />
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- INVENTARIOS --}}
            @can('inventarios.view')
            <li x-data="{ open: {{ request()->is('inventarios*') || request()->is('categorias*') || request()->is('movimientos*') ? 'true' : 'false' }} }">
                <button @click="open = !open; toggleMenu('inventarios')" 
                        type="button"
                        class="group flex w-full items-center justify-between gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                               {{ request()->is('inventarios*') || request()->is('categorias*') || request()->is('movimientos*')
                                  ? 'bg-gray-700/50 text-white' 
                                  : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <div class="flex items-center gap-x-3">
                        <x-icon name="package" class="h-5 w-5" />
                        <span>Inventarios</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-90': open }" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <ul x-show="open" x-collapse class="mt-1 space-y-1 pl-9">
                    <li>
                        <a href="{{ route('inventarios.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('inventarios.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('inventarios.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Productos
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categorias.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('categorias.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('categorias.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Categorías
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('movimientos.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('movimientos.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('movimientos.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Movimientos
                        </a>
                    </li>
                </ul>
            </li>
            @endcan

            {{-- VENTAS --}}
            @can('ventas.view')
            <li x-data="{ open: {{ request()->is('ventas*') ? 'true' : 'false' }} }">
                <button @click="open = !open; toggleMenu('ventas')" 
                        type="button"
                        class="group flex w-full items-center justify-between gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                               {{ request()->is('ventas*') ? 'bg-gray-700/50 text-white' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <div class="flex items-center gap-x-3">
                        <x-icon name="shopping-cart" class="h-5 w-5" />
                        <span>Ventas</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-90': open }" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <ul x-show="open" x-collapse class="mt-1 space-y-1 pl-9">
                    <li>
                        <a href="{{ route('ventas.ordenes.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('ventas.ordenes.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('ventas.ordenes.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Órdenes de Venta
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ventas.cotizaciones.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('ventas.cotizaciones.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('ventas.cotizaciones.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Cotizaciones
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ventas.clientes.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('ventas.clientes.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('ventas.clientes.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Clientes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ventas.facturas.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150 text-gray-400 hover:text-white hover:bg-gray-700/30">
                            <span class="h-1.5 w-1.5 rounded-full bg-gray-600 group-hover:bg-white"></span>
                            Facturas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ventas.equipos.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150 text-gray-400 hover:text-white hover:bg-gray-700/30">
                            <span class="h-1.5 w-1.5 rounded-full bg-gray-600 group-hover:bg-white"></span>
                            Equipos de Ventas
                        </a>
                    </li>
                </ul>
            </li>
            @endcan

            {{-- COMPRAS --}}
            @can('compras.view')
            <li x-data="{ open: false }">
                <button @click="open = !open" 
                        type="button"
                        class="group flex w-full items-center justify-between gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150 text-gray-300 hover:bg-gray-700/50 hover:text-white">
                    <div class="flex items-center gap-x-3">
                        <x-icon name="shopping-bag" class="h-5 w-5" />
                        <span>Compras</span>
                        <span class="ml-auto inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-800">Próximo</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-90': open }" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </li>
            @endcan

            {{-- RECURSOS HUMANOS --}}
            @can('rrhh.view')
            <li x-data="{ open: {{ request()->is('rrhh*') || request()->is('empleados*') || request()->is('departamentos*') ? 'true' : 'false' }} }">
                <button @click="open = !open; toggleMenu('rrhh')" 
                        type="button"
                        class="group flex w-full items-center justify-between gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                               {{ request()->is('rrhh*') || request()->is('empleados*') || request()->is('departamentos*') ? 'bg-gray-700/50 text-white' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <div class="flex items-center gap-x-3">
                        <x-icon name="user-check" class="h-5 w-5" />
                        <span>Recursos Humanos</span>
                    </div>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-90': open }" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <ul x-show="open" x-collapse class="mt-1 space-y-1 pl-9">
                    <li>
                        <a href="{{ route('empleados.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('empleados.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('empleados.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Empleados
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('departamentos.index') }}" 
                           class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm leading-6 transition-all duration-150
                                  {{ request()->routeIs('departamentos.*') ? 'text-primary-400 font-semibold' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('departamentos.*') ? 'bg-primary-400' : 'bg-gray-600 group-hover:bg-white' }}"></span>
                            Departamentos
                        </a>
                    </li>
                </ul>
            </li>
            @endcan

            {{-- REPORTES --}}
            @can('reportes.view')
            <li>
                <a href="{{ route('reportes.index') }}" 
                   class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                          {{ request()->routeIs('reportes.*') 
                             ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30' 
                             : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <x-icon name="bar-chart-2" class="h-5 w-5" />
                    <span>Reportes</span>
                </a>
            </li>
            @endcan

            {{-- DIVISOR --}}
            <li class="border-t border-gray-700/50 my-2"></li>

            {{-- CONFIGURACIÓN --}}
            @can('usuarios.view')
            <li>
                <a href="{{ route('users.index') }}" 
                   class="group flex items-center gap-x-3 rounded-md px-3 py-2 text-sm font-semibold leading-6 transition-all duration-150
                          {{ request()->routeIs('users.*') 
                             ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30' 
                             : 'text-gray-300 hover:bg-gray-700/50 hover:text-white' }}">
                    <x-icon name="settings" class="h-5 w-5" />
                    <span>Configuración</span>
                </a>
            </li>
            @endcan
        </ul>
    </nav>

    <!-- User Profile en el Footer del Sidebar -->
    <div class="mt-auto border-t border-gray-700/50 pt-4">
        <div class="flex items-center gap-x-3 px-3 py-2">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-700 text-white font-semibold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-white transition-colors" title="Cerrar Sesión">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>