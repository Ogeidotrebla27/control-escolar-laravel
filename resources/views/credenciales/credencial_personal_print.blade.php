<!-- Credencial Personal - Vista de impresión web -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credencial Trabajador - {{ $personal->nombre_completo }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            background: #f8fafc;
            background-image: linear-gradient(rgba(30,58,138,0.07) 1px, transparent 1px), linear-gradient(90deg, rgba(30,58,138,0.07) 1px, transparent 1px);
            background-size: 8mm 8mm;
        }
        @page { size: letter; margin: 12mm; }
        .no-print { display: none !important; }
        .sheet { width: 100%; overflow: hidden; }
        .cred-card {
            width: 47%;
            height: 56mm;
            border: 2px solid #1e3a8a;
            padding: 3mm;
            box-sizing: border-box;
            page-break-inside: avoid;
            background: #ffffff;
        }
        .frente { float: left; margin-right: 2%; position: relative; }
        .reverso { float: right; position: relative; }
        .encabezado { width: 100%; margin-bottom: 2mm; border-collapse: collapse; }
        .encabezado td { vertical-align: middle; }
        .encabezado td.logo { width: 9mm; padding-right: 2mm; }
        .encabezado td.logo img { width: 7mm; height: 7mm; object-fit: contain; display: block; }
        .encabezado td.info { font-size: 7pt; line-height: 1.2; }
        .encabezado td.info .nom { font-weight: bold; font-size: 8pt; }
        .encabezado td.info .cct { font-size: 6pt; }
        .cuerpo { width: 100%; margin-bottom: 1mm; border-collapse: collapse; }
        .cuerpo td { vertical-align: middle; }
        .cuerpo td.foto { width: 19mm; padding-right: 2mm; }
        .cuerpo td.foto img { width: 16mm; height: 20mm; border: 1px solid #999; object-fit: cover; background: #f3f4f6; display: block; }
        .cuerpo td.foto .ph-foto { width: 16mm; height: 20mm; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; font-size: 5pt; color: #999; background: #f3f4f6; }
        .cuerpo td.datos { font-size: 8pt; line-height: 1.3; }
        .cuerpo td.datos table { width: 100%; border-collapse: collapse; }
        .cuerpo td.datos td { padding: 0.3mm 0; vertical-align: top; }
        .cuerpo td.datos td.lbl { width: 14mm; color: #1e3a8a; font-weight: bold; }
        .qr { position: absolute; bottom: 3mm; right: 3mm; width: 22mm; height: 22mm; }
        .qr img { width: 100%; height: 100%; }
        .vig { position: absolute; bottom: 1mm; left: 3mm; font-size: 5pt; color: #1e3a8a; font-weight: bold; }
        .tit-rev { background: #1e3a8a; color: #fff; text-align: center; font-size: 6.5pt; font-weight: bold; padding: 0.5mm; margin-bottom: 2mm; border-bottom: 1px solid #dc2626; }
        .instr { font-size: 6pt; text-align: center; color: #1e3a8a; font-weight: bold; margin-bottom: 3mm; }
        .qr-rev { margin-top: 3mm; text-align: center; }
        .qr-rev img { width: 15mm; height: 15mm; }
        .url-val { font-size: 5pt; color: #666; text-align: center; margin-top: 0.5mm; word-break: break-all; }
        .fecha-em { font-size: 5.5pt; color: #333; text-align: center; margin-top: 1mm; }
        .firma-sello { margin-top: 5mm; width: 100%; border-collapse: collapse; }
        .firma-sello td { vertical-align: top; text-align: center; padding: 0 2mm; }
        .firma-dir { font-size: 6pt; }
        .linea-firma { width: 28mm; border-top: 1px solid #333; margin: 0 auto 1mm; }
        .sello-area { border: 2px dashed #1e3a8a; width: 22mm; height: 22mm; text-align: center; font-size: 5pt; color: #1e3a8a; display: flex; align-items: center; justify-content: center; flex-direction: column; margin: 0 auto; }
        .clear { clear: both; }
        .espaciador-talon { height: 105mm; }
    </style>
</head>
<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['url' => route('dashboard'), 'label' => 'Inicio'],
            ['url' => route('personal.index'), 'label' => 'Personal'],
            ['label' => 'Credencial de Trabajador'],
        ]" />
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                🎓 Credencial de Trabajador - {{ $personal->nombre_completo }}
            </h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition active:scale-95" title="Imprimir credencial">
                    🖨️ Imprimir Credencial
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
        <div class="cred-card frente">
            <table class="encabezado">
                <tr>
                    <td class="logo">
                        @if($logoDataUri)<img src="{{ $logoDataUri }}" alt="Escudo">@endif
                    </td>
                    <td class="info">
                        <div class="nom">{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</div>
                        <div class="cct">C.C.T.: {{ $config->clave_centro_trabajo ?? '—' }} | Z.E.: {{ $config->zona_escolar ?? '—' }} | S.E.: {{ $config->sector_educativo ?? '—' }}</div>
                        <div>{{ $config->direccion ?? '—' }}</div>
                        <div style="font-size:4.5pt;font-style:italic;">{{ $config->lema ?? '' }}</div>
                    </td>
                </tr>
            </table>
            <table class="cuerpo">
                <tr>
                    <td class="foto">
                        @if($fotoDataUri)<img src="{{ $fotoDataUri }}" alt="Foto">@else<div class="ph-foto">Sin foto</div>@endif
                    </td>
                    <td class="datos">
                        <table>
                            <tr><td class="lbl">Nombre:</td><td>{{ $personal->nombre_completo }}</td></tr>
                            <tr><td class="lbl">CURP:</td><td>{{ $personal->curp }}</td></tr>
                            <tr><td class="lbl">RFC:</td><td>{{ $personal->rfc }}</td></tr>
                            <tr><td class="lbl">Función:</td><td>{{ $personal->funcion }}</td></tr>
                            <tr><td class="lbl">Plaza:</td><td>{{ $personal->tipo_plaza }}</td></tr>
                            <tr><td class="lbl">Turno:</td><td>{{ $personal->turno }}</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
            <div class="qr"><img src="{{ $qrData }}" alt="QR"></div>
            <div class="vig">Vigente hasta: {{ $vigencia }}</div>
        </div>

        <div class="cred-card reverso">
            <div class="tit-rev">REVERSO - CREDENCIAL DE TRABAJADOR</div>
            <div class="instr">Valida con firma y sello del director</div>
            <div class="qr-rev"><img src="{{ $qrData }}" alt="QR"><div class="url-val">{{ config('app.url','https://soycuauhtemoc.org') }}/validar/{{ $personal->token_validacion }}</div></div>
            <div class="fecha-em">Fecha de emisión: {{ now()->format('d/m/Y') }}</div>
            <table class="firma-sello">
                <tr>
                    <td style="width: 100%;">
                        <div class="firma-dir">
                            <div class="linea-firma"></div>
                            <div>{{ $config->director_nombre ?? 'Director(a)' }}</div>
                            <div style="font-size:4.5pt;color:#666;">{{ $config->director_cedula ?? 'Cédula: ——' }}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="clear"></div>
    </div>

    <div class="espaciador-talon"></div>

    <!-- TALON DESPRENDIBLE -->
    <div class="talon">
        <div class="titulo-talon">ACUSE DE RECIBIDO DE CREDENCIAL DE TRABAJADOR</div>
        <div class="linea-corte">Recorte por la línea punteada</div>
        <table class="campos">
            <tr><td class="lbl">Personal:</td><td>{{ $personal->nombre_completo }}</td></tr>
            <tr><td class="lbl">Función / Plaza:</td><td>{{ $personal->funcion }} - {{ $personal->tipo_plaza }}</td></tr>
            <tr><td class="lbl">Firma del trabajador:</td><td></td></tr>
            <tr><td class="lbl">Nombre (letras de molde):</td><td></td></tr>
            <tr><td class="lbl">Fecha:</td><td></td></tr>
        </table>
        <div class="firma-linea"></div>
        <div class="fecha-linea"></div>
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