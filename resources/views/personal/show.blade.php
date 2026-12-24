<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('personal.index'), 'label' => 'Personal'],
        ['label' => 'Detalle del Personal'],
    ]" />
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                👤 Detalle del Personal
            </h2>
            <div class="flex gap-2">
            <a href="{{ route('personal.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Volver al listado">
                ← Volver
            </a>
                <a href="{{ route('personal.edit', $personal->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                    ✏️ Editar
                </a>
                <!-- Credenciales y Constancias -->
                <a href="{{ route('personal.credencial.pdf', $personal->id) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition" title="Descargar Credencial de Trabajador">
                    🎓 Credencial
                </a>
                <a href="{{ route('personal.constancia.pdf', $personal->id) }}" target="_blank" class="bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition" title="Descargar Constancia Laboral">
                    📜 Constancia
                </a>
                <a href="{{ route('personal.index') }}" class="bg-slate-600 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                    ← Volver
                </a>
            </div>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden"><div class="p-6 text-slate-900">
                    <!-- ENCABEZADO CON FOTO -->
                    <div class="flex flex-col md:flex-row gap-6 border-b pb-6 mb-6">
                        <div class="flex-shrink-0 text-center">
                            @if($personal->foto_url)
                                <img src="{{ $personal->foto_url }}" alt="Foto"
                                     class="w-32 h-40 object-cover border-2 border-blue-900 rounded-lg mx-auto">
                            @else
                                <div class="w-32 h-40 bg-slate-100 border-2 border-blue-900 rounded-lg flex items-center justify-center mx-auto">
                                    <span class="text-gray-400 text-4xl">👤</span>
                                </div>
                            @endif
                            <p class="text-xs text-slate-500 mt-1">Fotografía del Personal</p>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-slate-900">{{ $personal->apellidos }} {{ $personal->nombre }}</h3>
                            <p class="text-slate-600">{{ $personal->funcion }} - {{ $personal->sostenimiento }}</p>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full
                                    @if($personal->estatus === 'Activo') bg-green-100 text-green-800
                                    @elseif($personal->estatus === 'Baja') bg-red-100 text-red-800
                                    @elseif($personal->estatus === 'Licencia') bg-yellow-100 text-yellow-800
                                    @else bg-slate-100 text-slate-900 @endif">
                                    {{ $personal->estatus }}
                                </span>
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $personal->tipo_plaza }}
                                </span>
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                    Turno {{ $personal->turno }}
                                </span>
                            </div>
                            <div class="mt-4 text-sm text-slate-600">
                                <p><strong>CURP:</strong> {{ $personal->curp }}</p>
                                <p><strong>RFC:</strong> {{ $personal->rfc }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- DATOS PERSONALES -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">👤 Datos Personales</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>CURP:</strong> {{ $personal->curp }}</p>
                            <p><strong>RFC:</strong> {{ $personal->rfc }}</p>
                            <p><strong>Fecha de Ingreso al Servicio:</strong> {{ $personal->fecha_ingreso_servicio ?? '—' }}</p>
                            <p><strong>Fecha de Ingreso a la Zona:</strong> {{ $personal->fecha_ingreso_zona ?? '—' }}</p>
                            <p><strong>Fecha de Ingreso a la Escuela:</strong> {{ $personal->fecha_ingreso_escuela ?? '—' }}</p>
                        </div>
                    </div>

                    <!-- DATOS LABORALES -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">💼 Datos Laborales</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Función:</strong> {{ $personal->funcion }}</p>
                            <p><strong>Clave Presupuestal:</strong> {{ $personal->clave_presupuestal ?? '—' }}</p>
                            <p><strong>Sostenimiento:</strong> {{ $personal->sostenimiento }}</p>
                            <p><strong>Tipo de Plaza:</strong> {{ $personal->tipo_plaza }}</p>
                            <p><strong>Turno:</strong> {{ $personal->turno }}</p>
                        </div>
                    </div>

                    <!-- USUARIO DEL SISTEMA -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">👤 Usuario del Sistema</h4>
                        @if($personal->user)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <p><strong>Nombre:</strong> {{ $personal->user->name }}</p>
                            <p><strong>Email:</strong> {{ $personal->user->email }}</p>
                            <p><strong>Rol:</strong>
                                @if($personal->user->roles->count()>0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $personal->user->roles->first()->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Sin rol asignado</span>
                                @endif
                            </p>
                        </div>
                        @else
                        <p class="text-slate-500 italic">No tiene usuario asignado para acceso al sistema</p>
                        @endif
                    </div>
                    <!-- OBSERVACIONES -->
                    @if($personal->observaciones)
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-slate-900 border-b pb-2 mb-3">📝 Observaciones</h4>
                        <p class="text-sm">{{ $personal->observaciones }}</p>
                    </div>
                    @endif

                    <!-- BITÁCORA -->
                    <div class="mb-6 mt-8 border-t pt-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-bold text-slate-900">📖 Historial y Bitácora</h4>
                            <a href="{{ route('bitacoras.create', ['personal_id' => $personal->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                                + Agregar Entrada
                            </a>
                        </div>

                        @if($personal->bitacoras->count()>0)
                            <div class="space-y-4">
                                @foreach($personal->bitacoras()->orderBy('created_at', 'desc')->get() as $b)
                                    <div class="bg-slate-50 border-l-4 rounded-r-lg p-4 shadow-sm
                                        @if($b->categoria == 'conducta') border-red-500
                                        @elseif($b->categoria == 'felicitacion') border-green-500
                                        @elseif($b->categoria == 'logro') border-yellow-500
                                        @elseif($b->categoria == 'baja_personal') border-red-500
                                        @elseif($b->categoria == 'alta_personal') border-green-500
                                        @else border-blue-500 @endif">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-1
                                                    @if($b->categoria == 'conducta') bg-red-200 text-red-800
                                                    @elseif($b->categoria == 'felicitacion') bg-green-200 text-green-800
                                                    @elseif($b->categoria == 'logro') bg-yellow-200 text-yellow-800
                                                    @elseif($b->categoria == 'baja_personal') bg-red-200 text-red-800
                                                    @elseif($b->categoria == 'alta_personal') bg-green-200 text-green-800
                                                    @else bg-blue-200 text-blue-800 @endif">
                                                    {{ str_replace('_', ' ', $b->categoria) }}
                                                </span>
                                                <p class="text-sm text-slate-700 font-medium">{{ $b->descripcion }}</p>
                                            </div>
                                            <div class="text-right text-xs text-slate-500">
                                                <p>{{ $b->created_at->format('d/m/Y H:i') }}</p>
                                                <p>Por: {{ $b->user->name ?? 'Sistema' }}</p>
                                                @if($b->archivo_evidencia)
                                                    <a href="{{ asset($b->archivo_evidencia) }}" target="_blank" class="text-blue-600 hover:underline">📎 Evidencia</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500 text-sm italic">No hay entradas registradas en la bitácora de este personal.</p>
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
                        <a href="{{ route('personal.index') }}" class="bg-slate-600 hover:bg-gray-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition" title="Volver al listado">
                            ← Volver
                        </a>
                        <a href="{{ route('personal.print', ['id' => $personal->id, 'tipo' => 'simple']) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Ficha Simple
                        </a>
                        <a href="{{ route('personal.print', ['id' => $personal->id, 'tipo' => 'completa']) }}" target="_blank" class="bg-blue-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Ficha + Historial
                        </a>
                        <a href="{{ route('personal.print', ['id' => $personal->id, 'tipo' => 'historial']) }}" target="_blank" class="bg-blue-600 hover:bg-yellow-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
                            🖨️ Solo Historial
                        </a>
                    </div>

                    <!-- PIE -->
                    <div class="border-t pt-4 text-xs text-slate-500 flex justify-between">
                        <span>Registrado: {{ $personal->created_at }}</span>
                        <span>Última actualización: {{ $personal->updated_at }}</span>
                    </div>

                    <!-- ACCIONES -->
                    <div class="flex gap-3 mt-6 pt-4 border-t no-print">
                        <form action="{{ route('personal.destroy', $personal->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition" onclick="return confirm('¿Eliminar este personal?')">
                                🗑️ Eliminar
                            </button>
                        </form>
                        <a href="{{ route('personal.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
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