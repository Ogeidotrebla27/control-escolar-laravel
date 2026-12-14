<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('evaluaciones.index'), 'label' => 'Evaluaciones'],
        ['label' => 'Kardex'],
    ]" />

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    📋 Kardex de {{ $alumno->apellidos }} {{ $alumno->nombre }}
                </h2>
                <p class="text-sm text-gray-600">{{ $alumno->matricula }} | {{ $alumno->grado_grupo }} | {{ $alumno->turno }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('evaluaciones.kardex.pdf', $alumno) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">📄 PDF</a>
                <a href="{{ route('evaluaciones.kardex.pdf', $alumno) }}" target="_blank" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow">🖨️ Imprimir Kardex</a>
                <a href="{{ route('alumnos.show', $alumno) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">← Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <!-- DATOS DEL ALUMNO -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div><span class="text-gray-500">Matrícula:</span> <span class="font-medium">{{ $alumno->matricula }}</span></div>
                    <div><span class="text-gray-500">CURP:</span> <span class="font-medium font-mono">{{ $alumno->curp }}</span></div>
                    <div><span class="text-gray-500">Grado/Grupo:</span> <span class="font-medium">{{ $alumno->grado_grupo }}</span></div>
                    <div><span class="text-gray-500">Turno:</span> <span class="font-medium">{{ $alumno->turno }}</span></div>
                    <div class="md:col-span-2"><span class="text-gray-500">Fecha Nacimiento:</span> <span class="font-medium">{{ $alumno->fecha_nacimiento instanceof \Carbon\Carbon ? $alumno->fecha_nacimiento->format('d/m/Y') : $alumno->fecha_nacimiento }}</span></div>
                    <div class="md:col-span-2"><span class="text-gray-500">Estatus:</span> <span class="font-medium">{{ $alumno->estatus }}</span></div>
                </div>
            </div>

            <!-- HISTORIAL POR CICLOS -->
            @if($historial->isNotEmpty())
                @foreach($historial as $cicloData)
                    <div class="bg-white rounded-lg shadow mb-6">
                        <div class="bg-gray-800 text-white px-4 py-2 rounded-t-lg">
                            <h3 class="font-semibold">{{ $cicloData['ciclo']->nombre_formateado }} {!! $cicloData['ciclo']->activo ? '<span class="ml-2 px-2 py-0.5 bg-green-500 text-xs rounded">ACTIVO</span>' : '' !!}</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase w-48">Campo Formativo</th>
                                        <th class="px-2 py-2 text-center text-xs font-medium text-gray-500 uppercase w-20">P1</th>
                                        <th class="px-2 py-2 text-center text-xs font-medium text-gray-500 uppercase w-20">P2</th>
                                        <th class="px-2 py-2 text-center text-xs font-medium text-gray-500 uppercase w-20">P3</th>
                                        <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase w-24">Promedio</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($cicloData['campos'] as $campoData)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $campoData['campo']->nombre_corto }}</td>
                                            @foreach([1,2,3] as $p)
                                                @php
                                                    $per = $campoData['periodos'][$p] ?? [];
                                                    $score = $per['score_formateado'] ?? '—';
                                                    $aprob = isset($per['es_aprobatoria']) && $per['es_aprobatoria'] ? 'text-green-700' : 'text-red-700';
                                                @endphp
                                                <td class="px-2 py-2 text-center text-sm font-medium {{ $aprob }}">{{ $score }}</td>
                                            @endforeach
                                            <td class="px-3 py-2 text-center text-sm font-bold text-blue-700">{{ $campoData['promedio'] ?? '—' }}</td>
                                            <td class="px-4 py-2 text-xs text-gray-500 max-w-xs truncate">
                                                @foreach([1,2,3] as $p)
                                                    @php
                                                        $per = $campoData['periodos'][$p] ?? [];
                                                        $obs = $per['observations'] ?? '';
                                                    @endphp
                                                    @if($obs)
                                                        <div class="mb-1"><strong>P{{ $p }}:</strong> {{ $obs }}</div>
                                                    @endif
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                    <!-- Promedio General del Ciclo -->
                                    <tr class="bg-blue-50 font-bold">
                                        <td class="px-3 py-2 text-sm text-gray-900">PROMEDIO GENERAL</td>
                                        <td class="px-2 py-2 text-center text-sm">{{ $cicloData['promedio_general'] ?? '—' }}</td>
                                        <td class="px-2 py-2 text-center text-sm">{{ $cicloData['promedio_general'] ?? '—' }}</td>
                                        <td class="px-2 py-2 text-center text-sm">{{ $cicloData['promedio_general'] ?? '—' }}</td>
                                        <td class="px-3 py-2 text-center text-sm text-blue-700">{{ $cicloData['promedio_general'] ?? '—' }}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
                    <p class="text-yellow-700">No hay calificaciones registradas para este alumno.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
