<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ➕ Nueva Solicitud de Baja
            </h2>
            <a href="{{ route('baja-solicitudes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('baja-solicitudes.store') }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Buscar Alumno *</label>
                    <div class="relative">
                        <input type="text" id="alumno_search" name="alumno_search" placeholder="Escribe nombre, CURP o matrícula..." class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base" autocomplete="off" required>
                        <input type="hidden" id="alumno_id" name="alumno_id" required>
                        <div id="alumno_results" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg hidden max-h-60 overflow-y-auto"></div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">El alumno debe tener estatus <strong>Regular</strong>.</p>
                    @error('alumno_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="alumno_seleccionado" class="hidden mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="font-semibold text-green-800" id="alumno_info"></p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Baja *</label>
                    <select name="tipo_baja" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base" required>
                        <option value="">Seleccionar...</option>
                        @foreach($tiposBaja as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('tipo_baja')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Motivo *</label>
                    <textarea name="motivo" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base" required placeholder="Describe el motivo de la solicitud de baja..."></textarea>
                    @error('motivo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Fecha Efectiva de la Baja *</label>
                    <input type="date" name="fecha_efectiva" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base" required min="{{ now()->format('Y-m-d') }}">
                    @error('fecha_efectiva')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Archivo Adjunto (opcional)</label>
                    <input type="file" name="archivo_adjunto" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base" accept=".pdf,.jpg,.jpeg,.png">
                    <p class="mt-1 text-xs text-gray-500">Formatos: PDF, JPG, PNG. Máx. 5MB.</p>
                    @error('archivo_adjunto')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
                        Crear Solicitud
                    </button>
                    <a href="{{ route('baja-solicitudes.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('alumno_search');
        const resultsDiv = document.getElementById('alumno_results');
        const alumnoIdInput = document.getElementById('alumno_id');
        const alumnoSeleccionadoDiv = document.getElementById('alumno_seleccionado');
        const alumnoInfoP = document.getElementById('alumno_info');
        let debounceTimer;

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(debounceTimer);
            if (query.length < 2) { resultsDiv.classList.add('hidden'); return; }
            debounceTimer = setTimeout(async () => {
                try {
                    const response = await fetch('{{ route('baja-solicitudes.buscar-alumnos') }}?q=' + encodeURIComponent(query));
                    const alumnos = await response.json();
                    if (alumnos.length === 0) { resultsDiv.innerHTML = '<div class="px-4 py-2 text-gray-500 text-sm">No se encontraron alumnos</div>'; }
                    else { resultsDiv.innerHTML = alumnos.map(a => `<div class="px-4 py-2 hover:bg-gray-100 cursor-pointer border-b last:border-0" data-id="${a.id}" data-nombre="${a.nombre}" data-apellidos="${a.apellidos}" data-curp="${a.curp}" data-matricula="${a.matricula}" data-grado="${a.grado}" data-grupo="${a.grupo}"><p class="font-medium">${a.apellidos} ${a.nombre}</p><p class="text-xs text-gray-500">CURP: ${a.curp} | Matrícula: ${a.matricula} | ${a.grado}° ${a.grupo}</p></div>`).join(''); }
                    resultsDiv.classList.remove('hidden');
                } catch (e) { console.error(e); }
            }, 300);
        });

        resultsDiv.addEventListener('click', function(e) {
            const item = e.target.closest('[data-id]');
            if (item) {
                alumnoIdInput.value = item.dataset.id;
                alumnoInfoP.textContent = `${item.dataset.apellidos} ${item.dataset.nombre} - CURP: ${item.dataset.curp} - Matrícula: ${item.dataset.matricula} - ${item.dataset.grado}° ${item.dataset.grupo}`;
                alumnoSeleccionadoDiv.classList.remove('hidden');
                searchInput.value = `${item.dataset.apellidos} ${item.dataset.nombre}`;
                resultsDiv.classList.add('hidden');
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                resultsDiv.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
