<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            👨‍👩‍👧 Listados de Tutores
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Listado por Grupo</h3>
                <form method="GET" action="{{ route('listados.tutores.print') }}" target="_blank" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Grado</label>
                        <select name="grado" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            @foreach($grupos->unique('grado') as $grupo)
                                <option value="{{ $grupo->grado }}">{{ $grupo->grado }}°</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Grupo</label>
                        <select name="grupo" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            @foreach($grupos->unique('grupo') as $grupo)
                                <option value="{{ $grupo->grupo }}">{{ $grupo->grupo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Alumnos</label>
                        <select name="filtro" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="todos">Todos</option>
                            <option value="regulares">Solo Regulares</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tipo de Lista</label>
                        <select name="tipo_lista" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="todos">Completo (Padres y Tutores)</option>
                            <option value="responsables">Solo Responsables (Juntas)</option>
                        </select>
                    </div>
                    <div class="flex items-end md:col-span-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-xl font-medium transition active:scale-95 w-full">
                            🖨️ Imprimir Lista de Grupo
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Listado General de Tutores</h3>
                <p class="text-sm text-slate-600 mb-4">Genera un listado con todos los tutores de la escuela. Si un tutor tiene varios hijos, aparecerá solo una vez (en el grupo de su hijo mayor).</p>

                <form method="GET" action="{{ route('listados.tutores.general') }}" target="_blank" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Filtrar Alumnos</label>
                        <select name="filtro" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="todos">Todos los inscritos</option>
                            <option value="regulares">Solo Alumnos Regulares</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tipo de Lista</label>
                        <select name="tipo_lista" class="w-full border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="todos">Completo (Padres y Tutores)</option>
                            <option value="responsables">Solo Responsables (Juntas)</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-xl font-medium transition active:scale-95 w-full">
                            🖨️ Imprimir Listado General
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>