<!-- MENÚ LATERAL (sidebar colapsable en desktop / cajón en móvil) -->
<div id="sidebar" class="sidebar flex flex-col h-full transition-all duration-300 ease-in-out">
    <!-- Logo / marca -->
    <div class="flex items-center gap-3 px-4 py-4 border-b border-gray-100">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <x-application-logo class="block h-8 w-auto fill-current text-gray-800" />
            <span id="sidebar-brand" class="font-bold text-gray-800 text-sm sm:text-base sidebar-text">Control Escolar</span>
        </a>
    </div>

    <!-- Enlaces del menú -->
    <nav class="flex-1 space-y-1 px-2 py-2 overflow-y-auto">
        <a href="{{ route('dashboard') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('dashboard') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="sidebar-text">{{ __('Dashboard') }}</span>
        </a>

        @if(auth()->user()->can('ver alumnos') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <a href="{{ route('alumnos.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('alumnos.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 008 0z" />
            </svg>
            <span class="sidebar-text">{{ __('Alumnos') }}</span>
        </a>
        @endif

        @if(auth()->user()->can('ver tutores') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <a href="{{ route('tutores.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('tutores.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.127-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.127-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 006 0zm6 3a2 2 0 11-4 0 2 2 0 004 0zM7 10a2 2 0 11-4 0 2 2 0 004 0z" />
            </svg>
            <span class="sidebar-text">{{ __('Tutores') }}</span>
        </a>
        @endif

        @if(auth()->user()->can('ver personal') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <a href="{{ route('personal.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('personal.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 008 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="sidebar-text">{{ __('Personal') }}</span>
        </a>
        @endif

        @if(auth()->user()->can('ver bitacora') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']))
        <a href="{{ route('bitacoras.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('bitacoras.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="sidebar-text">{{ __('Bitácora') }}</span>
        </a>
        @endif

        @if(auth()->user()->can('ver calificaciones'))
        <a href="{{ route('evaluaciones.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('evaluaciones.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="sidebar-text">{{ __('Evaluaciones') }}</span>
        </a>
        @endif

        @if(auth()->user()->can('ver reportes') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo']))
        <a href="{{ route('listados.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('listados.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="sidebar-text">{{ __('Listados') }}</span>
        </a>
        @endif

        @role('Administrador')
        <a href="{{ route('configuracion.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('configuracion.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="sidebar-text">{{ __('Configuración') }}</span>
        </a>
        @endrole

        @role('Administrador')
        <a href="{{ route('ciclos-escolares.index') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out {{ request()->routeIs('ciclos-escolares.*') ? 'border-l-4 border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-600' }}">
            <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z" />
            </svg>
            <span class="sidebar-text">{{ __('Ciclos Escolares') }}</span>
        </a>
        @endrole
    </nav>

    <!-- Perfil y acciones de usuario (parte inferior del sidebar) -->
    <div class="border-t border-gray-100 px-4 py-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-semibold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-sm font-medium text-gray-800 sidebar-text">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-500 sidebar-text">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <div class="space-y-1">
            <a href="{{ route('profile.edit') }}" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 008 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="sidebar-text">{{ __('Profile') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 pt-3">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="nav-link block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                    <svg class="h-5 w-5 flex-shrink-0 fill-none view-box-0-0-24-24 stroke-currentColor" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="sidebar-text">{{ __('Log Out') }}</span>
                </a>
            </form>
        </div>
    </div>
</div>

<!-- BOTÓN HAMBURGUESA MÓVIL (solo visible en móvil) -->
<div id="mobile-menu-button" class="fixed inset-y-0 left-0 z-50 sm:hidden flex items-center px-3">
    <button id="toggleSidebar" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
        <span class="sr-only">Abrir menú</span>
        <svg id="menuIconOpen" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="menuIconClose" class="h-6 w-6 hidden" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
            <path d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

<!-- OVERLAY MÓVIL -->
<div id="mobileOverlay" class="fixed inset-0 z-40 bg-black opacity-50 hidden sm:hidden"></div>
