<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('alumnos.index'), 'label' => 'Alumnos'],
        ['label' => 'Editar Alumno'],
    ]" />
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            ✏️ Editar Alumno
        </h2>
        <a href="{{ route('alumnos.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95">
            ← Volver al listado
        </a>
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 text-slate-900">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- CAPTURA DE FOTO INFANTIL -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            📸 Captura de Fotografía
                        </h4>
                        <div class="bg-slate-50 rounded-xl p-4 border border-gray-200">
                            @can('crear alumnos')
                                <div data-upload-url="{{ route('alumnos.subirFoto', $alumno->id) }}" data-csrf-token="{{ csrf_token() }}">
                            <x-camera-capture />
                        </div>
                            @else
                                <div class="text-center py-4 text-gray-500">
                                    <p>No tienes permisos para capturar fotografías.</p>
                                </div>
                            @endcan
                        </div>
                    </div>

                    <form action="{{ route('alumnos.update', $alumno->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- DATOS PERSONALES -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">👤 Datos Personales</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Nombre(s) *</label>
                                    <input type="text" name="nombre" value="{{ old('nombre', $alumno->nombre) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Apellidos *</label>
                                    <input type="text" name="apellidos" value="{{ old('apellidos', $alumno->apellidos) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">CURP *</label>
                                    <input type="text" name="curp" value="{{ old('curp', $alumno->curp) }}" maxlength="18" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition font-mono" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Fecha de Nacimiento *</label>
                                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $alumno->fecha_nacimiento) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Lugar de Nacimiento</label>
                                    <input type="text" name="lugar_nacimiento" value="{{ old('lugar_nacimiento', $alumno->lugar_nacimiento) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Sexo</label>
                                    <select name="sexo" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                        <option value="">Seleccionar</option>
                                        <option value="H" {{ old('sexo', $alumno->sexo) == 'H' ? 'selected' : '' }}>Hombre</option>
                                        <option value="M" {{ old('sexo', $alumno->sexo) == 'M' ? 'selected' : '' }}>Mujer</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Nacionalidad</label>
                                    <input type="text" name="nacionalidad" value="{{ old('nacionalidad', $alumno->nacionalidad) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <!-- DATOS ESCOLARES -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📚 Datos Escolares</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Matrícula</label>
                                    <input type="text" value="{{ $alumno->matricula }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-slate-100" readonly>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Grado *</label>
                                    <input type="text" name="grado" value="{{ old('grado', $alumno->grado) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Grupo *</label>
                                    <input type="text" name="grupo" value="{{ old('grupo', $alumno->grupo) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Turno</label>
                                    <select name="turno" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                        <option value="Matutino" {{ old('turno', $alumno->turno) == 'Matutino' ? 'selected' : '' }}>Matutino</option>
                                        <option value="Vespertino" {{ old('turno', $alumno->turno) == 'Vespertino' ? 'selected' : '' }}>Vespertino</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Fecha de Inscripción *</label>
                                    <input type="date" name="fecha_inscripcion" value="{{ old('fecha_inscripcion', $alumno->fecha_inscripcion) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Tipo de Inscripción</label>
                                    <select name="tipo_inscripcion" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                        <option value="Nuevo ingreso" {{ old('tipo_inscripcion', $alumno->tipo_inscripcion) == 'Nuevo ingreso' ? 'selected' : '' }}>Nuevo ingreso</option>
                                        <option value="Reinscripción" {{ old('tipo_inscripcion', $alumno->tipo_inscripcion) == 'Reinscripción' ? 'selected' : '' }}>Reinscripción</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Estatus *</label>
                                    <select name="estatus" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                        <option value="Regular" {{ old('estatus', $alumno->estatus) == 'Regular' ? 'selected' : '' }}>Regular</option>
                                        <option value="Irregular" {{ old('estatus', $alumno->estatus) == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- DOCUMENTACIÓN -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📄 Documentación</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">PDF de Documentos</label>
                                    @if($alumno->pdf_documentos && file_exists(public_path($alumno->pdf_documentos)))
                                        <div class="mb-2">
                                            <a href="{{ asset($alumno->pdf_documentos) }}" target="_blank" class="text-blue-600 hover:text-blue-800">Ver PDF actual</a>
                                        </div>
                                    @endif
                                    <input type="file" name="pdf_documentos" accept=".pdf" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                    <small class="text-gray-500">Dejar vacío para mantener el PDF actual</small>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Estatus de Documentos *</label>
                                    <select name="estatus_documentos" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                        <option value="Incompleto" {{ old('estatus_documentos', $alumno->estatus_documentos) == 'Incompleto' ? 'selected' : '' }}>Incompleto</option>
                                        <option value="Completo" {{ old('estatus_documentos', $alumno->estatus_documentos) == 'Completo' ? 'selected' : '' }}>Completo</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- DATOS MÉDICOS -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">🏥 Datos Médicos</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-slate-600 font-semibold mb-2">Alergias</label>
                                    <textarea name="alergias" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="2">{{ old('alergias', $alumno->alergias) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-slate-600 font-semibold mb-2">Enfermedades Crónicas</label>
                                    <textarea name="enfermedades_cronicas" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="2">{{ old('enfermedades_cronicas', $alumno->enfermedades_cronicas) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-slate-600 font-semibold mb-2">Medicamentos</label>
                                    <textarea name="medicamentos" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="2">{{ old('medicamentos', $alumno->medicamentos) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Seguro Médico</label>
                                    <input type="text" name="seguro_medico" value="{{ old('seguro_medico', $alumno->seguro_medico) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <!-- CONTACTO DE EMERGENCIA -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📞 Contacto de Emergencia</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Nombre del Contacto</label>
                                    <input type="text" name="contacto_emergencia_nombre" value="{{ old('contacto_emergencia_nombre', $alumno->contacto_emergencia_nombre) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Teléfono del Contacto</label>
                                    <input type="text" name="contacto_emergencia_telefono" value="{{ old('contacto_emergencia_telefono', $alumno->contacto_emergencia_telefono) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <!-- MULTIMEDIA -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📸 Multimedia</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-slate-600 font-semibold mb-2">Foto del Alumno</label>
                                    @if($alumno->foto_url)
                                        <div class="mb-2">
                                            <img src="{{ $alumno->foto_url }}" alt="Foto actual" class="h-20 w-16 object-cover border rounded">
                                        </div>
                                    @endif
                                    <input type="file" name="foto" accept="image/*" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                    <small class="text-gray-500">Dejar vacío para mantener la foto actual</small>
                                </div>
                            </div>
                        </div>

                        <!-- TUTORES VINCULADOS -->
                        <div class="mb-6 mt-6 border-t pt-6" x-data="buscadorTutores">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">👨‍👩‍👧 Tutores / Padres de Familia</h3>
                            
                            <div class="bg-slate-50 rounded-xl p-4">
                                <div class="mb-4 relative">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar y agregar tutor</label>
                                    <div class="flex gap-2">
                                        <input type="text" x-model="busqueda" @input.debounce.300ms="buscar()" placeholder="Escribe el nombre o apellido del tutor..." class="flex-1 border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                        <button type="button" @click="abrirModalNuevoTutor()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition whitespace-nowrap" title="Crear tutor nuevo">
                                            ➕ Nuevo
                                        </button>
                                    </div>
                                    
                                    <ul x-show="resultados.length > 0" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg max-h-60 overflow-y-auto" style="display: none;">
                                        <template x-for="tutor in resultados" :key="tutor.id">
                                            <li @click="agregarTutor(tutor)" class="px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-0">
                                                <span class="font-semibold" x-text="tutor.apellidos + ' ' + tutor.nombre"></span>
                                                <span class="text-xs text-gray-500 block" x-text="'CURP: ' + tutor.curp"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Tutores asignados:</p>
                                    
                                    <template x-for="tutor in seleccionados" :key="tutor.id">
                                        <div class="flex flex-col md:flex-row items-start md:items-center gap-4 mb-3 p-3 bg-white border border-gray-200 rounded-lg shadow-sm">
                                            <div class="w-full md:w-1/3">
                                                <span class="font-semibold text-gray-800" x-text="tutor.apellidos + ' ' + tutor.nombre"></span>
                                                <input type="hidden" :name="'tutores[' + tutor.id + '][seleccionado]'" value="1">
                                            </div>

                                            <div class="w-full md:w-1/4">
                                                <select :name="'tutores[' + tutor.id + '][tipo_relacion]'" class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                                                    <option value="Padre" :selected="tutor.pivot_tipo === 'Padre'">Padre</option>
                                                    <option value="Madre" :selected="tutor.pivot_tipo === 'Madre'">Madre</option>
                                                    <option value="Tutor" :selected="tutor.pivot_tipo === 'Tutor'">Tutor</option>
                                                </select>
                                            </div>

                                            <div class="flex items-center gap-2 w-full md:w-1/4">
                                                <input type="checkbox" :name="'tutores[' + tutor.id + '][es_responsable]'" value="1" class="w-4 h-4 text-green-600 rounded" :checked="tutor.pivot_responsable == 1">
                                                <label class="text-xs text-gray-600">Responsable</label>
                                            </div>

                                            <div class="flex items-center gap-2 w-full md:w-1/4">
                                                <input type="checkbox" :name="'tutores[' + tutor.id + '][vive_con_alumno]'" value="1" class="w-4 h-4 text-blue-600 rounded" :checked="tutor.pivot_vive == 1">
                                                <label class="text-xs text-gray-600">Vive con el alumno</label>
                                            </div>

                                            <div class="w-full md:w-auto text-right">
                                                <button type="button" @click="removerTutor(tutor.id)" class="text-red-600 hover:text-red-800 font-semibold text-sm">❌ Quitar</button>
                                            </div>
                                        </div>
                                    </template>

                                    <p x-show="seleccionados.length === 0" class="text-sm text-gray-500 italic">No hay tutores asignados.</p>
                                </div>
                            </div>

                            <!-- Modal Crear Tutor Nuevo -->
                            <div x-show="modalNuevoTutor" x-transition.opacity class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                <div x-show="modalNuevoTutor" class="fixed inset-0 bg-black bg-opacity-50" @click="cerrarModalNuevoTutor()" aria-hidden="true"></div>
                                <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                                    <div x-show="modalNuevoTutor" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-white rounded-lg shadow-xl max-w-md w-full" role="dialog" aria-modal="true" aria-labelledby="modal-tutor-title">
                                        <div class="flex items-center justify-between p-4 border-b border-gray-200">
                                            <h3 id="modal-tutor-title" class="text-lg font-semibold text-gray-800">➕ Crear Tutor Nuevo</h3>
                                            <button type="button" @click="cerrarModalNuevoTutor()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
                                        </div>
                                        <div @keydown.enter.prevent="guardarNuevoTutor()" class="p-4 space-y-4">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre(s) *</label>
                                                <input type="text" x-model="nuevoTutor.nombre" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Apellidos *</label>
                                                <input type="text" x-model="nuevoTutor.apellidos" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">CURP *</label>
                                                <input type="text" x-model="nuevoTutor.curp" maxlength="18" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition font-mono">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
                                                <input type="text" x-model="nuevoTutor.telefono" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Correo Electrónico</label>
                                                <input type="email" x-model="nuevoTutor.email" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                            </div>
                                            <div x-show="guardandoTutor" class="text-center text-blue-600 text-sm">Guardando...</div>
                                            <div x-show="errorTutor" class="text-center text-red-600 text-sm" x-text="errorTutor"></div>
                                            <div class="flex gap-2 pt-2 justify-end">
                                                <button type="button" @click="cerrarModalNuevoTutor()" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg">Cancelar</button>
                                                <button type="button" @click="guardarNuevoTutor()" :disabled="guardandoTutor" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg">Guardar Tutor</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- OBSERVACIONES -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📝 Observaciones</h3>
                            <textarea name="observaciones" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="3">{{ old('observaciones', $alumno->observaciones) }}</textarea>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                                💾 Actualizar Alumno
                            </button>
                            <a href="{{ route('alumnos.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2 rounded-xl transition active:scale-95">
                                Cancelar
                            </a>
                        </div>
                    </form>
            </div>
        </div>
    </div>
    </div>

    <!-- Scripts al final del body -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('buscadorTutores', () => ({
                busqueda: '',
                resultados: [],
                seleccionados: {{ Js::from($tutoresVinculados) }},
                modalNuevoTutor: false,
                nuevoTutor: { nombre: '', apellidos: '', curp: '', telefono: '', email: '' },
                guardandoTutor: false,
                errorTutor: '',
                
                async buscar() {
                    if (this.busqueda.length < 2) {
                        this.resultados = [];
                        return;
                    }
                    try {
                        const response = await fetch(`/alumnos/buscar-tutores?q=${encodeURIComponent(this.busqueda)}`);
                        this.resultados = await response.json();
                    } catch (error) {
                        console.error('Error buscando tutores:', error);
                    }
                },

                agregarTutor(tutor) {
                    if (!this.seleccionados.find(t => t.id === tutor.id)) {
                        tutor.pivot_tipo = 'Tutor';
                        tutor.pivot_responsable = 0;
                        tutor.pivot_vive = 1;
                        this.seleccionados.push(tutor);
                    }
                    this.busqueda = '';
                    this.resultados = [];
                },

                removerTutor(id) {
                    this.seleccionados = this.seleccionados.filter(t => t.id !== id);
                },

                abrirModalNuevoTutor() {
                    this.nuevoTutor = { nombre: '', apellidos: '', curp: '', telefono: '', email: '' };
                    this.errorTutor = '';
                    this.modalNuevoTutor = true;
                    // Focus en el primer input al abrir
                    this.$nextTick(() => {
                        const input = document.querySelector('[x-model="nuevoTutor.nombre"]');
                        if (input) input.focus();
                    });
                },

                cerrarModalNuevoTutor() {
                    this.modalNuevoTutor = false;
                    this.nuevoTutor = { nombre: '', apellidos: '', curp: '', telefono: '', email: '' };
                    this.errorTutor = '';
                },

                async guardarNuevoTutor() {
                    // Validación básica
                    if (!this.nuevoTutor.nombre.trim() || !this.nuevoTutor.apellidos.trim() || !this.nuevoTutor.curp.trim()) {
                        this.errorTutor = 'Nombre, apellidos y CURP son obligatorios';
                        return;
                    }
                    if (this.nuevoTutor.curp.length !== 18) {
                        this.errorTutor = 'El CURP debe tener 18 caracteres';
                        return;
                    }

                    this.guardandoTutor = true;
                    this.errorTutor = '';

                    try {
                        const response = await fetch('/tutores', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.nuevoTutor)
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            // Manejar errores de validación de Laravel
                            if (data.errors) {
                                const mensajes = Object.values(data.errors).flat().join(', ');
                                this.errorTutor = mensajes;
                            } else {
                                this.errorTutor = data.message || 'Error al crear el tutor';
                            }
                            return;
                        }

                        // Éxito: agregar el tutor a la lista de seleccionados
                        const tutor = data.tutor || data;
                        this.agregarTutor({
                            id: tutor.id,
                            nombre: tutor.nombre,
                            apellidos: tutor.apellidos,
                            curp: tutor.curp,
                            pivot_tipo: 'Tutor',
                            pivot_responsable: 0,
                            pivot_vive: 1
                        });

                        this.cerrarModalNuevoTutor();

                    } catch (error) {
                        console.error('Error guardando tutor:', error);
                        this.errorTutor = 'Error de conexión. Intente nuevamente.';
                    } finally {
                        this.guardandoTutor = false;
                    }
                }
            }));
        });
    
</x-app-layout>