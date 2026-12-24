<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            ➕ Nueva Entrada de Bitácora
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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

                    <form action="{{ route('bitacoras.store') }}" method="POST" enctype="multipart/form-data" x-data="nuevaBitacora">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            
                            <!-- Tipo de Entrada -->
                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">¿A quién va dirigida esta entrada? *</label>
                                <select name="tipo_entidad" x-model="tipoEntidad" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                    <option value="alumno">A un Alumno</option>
                                    <option value="personal">A un miembro del personal</option>
                                    <option value="tutor">A un tutor</option>
                                    <option value="escuela">Evento General de la Escuela</option>
                                </select>
                            </div>

                            <!-- Buscador de Alumnos (Solo se muestra si es para un alumno) -->
                            <div class="md:col-span-2 relative" x-show="tipoEntidad === 'alumno'" x-transition>
                                <label class="block text-slate-600 font-semibold mb-2">Buscar Alumno *</label>
                                
                                <!-- Si ya viene un alumno pre-seleccionado -->
                                <input type="hidden" name="alumno_id" x-model="alumnoSeleccionadoId">
                                
                                <div x-show="!alumnoSeleccionadoId">
                                    <input type="text" x-model="busquedaAlumno" @input.debounce.300ms="buscarAlumnos()" placeholder="Escribe el nombre o apellido del alumno..." class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                    
                                    <ul x-show="resultadosAlumnos.length > 0" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg max-h-60 overflow-y-auto" style="display: none;">
                                        <template x-for="alumno in resultadosAlumnos" :key="alumno.id">
                                            <li @click="seleccionarAlumno(alumno)" class="px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-0">
                                                <span class="font-semibold" x-text="alumno.apellidos + ' ' + alumno.nombre"></span>
                                                <span class="text-xs text-gray-500 block" x-text="'Grupo: ' + alumno.grado + '°' + alumno.grupo"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <!-- Alumno seleccionado -->
                                <div x-show="alumnoSeleccionadoId" class="bg-blue-50 border border-blue-200 rounded-lg p-3 flex justify-between items-center">
                                    <span class="font-bold text-blue-900" x-text="alumnoNombre"></span>
                                    <button type="button" @click="quitarAlumno()" class="text-red-600 text-sm font-semibold">Cambiar</button>
                                </div>
                            </div>

                            <!-- Buscador de Personal (Solo se muestra si es para personal) -->
                            <div class="md:col-span-2 relative" x-show="tipoEntidad === 'personal'" x-transition>
                                <label class="block text-slate-600 font-semibold mb-2">Buscar Personal *</label>
                                
                                <input type="hidden" name="personal_id" x-model="personalSeleccionadoId">
                                
                                <div x-show="!personalSeleccionadoId">
                                    <input type="text" x-model="busquedaPersonal" @input.debounce.300ms="buscarPersonal()" placeholder="Escribe el nombre, apellido o función del personal..." class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                    
                                    <ul x-show="resultadosPersonal.length > 0" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg max-h-60 overflow-y-auto" style="display: none;">
                                        <template x-for="persona in resultadosPersonal" :key="persona.id">
                                            <li @click="seleccionarPersonal(persona)" class="px-4 py-2 hover:bg-green-50 cursor-pointer border-b border-gray-100 last:border-0">
                                                <span class="font-semibold" x-text="persona.apellidos + ' ' + persona.nombre"></span>
                                                <span class="text-xs text-gray-500 block" x-text="persona.funcion"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <!-- Personal seleccionado -->
                                <div x-show="personalSeleccionadoId" class="bg-green-50 border border-green-200 rounded-lg p-3 flex justify-between items-center">
                                    <span class="font-bold text-green-900" x-text="personalNombre"></span>
                                    <button type="button" @click="quitarPersonal()" class="text-red-600 text-sm font-semibold">Cambiar</button>
                                </div>
                            </div>

                            <!-- Buscador de Tutores (Solo se muestra si es para un tutor) -->
                            <div class="md:col-span-2 relative" x-show="tipoEntidad === 'tutor'" x-transition>
                                <label class="block text-slate-600 font-semibold mb-2">Buscar Tutor *</label>
                                
                                <input type="hidden" name="tutor_id" x-model="tutorSeleccionadoId">
                                
                                <div x-show="!tutorSeleccionadoId">
                                    <input type="text" x-model="busquedaTutor" @input.debounce.300ms="buscarTutores()" placeholder="Escribe el nombre o apellido del tutor..." class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                    
                                    <ul x-show="resultadosTutores.length > 0" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg max-h-60 overflow-y-auto" style="display: none;">
                                        <template x-for="tutor in resultadosTutores" :key="tutor.id">
                                            <li @click="seleccionarTutor(tutor)" class="px-4 py-2 hover:bg-purple-50 cursor-pointer border-b border-gray-100 last:border-0">
                                                <span class="font-semibold" x-text="tutor.apellidos + ' ' + tutor.nombre"></span>
                                                <span class="text-xs text-gray-500 block" x-text="tutor.telefono ? 'Tel: ' + tutor.telefono : ''"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <!-- Tutor seleccionado -->
                                <div x-show="tutorSeleccionadoId" class="bg-purple-50 border border-purple-200 rounded-lg p-3 flex justify-between items-center">
                                    <span class="font-bold text-purple-900" x-text="tutorNombre"></span>
                                    <button type="button" @click="quitarTutor()" class="text-red-600 text-sm font-semibold">Cambiar</button>
                                </div>
                            </div>

                            <!-- Categoría -->
                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">Categoría *</label>
                                <select name="categoria" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                    <option value="conducta">Llamado de Atención / Conducta</option>
                                    <option value="felicitacion">Felicitación</option>
                                    <option value="participacion">Participación en Evento</option>
                                    <option value="atencion_padres">Atención a Padres</option>
                                    <option value="logro">Logro Escolar</option>
                                    <option value="infraestructura">Infraestructura</option>
                                </select>
                            </div>

                            <!-- Evidencia -->
                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">Evidencia (Foto o PDF)</label>
                                <input type="file" name="archivo_evidencia" accept="image/*,.pdf" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                                <small class="text-gray-500">Opcional. Ej. Reporte firmado o foto.</small>
                            </div>

                            <!-- Descripción -->
                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">Descripción de los hechos *</label>
                                <textarea name="descripcion" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="4" required>{{ old('descripcion') }}</textarea>
                            </div>

                            <!-- Notificar a padres -->
                            <div class="md:col-span-2 flex items-center gap-2">
                                <input type="checkbox" name="notificar_padres" value="1" class="w-4 h-4 text-blue-600 rounded">
                                <label class="text-sm text-gray-600">Mostrar esta entrada en el tablón de avisos para los padres</label>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">
                                💾 Guardar Entrada
                            </button>
                            <a href="{{ route('bitacoras.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('nuevaBitacora', () => ({
                tipoEntidad: '{{ $alumno ? 'alumno' : ($personal ? 'personal' : 'escuela') }}',
                
                // Alumno
                busquedaAlumno: '',
                resultadosAlumnos: [],
                alumnoSeleccionadoId: '{{ $alumno ? $alumno->id : '' }}',
                alumnoNombre: '{{ $alumno ? $alumno->apellidos . " " . $alumno->nombre : '' }}',
                
                // Personal
                busquedaPersonal: '',
                resultadosPersonal: [],
                personalSeleccionadoId: '{{ $personal ? $personal->id : '' }}',
                personalNombre: '{{ $personal ? $personal->apellidos . " " . $personal->nombre : '' }}',
                
                // Tutor
                busquedaTutor: '',
                resultadosTutores: [],
                tutorSeleccionadoId: '',
                tutorNombre: '',
                
                async buscarAlumnos() {
                    if (this.busquedaAlumno.length < 2) {
                        this.resultadosAlumnos = [];
                        return;
                    }
                    try {
                        const response = await fetch(`/alumnos/buscar?q=${encodeURIComponent(this.busquedaAlumno)}`);
                        this.resultadosAlumnos = await response.json();
                    } catch (error) {
                        console.error('Error:', error);
                    }
                },

                seleccionarAlumno(alumno) {
                    this.alumnoSeleccionadoId = alumno.id;
                    this.alumnoNombre = alumno.apellidos + ' ' + alumno.nombre;
                    this.busquedaAlumno = '';
                    this.resultadosAlumnos = [];
                },

                quitarAlumno() {
                    this.alumnoSeleccionadoId = '';
                    this.alumnoNombre = '';
                },

                async buscarPersonal() {
                    if (this.busquedaPersonal.length < 2) {
                        this.resultadosPersonal = [];
                        return;
                    }
                    try {
                        const response = await fetch(`/personal/buscar?q=${encodeURIComponent(this.busquedaPersonal)}`);
                        this.resultadosPersonal = await response.json();
                    } catch (error) {
                        console.error('Error:', error);
                    }
                },

                seleccionarPersonal(persona) {
                    this.personalSeleccionadoId = persona.id;
                    this.personalNombre = persona.apellidos + ' ' + persona.nombre;
                    this.busquedaPersonal = '';
                    this.resultadosPersonal = [];
                },

                quitarPersonal() {
                    this.personalSeleccionadoId = '';
                    this.personalNombre = '';
                },

                async buscarTutores() {
                    if (this.busquedaTutor.length < 2) {
                        this.resultadosTutores = [];
                        return;
                    }
                    try {
                        const response = await fetch(`/tutores/buscar?q=${encodeURIComponent(this.busquedaTutor)}`);
                        this.resultadosTutores = await response.json();
                    } catch (error) {
                        console.error('Error:', error);
                    }
                },

                seleccionarTutor(tutor) {
                    this.tutorSeleccionadoId = tutor.id;
                    this.tutorNombre = tutor.apellidos + ' ' + tutor.nombre;
                    this.busquedaTutor = '';
                    this.resultadosTutores = [];
                },

                quitarTutor() {
                    this.tutorSeleccionadoId = '';
                    this.tutorNombre = '';
                }
            }));
        });
    </script>
</x-app-layout>
