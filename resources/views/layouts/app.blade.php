<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- PWA: Manifest -->
        <link rel="manifest" href="/manifest.json">

        <!-- PWA: Meta etiquetas Apple iOS -->
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Escolar">
        <link rel="apple-touch-icon" href="/icon-192x192.png">

        <!-- PWA: Meta etiquetas Android Chrome -->
        <meta name="theme-color" content="#4f46e5">
        <link rel="icon" type="image/png" sizes="192x192" href="/icon-192x192.png">
        <link rel="icon" type="image/png" sizes="512x512" href="/icon-512x512.png">

        <title>{{ config('app.name', 'Control Escolar') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 min-h-screen">
        <div class="min-h-screen bg-transparent flex flex-col">
            <!-- HEADER SUPERIOR (ancho completo) -->
            <header class="bg-white/85 backdrop-blur-md border-b border-white/50 shadow-sm z-20">
                <div class="px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" onclick="toggleSidebar()">
                            <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <x-application-logo class="w-8 h-8 fill-current text-blue-900 hidden lg:block" />
                        <span class="hidden lg:block font-bold text-slate-900 text-sm uppercase tracking-wider">Control Escolar</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="hidden lg:flex items-center gap-2 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 transition">
                            <span class="text-sm font-medium text-slate-900">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                            </svg>
                        </button>
                    </div>
                </header>

            <!-- CONTENIDO PRINCIPAL CON SIDEBAR -->
            <div class="flex-1 flex min-w-0">
                <!-- SIDEBAR IZQUIERDO (desktop) -->
                <aside class="-translate-x-full w-64 bg-white/85 backdrop-blur-md border-r border-white/50 shadow-sm flex-shrink-0 z-20 lg:flex lg:-translate-x-0 fixed inset-y-0 left-0 h-full" id="sidebar">
                    @include('layouts.navigation')
                </aside>

                <!-- CUERPO PRINCIPAL -->
                <main class="flex-1 flex flex-col min-w-0">

                <!-- HEADER DE PÁGINA (títulos y breadcrumbs) -->
                @if (isset($header))
                    <header class="bg-white/60 backdrop-blur-sm border-b border-white/40 px-6 py-4">
                        <div class="max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- CUERPO PRINCIPAL -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                    {{ $slot }}
                </main>

                <footer class="bg-white/60 backdrop-blur-sm border-t border-white/40 text-center py-4 mt-auto text-xs text-slate-500">
                    <p>© {{ date('Y') }} {{ config('app.name', 'Control Escolar') }} - Sistema de Control Escolar</p>
                </footer>
            </div>

            <!-- OVERLAY PARA SIDEBAR MÓVIL -->
            <div class="fixed inset-0 z-10 bg-black/50 hidden" id="sidebarOverlay" onclick="closeSidebar()"></div>
        </div>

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

        <script>
            function toggleSidebar() {
                var sidebar = document.getElementById('sidebar');
                var overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }

            function closeSidebar() {
                var sidebar = document.getElementById('sidebar');
                var overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        </script>

        <!-- SCRIPT: Registro del Service Worker (PWA) -->
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/sw.js')
                        .then(function (registration) {
                            console.log('[SW] Service Worker registrado con scope:', registration.scope);
                        })
                        .catch(function (error) {
                            console.log('[SW] Falló el registro del Service Worker:', error);
                        });
                });
            }
        </script>
    </body>
</html>
