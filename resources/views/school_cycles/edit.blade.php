<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Ciclo Escolar
            </h2>
            <a href="{{ route('ciclos-escolares.index') }}" class="text-gray-600 hover:text-gray-900 text-sm font-semibold">← Volver</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Editar: {{ $ciclo->nombre }}</h3>
                </div>

                <form method="POST" action="{{ route('ciclos-escolares.update', $ciclo) }}">
                    @csrf
                    @method('PUT')

                    <div class="px-6 py-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Ciclo *</label>
                                <input type="text" name="nombre" value="{{ old('nombre', $ciclo->nombre) }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
                                <textarea name="observaciones" rows="3"
                                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('observaciones', $ciclo->observaciones) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Inicio *</label>
                                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $ciclo->fecha_inicio) }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Fin *</label>
                                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $ciclo->fecha_fin) }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required>
                            </div>

                            <div class="md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="activo" value="1" {{ old('activo', $ciclo->activo ? '1' : '') ? 'checked' : '' }}
                                           class="rounded text-blue-600 focus:ring-blue-500 h-5 w-5">
                                    <label class="ml-2 text-sm text-gray-600">
                                        Marcar como ciclo activo (se desactivará el actual)
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Solo un ciclo puede estar activo a la vez.</p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('ciclos-escolares.index') }}" class="text-gray-600 hover:text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-100">Cancelar</a>
                            <button type="submit" class="ml-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                                Actualizar Ciclo
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>