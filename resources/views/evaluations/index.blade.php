<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['label' => 'Evaluaciones'],
    ]" />

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📊 Evaluaciones y Calificaciones NEM
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">{{ session('warning') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <!-- FILTROS PRINCIPALES -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <form method="GET" action="{{ route('evaluaciones.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-xs text-gray-600 font-semibold mb-1">Ciclo Escolar</label>
                        <select name="school_cycle_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                            <option value="">Seleccionar ciclo</option>
                            @foreach($schoolCycles as $cycle)
                                <option value="{{ $cycle->id }}" {{ $selectedCycleId == $cycle->id ? 'selected' : '' }}>
                                    {{ $cycle->nombre_formateado }} {{ $cycle->activo ? ' (ACTIVO)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-600 font-semibold mb-1">Grado</label>
                        <select name="grado" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ $selectedGrado == $i ? 'selected' : '' }}>{{ $i }}°</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-600 font-semibold mb-1">Grupo</label>
                        <select name="grupo" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            @foreach(['A','B','C','D','E','F'] as $g)
                                <option value="{{ $g }}" {{ $selectedGrupo == $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-600 font-semibold mb-1">Periodo</label>
                        <select name="period" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="1" {{ $selectedPeriod == 1 ? 'selected' : '' }}>1er Periodo</option>
                            <option value="2" {{ $selectedPeriod == 2 ? 'selected' : '' }}>2do Periodo</option>
                            <option value="3" {{ $selectedPeriod == 3 ? 'selected' : '' }}>3er Periodo</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <a href="{{ route('evaluaciones.index') }}" class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold text-center">Limpiar</a>
                    </div>
                </form>
            </div>

            <!-- ACCIONES RÁPIDAS -->
            @if($selectedCycleId && $selectedGrado && $selectedGrupo && $selectedPeriod)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="font-semibold text-blue-800">Grupo seleccionado: {{ $selectedGrado }}° {{ $selectedGrupo }} - Periodo {{ $selectedPeriod }}</p>
                        <p class="text-sm text-blue-600">Ciclo: {{ $schoolCycles->firstWhere('id', $selectedCycleId)?->nombre_formateado ?? 'N/A' }}</p>
                    </div>
                    <a href="{{ route('evaluaciones.matrix', ['school_cycle_id' => $selectedCycleId, 'grado' => $selectedGrado, 'grupo' => $selectedGrupo, 'period' => $selectedPeriod]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                        📝 Ir a Sábana de Captura
                    </a>
                </div>
            </div>
            @endif

            <!-- GRUPOS DISPONIBLES -->
            @if($selectedCycleId && $groups->isNotEmpty())
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Grupos disponibles para captura</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grupo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alumnos</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periodo 1</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periodo 2</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periodo 3</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($groups as $grado => $grupos)
                                @foreach($grupos as $grupo)
                                    @php
                                        $count = $grupo->count();
                                        $route1 = route('evaluaciones.matrix', ['school_cycle_id' => $selectedCycleId, 'grado' => $grado, 'grupo' => $grupo->grupo, 'period' => 1]);
                                        $route2 = route('evaluaciones.matrix', ['school_cycle_id' => $selectedCycleId, 'grado' => $grado, 'grupo' => $grupo->grupo, 'period' => 2]);
                                        $route3 = route('evaluaciones.matrix', ['school_cycle_id' => $selectedCycleId, 'grado' => $grado, 'grupo' => $grupo->grupo, 'period' => 3]);
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $grado }}°</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $grupo->grupo }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $count }} alumnos</td>
                                        <td class="px-4 py-3">
                                            <a href="{{ $route1 }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Capturar</a>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ $route2 }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Capturar</a>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ $route3 }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Capturar</a>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('evaluaciones.index', ['school_cycle_id' => $selectedCycleId, 'grado' => $grado, 'grupo' => $grupo->grupo]) }}" class="text-gray-600 hover:text-gray-900 text-sm">Ver todo</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @elseif($selectedCycleId)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-center">
                    <p class="text-yellow-700">No hay grupos registrados para este ciclo escolar.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
