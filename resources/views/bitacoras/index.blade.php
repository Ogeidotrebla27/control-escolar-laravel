<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['label' => 'Bitácora'],
    ]" />

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                📖 Bitácora Escolar
            </h2>
            <a href="{{ route('bitacoras.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg transition">
                + Nueva Entrada
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 mb-6">
                <form method="GET" action="{{ route('bitacoras.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filtrar por Tipo</label>
                        <select name="tipo" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            <option value="alumno" {{ request('tipo') == 'alumno' ? 'selected' : '' }}>Alumnos</option>
                            <option value="escuela" {{ request('tipo') == 'escuela' ? 'selected' : '' }}>Eventos de la Escuela</option>
                            <option value="personal" {{ request('tipo') == 'personal' ? 'selected' : '' }}>Personal</option>
                            <option value="tutor" {{ request('tipo') == 'tutor' ? 'selected' : '' }}>Tutores</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filtrar por Categoría</label>
                        <select name="categoria" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todas</option>
                            <option value="conducta" {{ request('categoria') == 'conducta' ? 'selected' : '' }}>Conducta</option>
                            <option value="felicitacion" {{ request('categoria') == 'felicitacion' ? 'selected' : '' }}>Felicitación</option>
                            <option value="participacion" {{ request('categoria') == 'participacion' ? 'selected' : '' }}>Participación</option>
                            <option value="atencion_padres" {{ request('categoria') == 'atencion_padres' ? 'selected' : '' }}>Atención a Padres</option>
                            <option value="logro" {{ request('categoria') == 'logro' ? 'selected' : '' }}>Logro Escolar</option>
                            <option value="auditoria_sistema" {{ request('categoria') == 'auditoria_sistema' ? 'selected' : '' }}>Auditoría del Sistema</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filtrar por Origen</label>
                        <select name="origen" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            <option value="manual" {{ request('origen') == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="auto" {{ request('origen') == 'auto' ? 'selected' : '' }}>Automático</option>
                        </select>
                    </div>
                    <div class="flex items-end md:col-span-2 gap-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-xl font-medium transition active:scale-95 w-full md:w-auto">Filtrar</button>
                        <a href="{{ route('bitacoras.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-2 rounded-xl font-medium transition active:scale-95 w-full md:w-auto text-center">Limpiar</a>
                    </div>
                </form>
            </div>

            <!-- LISTA DE BITÁCORAS -->
            <div class="space-y-4">
                @forelse($bitacoras as $bitacora)
                    <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4
                        @if($bitacora->categoria == 'conducta') border-red-200
                        @elseif($bitacora->categoria == 'felicitacion') border-green-200
                        @elseif($bitacora->categoria == 'logro') border-yellow-200
                        @else border-blue-200 @endif">
                        
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="inline-block px-2 py-1 rounded text-xs font-bold uppercase mb-2
                                    @if($bitacora->categoria == 'conducta') bg-red-100 text-red-800
                                    @elseif($bitacora->categoria == 'felicitacion') bg-green-100 text-green-800
                                    @elseif($bitacora->categoria == 'logro') bg-yellow-100 text-yellow-800
                                    @elseif($bitacora->categoria == 'auditoria_sistema') bg-purple-100 text-purple-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ str_replace('_', ' ', $bitacora->categoria) }}
                                </span>
                                
                                <h3 class="font-bold text-slate-900">
                                    @if($bitacora->entidad_type == 'App\Models\Alumno' && $bitacora->entidad)
                                        <a href="{{ route('bitacoras.show', $bitacora->id) }}" class="hover:underline">Alumno: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }}</a>
                                    @elseif($bitacora->entidad_type == 'App\Models\Personal' && $bitacora->entidad)
                                        <a href="{{ route('bitacoras.show', $bitacora->id) }}" class="hover:underline">Personal: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }} <span class="text-xs text-gray-500">({{ $bitacora->entidad->funcion }})</span></a>
                                    @elseif($bitacora->entidad_type == 'App\Models\Tutor' && $bitacora->entidad)
                                        <a href="{{ route('bitacoras.show', $bitacora->id) }}" class="hover:underline">Tutor: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }}</a>
                                    @else
                                        <a href="{{ route('bitacoras.show', $bitacora->id) }}" class="hover:underline">Evento General de la Escuela</a>
                                    @endif
                                </h3>
                                <p class="text-sm text-slate-600 mt-1">{{ $bitacora->descripcion }}</p>
                            </div>
                            
                            <div class="text-right text-xs text-slate-500">
                                <p>Registrado por: <strong>{{ $bitacora->user->name ?? 'Sistema' }}</strong></p>
                                <p>{{ $bitacora->created_at->format('d/m/Y H:i') }}</p>
                                
                                <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold @if($bitacora->origen == 'auto') bg-slate-100 text-slate-700 @else bg-blue-100 text-blue-700 @endif">{{ ucfirst($bitacora->origen) }}</span>
                                @if($bitacora->archivo_evidencia)
                                    <a href="{{ asset($bitacora->archivo_evidencia) }}" target="_blank" class="inline-block mt-2 text-blue-600 hover:text-blue-900 font-semibold px-2 py-1 rounded hover:bg-blue-50">
                                        📎 Ver Evidencia
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-8 text-center text-slate-500">
                        No hay registros en la bitácora con los filtros seleccionados.
                    </div>
                @endforelse
            </div>

            <!-- PAGINACIÓN -->
            <div class="mt-6">
                {{ $bitacoras->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
