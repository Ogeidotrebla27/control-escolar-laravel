<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📄 Solicitud de Baja: {{ $solicitud->folio }}
            </h2>
            <div class="flex gap-2">
                @can('imprimir', $solicitud)
                    @if(in_array($solicitud->estado, ['aprobada', 'ejecutada']))
                        <a href="{{ route('baja-solicitudes.comprobante', $solicitud->id) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">📄 Comprobante</a>
                        <a href="{{ route('baja-solicitudes.print', $solicitud->id) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">🖨️ Imprimir</a>
                    @endif
                @endcan
                <a href="{{ route('baja-solicitudes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">← Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- HEADER CON ESTADO -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 border-b">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $solicitud->alumno->nombre }} {{ $solicitud->alumno->apellidos }}</h3>
                            <p class="text-gray-600">{{ $solicitud->alumno->grado }}° "{{ $solicitud->alumno->grupo }}" - {{ $solicitud->alumno->matricula }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-4 py-2 text-sm font-semibold rounded-full {{ $solicitud->estado_badge_class }}">{{ $solicitud->estado_label }}</span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">{{ $solicitud->tipo_baja_label }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div><p class="text-gray-500">Folio</p><p class="font-mono font-semibold text-blue-900">{{ $solicitud->folio }}</p></div>
                    <div><p class="text-gray-500">Fecha Solicitada</p><p>{{ $solicitud->fecha_solicitada->format('d/m/Y') }}</p></div>
                    <div><p class="text-gray-500">Fecha Efectiva</p><p>{{ $solicitud->fecha_efectiva->format('d/m/Y') }}</p></div>
                    <div><p class="text-gray-500">Solicitante</p><p>{{ $solicitud->solicitante_nombre }}</p></div>
                </div>
            </div>

            <!-- MOTIVO -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b"><h4 class="text-lg font-bold text-gray-800">Motivo de la Baja</h4></div>
                <div class="p-6 text-gray-700 whitespace-pre-wrap">{{ $solicitud->motivo }}</div>
            </div>

            <!-- OBSERVACIONES AUTORIZADOR -->
            @if($solicitud->observaciones_autorizador)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b"><h4 class="text-lg font-bold text-gray-800">Observaciones del Autorizador</h4></div>
                <div class="p-6 text-gray-700 bg-yellow-50 whitespace-pre-wrap">{{ $solicitud->observaciones_autorizador }}</div>
            </div>
            @endif

            <!-- ARCHIVO ADJUNTO -->
            @if($solicitud->archivo_adjunto)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b"><h4 class="text-lg font-bold text-gray-800">Archivo Adjunto</h4></div>
                <div class="p-6"><a href="{{ asset($solicitud->archivo_adjunto) }}" target="_blank" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">📎 Ver/Descargar Archivo</a></div>
            </div>
            @endif

            <!-- TIMELINE -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b"><h4 class="text-lg font-bold text-gray-800">📋 Historial de Estados</h4></div>
                <div class="p-6">
                    <div class="relative pl-4 border-l-2 border-gray-200">
                        <div class="mb-6 relative">
                            <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-blue-600 border-2 border-white -ml-1.5"></div>
                            <p class="text-sm text-gray-500">{{ $solicitud->created_at->format('d/m/Y H:i') }}</p>
                            <p class="font-medium text-gray-900">Solicitud Creada</p>
                            <p class="text-sm text-gray-600">Por: {{ $solicitud->solicitante_nombre }} ({{ $solicitud->estado === 'pendiente' ? 'Pendiente' : 'Procesada' }})</p>
                        </div>
                        @if($solicitud->fecha_autorizacion)
                        <div class="mb-6 relative">
                            <div class="absolute left-0 top-1 w-3 h-3 rounded-full {{ $solicitud->estado === 'rechazada' ? 'bg-red-600' : 'bg-green-600' }} border-2 border-white -ml-1.5"></div>
                            <p class="text-sm text-gray-500">{{ $solicitud->fecha_autorizacion->format('d/m/Y H:i') }}</p>
                            <p class="font-medium text-gray-900">{{ $solicitud->estado === 'rechazada' ? 'Solicitud Rechazada' : 'Solicitud Aprobada' }}</p>
                            <p class="text-sm text-gray-600">Por: {{ $solicitud->autorizador->name ?? 'Sistema' }}</p>
                        </div>
                        @endif
                        @if($solicitud->estado === 'ejecutada')
                        <div class="mb-6 relative">
                            <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-purple-600 border-2 border-white -ml-1.5"></div>
                            <p class="text-sm text-gray-500">{{ $solicitud->updated_at->format('d/m/Y H:i') }}</p>
                            <p class="font-medium text-gray-900">Baja Ejecutada</p>
                            <p class="text-sm text-gray-600">Alumno cambiado a estatus "Baja"</p>
                        </div>
                        @endif
                        @if($solicitud->estado === 'cancelada')
                        <div class="mb-6 relative">
                            <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-gray-600 border-2 border-white -ml-1.5"></div>
                            <p class="text-sm text-gray-500">{{ $solicitud->updated_at->format('d/m/Y H:i') }}</p>
                            <p class="font-medium text-gray-900">Solicitud Cancelada</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ACCIONES SEGÚN ESTADO -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b"><h4 class="text-lg font-bold text-gray-800">Acciones Disponibles</h4></div>
                <div class="p-6 flex flex-wrap gap-3">
                    @can('aprobar', $solicitud)
                        @if($solicitud->puede_aprobar)
                            <form action="{{ route('baja-solicitudes.aprobar', $solicitud->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold" onclick="return confirm('¿Aprobar esta solicitud de baja?')">✅ Aprobar</button>
                            </form>
                        @endif
                    @endcan

                    @can('rechazar', $solicitud)
                        @if($solicitud->puede_rechazar)
                            <a href="#" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold" onclick="abrirModalRechazar({{ $solicitud->id }})">❌ Rechazar</a>
                        @endif
                    @endcan

                    @can('ejecutar', $solicitud)
                        @if($solicitud->puede_ejecutar)
                            <form action="{{ route('baja-solicitudes.ejecutar', $solicitud->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-semibold" onclick="return confirm('⚠️ ¿Ejecutar baja? El alumno pasará a estatus "Baja".')">⚡ Ejecutar Baja</button>
                            </form>
                        @endif
                    @endcan

                    @can('cancelar', $solicitud)
                        @if($solicitud->puede_cancelar)
                            <a href="#" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-semibold" onclick="abrirModalCancelar({{ $solicitud->id }})">🚫 Cancelar</a>
                        @endif
                    @endcan

                    @can('reactivar', $solicitud)
                        @if($solicitud->puede_reactivar)
                            <form action="{{ route('baja-solicitudes.reactivar', $solicitud->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold" onclick="return confirm('¿Reactivar alumno? Cambiará su estatus a "Regular".')">🔄 Reactivar Alumno</button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>

            <!-- MODAL RECHAZAR -->
            <div id="modalRechazar" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Rechazar Solicitud</h3>
                    <form id="formRechazar" method="POST" action="">
                        @csrf
                        <div class="mb-4"><label class="block text-sm font-semibold text-gray-700 mb-2">Observaciones (requerido)</label><textarea name="observaciones_autorizador" rows="3" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea></div>
                        <div class="flex justify-end gap-2"><button type="button" onclick="cerrarModalRechazar()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Cancelar</button><button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Rechazar</button></div>
                    </form>
                </div>
            </div>

            <!-- MODAL CANCELAR -->
            <div id="modalCancelar" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Cancelar Solicitud</h3>
                    <form id="formCancelar" method="POST" action="">
                        @csrf
                        <div class="mb-4"><label class="block text-sm font-semibold text-gray-700 mb-2">Observaciones (opcional)</label><textarea name="observaciones_autorizador" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea></div>
                        <div class="flex justify-end gap-2"><button type="button" onclick="cerrarModalCancelar()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Cancelar</button><button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">Confirmar</button></div>
                    </form>
                </div>
            </div>

            <script>
                function abrirModalRechazar(id) { document.getElementById('formRechazar').action = '{{ route('baja-solicitudes.rechazar', ':id') }}'.replace(':id', id); document.getElementById('modalRechazar').classList.remove('hidden'); document.getElementById('modalRechazar').classList.add('flex'); }
                function cerrarModalRechazar() { document.getElementById('modalRechazar').classList.add('hidden'); document.getElementById('modalRechazar').classList.remove('flex'); }
                function abrirModalCancelar(id) { document.getElementById('formCancelar').action = '{{ route('baja-solicitudes.cancelar', ':id') }}'.replace(':id', id); document.getElementById('modalCancelar').classList.remove('hidden'); document.getElementById('modalCancelar').classList.add('flex'); }
                function cerrarModalCancelar() { document.getElementById('modalCancelar').classList.add('hidden'); document.getElementById('modalCancelar').classList.remove('flex'); }
            </script>
        </div>
    </div>
</x-app-layout>
