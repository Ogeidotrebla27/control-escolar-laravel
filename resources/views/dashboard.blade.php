<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Panel de Control
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @can('ver reportes')
                @role('Administrador|Director|Administrativo')
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Estadísticas Generales</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Total Alumnos</p>
                            <p class="text-xl font-bold text-gray-900">{{ $totalAlumnos }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Regulares</p>
                            <p class="text-xl font-bold text-green-600">{{ $totalRegulares }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Irregulares</p>
                            <p class="text-xl font-bold text-yellow-600">{{ $totalIrregulares }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Bajas</p>
                            <p class="text-xl font-bold text-red-600">{{ $totalBajas }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Otros Datos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Tutores</p>
                            <p class="text-xl font-bold text-indigo-600">{{ $totalTutores }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow p-3 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium">Personal</p>
                            <p class="text-xl font-bold text-purple-600">{{ $totalPersonal }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-5 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Accesos Rápidos</h3>
                    <div class="flex gap-3 flex-wrap">
                        <a href="{{ route('alumnos.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">👥 Alumnos</a>
                        <a href="{{ route('evaluaciones.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">📊 Calificaciones</a>
                        <a href="{{ route('bitacoras.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">📓 Bitácora</a>
                        <a href="{{ route('tutores.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">👨‍👩‍👧‍👦 Tutores</a>
                        <a href="{{ route('personal.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">👔 Personal</a>
                        @if(auth()->user()->can('ver escaneo') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']))
                        <a href="{{ route('escaner') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">📷 Escáner QR</a>
                        @endif
                        @role('Administrador')
                        <a href="{{ route('ciclos-escolares.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">📅 Ciclos</a>
                        @endrole
                    </div>
                </div>
                @endrole
            @endcan

            @role('Docente')
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h4 class="font-bold text-indigo-900 mb-2">Acceso Docente</h4>
                <p class="text-sm text-indigo-700 mb-3">
                    No hay estadísticas generales disponibles para docentes. Acceda al módulo de evaluaciones para capturar y consultar calificaciones.
                </p>
                <a href="{{ route('evaluaciones.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold inline-block">
                    Ir a Evaluaciones
                </a>
            </div>
            @endrole

            @role('PAAE')
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                <h4 class="font-bold text-gray-900 mb-2">Acceso PAAE</h4>
                <p class="text-sm text-gray-600 mb-3">
                    El personal PAAE no tiene acceso a estadísticas académicas.
                </p>
            </div>
            @endrole

        </div>
    </div>
</x-app-layout>
