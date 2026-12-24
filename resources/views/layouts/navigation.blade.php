<!-- SIDEBAR VERTICAL -->
<nav class="flex flex-col h-full py-4 px-3 space-y-1">
    <!-- Logo -->
    <div class="flex items-center gap-2 px-3 py-4 mb-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-xl p-2 text-xl font-bold transition hover:bg-white/20 active:bg-white/30">
            <x-application-logo class="w-6 h-6 fill-current text-blue-900" />
            <span class="hidden sm:inline">Control Escolar</span>
        </a>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex flex-col gap-1 px-2">
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-nav-link>

        @if(auth()->user()->can('ver alumnos') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <x-nav-link :href="route('alumnos.index')" :active="request()->routeIs('alumnos.*')">
            {{ __('Alumnos') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver tutores') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <x-nav-link :href="route('tutores.index')" :active="request()->routeIs('tutores.*')">
            {{ __('Tutores') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver personal') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <x-nav-link :href="route('personal.index')" :active="request()->routeIs('personal.*')">
            {{ __('Personal') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver bitacora') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']))
        <x-nav-link :href="route('bitacoras.index')" :active="request()->routeIs('bitacoras.*')">
            {{ __('Bitácora') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver escaneo') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']))
        <x-nav-link :href="route('escaner')" :active="request()->routeIs('escaner.*')">
            📷 {{ __('Escáner QR') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver calificaciones'))
        <x-nav-link :href="route('evaluaciones.index')" :active="request()->routeIs('evaluaciones.*')">
            {{ __('Evaluaciones') }}
        </x-nav-link>
        @endif

        @if(auth()->user()->can('ver reportes') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <x-nav-link :href="route('listados.index')" :active="request()->routeIs('listados.*')">
            {{ __('Listados') }}
        </x-nav-link>
        @endif

        @role('Administrador')
        <x-nav-link :href="route('configuracion.index')" :active="request()->routeIs('configuracion.*')">
            {{ __('Configuración') }}
        </x-nav-link>
        @endrole

        @role('Administrador')
        <x-nav-link :href="route('ciclos-escolares.index')" :active="request()->routeIs('ciclos-escolares.*')">
            {{ __('Ciclos Escolares') }}
        </x-nav-link>
        @endrole
    </nav>

    <!-- Separador -->
    <div class="my-3 px-3 border-t border-white/40"></div>

    <!-- Área de Usuario -->
    <div class="px-3 py-4">
        <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 mb-3">
            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center text-white text-xs font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-slate-900 truncate">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="w-full flex items-center justify-center px-3 py-2 rounded-lg transition hover:bg-slate-100 active:bg-slate-200 text-slate-600 font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <x-dropdown-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-dropdown-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>

        <!-- Enlaces en desarrollo -->
        <div class="px-3 py-2">
            <x-nav-link href="#" class="text-gray-400 hover:text-gray-600" style="cursor: not-allowed;" title="En desarrollo">
                {{ __('Permisos de Alumnos') }}
            </x-nav-link>
            <x-nav-link href="#" class="text-gray-400 hover:text-gray-600" style="cursor: not-allowed;" title="En desarrollo">
                {{ __('Permisos de Personal') }}
            </x-nav-link>
            <x-nav-link href="#" class="text-gray-400 hover:text-gray-600" style="cursor: not-allowed;" title="En desarrollo">
                {{ __('Oficios de Comisión') }}
            </x-nav-link>
        </div>
    </div>
</nav>
