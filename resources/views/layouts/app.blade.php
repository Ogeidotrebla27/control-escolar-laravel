<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Control Escolar') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Sidebar colapsable */
            #sidebar {
                width: 256px; /* w-64 */
            }
            #sidebar.collapsed {
                width: 64px; /* w-16 */
            }
            #sidebar.collapsed .sidebar-text {
                display: none;
            }
            #sidebar.collapsed .nav-link {
                justify-content: center;
                padding-left: 0.75rem; /* ps-3 */
                padding-right: 0.75rem; /* pe-3 */
            }
            #sidebar.collapsed .nav-link svg {
                margin: 0 auto;
            }
            #content {
                transition: margin-left 0.3s ease;
            }
            /* Por defecto en desktop el sidebar está expandido */
            @media (min-width: 640px) {
                #content {
                    margin-left: 256px;
                }
                #sidebar.collapsed ~ #content {
                    margin-left: 64px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <!-- SIDEBAR -->
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 bg-white border-r border-gray-200 transform transition-transform duration-300 sm:relative sm:translate-x-0 sm:flex">
                @include('layouts.navigation')
            </aside>

            <!-- OVERLAY MÓVIL (se cierra al hacer clic fuera del cajón) -->
            <div id="mobileOverlay" class="fixed inset-0 z-40 bg-black opacity-50 hidden sm:hidden" onclick="closeSidebar()"></div>

            <!-- BOTÓN HAMBURGUESA MÓVIL -->
            <div id="mobileMenuButton" class="fixed inset-y-0 left-0 z-50 sm:hidden flex items-center px-3">
                <button id="toggleSidebarBtn" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <span class="sr-only">Abrir menú</span>
                    <svg id="menuIconOpen" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="menuIconClose" class="h-6 w-6 hidden" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- CONTENIDO PRINCIPAL -->
            <div id="content" class="flex-1">
                <!-- ENCABEZADO CON DATOS DE LA ESCUELA -->
                <header class="bg-slate-200 text-white shadow-lg">
                    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            @php
                                $config = App\Models\Configuracion::first();
                                $logoPath = $config->logo ?? 'assets/img/logo.png';
                            @endphp
                            @if(file_exists(public_path($logoPath)))
                                <img src="{{ asset($logoPath) }}" alt="Logo" class="h-20 w-auto">
                            @else
                                <div class="h-16 w-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center text-2xl">🏫</div>
                            @endif
                            <div>
                                <h1 class="text-lg font-bold text-gray-800 uppercase tracking-wide">{{ App\Helpers\ConfiguracionHelper::nombre() }}</h1>
                                <p class="text-xs text-gray-800">
                                    C.C.T.: {{ App\Helpers\ConfiguracionHelper::clave() }} |
                                    Z.E.: {{ App\Helpers\ConfiguracionHelper::zona() }} |
                                    S.E.: {{ App\Helpers\ConfiguracionHelper::sector() }}
                                </p>
                                <p class="text-xs text-gray-500">{{ App\Helpers\ConfiguracionHelper::direccion() }}</p>
                                <p class="text-xs text-gray-500 italic">"{{ App\Helpers\ConfiguracionHelper::lema() }}"</p>
                            </div>
                        </div>
                        <div class="text-right text-sm">
                            @auth
                                <p class="text-gray-500">Bienvenido(a)</p>
                                <p class="font-semibold text-gray-500">{{ Auth::user()->name }}</p>
                            @endauth
                        </div>
                    </div>
                </header>

                <!-- HEADER (para los títulos de página) -->
                @if (isset($header))
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main>
                    {{ $slot }}
                </main>

                <footer class="bg-gray-800 text-gray-400 text-center py-4 mt-auto">
                    <p class="text-sm">© {{ date('Y') }} {{ App\Helpers\ConfiguracionHelper::nombre() }} - Sistema de Control Escolar</p>
                </footer>
            </div>
        </div>

        <!-- SCRIPT: Sidebar colapsable + menú móvil -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var sidebar = document.getElementById('sidebar');
                var toggleBtn = document.getElementById('toggleSidebarBtn');
                var mobileOverlay = document.getElementById('mobileOverlay');
                var mobileMenuButton = document.getElementById('mobileMenuButton');
                var menuIconOpen = document.getElementById('menuIconOpen');
                var menuIconClose = document.getElementById('menuIconClose');
                var isMobile = window.matchMedia('(max-width: 639px)');

                function isCollapsed() {
                    return sidebar.classList.contains('collapsed');
                }

                function toggleSidebar() {
                    if (isMobile.matches) {
                        // Móvil: abrir/cerrar cajón
                        if (sidebar.classList.contains('-translate-x-full')) {
                            openSidebar();
                        } else {
                            closeSidebar();
                        }
                    } else {
                        // Desktop: colapsar/expandir
                        sidebar.classList.toggle('collapsed');
                    }
                }

                function openSidebar() {
                    sidebar.classList.remove('-translate-x-full');
                    mobileOverlay.classList.remove('hidden');
                    if (menuIconOpen) menuIconOpen.classList.add('hidden');
                    if (menuIconClose) menuIconClose.classList.remove('hidden');
                }

                function closeSidebar() {
                    if (isMobile.matches) {
                        sidebar.classList.add('-translate-x-full');
                        mobileOverlay.classList.add('hidden');
                        if (menuIconOpen) menuIconOpen.classList.remove('hidden');
                        if (menuIconClose) menuIconClose.classList.add('hidden');
                    }
                }

                // Inicializar estado del sidebar en desktop
                if (!isMobile.matches) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.remove('collapsed');
                }

                // Event listeners
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', toggleSidebar);
                }
                if (mobileOverlay) {
                    mobileOverlay.addEventListener('click', closeSidebar);
                }

                // Cerrar cajón móvil al cambiar a desktop
                isMobile.addEventListener('change', function (e) {
                    if (!e.matches) {
                        sidebar.classList.remove('-translate-x-full');
                        mobileOverlay.classList.add('hidden');
                        if (menuIconOpen) menuIconOpen.classList.remove('hidden');
                        if (menuIconClose) menuIconClose.classList.add('hidden');
                    }
                });
            });
        </script>

        <!-- SCRIPT GLOBAL: bloqueo de botones al enviar formularios (evita duplicados en Wi-Fi débil) -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('form').forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        var btns = form.querySelectorAll('button[type="submit"]');
                        btns.forEach(function (btn) {
                            btn.disabled = true;
                            var original = btn.innerHTML;
                            btn.dataset.originalHtml = original;
                            btn.innerHTML = '<svg class="animate-spin h-4 w-4 text-white mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Guardando...';
                            btn.classList.add('opacity-75', 'cursor-not-allowed');
                        });
                    });
                });
            });
        </script>
    </body>
</html>
