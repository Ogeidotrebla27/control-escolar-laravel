<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            📷 Escáner QR
        </h2>
        @if(request()->boolean('kiosco'))
            <a href="{{ route('escaner') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                Salir del modo kiosco
            </a>
        @else
            <a href="{{ route('escaner', ['kiosco' => true]) }}" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                🖥️ Modo Kiosco
            </a>
        @endif
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(request()->boolean('kiosco'))
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-6 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                            🏫 MODO KIOSCO - CONTROL DE ACCESO
                        </h3>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase">
                            Cámara activa
                        </span>
                    </div>
                    <p class="text-slate-600 mb-4">
                        Muestre la credencial frente a la cámara para validar el acceso.
                    </p>
                    <div id="reader" class="w-full max-w-md mx-auto bg-slate-50 rounded-xl border border-slate-200"></div>
                    <div id="result" class="mt-6 hidden">
                        <div id="resultado-box" class="p-6 rounded-xl text-center"></div>
                    </div>
                </div>
            @else
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-6 mb-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">📷 Escáner de Credenciales QR</h3>
                    <p class="text-slate-600 mb-6">
                        Use la cámara de su dispositivo para leer el código QR de una credencial escolar o de trabajador.
                        Al escanear, se mostrará la ficha verificada del alumno o personal.
                    </p>

                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <div class="w-full md:w-1/2">
                            <div id="reader" class="w-full max-w-md mx-auto bg-slate-50 rounded-xl border border-slate-200"></div>
                        </div>
                        <div class="w-full md:w-1/2">
                            <div id="resultado" class="hidden">
                                <div class="bg-green-100 border border-green-200 rounded-xl p-4 mb-4">
                                    <h4 class="text-green-800 font-bold mb-2">✓ Credencial válida</h4>
                                    <p id="resultado-tipo" class="text-sm text-green-700 mb-2"></p>
                                    <p id="resultado-nombre" class="text-lg font-bold text-slate-900 mb-2"></p>
                                    <p id="resultado-detalle" class="text-sm text-slate-600 mb-3"></p>
                                    <button onclick="reiniciarEscaneo()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">Escanear otra</button>
                                </div>
                                <div class="bg-red-100 border border-red-200 rounded-xl p-4 hidden" id="resultado-error">
                                    <h4 class="text-red-800 font-bold mb-2">✗ Credencial inválida</h4>
                                    <p id="resultado-mensaje" class="text-sm text-red-700 mb-3"></p>
                                    <button onclick="reiniciarEscaneo()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">Escanear otra</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h4 class="text-lg font-bold text-slate-900 mb-3">Información</h4>
                    <ul class="list-disc list-inside text-slate-600 space-y-2">
                        <li>El escáner utiliza la cámara trasera por defecto.</li>
                        <li>Si el token no se encuentra, se mostrará un error.</li>
                        <li>Cada escaneo exitoso se registra en la bitácora del sistema.</li>
                        <li>Puede activar el <strong>Modo Kiosco</strong> para uso en pantalla fija (entrada, recepción, biblioteca).</li>
                    </ul>
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script src="/js/html5-qrcode.min.js" type="text/javascript"></script>
    <script>
        let html5QrcodeScanner = null;
        let escaneoActivo = false;
        const kiosco = {{ request()->boolean('kiosco') ? 'true' : 'false' }};

        function iniciarEscaneo() {
            const readerElement = document.getElementById('reader');
            if (!readerElement) return;

            // Verificar que la librería cargó correctamente
            if (typeof Html5QrcodeScanner === 'undefined') {
                console.error('html5-qrcode no cargó correctamente.');
                mostrarResultadoError('La librería del escáner no está disponible. Verifique la conexión al servidor.');
                return;
            }

            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                {
                    fps: 10,
                    qrbox: {width: 250, height: 250},
                    aspectRatio: 1.0
                },
                /* verbose= */ false
            );

            html5QrcodeScanner.render(
                scanSuccess,
                scanFailure
            );
            escaneoActivo = true;
        }

        function scanSuccess(decodedText, decodedResult) {
            if (!escaneoActivo) return;
            escaneoActivo = false;
            html5QrcodeScanner.clear();

            // Extraer el token de la URL del QR
            let token = '';
            try {
                const url = new URL(decodedText, window.location.origin);
                token = url.pathname.replace('/validar/', '');
            } catch (e) {
                // Si no es una URL completa, asumir que es el token directo
                token = decodedText.replace('/validar/', '').replace(/\//g, '');
            }

            registrarEscaneo(token);
        }

        function scanFailure(error) {
            // Silencioso en modo normal, solo se imprime en consola
        }

        async function registrarEscaneo(token) {
            const tipoEvento = 'entrada';
            const dispositivo = navigator.userAgent;

            try {
                const response = await fetch('{{ route('escaner.registrar') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        token: token,
                        tipo_evento: tipoEvento,
                        dispositivo: dispositivo
                    })
                });

                const data = await response.json();

                if (data.success) {
                    mostrarResultadoExito(data);
                    if (kiosco) {
                        setTimeout(() => {
                            reiniciarEscaneo();
                        }, 3000);
                    }
                } else {
                    mostrarResultadoError(data.message || 'Error desconocido');
                    if (kiosco) {
                        setTimeout(() => {
                            reiniciarEscaneo();
                        }, 2000);
                    }
                }
            } catch (error) {
                console.error(error);
                mostrarResultadoError('Error de conexión al registrar el escaneo');
                if (kiosco) {
                    setTimeout(() => {
                        reiniciarEscaneo();
                    }, 2000);
                }
            }
        }

        function mostrarResultadoExito(data) {
            const resultado = document.getElementById('resultado');
            const resultadoBox = document.getElementById('resultado-box');
            const resultadoTipo = document.getElementById('resultado-tipo');
            const resultadoNombre = document.getElementById('resultado-nombre');
            const resultadoDetalle = document.getElementById('resultado-detalle');

            if (kiosco) {
                resultadoBox.className = 'p-6 rounded-lg bg-green-100 border border-green-400 text-green-900 text-center shadow-lg';
                resultadoBox.innerHTML = `
                    <div class="text-4xl mb-2">✓</div>
                    <h3 class="text-xl font-bold mb-2">ACCESO CONCEDIDO</h3>
                    <p class="text-lg font-semibold">${data.entidad.nombre_completo}</p>
                    <p class="text-sm">${data.tipo_evento_label}</p>
                    <p class="text-xs mt-2 opacity-70">${data.fecha}</p>
                `;
                resultadoBox.classList.remove('hidden');
            } else {
                resultado.classList.remove('hidden');
                resultadoTipo.textContent = data.tipo === 'alumno' ? 'ALUMNO' : 'PERSONAL / TRABAJADOR';
                resultadoTipo.className = data.tipo === 'alumno' ? 'text-blue-800 font-bold' : 'text-green-800 font-bold';
                resultadoNombre.textContent = data.entidad.nombre_completo;
                resultadoDetalle.textContent = data.tipo === 'alumno'
                    ? `Matrícula: ${data.entidad.matricula} · Grado/Grupo: ${data.entidad.grado_grupo}`
                    : `CURP: ${data.entidad.curp} · Función: ${data.entidad.funcion}`;
            }
        }

        function mostrarResultadoError(mensaje) {
            if (kiosco) {
                const resultadoBox = document.getElementById('resultado-box');
                resultadoBox.className = 'p-6 rounded-lg bg-red-100 border border-red-400 text-red-900 text-center shadow-lg';
                resultadoBox.innerHTML = `
                    <div class="text-4xl mb-2">✗</div>
                    <h3 class="text-xl font-bold mb-2">ACCESO DENEGADO</h3>
                    <p class="text-lg">${mensaje}</p>
                `;
                resultadoBox.classList.remove('hidden');
            } else {
                const resultadoError = document.getElementById('resultado-error');
                const resultadoMensaje = document.getElementById('resultado-mensaje');
                resultadoMensaje.textContent = mensaje;
                resultadoError.classList.remove('hidden');
            }
        }

        function reiniciarEscaneo() {
            escaneoActivo = true;
            const resultado = document.getElementById('resultado');
            const resultadoError = document.getElementById('resultado-error');
            const resultadoBox = document.getElementById('resultado-box');

            if (resultado) resultado.classList.add('hidden');
            if (resultadoError) resultadoError.classList.add('hidden');
            if (resultadoBox) {
                resultadoBox.classList.add('hidden');
                resultadoBox.innerHTML = '';
            }

            iniciarEscaneo();
        }

        // Iniciar escaneo al cargar
        document.addEventListener('DOMContentLoaded', function() {
            iniciarEscaneo();
        });

        // Detener escaneo al salir de la página
        window.addEventListener('beforeunload', function() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear();
            }
        });
    </script>
    @endpush
</x-app-layout>
