<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                    📝 Sábana de Captura - {{ $grado }}° {{ $grupo }} - Periodo {{ $period }}
                </h2>
                <p class="text-sm text-gray-600">{{ $schoolCycle->nombre_formateado }}</p>
            </div>
            <a href="{{ route('evaluaciones.index', ['school_cycle_id' => $schoolCycle->id]) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">← Volver</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">{{ session('warning') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('evaluaciones.matrix.store') }}" class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden">
                @csrf
                <input type="hidden" name="school_cycle_id" value="{{ $schoolCycle->id }}">
                <input type="hidden" name="grado" value="{{ $grado }}">
                <input type="hidden" name="grupo" value="{{ $grupo }}">
                <input type="hidden" name="period" value="{{ $period }}">

                <!-- Encabezado de la tabla -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase w-40 sticky left-0 bg-gray-50 border-r border-gray-200">Alumno</th>
                                @foreach($fields as $field)
                                    <th class="px-2 py-2 text-center text-xs font-medium text-gray-500 uppercase w-28" title="{{ $field->nombre }}">
                                        <div class="font-semibold">{{ $field->clave }}</div>
                                        <div class="text-[9px]">{{ $field->nombre_corto }}</div>
                                    </th>
                                @endforeach
                                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase w-40">Observaciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($matriz as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 text-sm font-medium text-gray-900 sticky left-0 bg-white border-r border-gray-200 w-40">
                                        {{ $row['alumno']->apellidos }} {{ $row['alumno']->nombre }}
                                        <br><span class="text-xs text-gray-400">{{ $row['alumno']->matricula }}</span>
                                    </td>
                                    @foreach($fields as $field)
                                        @php
                                            $cal = $row['calificaciones'][$field->id] ?? [];
                                            $score = $cal['score'] ?? '';
                                            $obs = $cal['observations'] ?? '';
                                        @endphp
                                        <td class="px-1 py-1 text-center">
                                            <input type="number" 
                                                   name="grades[{{ $row['alumno']->id }}][{{ $field->id }}][score]" 
                                                   value="{{ $score }}" 
                                                   min="5" max="10" step="0.1" 
                                                   class="w-full px-1 py-1 text-sm border border-gray-300 rounded text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                                   placeholder="—" 
                                                   inputmode="decimal"
                                                   oninput="validarScore(this)">
                                        </td>
                                    @endforeach
                                    <td class="px-2 py-1">
                                        <textarea name="grades[{{ $row['alumno']->id }}][{{ $fields->last()->id }}][observations]" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none" rows="1" placeholder="Observaciones...">{{ $row['calificaciones'][$fields->last()->id]['observations'] ?? '' }}</textarea>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $fields->count() + 2 }}" class="px-4 py-8 text-center text-gray-500">No hay alumnos en este grupo</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Botones de acción fijos al final -->
                <div class="bg-gray-50 px-4 py-4 border-t border-gray-200 sticky bottom-0">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            <strong>Escala:</strong> 5.0 - 10.0 (un decimal) | <strong>Mínimo aprobatorio:</strong> 6.0
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">
                                💾 Guardar todas las calificaciones
                            </button>
                            <a href="{{ route('evaluaciones.index', ['school_cycle_id' => $schoolCycle->id]) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">Cancelar</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function validarScore(input) {
            let val = parseFloat(input.value);
            if (!isNaN(val)) {
                if (val < 5) input.value = 5;
                if (val > 10) input.value = 10;
                // Redondear a 1 decimal
                input.value = Math.round(val * 10) / 10;
            }
        }

        // Validar al enviar
        document.querySelector('form').addEventListener('submit', function(e) {
            let inputs = this.querySelectorAll('input[type="number"]');
            let hasError = false;
            inputs.forEach(input => {
                if (input.value !== '') {
                    let val = parseFloat(input.value);
                    if (isNaN(val) || val < 5 || val > 10) {
                        input.classList.add('border-red-500', 'bg-red-50');
                        hasError = true;
                    } else {
                        input.classList.remove('border-red-500', 'bg-red-50');
                    }
                }
            });
            if (hasError) {
                e.preventDefault();
                alert('Algunas calificaciones están fuera del rango 5.0 - 10.0');
            }
        });
    </script>
</x-app-layout>
