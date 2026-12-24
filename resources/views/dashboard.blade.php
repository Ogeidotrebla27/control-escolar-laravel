<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['url' => route('dashboard'), 'label' => 'Inicio'],
            ['label' => 'Panel de Control'],
        ]" />

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                📊 Panel de Control
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @can('ver reportes')
                @role('Administrador|Director|Administrativo')
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Estadísticas Generales</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Total Alumnos</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalAlumnos }}</p>
                        </div>
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Regulares</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalRegulares }}</p>
                        </div>
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Irregulares</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalIrregulares }}</p>
                        </div>
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Bajas</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalBajas }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Otros Datos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Tutores</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalTutores }}</p>
                        </div>
                        <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-4">
                            <p class="text-xs text-slate-600 uppercase font-medium">Personal</p>
                            <p class="text-xl font-bold text-slate-900">{{ $totalPersonal }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm p-5 mb-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Accesos Rápidos</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <a href="{{ route('alumnos.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            👥 Alumnos
                        </a>
                        <a href="{{ route('evaluaciones.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            📊 Calificaciones
                        </a>
                        <a href="{{ route('bitacoras.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            📓 Bitácora
                        </a>
                        <a href="{{ route('tutores.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            👨‍👩‍👧‍👦 Tutores
                        </a>
                        <a href="{{ route('personal.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            👔 Personal
                        </a>
                        @if(auth()->user()->can('ver escaneo') || auth()->user()->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Docente']))
                        <a href="{{ route('escaner') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            📷 Escáner QR
                        </a>
                        @endif
                        @role('Administrador')
                        <a href="{{ route('ciclos-escolares.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 text-center">
                            📅 Ciclos
                        </a>
                        @endrole
                    </div>
                </div>
                @endrole
            @endcan

            @role('Docente')
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
                <h4 class="font-bold text-slate-900 mb-2">Acceso Docente</h4>
                <p class="text-sm text-slate-600 mb-3">
                    No hay estadísticas generales disponibles para docentes. Acceda al módulo de evaluaciones para capturar y consultar calificaciones.
                </p>
                <a href="{{ route('evaluaciones.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 rounded-xl font-medium transition active:scale-95 inline-block">
                    Ir a Evaluaciones
                </a>
            </div>
            @endrole

            @role('PAAE')
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-6 mb-6">
                <h4 class="font-bold text-slate-900 mb-2">Acceso PAAE</h4>
                <p class="text-sm text-slate-600 mb-3">
                    El personal PAAE no tiene acceso a estadísticas académicas.
                </p>
            </div>
            @endrole

        </div>
    </div>
</x-app-layout>
