<nav x-data="{ open: false, dropdownOpen: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-full mx-auto px-6 sm:px-10 lg:px-14">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="shrink-0 flex items-center">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                </a>
            </div>

            <!-- ENLACES HEADER (visible en pantallas grandes) -->
            <div class="hidden space-x-8 sm:flex">
                @auth
                    {{-- Mostrar menú según el rol del usuario autenticado --}}
                    @if (auth()->user()->rol == 1)
                        {{-- ROL 1: Usuario --}}
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">INICIO</x-nav-link>
                        <x-nav-link :href="route('datos-generales.create')" :active="request()->routeIs('datos-generales.create')">DATOS GENERALES</x-nav-link>
                        <x-nav-link :href="route('solicitud.create')" :active="request()->routeIs('solicitud.create')">SOLICITUD</x-nav-link>
                        <x-nav-link :href="route('rubros.index')" :active="request()->routeIs('rubros.index')">RUBROS</x-nav-link>
                        <x-nav-link :href="route('otros-rubros.index')" :active="request()->routeIs('otros-rubros.*')">OTROS RUBROS</x-nav-link>
                        <x-nav-link :href="route('documentacion.create')" :active="request()->routeIs('documentacion.create')">DOCUMENTACIÓN</x-nav-link>
                        <x-nav-link :href="route('informe.index')" :active="request()->routeIs('informe.*')">INFORME</x-nav-link>
                    
                    @elseif (auth()->user()->rol == 2)
                        {{-- ROL 2: Coordinador --}}
                        <x-nav-link :href="route('coordinador.dashboard')" :active="request()->routeIs('coordinador.*')">DASHBOARD COORDINADOR</x-nav-link>
                        <x-nav-link :href="route('coordinador.solicitudes.index')" :active="request()->routeIs('coordinador.*')">SOLICITUDES</x-nav-link>

                    @elseif (auth()->user()->rol == 3)
                        {{-- ROL 3: Administrador --}}
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">DASHBOARD ADMIN</x-nav-link>
                        <x-nav-link :href="route('admin.centros.index')" :active="request()->routeIs('admin.centros.*')">CENTROS UNIVERSITARIOS</x-nav-link>
                        <x-nav-link :href="route('admin.programas.index')" :active="request()->routeIs('admin.programas.*')">PROGRAMAS POSGRADO</x-nav-link>
                        <x-nav-link :href="route('admin.usuarios.index')" :active="request()->routeIs('admin.usuarios.*')">USUARIOS</x-nav-link>
                    @endif
                @endauth
            </div>

            <!-- Usuario -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button @click="dropdownOpen = !dropdownOpen"
                            :class="dropdownOpen ? 'bg-blue-100 text-blue-800' : 'text-gray-500'"
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md bg-white hover:text-blue-700 focus:outline-none transition ease-in-out duration-150">
                            
                            <div>
                            @php
                                $datos = Auth::user()->datosGenerales;
                            @endphp

                            @if($datos)
                                {{ $datos->codigo ?? '' }} | {{ $datos->nivel_estudios ?? '' }} {{ Auth::user()->name }}
                            @else
                                {{ Auth::user()->name }}
                            @endif
                            </div>


                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Cerrar sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburguesa (menú móvil) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open"
                    class="inline-flex items-center justify-center p-2 text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MENÚ MÓVIL (pantallas pequeñas) -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if (auth()->user()->rol == 1)
                    {{-- ROL 1: Usuario --}}
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">INICIO</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('datos-generales.create')" :active="request()->routeIs('datos-generales.create')">DATOS GENERALES</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('solicitud.create')" :active="request()->routeIs('solicitud.create')">SOLICITUD</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('rubros.index')" :active="request()->routeIs('rubros.index')">RUBROS</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('otros-rubros.index')" :active="request()->routeIs('otros-rubros.*')">OTROS RUBROS</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('documentacion.create')" :active="request()->routeIs('documentacion.create')">DOCUMENTACIÓN</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('informe.index')" :active="request()->routeIs('informe.*')">INFORME</x-responsive-nav-link>
                @elseif (auth()->user()->rol == 2)
                    {{-- ROL 2: Coordinador --}}
                    <x-responsive-nav-link :href="route('coordinador.dashboard')" :active="request()->routeIs('coordinador.*')">DASHBOARD COORDINADOR</x-responsive-nav-link>
                @elseif (auth()->user()->rol == 3)
                    {{-- ROL 3: Administrador --}}
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">DASHBOARD ADMIN</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.centros.index')" :active="request()->routeIs('admin.centros.*')">CENTROS UNIVERSITARIOS</x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Información del usuario y opciones de sesión -->
        <div class="pt-4 pb-1 border-t border-gray-200 px-4">
            <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
            @if (Auth::user()->datosGenerales?->codigo)
                <div class="text-xs text-gray-400 mt-1">Código: {{ Auth::user()->datosGenerales->codigo }}</div>
            @endif

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Perfil</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Cerrar sesión
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>