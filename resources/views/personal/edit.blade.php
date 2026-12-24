<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('personal.index'), 'label' => 'Personal'],
        ['label' => 'Editar Personal'],
    ]" />
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-slate-900">
            ✏️ Editar Personal: {{ $personal->apellidos }} {{ $personal->nombre }}
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('personal.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                ← Volver al listado
            </a>
            <a href="{{ route("personal.show", $personal->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg">
                Ver Ficha
            </a>
        </div>
    </div>
</x-slot>
    <div class="py-12"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden"><div class="p-6 text-slate-900">
        @if($errors->any())<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif

                    <!-- CAPTURA DE FOTO -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            📸 Captura de Fotografía
                        </h4>
                        <div class="bg-slate-50 rounded-xl p-4 border border-gray-200">
                            @can('crear personal')
                                <div data-upload-url="{{ route('personal.subirFoto', $personal->id) }}" data-csrf-token="{{ csrf_token() }}">
                            <x-camera-capture />
                        </div>
                            @else
                                <div class="text-center py-4 text-gray-500">
                                    <p>No tienes permisos para capturar fotografías.</p>
                                </div>
                            @endcan
                        </div>
                    </div>

                    <!-- Foto actual -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            📸 Foto Actual
                        </h4>
                        <div class="bg-slate-50 rounded-xl p-4 border border-gray-200">
                            @if($personal->foto_url)
                                <div class="flex items-center gap-4">
                                    <img src="{{ $personal->foto_url }}" alt="Foto actual" class="h-24 w-24 object-cover border rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Foto registrada</p>
                                        <p class="text-xs text-gray-500">Subir nueva foto reemplazará la actual</p>
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-gray-500">No hay foto registrada</p>
                            @endif
                        </div>
                    </div>

        <form action="{{ route("personal.update", $personal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method("PUT")
        <div class="mb-6"><h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📋 Datos Personales</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-slate-600 font-semibold mb-2">Nombre(s) *</label><input type="text" name="nombre" value="{{ old("nombre", $personal->nombre) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Apellidos *</label><input type="text" name="apellidos" value="{{ old("apellidos", $personal->apellidos) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required></div>
            <div><label class="block text-slate-600 font-semibold mb-2">CURP *</label><input type="text" name="curp" value="{{ old("curp", $personal->curp) }}" maxlength="18" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition font-mono" required></div>
            <div><label class="block text-slate-600 font-semibold mb-2">RFC *</label><input type="text" name="rfc" value="{{ old("rfc", $personal->rfc) }}" maxlength="13" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition font-mono" required></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">💼 Datos Laborales</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-slate-600 font-semibold mb-2">Función *</label><select name="funcion" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>@foreach(\App\Models\Personal::getFunciones() as $f)<option value="{{$f}}" {{old("funcion", $personal->funcion)==$f?"selected":""}}>{{$f}}</option>@endforeach</select></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Clave Presupuestal</label><input type="text" name="clave_presupuestal" value="{{ old("clave_presupuestal", $personal->clave_presupuestal) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Sostenimiento *</label><select name="sostenimiento" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required><option value="Federal" {{old("sostenimiento", $personal->sostenimiento)=="Federal"?"selected":""}}>Federal</option><option value="Estatal" {{old("sostenimiento", $personal->sostenimiento)=="Estatal"?"selected":""}}>Estatal</option><option value="Municipal" {{old("sostenimiento", $personal->sostenimiento)=="Municipal"?"selected":""}}>Municipal</option><option value="Particular" {{old("sostenimiento", $personal->sostenimiento)=="Particular"?"selected":""}}>Particular</option></select></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Fecha Ingreso al Servicio</label><input type="date" name="fecha_ingreso_servicio" value="{{ old("fecha_ingreso_servicio", $personal->fecha_ingreso_servicio) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Fecha Ingreso a la Zona</label><input type="date" name="fecha_ingreso_zona" value="{{ old("fecha_ingreso_zona", $personal->fecha_ingreso_zona) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Fecha Ingreso a la Escuela</label><input type="date" name="fecha_ingreso_escuela" value="{{ old("fecha_ingreso_escuela", $personal->fecha_ingreso_escuela) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Estatus *</label><select name="estatus" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required><option value="Activo" {{old("estatus", $personal->estatus)=="Activo"?"selected":""}}>Activo</option><option value="Baja" {{old("estatus", $personal->estatus)=="Baja"?"selected":""}}>Baja</option><option value="Licencia" {{old("estatus", $personal->estatus)=="Licencia"?"selected":""}}>Licencia</option><option value="Comisión" {{old("estatus", $personal->estatus)=="Comisión"?"selected":""}}>Comisión</option><option value="Jubilado" {{old("estatus", $personal->estatus)=="Jubilado"?"selected":""}}>Jubilado</option></select></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Tipo de Plaza *</label><select name="tipo_plaza" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required><option value="Base" {{old("tipo_plaza", $personal->tipo_plaza)=="Base"?"selected":""}}>Base</option><option value="Interino" {{old("tipo_plaza", $personal->tipo_plaza)=="Interino"?"selected":""}}>Interino</option><option value="Contrato" {{old("tipo_plaza", $personal->tipo_plaza)=="Contrato"?"selected":""}}>Contrato</option><option value="Honorarios" {{old("tipo_plaza", $personal->tipo_plaza)=="Honorarios"?"selected":""}}>Honorarios</option><option value="Supernumerario" {{old("tipo_plaza", $personal->tipo_plaza)=="Supernumerario"?"selected":""}}>Supernumerario</option></select></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Turno *</label><select name="turno" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required><option value="Matutino" {{old("turno", $personal->turno)=="Matutino"?"selected":""}}>Matutino</option><option value="Vespertino" {{old("turno", $personal->turno)=="Vespertino"?"selected":""}}>Vespertino</option><option value="Ambos" {{old("turno", $personal->turno)=="Ambos"?"selected":""}}>Ambos</option></select></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">👤 Usuario del Sistema</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-slate-600 font-semibold mb-2">Correo Electrónico</label><input type="email" name="email" value="{{ old("email", $personal->user->email ?? "") }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Nueva Contraseña (dejar vacío para no cambiar)</label><input type="password" name="password" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Confirmar Contraseña</label><input type="password" name="password_confirmation" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
            <div><label class="block text-slate-600 font-semibold mb-2">Rol</label><select name="rol" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"><option value="">Seleccionar</option>@foreach($roles as $r)<option value="{{$r}}" {{old("rol", $personal->user ? ($personal->user->roles->first()->name ?? "") : "")==$r?"selected":""}}>{{$r}}</option>@endforeach</select></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">📝 Observaciones</h3><textarea name="observaciones" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" rows="3">{{ old("observaciones", $personal->observaciones) }}</textarea></div>
        <div class="flex gap-3"><button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">💾 Actualizar Personal</button><a href="{{ route("personal.index") }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">Cancelar</a></div>
        </form></div></div></div></div>
</x-app-layout>