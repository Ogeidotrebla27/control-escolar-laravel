<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('personal.index'), 'label' => 'Personal'],
        ['label' => 'Nuevo Personal'],
    ]" />
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ➕ Nuevo Personal
        </h2>
        <a href="{{ route('personal.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
            ← Volver al listado
        </a>
    </div>
</x-slot>
    <div class="py-12"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6 text-gray-900">
        @if($errors->any())<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
        <form action="{{ route("personal.store") }}" method="POST">@csrf
        <div class="mb-6"><h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">📋 Datos Personales</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-gray-700 font-semibold mb-2">Nombre(s) *</label><input type="text" name="nombre" value="{{ old("nombre") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" required></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Apellidos *</label><input type="text" name="apellidos" value="{{ old("apellidos") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2" required></div>
            <div><label class="block text-gray-700 font-semibold mb-2">CURP *</label><input type="text" name="curp" value="{{ old("curp") }}" maxlength="18" class="w-full border border-gray-300 rounded-lg px-4 py-2 font-mono" required></div>
            <div><label class="block text-gray-700 font-semibold mb-2">RFC *</label><input type="text" name="rfc" value="{{ old("rfc") }}" maxlength="13" class="w-full border border-gray-300 rounded-lg px-4 py-2 font-mono" required></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">💼 Datos Laborales</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-gray-700 font-semibold mb-2">Función *</label><select name="funcion" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>@foreach(\App\Models\Personal::getFunciones() as $f)<option value="{{$f}}" {{old("funcion")==$f?"selected":""}}>{{$f}}</option>@endforeach</select></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Clave Presupuestal</label><input type="text" name="clave_presupuestal" value="{{ old("clave_presupuestal") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Sostenimiento *</label><select name="sostenimiento" class="w-full border border-gray-300 rounded-lg px-4 py-2" required><option value="">Seleccionar</option><option value="Federal" {{old("sostenimiento")=="Federal"?"selected":""}}>Federal</option><option value="Estatal" {{old("sostenimiento")=="Estatal"?"selected":""}}>Estatal</option><option value="Municipal" {{old("sostenimiento")=="Municipal"?"selected":""}}>Municipal</option><option value="Particular" {{old("sostenimiento")=="Particular"?"selected":""}}>Particular</option></select></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Fecha Ingreso al Servicio</label><input type="date" name="fecha_ingreso_servicio" value="{{ old("fecha_ingreso_servicio") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Fecha Ingreso a la Zona</label><input type="date" name="fecha_ingreso_zona" value="{{ old("fecha_ingreso_zona") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Fecha Ingreso a la Escuela</label><input type="date" name="fecha_ingreso_escuela" value="{{ old("fecha_ingreso_escuela") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Estatus *</label><select name="estatus" class="w-full border border-gray-300 rounded-lg px-4 py-2" required><option value="Activo" {{old("estatus")=="Activo"?"selected":""}}>Activo</option><option value="Baja" {{old("estatus")=="Baja"?"selected":""}}>Baja</option><option value="Licencia" {{old("estatus")=="Licencia"?"selected":""}}>Licencia</option><option value="Comisión" {{old("estatus")=="Comisión"?"selected":""}}>Comisión</option><option value="Jubilado" {{old("estatus")=="Jubilado"?"selected":""}}>Jubilado</option></select></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Tipo de Plaza *</label><select name="tipo_plaza" class="w-full border border-gray-300 rounded-lg px-4 py-2" required><option value="Base" {{old("tipo_plaza")=="Base"?"selected":""}}>Base</option><option value="Interino" {{old("tipo_plaza")=="Interino"?"selected":""}}>Interino</option><option value="Contrato" {{old("tipo_plaza")=="Contrato"?"selected":""}}>Contrato</option><option value="Honorarios" {{old("tipo_plaza")=="Honorarios"?"selected":""}}>Honorarios</option><option value="Supernumerario" {{old("tipo_plaza")=="Supernumerario"?"selected":""}}>Supernumerario</option></select></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Turno *</label><select name="turno" class="w-full border border-gray-300 rounded-lg px-4 py-2" required><option value="Matutino" {{old("turno")=="Matutino"?"selected":""}}>Matutino</option><option value="Vespertino" {{old("turno")=="Vespertino"?"selected":""}}>Vespertino</option><option value="Ambos" {{old("turno")=="Ambos"?"selected":""}}>Ambos</option></select></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">👤 Usuario del Sistema (Opcional)</h3><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="block text-gray-700 font-semibold mb-2">Correo Electrónico</label><input type="email" name="email" value="{{ old("email") }}" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Contraseña</label><input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña</label><input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded-lg px-4 py-2"></div>
            <div><label class="block text-gray-700 font-semibold mb-2">Rol</label><select name="rol" class="w-full border border-gray-300 rounded-lg px-4 py-2"><option value="">Seleccionar</option>@foreach($roles as $r)<option value="{{$r}}" {{old("rol")==$r?"selected":""}}>{{$r}}</option>@endforeach</select></div>
        </div></div>
        <div class="mb-6"><h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">📝 Observaciones</h3><textarea name="observaciones" class="w-full border border-gray-300 rounded-lg px-4 py-2" rows="3">{{ old("observaciones") }}</textarea></div>
        <div class="flex gap-3"><button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">💾 Guardar Personal</button><a href="{{ route("personal.index") }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Cancelar</a></div>
        </form></div></div></div></div></x-app-layout>