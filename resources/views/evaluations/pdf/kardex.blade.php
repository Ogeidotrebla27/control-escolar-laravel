<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Kardex - {{ $alumno->matricula }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        @page { 
            size: letter portrait; 
            margin: 18mm 15mm 15mm 15mm; 
            @bottom-center { content: "Página " counter(page) " de " counter(pages); font-size: 7pt; color: #666; }
        }
        
        body { 
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif; 
            font-size: 8pt; 
            color: #222; 
            line-height: 1.3; 
            background: #fff; 
        }
        
        .page { padding: 10px; }
        
        /* HEADER OFICIAL - TABLA PARA LOGO Y DATOS EN PARALELO (DOMTDF compatible) */
        .header {
            border-bottom: 2px solid #1B2A4A;
            padding-bottom: 6px;
            margin-bottom: 10px;
            width: 100%;
        }
        
        .header table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .header td {
            vertical-align: top;
            padding: 0;
        }
        
        .header td.logo-cell {
            width: 55px;
            padding-right: 10px;
        }
        
        .header td.logo-cell img {
            max-height: 45px;
            width: auto;
            height: auto;
        }
        
        .header td.info-cell {
            width: 100%;
        }
        
        .header h1 {
            font-size: 12pt;
            font-weight: 700;
            color: #1B2A4A;
            margin: 0 0 3px 0;
            text-transform: uppercase;
        }
        
        .header .subtitulo {
            font-size: 9pt;
            color: #666;
            margin-bottom: 3px;
        }
        
        .header .datos {
            font-size: 7.5pt;
            color: #333;
            line-height: 1.4;
        }
        
        .header .datos div {
            margin-bottom: 1px;
        }
        
        .header .datos span { 
            font-weight: 700; 
            color: #1B2A4A;
            display: inline-block; 
            width: 75px;
        }
        
        /* TABLA DE CALIFICACIONES */
        .tabla-ciclo {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            page-break-inside: auto;
        }
        
        .tabla-ciclo thead { display: table-header-group; }
        .tabla-ciclo tbody { display: table-row-group; }
        
        .tabla-ciclo th,
        .tabla-ciclo td {
            border: 1px solid #ccc;
            padding: 3px 5px;
            font-size: 7.5pt;
            vertical-align: top;
        }
        
        .tabla-ciclo th {
            background: #1B2A4A;
            color: white;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
        }
        
        .tabla-ciclo td.campo {
            font-weight: 600;
            text-align: left;
            background: #f9f9f9;
        }
        
        .tabla-ciclo td.periodo {
            text-align: center;
        }
        
        .tabla-ciclo td.promedio {
            text-align: center;
            font-weight: 700;
            background: #e8f0fe;
            color: #1B2A4A;
        }
        
        .tabla-ciclo td.obs {
            font-size: 7pt;
            color: #555;
        }
        
        .tabla-ciclo tr.promedio-general {
            background: #e8f0fe;
            font-weight: 700;
        }
        
        .tabla-ciclo tr.promedio-general td {
            background: #e8f0fe;
            color: #1B2A4A;
        }
        
        .aprobado { color: #2e7d32; }
        .reprobado { color: #c62828; }
        
        /* TÍTULO DE CICLO */
        .ciclo-titulo {
            background: #1B2A4A;
            color: white;
            padding: 4px 8px;
            font-size: 8.5pt;
            font-weight: 700;
            margin-top: 10px;
            margin-bottom: 3px;
        }
        
        /* PIE DE PÁGINA */
        .firmas {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        
        .firma {
            text-align: center;
            width: 30%;
        }
        
        .firma .linea {
            border-top: 1px solid #1B2A4A;
            width: 100%;
            margin: 35px auto 5px;
        }
        
        .firma .nombre { font-size: 8pt; font-weight: 700; color: #1B2A4A; }
        .firma .cargo { font-size: 7pt; color: #666; }
        
        .pie {
            margin-top: 15px;
            padding-top: 6px;
            border-top: 1px solid #999;
            font-size: 6.5pt;
            color: #666;
            text-align: center;
        }
        
        /* UTILIDADES */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: 700; }
        .text-blue { color: #1B2A4A; }
        .text-green { color: #2e7d32; }
        .text-red { color: #c62828; }
    </style>
</head>
<body>
    <div class="page">
        <!-- HEADER - LOGO A LA IZQUIERDA, DATOS A LA DERECHA (TABLA PARA DOMTDF) -->
        <div class="header">
            <table>
                <tr>
                    <td class="logo-cell">
                        @if($config->logo && file_exists(public_path($config->logo)))
                            <?php
                                $rutaLogo = public_path($config->logo);
                                $tipo = mime_content_type($rutaLogo);
                                $datos = base64_encode(file_get_contents($rutaLogo));
                            ?>
                            <img src="data:{{ $tipo }};base64,{{ $datos }}" alt="Logo Escuela">
                        @endif
                    </td>
                    <td class="info-cell">
                        <h1>{{ $config->nombre_escuela ?? 'Escuela Primaria' }}</h1>
                        <div class="subtitulo">KARDEX DE CALIFICACIONES</div>
                        <div class="datos">
                            <div><span>Alumno:</span> {{ $alumno->apellidos }} {{ $alumno->nombre }}</div>
                            <div><span>Matrícula:</span> {{ $alumno->matricula }} | <span>CURP:</span> {{ $alumno->curp }}</div>
                            <div><span>Grado/Grupo:</span> {{ $alumno->grado_grupo }} | <span>Turno:</span> {{ $alumno->turno }}</div>
                            <div><span>Ciclo Escolar:</span> {{ $activeCycle->nombre_formateado ?? '2026-2027' }}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- HISTORIAL POR CICLOS -->
        @if($historial->isNotEmpty())
            @foreach($historial as $cicloData)
                <div class="ciclo-titulo">{{ $cicloData['ciclo']->nombre_formateado }}</div>
                
                <table class="tabla-ciclo">
                    <thead>
                        <tr>
                            <th style="width: 35%;">CAMPO FORMATIVO</th>
                            <th style="width: 12%;">1ER PERIODO</th>
                            <th style="width: 12%;">2DO PERIODO</th>
                            <th style="width: 12%;">3ER PERIODO</th>
                            <th style="width: 12%;">PROMEDIO</th>
                            <th style="width: 17%;">OBSERVACIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cicloData['campos'] as $campoData)
                            <tr>
                                <td class="campo">{{ $campoData['campo']->nombre_corto }}</td>
                                @foreach([1,2,3] as $p)
                                    @php
                                        $per = $campoData['periodos'][$p] ?? [];
                                        $score = $per['score_formateado'] ?? '—';
                                        $aprob = isset($per['es_aprobatoria']) && $per['es_aprobatoria'] ? 'aprobado' : 'reprobado';
                                    @endphp
                                    <td class="periodo {{ $aprob }}">{{ $score }}</td>
                                @endforeach
                                <td class="promedio">{{ $campoData['promedio'] ?? '—' }}</td>
                                <td class="obs">
                                    @foreach([1,2,3] as $p)
                                        @php
                                            $per = $campoData['periodos'][$p] ?? [];
                                            $obs = $per['observations'] ?? '';
                                        @endphp
                                        @if($obs)
                                            <div><strong>P{{ $p }}:</strong> {{ $obs }}</div>
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                        <tr class="promedio-general">
                            <td>PROMEDIO GENERAL</td>
                            <td>{{ $cicloData['promedio_general'] ?? '—' }}</td>
                            <td>{{ $cicloData['promedio_general'] ?? '—' }}</td>
                            <td>{{ $cicloData['promedio_general'] ?? '—' }}</td>
                            <td class="promedio">{{ $cicloData['promedio_general'] ?? '—' }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            @endforeach
        @else
            <div style="text-align: center; padding: 30px; color: #666;">No hay calificaciones registradas para este alumno.</div>
        @endif

        <!-- FIRMAS -->
        <div class="firmas">
            <div class="firma">
                <div class="linea"></div>
                <div class="nombre">{{ auth()->user()->name ?? 'CAPTURISTA' }}</div>
                <div class="cargo">ELABORÓ / CAPTURÓ</div>
            </div>
            <div class="firma">
                <div class="linea"></div>
                @if($config->director_nombre)
                    <div class="nombre">{{ $config->director_nombre }}</div>
                    <div class="cargo">DIRECTOR(A)</div>
                @else
                    <div class="cargo" style="color: #999;">DIRECTOR (NO CONFIGURADO)</div>
                @endif
            </div>
            <div class="firma">
                <div class="linea"></div>
                <div class="cargo" style="color: #999;">TUTOR RESPONSABLE</div>
            </div>
        </div>

        <div class="pie">
            DOCUMENTO GENERADO AUTOMÁTICAMENTE EL {{ now()->format('d/m/Y H:i:s') }} | ALUMNO: {{ $alumno->matricula }} | KARDEX OFICIAL
        </div>
    </div>
</body>
</html>
