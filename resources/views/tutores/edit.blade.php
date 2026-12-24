<x-app-layout>
    <x-slot name="header">
    <x-breadcrumbs :items="[
        ['url' => route('dashboard'), 'label' => 'Inicio'],
        ['url' => route('tutores.index'), 'label' => 'Tutores'],
        ['label' => 'Editar Tutor'],
    ]" />
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            ✏️ Editar Tutor
        </h2>
        <a href="{{ route('tutores.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95">
            ← Volver al listado
        </a>
    </div>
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

                    <form action="{{ route('tutores.update', $tutor->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">Nombre(s) *</label>
                                <input type="text" name="nombre" value="{{ old('nombre', $tutor->nombre) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">Apellidos *</label>
                                <input type="text" name="apellidos" value="{{ old('apellidos', $tutor->apellidos) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                            </div>

                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">CURP *</label>
                                <input type="text" name="curp" value="{{ old('curp', $tutor->curp) }}" maxlength="18" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition font-mono" required>
                            </div>

                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">Teléfono</label>
                                <input type="text" name="telefono" value="{{ old('telefono', $tutor->telefono) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">Correo Electrónico</label>
                                <input type="email" name="email" value="{{ old('email', $tutor->email) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-slate-600 font-semibold mb-2">Dirección</label>
                                <input type="text" name="direccion" value="{{ old('direccion', $tutor->direccion) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>

                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">Ocupación</label>
                                <input type="text" name="ocupacion" value="{{ old('ocupacion', $tutor->ocupacion) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>

                            <div>
                                <label class="block text-slate-600 font-semibold mb-2">Lugar de Trabajo</label>
                                <input type="text" name="lugar_trabajo" value="{{ old('lugar_trabajo', $tutor->lugar_trabajo) }}" class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">
                                💾 Actualizar Tutor
                            </button>
                            <a href="{{ route('tutores.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-xl transition active:scale-95">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
