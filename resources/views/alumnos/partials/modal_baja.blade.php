<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" id="modalBaja" role="dialog" aria-modal="true" aria-labelledby="modalBajaTitle">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-t-xl">
            <h3 id="modalBajaTitle" class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Confirmar Baja de Alumno
            </h3>
            <button type="button" onclick="cerrarModalBaja()" class="text-white hover:text-gray-200 text-2xl leading-none px-2" aria-label="Cerrar modal">&times;</button>
        </div>

        <!-- Contenido -->
        <form method="POST" action="{{ route('alumnos.baja.ejecutar', $alumno->id) }}" id="formBaja" class="p-6">
            @csrf

            <!-- Info del alumno -->
            <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                <div class="flex items-center gap-4">
                    @if($alumno->foto)
                        <img src="{{ asset($alumno->foto) }}" alt="Foto" class="w-16 h-20 object-cover rounded border border-gray-300">
                    @else
                        <div class="w-16 h-20 border-2 border-dashed border-gray-300 rounded flex items-center justify-center text-gray-400 text-xs">Sin foto</div>
                    @endif
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">{{ $alumno->apellidos }} {{ $alumno->nombre }}</h4>
                        <p class="text-sm text-gray-600">Matrícula: <span class="font-mono font-semibold">{{ $alumno->matricula }}</span></p>
                        <p class="text-sm text-gray-600">{{ $alumno->grado }}° "{{ $alumno->grupo }}" - Turno: {{ $alumno->turno }}</p>
                        <p class="text-sm text-gray-600">CURP: <span class="font-mono text-xs">{{ $alumno->curp }}</span></p>
                        <p class="text-sm text-gray-600">Estatus actual: 
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full 
                                @if($alumno->estatus === 'Regular') bg-green-100 text-green-800
                                @elseif($alumno->estatus === 'Irregular') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $alumno->estatus }}
                            </span>
                        </p>
                    </div>
                </div>
                
                @if($tutorResponsable)
                <div class="mt-3 pt-3 border-t border-gray-200">
                    <p class="text-sm text-gray-500"><strong>Tutor responsable:</strong> {{ $tutorResponsable->apellidos }} {{ $tutorResponsable->nombre }} ({{ $tutorResponsable->telefono }})</p>
                </div>
                @else
                <div class="mt-3 pt-3 border-t border-gray-200 text-amber-700 text-sm">
                    <strong>⚠️ No hay tutor responsable asignado.</strong> El comprobante se firmará solo por quien ejecuta la baja y el director.
                </div>
                @endif
            </div>
<!-- Advertencia -->
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold text-red-800">Esta acción cambiará el estatus del alumno a "Baja"</p>
                        <p class="text-sm text-red-700 mt-1">El alumno ya no aparecerá en listados regulares. Se generará un comprobante oficial de 2 copias (Escuela/Tutor) para impresión. La acción se registrará en la bitácora escolar.</p>
                    </div>
                </div>
            </div>

            <!-- Formulario de baja -->
            <div class="space-y-5">
                <div>
                    <label for="tipo_baja" class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Baja *</label>
                    <select name="tipo_baja" id="tipo_baja" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="">Seleccionar tipo de baja...</option>
                        @foreach($tiposBaja as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="motivo_baja" class="block text-sm font-semibold text-gray-700 mb-2">Motivo / Detalle *</label>
                    <textarea name="motivo_baja" id="motivo_baja" rows="3" required 
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                              placeholder="Describe el motivo detallado de la baja (ej: Traslado a Escuela Primaria X, cambio de domicilio, etc.)"></textarea>
                    <p class="mt-1 text-xs text-gray-500">Este texto aparecerá en el comprobante oficial y en la bitácora.</p>
                </div>

                <div>
                    <label for="fecha_baja" class="block text-sm font-semibold text-gray-700 mb-2">Fecha Efectiva de la Baja *</label>
                    <input type="date" name="fecha_baja" id="fecha_baja" required 
                           max="{{ now()->format('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           value="{{ now()->format('Y-m-d') }}">
                    <p class="mt-1 text-xs text-gray-500">No puede ser una fecha futura.</p>
                </div>
            </div>

            <!-- Botones -->
            <div class="mt-8 flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="cerrarModalBaja()" class="px-6 py-3 text-gray-700 font-semibold border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow transition" 
                        onclick="return confirm('¿Confirmas la BAJA DEFINITIVA de este alumno? Se generará comprobante oficial y se registrará en bitácora.')">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Confirmar Baja y Generar Comprobante
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function cerrarModalBaja() {
        const modal = document.getElementById('modalBaja');
        if (modal) {
            modal.remove();
        }
    }
    
    // Cerrar con ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarModalBaja();
    });
    
    // Cerrar al hacer click fuera
    document.getElementById('modalBaja')?.addEventListener('click', function(e) {
        if (e.target === this) cerrarModalBaja();
    });
</script>