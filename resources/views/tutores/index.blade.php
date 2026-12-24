<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                👨‍👩‍👧 Listado de Tutores
            </h2>
            <a href="{{ route('tutores.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg transition">
                + Nuevo Tutor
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

            <!-- ESTADÍSTICAS -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalTutores }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Total Tutores (con alumnos activos)</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalMadres }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Madres</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalPadres }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Padres</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalResponsables }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Responsables</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalConVive }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Viven con alumno</p>
                </div>
                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $totalSinAlumnos }}</p>
                    <p class="text-xs text-slate-600 uppercase font-semibold">Sin alumnos vinculados</p>
                </div>
            </div>

            <!-- BUSCADOR Y FILTROS -->
            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4 mb-6">
                <form method="GET" action="{{ route('tutores.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Buscar</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, apellidos o CURP..." class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 font-semibold mb-1">Ver</label>
                        <select name="ver" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="" {{ !request('ver') ? 'selected' : '' }}>Solo con alumnos activos</option>
                            <option value="sin_alumnos" {{ request('ver') === 'sin_alumnos' ? 'selected' : '' }}>Sin alumnos vinculados</option>
                            <option value="todos" {{ request('ver') === 'todos' ? 'selected' : '' }}>Todos (incluye sin alumnos)</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-xl font-medium transition active:scale-95">
                            Filtrar
                        </button>
                        <a href="{{ route('tutores.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl font-medium transition active:scale-95">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <!-- TABLA -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nombre Completo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">CURP</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Teléfono</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Alumnos a su cargo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse($tutores as $tutor)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $tutor->apellidos }} {{ $tutor->nombre }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $tutor->curp }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $tutor->telefono ?? '—' }}</td>
                                    
                                    <!-- NUEVA COLUMNA DE ALUMNOS -->
                                    <td class="px-4 py-3 text-sm text-gray-500">
                                        @if($tutor->alumnos->count() > 0)
                                            <ul class="list-disc list-inside space-y-1">
                                                @foreach($tutor->alumnos as $alumno)
                                                    <li>
                                                        <span class="font-medium text-gray-700">{{ $alumno->apellidos }} {{ $alumno->nombre }}</span>
                                                        <span class="text-xs text-gray-500">({{ $alumno->grado }}°{{ $alumno->grupo }})</span>
                                                        @if($alumno->pivot->es_responsable)
                                                            <span class="bg-green-100 text-green-800 px-1 py-0.5 rounded text-[9px] uppercase font-bold ml-1">Resp.</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-gray-400 italic">Sin alumnos vinculados</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex gap-2">
                                            <a href="{{ route('tutores.show', $tutor->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold px-2 py-1 rounded hover:bg-blue-50">Ver</a>
                                            <a href="{{ route('tutores.edit', $tutor->id) }}" class="text-yellow-600 hover:text-yellow-900 font-semibold px-2 py-1 rounded hover:bg-yellow-50">Editar</a>
                                            <form action="{{ route('tutores.destroy', $tutor->id) }}" method="POST" class="inline" onsubmit="return confirm('⚠️ ¿Estás seguro de eliminar a {{ $tutor->nombre }} {{ $tutor->apellidos }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold px-2 py-1 rounded hover:bg-red-50">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-500">No hay tutores registrados</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- PAGINACIÓN -->
                    <div class="mt-4">
                        {{ $tutores->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>