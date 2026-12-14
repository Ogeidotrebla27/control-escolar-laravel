<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📅 Ciclos Escolares
            </h2>
            <a href="{{ route('ciclos-escolares.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                + Nuevo Ciclo
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Lista de Ciclos Escolares</h3>
                    <p class="text-sm text-gray-500">Solo un ciclo puede estar activo a la vez.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periodo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($ciclos as $ciclo)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $ciclo->nombre }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $ciclo->fecha_inicio->format('d/m/Y') }} al {{ $ciclo->fecha_fin->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($ciclo->activo)
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                ACTIVO
                                            </span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-500">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if(!$ciclo->activo)
                                            <form action="{{ route('ciclos-escolares.activar', $ciclo) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium" onclick="return confirm('¿Activar este ciclo escolar? Se desactivará el actual.')">
                                                    Activar
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('ciclos-escolares.edit', $ciclo) }}" class="text-yellow-600 hover:text-yellow-900 text-sm font-medium ml-4">Editar</a>

                                        @if(!$ciclo->activo)
                                            <form action="{{ route('ciclos-escolares.destroy', $ciclo) }}" method="POST" class="inline ml-4">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium" onclick="return confirm('¿Eliminar este ciclo escolar?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No hay ciclos escolares registrados.</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>