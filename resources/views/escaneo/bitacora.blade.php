<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['url' => route('dashboard'), 'label' => 'Inicio'],
            ['url' => route('escaner'), 'label' => 'Escáner QR'],
            ['label' => 'Bitácora de Escaneos'],
        ]" />

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                📋 Bitácora de Escaneos QR
            </h2>
            <a href="{{ route('escaner') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                ← Volver al Escáner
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
                <form method="GET" action="{{ route('escaner.bitacora') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Fecha Desde</label>
                        <input type="date" name="fecha_desde" value="{{ old('fecha_desde', request('fecha_desde')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Fecha Hasta</label>
                        <input type="date" name="fecha_hasta" value="{{ old('fecha_hasta', request('fecha_hasta')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tipo de Evento</label>
                        <select name="tipo_evento" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            @foreach($tiposEvento as $clave => $label)
                                <option value="{{ $clave }}" {{ request('tipo_evento') == $clave ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-xl transition active:scale-95 w-full">Filtrar</button>
                        <a href="{{ route('escaner.bitacora') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2 rounded-xl transition active:scale-95 w-full text-center">Limpiar</a>
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar (nombre, matrícula, CURP, token)</label>
                        <input type="text" name="buscar" value="{{ old('buscar', request('buscar')) }}" placeholder="Buscar..." class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                </form>
            </div>

            <!-- LISTA DE ESCANEOS -->
            <div class="space-y-4">
                @forelse($escaneos as $escaneo)
                    <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4
                        @if($escaneo->tipo_evento == 'entrada') border-slate-200
                        @elseif($escaneo->tipo_evento == 'salida') border-slate-200
                        @elseif($escaneo->tipo_evento == 'biblioteca') border-slate-200
                        @else border-slate-200 @endif">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="inline-block px-2 py-1 rounded text-xs font-bold uppercase mb-2
                                    @if($escaneo->tipo_evento == 'entrada') bg-blue-100 text-blue-800
                                    @elseif($escaneo->tipo_evento == 'salida') bg-green-100 text-green-800
                                    @elseif($escaneo->tipo_evento == 'biblioteca') bg-purple-100 text-purple-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $escaneo->tipoEventoLabel() }}
                                </span>

                                <h3 class="font-bold text-slate-900">
                                    @if($escaneo->alumno)
                                        <a href="{{ route('alumnos.show', $escaneo->alumno->id) }}" class="hover:underline">
                                            Alumno: {{ $escaneo->alumno->apellidos }} {{ $escaneo->alumno->nombre }}
                                        </a>
                                        <br>
                                        <span class="text-xs text-slate-500">Matrícula: {{ $escaneo->alumno->matricula }} · Grado/Grupo: {{ $escaneo->alumno->grado_grupo }}</span>
                                    @elseif($escaneo->personal)
                                        <a href="{{ route('personal.show', $escaneo->personal->id) }}" class="hover:underline">
                                            Personal: {{ $escaneo->personal->apellidos }} {{ $escaneo->personal->nombre }}
                                        </a>
                                        <br>
                                        <span class="text-xs text-slate-500">CURP: {{ $escaneo->personal->curp }} · Función: {{ $escaneo->personal->funcion }}</span>
                                    @else
                                        Entidad no encontrada
                                    @endif
                                </h3>
                                <p class="text-sm text-slate-600 mt-1">Token: <span class="font-mono text-xs">{{ $escaneo->token_valido }}</span></p>
                            </div>

                            <div class="text-right text-xs text-slate-500">
                                <p>{{ $escaneo->created_at->format('d/m/Y H:i') }}</p>
                                <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $escaneo->dispositivo ? substr($escaneo->dispositivo, 0, 30) : 'Desconocido' }}
                                </span>
                                @if($escaneo->ip_origen)
                                    <p class="mt-1 text-xs text-slate-400">{{ $escaneo->ip_origen }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-8 text-center text-slate-500">
                        No hay registros de escaneos con los filtros seleccionados.
                    </div>
                @endforelse
            </div>

            <!-- PAGINACIÓN -->
            <div class="mt-6">
                {{ $escaneos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>