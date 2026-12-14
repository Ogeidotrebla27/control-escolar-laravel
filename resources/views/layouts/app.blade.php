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

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            <!-- NAVEGACIÓN SUPERIOR -->
            @include('layouts.navigation')

            <!-- HEADER (para los títulos de página y breadcrumbs) -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- CUERPO PRINCIPAL -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="bg-gray-800 text-gray-400 text-center py-4 mt-auto">
                <p class="text-sm">© {{ date('Y') }} {{ config('app.name', 'Control Escolar') }} - Sistema de Control Escolar</p>
            </footer>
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
