<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['url' => route('dashboard'), 'label' => 'Inicio'],
            ['label' => 'Alumnos'],
        ]" />
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                📋 Listado de Alumnos
            </h2>
            <a href="{{ route('alumnos.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg transition">
                + Nuevo Alumno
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
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- ESTADÍSTICAS -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalAlumnos }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Total Alumnos</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalRegulares }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Regulares</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalIrregulares }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Irregulares</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalBajas }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Bajas</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalHombres }} / {{ $totalMujeres }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Hombres / Mujeres</p>
                </div>
            </div>

            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 mb-6">
                <form method="GET" action="{{ route('alumnos.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Buscar</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nombre, CURP, matrícula..."
                               class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Grado</label>
                        <select name="grado" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ request('grado') == $i ? 'selected' : '' }}>{{ $i }}°</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Grupo</label>
                        <select name="grupo" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            @foreach(['A', 'B', 'C', 'D', 'E', 'F'] as $grupo)
                                <option value="{{ $grupo }}" {{ request('grupo') == $grupo ? 'selected' : '' }}>{{ $grupo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Estatus</label>
                        <select name="estatus" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Todos</option>
                            <option value="Regular" {{ request('estatus') == 'Regular' ? 'selected' : '' }}>Regular</option>
                            <option value="Irregular" {{ request('estatus') == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                            <option value="Baja" {{ request('estatus') == 'Baja' ? 'selected' : '' }}>Baja</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-xl font-medium transition active:scale-95">
                            Filtrar
                        </button>
                        <a href="{{ route('alumnos.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl font-medium transition active:scale-95">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <p class="text-sm text-slate-600 mb-2">
                {{ $alumnos->count() }} alumno(s) encontrado(s)
                @if(request('search') || request('grado') || request('grupo') || request('estatus'))
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded-full ml-2">Filtros aplicados</span>
                @endif
            </p>

            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 text-slate-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Foto</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">CURP</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Grado</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Grupo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Estatus</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Docs</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse($alumnos as $alumno)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3">
                                        @if($alumno->foto && file_exists(public_path($alumno->foto)))
                                            <img src="{{ asset($alumno->foto) }}" alt="Foto" class="w-10 h-12 object-cover rounded border">
                                        @else
                                            <div class="w-10 h-12 bg-gray-100 rounded border flex items-center justify-center text-gray-400 text-lg">👤</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                        {{ $alumno->nombre }} {{ $alumno->apellidos }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $alumno->curp }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $alumno->grado }}°</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $alumno->grupo }}</td>
                                    <td class="px-4 py-3">
                                        @if($alumno->estatus === 'Baja')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                {{ $alumno->estatus }}
                                            </span>
                                        @elseif($alumno->estatus === 'Regular')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $alumno->estatus }}
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $alumno->estatus }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $alumno->estatus_documentos == 'Completo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $alumno->estatus_documentos }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex gap-2 flex-wrap">
                                            <a href="{{ route('alumnos.show', $alumno->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold px-2 py-1 rounded hover:bg-blue-50">Ver</a>
                                            <a href="{{ route('alumnos.edit', $alumno->id) }}" class="text-yellow-600 hover:text-yellow-900 font-semibold px-2 py-1 rounded hover:bg-yellow-50">Editar</a>
                                            <a href="{{ route('alumnos.comprobante', $alumno->id) }}" target="_blank" class="text-green-600 hover:text-green-900 font-semibold px-2 py-1 rounded hover:bg-green-50" title="Comprobante de Inscripción">📄 Inscripción</a>
                                            
                                            @if($alumno->estatus !== 'Baja')
                                                <!-- Botón Baja Directa -->
                                                <button type="button" 
                                                        onclick="abrirModalBaja({{ $alumno->id }}, '{{ $alumno->nombre }}', '{{ $alumno->apellidos }}')"
                                                        class="text-red-600 hover:text-red-900 font-semibold px-2 py-1 rounded hover:bg-red-50"
                                                        title="Dar de baja al alumno">
                                                    🚫 Baja
                                                </button>
                                            @else
                                                <!-- Botón Reactivar -->
                                                <form action="{{ route('alumnos.reactivar', $alumno->id) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('¿Reactivar a {{ $alumno->nombre }} {{ $alumno->apellidos }}? Cambiará su estatus a \"Regular\" y se registrará en bitácora.')">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 font-semibold px-2 py-1 rounded hover:bg-green-50" title="Reactivar alumno (dar de alta)">
                                                        🔄 Reactivar
                                                    </button>
                                                </form>
                                                
                                                @if($alumno->fecha_baja)
                                                    <a href="{{ route('alumnos.comprobante.baja', $alumno->id) }}" target="_blank" class="text-purple-600 hover:text-purple-900 font-semibold px-2 py-1 rounded hover:bg-purple-50" title="Comprobante de Baja">
                                                        📄 Baja
                                                    </a>
                                                @endif
                                            @endif
                                            
                                            <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST" class="inline" 
                                                  onsubmit="return confirm('⚠️ ¿Estás seguro de eliminar a {{ $alumno->nombre }} {{ $alumno->apellidos }}?\n\nEsta acción no se puede deshacer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold px-2 py-1 rounded hover:bg-red-50">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                        No hay alumnos registrados con los filtros seleccionados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- PAGINACIÓN -->
<div class="mt-4">
    {{ $alumnos->links() }}
</div>
        </div>
    </div>
</x-app-layout>

<!-- Modal container para baja directa -->
<div id="modalBajaContainer"></div>

<script>
    function abrirModalBaja(alumnoId, nombre, apellidos) {
        // Cargar modal vía AJAX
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
