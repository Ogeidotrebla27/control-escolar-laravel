<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center no-print">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">📖 Detalle de Entrada de Bitácora</h2>
            <div class="flex gap-2">
                <a href="{{ route('bitacoras.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition active:scale-95 no-print">← Volver al Listado</a>
                <button onclick="window.print()" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-xl transition active:scale-95 no-print">🖨️ Imprimir / Guardar PDF</button>
            </div>
        </div>
    </x-slot>

    <div class="py-2 px-1 no-print">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-3 text-sm">{{ session('success') }}</div>
        @endif
    </div>

    {{-- CONTENIDO PRINCIPAL - SIN WRAPPER EXTRA --}}
    <div id="bitacora-print-content" class="bitacora-print-content" style="font-family: 'Courier New', Courier, monospace; font-size: 11px; line-height: 1.4;">
        {{-- ============ HEADER OFICIAL ============ --}}
        <div class="p-4 border-b-2 border-gray-800 mb-3">
            {{-- Logo a la izquierda + datos escuela a la derecha --}}
            <div class="flex flex-col md:flex-row md:items-start gap-4 mb-3">
                {{-- LOGO IZQUIERDA --}}
                <div class="flex-shrink-0 text-center md:text-left w-full md:w-auto">
                    @if($config->logo)
                        <img src="{{ asset($config->logo) }}" alt="Logo" class="h-16 w-auto max-w-[120px] mx-auto md:mx-0">
                    @endif
                </div>
                {{-- DATOS ESCUELA DERECHA --}}
                <div class="flex-1 min-w-0 text-left">
                    <h3 class="text-lg font-bold uppercase tracking-wide">Bitacora Escolar Oficial</h3>
                    <p class="font-medium">{{ $config->nombre_escuela ?? 'Escuela' }}</p>
                    <div class="text-xs mt-2 border-t border-gray-300 pt-2 space-y-1">
                        <p><strong>CCT:</strong> {{ $config->clave_centro_trabajo ?? 'N/A' }}</p>
                        <p><strong>Zona:</strong> {{ $config->zona_escolar ?? 'N/A' }} | <strong>Sector:</strong> {{ $config->sector_educativo ?? 'N/A' }}</p>
                        <p><strong>Direcciu00f3n:</strong> {{ $config->direccion ?? 'N/A' }}</p>
                        <p><strong>Tel:</strong> {{ $config->telefono ?? 'N/A' }} | <strong>Email:</strong> {{ $config->email ?? 'N/A' }}</p>
                        <p><strong>Director:</strong> {{ $config->director_nombre ?? 'N/A' }} | <strong>Cedula:</strong> {{ $config->director_cedula ?? 'N/A' }}</p>
                        <p><strong>Ciclo:</strong> {{ $config->ciclo_actual ?? \App\Models\Configuracion::generarCicloEscolar() }}</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs border-t border-gray-300 pt-2">
                <div><span class="font-bold">FOLIO:</span> {{ $bitacora->id }}</div>
                <div><span class="font-bold">FECHA/HORA:</span> {{ $bitacora->created_at->format('d/m/Y H:i:s') }}</div>
                <div><span class="font-bold">CATEGORÍA:</span> {{ strtoupper(str_replace('_', ' ', $bitacora->categoria)) }}</div>
                <div><span class="font-bold">ORIGEN:</span> {{ strtoupper($bitacora->origen) }}</div>
                <div class="md:col-span-2"><span class="font-bold">REGISTRADO POR:</span> {{ $bitacora->user->name ?? 'SISTEMA' }} (ID: {{ $bitacora->user_id }})</div>
                <div class="md:col-span-2"><span class="font-bold">ENTIDAD:</span> 
                    @if($bitacora->entidad)
                        @if($bitacora->entidad_type == 'App\\Models\\Alumno')
                            ALUMNO: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }} | MATRÍCULA: {{ $bitacora->entidad->matricula }} | GRUPO: {{ $bitacora->entidad->grado }}°{{ $bitacora->entidad->grupo }}
                        @elseif($bitacora->entidad_type == 'App\\Models\\Personal')
                            PERSONAL: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }} | FUNCIÓN: {{ $bitacora->entidad->funcion }}
                        @elseif($bitacora->entidad_type == 'App\\Models\\Tutor')
                            TUTOR: {{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }}
                        @else
                            {{ $bitacora->entidad_type }}
                        @endif
                    @else
                        EVENTO GENERAL DE LA ESCUELA
                    @endif
                </div>
            </div>
        </div>

        {{-- ============ CUERPO: DESCRIPCIÓN ============ --}}
        <div class="p-4 mb-3 border-b border-gray-300">
            <div class="font-bold uppercase border-b border-gray-400 pb-1 mb-2">hechos relatados</div>
            <div class="bg-gray-50 p-3 border border-gray-300 min-h-[120px] whitespace-pre-wrap text-sm leading-relaxed">
{{ nl2br(e($bitacora->descripcion)) }}
            </div>
        </div>

        {{-- ============ EVIDENCIA (compacta) ============ --}}
        @if($bitacora->archivo_evidencia)
        <div class="p-4 mb-3 border-b border-gray-300">
            <div class="font-bold uppercase border-b border-gray-400 pb-1 mb-2">evidencia adjunta</div>
            <div class="text-sm">
                @if(in_array(strtolower(pathinfo($bitacora->archivo_evidencia, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']))
                    <img src="{{ asset($bitacora->archivo_evidencia) }}" alt="Evidencia" class="max-h-32 border border-gray-400">
                @else
                    <a href="{{ asset($bitacora->archivo_evidencia) }}" target="_blank" class="underline text-blue-600 hover:text-blue-800">📄 {{ basename($bitacora->archivo_evidencia) }}</a>
                @endif
            </div>
        </div>
        @endif

        {{-- ============ FIRMAS ============ --}}
        <div class="p-3 mb-2">
            <div class="font-bold uppercase border-b border-gray-400 pb-1 mb-2 text-center text-xs">firmas de conformidad</div>
            <div class="firmas-grid">
                {{-- FIRMA 1: Capturó --}}
                <div class="firma-col text-center">
                    <div class="border-t border-gray-600 pt-1 min-h-[40px] flex flex-col justify-end">
                        <div class="font-bold text-[9px]">{{ $bitacora->user->name ?? 'SISTEMA' }}</div>
                        <div class="text-[8px] text-gray-500">ELABORÓ / CAPTURÓ</div>
                        <div class="text-[8px] text-gray-400">Director / Administrativo</div>
                    </div>
                </div>

                {{-- FIRMA 2: Alumno (solo si es alumno) --}}
                @if($bitacora->entidad_type == 'App\\Models\\Alumno' && $bitacora->entidad)
                <div class="firma-col text-center">
                    <div class="border-t border-gray-600 pt-1 min-h-[40px] flex flex-col justify-end">
                        <div class="font-bold text-[9px]">{{ $bitacora->entidad->apellidos }} {{ $bitacora->entidad->nombre }}</div>
                        <div class="text-[8px] text-gray-500">ALUMNO</div>
                        <div class="text-[8px] text-gray-400">{{ $bitacora->entidad->grado }}°{{ $bitacora->entidad->grupo }} | Mat: {{ $bitacora->entidad->matricula }}</div>
                    </div>
                </div>
                @else
                <div class="firma-col text-center hidden-print"></div>
                @endif

                {{-- FIRMA 3: Tutor --}}
                <div class="firma-col text-center">
                    <div class="border-t border-gray-600 pt-1 min-h-[40px] flex flex-col justify-end">
                        @if($tutorResponsable)
                            <div class="font-bold text-[9px]">{{ $tutorResponsable->apellidos }} {{ $tutorResponsable->nombre }}</div>
                            <div class="text-[8px] text-gray-500">TUTOR DEL ALUMNO</div>
                        @else
                            <div class="text-gray-400 italic text-[8px]">NO APLICA / NO DISPONIBLE</div>
                        @endif
                    </div>
                </div>

                {{-- FIRMA 4: Director --}}
                <div class="firma-col text-center">
                    <div class="border-t border-gray-600 pt-1 min-h-[40px] flex flex-col justify-end">
                        @if($config->director_nombre)
                            <div class="font-bold text-[9px]">{{ $config->director_nombre }}</div>
                            <div class="text-[8px] text-gray-500">DIRECTOR(A) DE LA ESCUELA</div>
                        @else
                            <div class="text-gray-400 italic text-[8px]">DIRECTOR (NO CONFIGURADO)</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ PIE DE PÁGINA ============ --}}
        <div class="p-4 border-t border-gray-400 text-center text-[9px] text-gray-500">
            <p>DOCUMENTO GENERADO AUTOMÁTICAMENTE EL {{ now()->format('d/m/Y H:i:s') }} | BITÁCORA ID: {{ $bitacora->id }} | CATEGORÍA: {{ strtoupper($bitacora->categoria) }} | ORIGEN: {{ strtoupper($bitacora->origen) }}</p>
            <p>ESTE DOCUMENTO ES PARTE DEL EXPEDIENTE OFICIAL DE LA INSTITUCIÓN</p>
        </div>
    </div>

    <style>
        /* ===== PANTALLA: contenedor centrado ancho carta ===== */
        .bitacora-print-content {
            max-width: 8.5in; /* ancho carta */
            margin: 0 auto;
            padding: 0 15px;
        }

        /* ===== IMPRESIÓN: ocultar TODO el layout, solo mostrar contenido ===== */
        @media print {
            /* Ocultar layout completo (navbar, sidebar, header slot, etc.) */
            .app-layout, 
            .layout-wrapper,
            [class*="layout"],
            header,
            nav,
            aside,
            .no-print,
            button,
            a[href*="bitacoras.index"],
            .fixed,
            .sticky { 
                display: none !important; 
                visibility: hidden !important;
                height: 0 !important;
                width: 0 !important;
                overflow: hidden !important;
            }

            /* Mostrar SOLO nuestro contenido */
            #bitacora-print-content,
            .bitacora-print-content {
                display: block !important;
                visibility: visible !important;
                position: static !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 10.5px !important;
                line-height: 1.35 !important;
            }

            /* Página carta con márgenes mínimos */
            @page { 
                size: letter; 
                margin: 10mm 8mm; 
            }

            body { 
                background: white !important; 
                font-size: 10.5px !important; 
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Quitar sombras, bordes redondeados, fondos */
            .bg-white, .bg-gray-50, .bg-gray-100 { 
                background: white !important; 
                box-shadow: none !important; 
                border-radius: 0 !important; 
            }
            .border { border-color: #999 !important; }
            .bg-gray-50 { background: #f0f0f0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

            /* Grid de firmas FORZADO en impresión */
            .firmas-grid {
                display: grid !important;
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 4px !important;
            }
            .firma-col { 
                display: block !important; 
                width: 100% !important; 
                min-width: 0 !important;
            }
            .hidden-print { display: none !important; }

            img { max-width: 100% !important; page-break-inside: avoid; }
            .grid, .firmas-grid { page-break-inside: avoid; }

            /* ===== HEADER: Logo a la izquierda en impresión ===== */
            .bitacora-print-content > div:first-child .flex {
                display: flex !important;
                flex-direction: row !important;
                align-items: flex-start !important;
                gap: 12px !important;
            }
            .bitacora-print-content > div:first-child .flex-shrink-0 {
                flex: 0 0 auto !important;
                width: auto !important;
                max-width: 100px !important;
            }
            .bitacora-print-content > div:first-child .flex-1 {
                flex: 1 1 auto !important;
                min-width: 0 !important;
            }
            .bitacora-print-content > div:first-child img {
                max-height: 70px !important;
                width: auto !important;
                max-width: 100px !important;
            }
        }

        /* ===== PANTALLA: grid de firmas visible ===== */
        .firmas-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        .firma-col { min-width: 0; }
        .hidden-print { display: none; }
    </style>
</x-app-layout>
