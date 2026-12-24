<!-- Constancia Laboral - Vista de impresión web -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constancia Laboral - {{ $personal->nombre_completo }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 10.5pt;
            color: #1a1a1a;
            line-height: 1.6;
            background: #f8fafc;
            background-image: linear-gradient(rgba(30,58,138,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(30,58,138,0.04) 1px, transparent 1px);
            background-size: 10mm 10mm;
        }
        @page {
            size: letter;
            margin: 20mm 20mm 20mm 20mm;
        }
        .no-print {
            display: none !important;
        }
        .page-container {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 6px;
            margin-bottom: 14px;
            border-top: 2px solid #dc2626;
        }
        .header-table td {
            vertical-align: top;
        }
        .header-table td.logo {
            width: 15%;
            padding-right: 4mm;
        }
        .header-table td.logo img {
            max-height: 20mm;
            width: auto;
            display: block;
        }
        .header-table td.info {
            font-size: 8pt;
        }
        .header-table td.info h1 {
            font-size: 12pt;
            font-weight: 700;
            color: #1e3a8a;
            text-transform: uppercase;
            margin: 0 0 1px 0;
        }
        .header-table td.info p {
            font-size: 7pt;
            color: #555;
            margin: 1px 0;
        }
        .titulo {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin: 12px 0;
            color: #1e3a8a;
            text-transform: uppercase;
            border-bottom: 1px solid #dc2626;
            padding-bottom: 4px;
        }
        .cuerpo {
            text-align: justify;
            line-height: 1.5;
            margin-bottom: 14px;
        }
        .cuerpo strong {
            color: #1e3a8a;
        }
        .cuerpo-tabla {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .cuerpo-tabla td {
            vertical-align: top;
        }
        .cuerpo-tabla td.foto {
            width: 28mm;
            padding-right: 6px;
        }
        .cuerpo-tabla td.foto img {
            width: 20mm;
            height: 25mm;
            border: 1px solid #999;
            object-fit: cover;
            background: #f3f4f6;
            display: block;
        }
        .cuerpo-tabla td.foto .ph-foto {
            width: 20mm;
            height: 25mm;
            border: 1px dashed #999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5.5pt;
            color: #999;
            background: #f3f4f6;
        }
        .cuerpo-tabla td.texto {
            text-align: justify;
        }
        .datos-tabla {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            font-size: 8.5pt;
        }
        .datos-tabla td {
            padding: 4px 6px;
            border: 1px solid #ccc;
            vertical-align: top;
        }
        .datos-tabla td.lbl {
            background: #eef2f7;
            font-weight: bold;
            color: #1e3a8a;
            width: 30%;
        }
        .firmas-sello {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }
        .firmas-sello td {
            vertical-align: top;
            text-align: center;
            padding: 0 4px;
        }
        .firma-bloque {
            width: 45mm;
            margin: 0 auto;
        }
        .firma-bloque .linea {
            width: 45mm;
            border-bottom: 1px solid #333;
            margin: 0 auto 2px;
        }
        .firma-bloque .nombre {
            font-size: 8pt;
            font-weight: bold;
        }
        .firma-bloque .cargo {
            font-size: 7pt;
            color: #555;
        }
        .sello-bloque {
            width: 28mm;
            margin: 0 auto;
        }
        .sello-bloque .sello-box {
            border: 2px dashed #166534;
            width: 25mm;
            height: 25mm;
            margin: 0 auto;
            font-size: 6pt;
            color: #166534;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .qr-container {
            width: 100%;
            margin-top: 8px;
            text-align: right;
        }
        .qr-container img {
            width: 25mm;
            height: 25mm;
        }
        .atentamente {
            margin-top: 10px;
        }
        .espaciador-firma {
            height: 25mm;
        }
        .footer-contacto {
            margin-top: 10mm;
            text-align: center;
            font-size: 7.5pt;
            color: #374151;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
        }
        .btn-imprimir {
            margin-bottom: 20px;
            text-align: right;
        }
    </style>
</head>
<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['url' => route('dashboard'), 'label' => 'Inicio'],
            ['url' => route('personal.index'), 'label' => 'Personal'],
            ['label' => 'Constancia Laboral'],
        ]" />
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                📜 Constancia Laboral - {{ $personal->nombre_completo }}
            </h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition active:scale-95" title="Imprimir constancia">
                    🖨️ Imprimir Constancia
                </button>
                <a href="{{ route('personal.show', $personal->id) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2 rounded-xl transition active:scale-95" title="Volver a la ficha">
                    ← Volver a la ficha
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/85 backdrop-blur-md border border-white/50 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 text-slate-900">
        <table class="header-table">
            <tr>
                <td class="logo">
                    @if($logoDataUri)
                        <img src="{{ $logoDataUri }}" alt="Escudo">
                    @endif
                </td>
                <td class="info">
                    <h1>{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</h1>
                    <p>C.C.T.: {{ $config->clave_centro_trabajo ?? '—' }} | Z.E.: {{ $config->zona_escolar ?? '—' }} | S.E.: {{ $config->sector_educativo ?? '—' }}</p>
                    <p>{{ $config->direccion ?? '—' }}</p>
                    <p style="font-size:6.5pt;font-style:italic;">{{ $config->lema ?? '' }}</p>
                </td>
            </tr>
        </table>

        <div class="titulo">Constancia Laboral</div>

        <table class="cuerpo-tabla">
            <tr>
                <td class="foto">
                    @if($fotoDataUri)
                        <img src="{{ $fotoDataUri }}" alt="Foto del personal">
                    @else
                        <div class="ph-foto">Sin foto</div>
                    @endif
                </td>
                <td class="texto">
                    Por la presente se certifica que el servidor público <strong>{{ $personal->nombre_completo }}</strong>, con CURP <strong>{{ $personal->curp }}</strong> y RFC <strong>{{ $personal->rfc }}</strong>, presta sus servicios en esta institución educativa con la función de <strong>{{ $personal->funcion }}</strong>, bajo el régimen de <strong>{{ $personal->tipo_plaza }}</strong>, con estatus <strong>{{ $personal->estatus }}</strong>.<br>
                    <strong>Fecha de ingreso al servicio:</strong> {{ $personal->fecha_ingreso_servicio ? $personal->fecha_ingreso_servicio->format('d/m/Y') : '—' }}<br>
                    <strong>Fecha de ingreso al centro de trabajo:</strong> {{ $personal->fecha_ingreso_escuela ? $personal->fecha_ingreso_escuela->format('d/m/Y') : '—' }}<br>
                    <strong>Turno:</strong> {{ $personal->turno }}<br>
                    La presente constancia se expide a solicitud del interesado para los fines legales que convoque.
                </td>
            </tr>
        </table>
        <table class="datos-tabla">
            <tr>
                <td class="lbl">Nombre completo</td>
                <td>{{ $personal->nombre_completo }}</td>
                <td class="lbl">CURP</td>
                <td>{{ $personal->curp }}</td>
            </tr>
            <tr>
                <td class="lbl">RFC</td>
                <td>{{ $personal->rfc }}</td>
                <td class="lbl">Función</td>
                <td>{{ $personal->funcion }}</td>
            </tr>
            <tr>
                <td class="lbl">Tipo de plaza</td>
                <td>{{ $personal->tipo_plaza }}</td>
                <td class="lbl">Turno</td>
                <td>{{ $personal->turno }}</td>
            </tr>
            <tr>
                <td class="lbl">Ingreso al servicio</td>
                <td>{{ $personal->fecha_ingreso_servicio ? $personal->fecha_ingreso_servicio->format('d/m/Y') : '—' }}</td>
                <td class="lbl">Ingreso al centro</td>
                <td>{{ $personal->fecha_ingreso_escuela ? $personal->fecha_ingreso_escuela->format('d/m/Y') : '—' }}</td>
            </tr>
            <tr>
                <td class="lbl">Estatus</td>
                <td>{{ $personal->estatus }}</td>
                <td class="lbl">Fecha de emisión</td>
                <td>{{ now()->format('d/m/Y') }}</td>
            </tr>
        </table>

        <div class="qr-container">
            <img src="{{ $qrData }}" alt="QR de validación">
        </div>

        <div class="espaciador-firma"></div>

        <div class="atentamente">
            <p style="text-align:center; font-weight:bold;">Atentamente.</p>
            <p style="text-align:center; font-style:italic;">{{ $config->lema ?? '' }}</p>
            <br><br><br><br>
            <p style="text-align:center;">{{ $config->director_nombre ?? 'Director(a)' }}</p>
            <p style="text-align:center; font-size:7.5pt;">{{ $config->direccion ?? 'Dirección de la escuela' }}</p>
        </div>

        <div class="footer-contacto">
            {{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }} | {{ $config->direccion ?? '—' }} | Tel: {{ $config->telefono ?? '—' }} | Email: {{ $config->email ?? '—' }}
        </div>

    <style>
        @media print {
            nav, header, footer, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .min-h-screen {
                min-height: auto !important;
            }
        }
    </style>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>