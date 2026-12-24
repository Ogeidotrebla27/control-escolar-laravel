<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('alumnos.index'), 'label' => 'Alumnos'],
        ['label' => 'Detalle del Alumno'],
    ]" />
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                👤 Detalle del Alumno
            </h2>
            <div class="flex gap-2">
            <a href="{{ route('alumnos.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Volver al listado">
                ← Volver
            </a>                <a href="{{ route('alumnos.comprobante', $alumno->id) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Comprobante de Inscripción">
                    📄 Comprobante Inscripción
                </a>
                
                @if($alumno->estatus === 'Baja')
                    <a href="{{ route('alumnos.comprobante.baja', $alumno->id) }}" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Comprobante de Baja">
                        📄 Comprobante Baja
                    </a>
                @endif
                
                @if($alumno->estatus !== 'Baja')
                    <button type="button" 
                            onclick="abrirModalBaja({{ $alumno->id }}, '{{ $alumno->nombre }}', '{{ $alumno->apellidos }}')"
                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition"
                            title="Dar de baja al alumno">
                        🚫 Baja
                    </button>
                @else
                    <form action="{{ route('alumnos.reactivar', $alumno->id) }}" method="POST" class="inline"
                          onsubmit="return confirm('¿Reactivar a {{ $alumno->nombre }} {{ $alumno->apellidos }}? Cambiará su estatus a \"Regular\" y se registrará en bitácora.')">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Reactivar alumno (dar de alta)">
                            🔄 Reactivar
                        </button>
                    </form>
                @endif
                
                <a href="{{ route('alumnos.edit', $alumno->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                    ✏️ Editar
                </a>

                @can('ver calificaciones')
                <a href="{{ route('evaluaciones.kardex', $alumno) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                    📊 Ver Kardex
                </a>
                @endcan

                <!-- Credenciales y Constancias -->
                <a href="{{ route('alumnos.credencial.pdf', $alumno->id) }}" target="_blank" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition" title="Descargar Credencial Escolar">
                    🎓 Credencial
                </a>
                <a href="{{ route('alumnos.constancia.pdf', $alumno->id) }}" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition" title="Descargar Constancia de Estudios">
                    📜 Constancia
                </a>

                <a href="{{ route('alumnos.index') }}" class="bg-slate-600 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                    ← Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 text-slate-900">
                    
                    <!-- ENCABEZADO CON FOTO -->
                    <div class="flex flex-col md:flex-row gap-6 border-b pb-6 mb-6">
                        <div class="flex-shrink-0 text-center">
                            @if($alumno->foto_url)
                                <img src="{{ $alumno->foto_url }}" alt="Foto" 
                                     class="w-32 h-40 object-cover border-2 border-blue-900 rounded-lg mx-auto">
                            @else
                                <div class="w-32 h-40 bg-slate-100 border-2 border-blue-900 rounded-lg flex items-center justify-center mx-auto">
                                    <span class="text-gray-400 text-4xl">👤</span>
                                </div>
                            @endif
                            <p class="text-xs text-slate-500 mt-1">Tamaño infantil</p>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-slate-900">{{ $alumno->nombre }} {{ $alumno->apellidos }}</h3>
                            <p class="text-slate-600">{{ $alumno->grado }}° "{{ $alumno->grupo }}" - Turno {{ $alumno->turno }}</p>
                            <div class="flex flex-wrap gap-2 mt-2">
                                @if($alumno->estatus === 'Baja')
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ $alumno->estatus }}
                                    </span>
                                @elseif($alumno->estatus === 'Regular')
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $alumno->estatus }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ $alumno->estatus }}
                                    </span>
                                @endif
                                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $alumno->estatus_documentos == 'Completo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    Docs: {{ $alumno->estatus_documentos }}
                                </span>
                            </div>
                            <div class="mt-4 text-sm text-slate-600">
                                <p><strong>CURP:</strong> {{ $alumno->curp }}</p>
                                <p><strong>Matrícula:</strong> {{ $alumno->matricula ?? '—' }}</p>
                            </div>
                        </div>
                    </div>



                    <!-- INFORMACIÓN DE BAJA (si aplica) -->
                    @if($alumno->estatus === 'Baja')
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <h4 class="text-lg font-bold text-red-800 border-b border-red-200 pb-2 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Información de Baja Escolar
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Tipo de baja:</strong> {{ $alumno->tipo_baja_label }}</p>
                            <p><strong>Fecha efectiva:</strong> {{ $alumno->fecha_baja ? \Carbon\Carbon::parse($alumno->fecha_baja)->format('d/m/Y') : '—' }}</p>
                            <p><strong>Motivo:</strong> {{ $alumno->motivo_baja }}</p>
                            <p><strong>Autorizado por:</strong> {{ $alumno->bajaAutorizador?->name ?? 'SISTEMA' }}</p>
                            <p><strong>Fecha autorización:</strong> {{ $alumno->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- DATOS PERSONALES -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">👤 Datos Personales</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Fecha de Nacimiento:</strong> {{ $alumno->fecha_nacimiento }}</p>
                            <p><strong>Lugar de Nacimiento:</strong> {{ $alumno->lugar_nacimiento ?? '—' }}</p>
                            <p><strong>Sexo:</strong> {{ $alumno->sexo == 'H' ? 'Hombre' : ($alumno->sexo == 'M' ? 'Mujer' : '—') }}</p>
                            <p><strong>Nacionalidad:</strong> {{ $alumno->nacionalidad ?? 'Mexicana' }}</p>
                        </div>
                    </div>

                    <!-- DATOS ESCOLARES -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">📚 Datos Escolares</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Grado:</strong> {{ $alumno->grado }}°</p>
                            <p><strong>Grupo:</strong> {{ $alumno->grupo }}</p>
                            <p><strong>Turno:</strong> {{ $alumno->turno }}</p>
                            <p><strong>Fecha de Inscripción:</strong> {{ $alumno->fecha_inscripcion }}</p>
                            <p><strong>Tipo de Inscripción:</strong> {{ $alumno->tipo_inscripcion }}</p>
                            <p><strong>Estatus:</strong> {{ $alumno->estatus }}</p>
                        </div>
                    </div>

                    <!-- DATOS MÉDICOS -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">🏥 Datos Médicos</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Alergias:</strong> {{ $alumno->alergias ?? 'Ninguna' }}</p>
                            <p><strong>Enfermedades Crónicas:</strong> {{ $alumno->enfermedades_cronicas ?? 'Ninguna' }}</p>
                            <p><strong>Medicamentos:</strong> {{ $alumno->medicamentos ?? 'Ninguno' }}</p>
                            <p><strong>Seguro Médico:</strong> {{ $alumno->seguro_medico ?? '—' }}</p>
                        </div>
                    </div>

                    <!-- CONTACTO DE EMERGENCIA -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">📞 Contacto de Emergencia</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Nombre:</strong> {{ $alumno->contacto_emergencia_nombre ?? '—' }}</p>
                            <p><strong>Teléfono:</strong> {{ $alumno->contacto_emergencia_telefono ?? '—' }}</p>
                        </div>
                    </div>

                    <!-- DOCUMENTOS -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">📄 Documentos</h4>
                        <div class="text-sm">
                            <p><strong>Estatus:</strong> 
                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $alumno->estatus_documentos == 'Completo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $alumno->estatus_documentos }}
                                </span>
                            </p>
                            @if($alumno->pdf_documentos && file_exists(public_path($alumno->pdf_documentos)))
                                <a href="{{ asset($alumno->pdf_documentos) }}" target="_blank" class="inline-block mt-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                    📄 Ver PDF de Documentos
                                </a>
                            @else
                                <p class="text-slate-500 mt-2">No hay documentos subidos</p>
                            @endif
                        </div>
                    </div>

                    <!-- OBSERVACIONES -->
                    @if($alumno->observaciones)
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">📝 Observaciones</h4>
                        <p class="text-sm">{{ $alumno->observaciones }}</p>
                    </div>
                    @endif

                    <!-- HISTORIAL / BITÁCORA -->
                    <div class="mb-6 mt-8 border-t pt-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-bold text-slate-900">📖 Historial y Bitácora</h4>
                            <a href="{{ route('bitacoras.create', ['alumno_id' => $alumno->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                                + Agregar Entrada
                            </a>
                        </div>

                        @if($alumno->bitacoras->count() > 0)
                            <div class="space-y-4">
                                @foreach($alumno->bitacoras()->orderBy('created_at', 'desc')->get() as $bitacora)
                                    <div class="bg-slate-50 border-l-4 rounded-r-lg p-4 shadow-sm
                                        @if($bitacora->categoria == 'conducta') border-red-500 
                                        @elseif($bitacora->categoria == 'felicitacion') border-green-500
                                        @elseif($bitacora->categoria == 'logro') border-yellow-500
                                        @elseif($bitacora->categoria == 'baja_alumno') border-red-500
                                        @elseif($bitacora->categoria == 'alta_alumno') border-green-500
                                        @else border-blue-500 @endif">
                                        
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-1
                                                    @if($bitacora->categoria == 'conducta') bg-red-200 text-red-800
                                                    @elseif($bitacora->categoria == 'felicitacion') bg-green-200 text-green-800
                                                    @elseif($bitacora->categoria == 'logro') bg-yellow-200 text-yellow-800
                                                    @elseif($bitacora->categoria == 'baja_alumno') bg-red-200 text-red-800
                                                    @elseif($bitacora->categoria == 'alta_alumno') bg-green-200 text-green-800
                                                    @else bg-blue-200 text-blue-800 @endif">
                                                    {{ str_replace('_', ' ', $bitacora->categoria) }}
                                                </span>
                                                <p class="text-sm text-slate-700 font-medium">{{ $bitacora->descripcion }}</p>
                                            </div>
                                            <div class="text-right text-xs text-slate-500">
                                                <p>{{ $bitacora->created_at->format('d/m/Y H:i') }}</p>
                                                <p>Por: {{ $bitacora->user->name ?? 'Sistema' }}</p>
                                                @if($bitacora->archivo_evidencia)
                                                    <a href="{{ asset($bitacora->archivo_evidencia) }}" target="_blank" class="text-blue-600 hover:underline">📎 Evidencia</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500 text-sm italic">No hay entradas registradas en la bitácora de este alumno.</p>
                        @endif
                    </div>
                    <!-- TUTORES -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">👨‍👩‍👧 Tutores / Padres de Familia</h4>
                        @if($alumno->tutores->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($alumno->tutores as $tutor)
                                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm">
                                        <p class="font-semibold text-blue-900">{{ $tutor->apellidos }} {{ $tutor->nombre }}</p>
                                        <p class="text-slate-600 mt-1">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs uppercase font-bold">
                                                {{ $tutor->pivot->tipo_relacion }}
                                            </span>
                                            @if($tutor->pivot->es_responsable)
                                                <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded text-xs uppercase font-bold ml-1">
                                                    Responsable
                                                </span>
                                            @endif
                                        </p>
                                        <p class="text-slate-600 mt-1">Tel: {{ $tutor->telefono ?? '—' }}</p>
                                        <p class="text-slate-600">CURP: {{ $tutor->curp }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500 text-sm">No hay tutores registrados</p>
                        @endif
                    </div>

                    <!-- BOTONES IMPRESIÓN Y NAVEGACIÓN -->
                    <div class="flex flex-wrap gap-2 mb-6 no-print">
                        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Imprimir esta página">
                            🖨️ Imprimir
                        </button>
                        <button onclick="window.close(); return false;" class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Cerrar pestaña">
                            ✖️ Cerrar
                        </button>
                        <a href="{{ route('alumnos.index') }}" class="bg-slate-600 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Volver al listado">
                            ← Volver
                        </a>
                        <a href="{{ route('alumnos.print', ['id' => $alumno->id, 'tipo' => 'simple']) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Ficha Simple
                        </a>
                        <a href="{{ route('alumnos.print', ['id' => $alumno->id, 'tipo' => 'completa']) }}" target="_blank" class="bg-blue-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Ficha + Historial
                        </a>
                        <a href="{{ route('alumnos.print', ['id' => $alumno->id, 'tipo' => 'historial']) }}" target="_blank" class="bg-blue-600 hover:bg-yellow-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Solo Historial
                        </a>
                    </div>

                    <!-- PIE -->
                    <div class="border-t pt-4 text-xs text-slate-500 flex justify-between">
                        <span>Registrado: {{ $alumno->created_at }}</span>
                        <span>Última actualización: {{ $alumno->updated_at }}</span>
                    </div>

                    <!-- ACCIONES -->
                    <div class="flex gap-3 mt-6 pt-4 border-t no-print">
                        <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition" onclick="return confirm('¿Eliminar este alumno?')">
                                🗑️ Eliminar
                            </button>
                        </form>
                        <a href="{{ route('alumnos.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                            ← Volver al Listado
                        </a>
                    </div>
                    <style>
        @media print {
            .no-print, header, nav, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .bg-white {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</div>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Modal container para baja directa -->
<div id="modalBajaContainer"></div>

<script>
    function abrirModalBaja(alumnoId, nombre, apellidos) {
        fetch('{{ route('alumnos.baja', ':id') }}'.replace(':id', alumnoId))
            .then(response => response.text())
            .then(html => {
                document.getElementById('modalBajaContainer').innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                alert('Error al cargar el modal de baja');
            });
    }
</script>

