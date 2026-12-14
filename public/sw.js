/**
 * Service Worker - Sistema de Control Escolar Cuauhtémoc
 * Estrategia: Cache First para assets estáticos, Network Only para rutas dinámicas
 */

const CACHE_NAME = 'control-escolar-v1';
const STATIC_ASSETS = [
    '/',
    '/login',
    '/dashboard',
    '/icon-192x192.png',
    '/icon-512x512.png',
    '/manifest.json',
    '/favicon.ico',
];

// Assets estáticos que se cachean en la instalación (CSS, JS, fuentes, logos)
const CACHEABLE_EXTENSIONS = ['.css', '.js', '.png', '.jpg', '.jpeg', '.svg', '.woff', '.woff2', '.ttf', '.otf', '.ico'];

// Rutas dinámicas de Laravel que NO se cachean (Network Only)
const DYNAMIC_ROUTES = [
    '/alumnos',
    '/tutores',
    '/personal',
    '/bitacoras',
    '/evaluaciones',
    '/listados',
    '/configuracion',
    '/ciclos-escolares',
    '/profile',
];

// ==========================================
// INSTALACIÓN: cachear assets estáticos
// ==========================================
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(STATIC_ASSETS);
            })
            .catch((err) => {
                console.warn('[SW] Falló precacheo de assets estáticos:', err);
            })
    );
    self.skipWaiting();
});

// ==========================================
// ACTIVACIÓN: limpiar caches antiguos
// ==========================================
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

// ==========================================
// INTERCEPTOR: estrategia de caché
// ==========================================
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Solo manejar peticiones del mismo origen
    if (url.origin !== self.location.origin) {
        return;
    }

    // 1. Rutas dinámicas de Laravel: Network Only (no cachear formularios ni datos)
    if (isDynamicRoute(url.pathname)) {
        event.respondWith(
            fetch(request)
                .catch(() => {
                    // Si falla la red en una ruta dinámica, mostrar offline
                    return caches.match('/offline');
                })
        );
        return;
    }

    // 2. Assets estáticos: Cache First
    if (isStaticAsset(url.pathname)) {
        event.respondWith(
            caches.match(request)
                .then((cached) => {
                    if (cached) {
                        return cached;
                    }
                    return fetch(request)
                        .then((response) => {
                            // Solo cachear respuestas válidas
                            if (response.status === 200 && response.type === 'basic') {
                                const responseClone = response.clone();
                                caches.open(CACHE_NAME)
                                    .then((cache) => cache.put(request, responseClone));
                            }
                            return response;
                        })
                        .catch(() => {
                            // Si no hay caché ni red, intentar devolver un placeholder
                            return new Response('', { status: 200, statusText: 'empty' });
                        });
                })
        );
        return;
    }

    // 3. Demás peticiones (HTML, etc.): Network First con fallback a caché
    event.respondWith(
        fetch(request)
            .then((response) => {
                return response;
            })
            .catch(() => {
                return caches.match(request)
                    .then((cached) => {
                        if (cached) {
                            return cached;
                        }
                        return caches.match('/offline');
                    });
            })
    );
});

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================
function isStaticAsset(pathname) {
    const ext = pathname.substring(pathname.lastIndexOf('.')).toLowerCase();
    return CACHEABLE_EXTENSIONS.includes(ext);
}

function isDynamicRoute(pathname) {
    // Rutas de API, formularios POST, y rutas dinámicas de Laravel
    if (pathname.startsWith('/api/')) {
        return true;
    }
    return DYNAMIC_ROUTES.some((route) => pathname.startsWith(route));
}