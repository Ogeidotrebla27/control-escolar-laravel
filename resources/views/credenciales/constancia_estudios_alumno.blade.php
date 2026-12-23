<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Constancia de Estudios - {{ $alumno->nombre_completo }}</title><style>
*{margin:0;padding:0;box-sizing:border-box}body{font-family:'DejaVu Sans',sans-serif;font-size:9.5pt;color:#111}
@page{size:letter;margin:15mm}
.page{width:100%;padding:5mm}
.header{width:100%;border-bottom:2px solid #1e3a8a;padding-bottom:6px;margin-bottom:12px}
.header table{width:100%}
.header td.logo{width:15%;vertical-align:top;padding-right:4mm}
.header td.logo img{max-height:20mm;width:auto}
.header td.info{vertical-align:top;font-size:8pt}
.header td.info h1{font-size:12pt;font-weight:700;color:#1e3a8a;text-transform:uppercase;margin:0 0 1px 0}
.header td.info p{font-size:7pt;color:#555;margin:1px 0}
.titulo{text-align:center;font-size:12pt;font-weight:bold;margin:12px 0;color:#1e3a8a;text-transform:uppercase}
.cuerpo{text-align:justify;line-height:1.5;margin-bottom:14px}
.datos-tabla{width:100%;border-collapse:collapse;margin:12px 0;font-size:8.5pt}
.datos-tabla td{padding:4px 6px;border:1px solid #ccc;vertical-align:top}
.datos-tabla td.lbl{background:#eef2f7;font-weight:bold;color:#1e3a8a;width:30%}
.firmas{margin-top:16px;display:flex;justify-content:space-between}
.firma{text-align:center;width:40%}
.firma .linea{width:45mm;border-bottom:1px solid #333;margin:0 auto 2px}
.firma .nombre{font-size:8pt;font-weight:bold}
.firma .cargo{font-size:7pt;color:#555}
.sello{margin-top:6px;text-align:center}
.sello .sello-box{border:2px dashed #1e3a8a;width:25mm;height:25mm;margin:0 auto;font-size:6pt;color:#1e3a8a;display:flex;align-items:center;justify-content:center;flex-direction:column}
.qr-container{width:100%;margin-top:8px}
.qr{float:right;width:16mm;height:16mm;margin:0 0 2mm 2mm}
.qr img{width:100%;height:100%}
.pie{margin-top:14px;font-size:6pt;color:#555;text-align:center;border-top:1px solid #ccc;padding-top:4px;width:100%}
.cuerpo img.foto-const{float:right;width:20mm;height:25mm;border:1px solid #999;margin:0 0 2mm 2mm;object-fit:cover;background:#f3f4f6}
.cuerpo .ph-foto-const{float:right;width:20mm;height:25mm;border:1px dashed #999;margin:0 0 2mm 2mm;display:flex;align-items:center;justify-content:center;font-size:5.5pt;color:#999;background:#f3f4f6}
</style></head><body>
<div class="page">
<table class="header"><tr>
<td class="logo">
@if($logoDataUri)<img src="{{ $logoDataUri }}" alt="Escudo">@endif
</td>
<td class="info">
<h1>{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</h1>
<p>C.C.T.: {{ $config->clave_centro_trabajo ?? '—' }} | Z.E.: {{ $config->zona_escolar ?? '—' }} | S.E.: {{ $config->sector_educativo ?? '—' }}</p>
<p>{{ $config->direccion ?? '—' }}</p>
<p style="font-size:6.5pt;font-style:italic;">{{ $config->lema ?? '' }}</p>
</td>
</tr></table>

<div class="titulo">Constancia de Estudios</div>

<div class="cuerpo">
@if($fotoDataUri)<img src="{{ $fotoDataUri }}" alt="Foto" class="foto-const">@else<div class="ph-foto-const">Sin foto</div>@endif
Se certifica que el alumno(a) <strong>{{ $alumno->nombre_completo }}</strong>, con CURP <strong>{{ $alumno->curp }}</strong> y matrícula <strong>{{ $alumno->matricula }}</strong>, se encuentra inscrito en esta institución educativa con estatus <strong>{{ $alumno->estatus }}</strong>, cursando el grado <strong>{{ $alumno->grado }}</strong>° grupo <strong>{{ $alumno->grupo }}</strong>, turno <strong>{{ $alumno->turno }}</strong>, durante el ciclo escolar <strong>{{ $cicloActual }}</strong>. La presente constancia se expide a solicitud del interesado para los fines que considere convenientes.
</div>

<table class="datos-tabla">
<tr><td class="lbl">Nombre completo</td><td>{{ $alumno->nombre_completo }}</td><td class="lbl">CURP</td><td>{{ $alumno->curp }}</td></tr>
<tr><td class="lbl">Matrícula</td><td>{{ $alumno->matricula }}</td><td class="lbl">Grado / Grupo</td><td>{{ $alumno->grado_grupo }}</td></tr>
<tr><td class="lbl">Turno</td><td>{{ $alumno->turno }}</td><td class="lbl">Estatus</td><td>{{ $alumno->estatus }}</td></tr>
<tr><td class="lbl">Ciclo Escolar</td><td>{{ $cicloActual }}</td><td class="lbl">Fecha de emisión</td><td>{{ now()->format('d/m/Y') }}</td></tr>
</table>

<div class="qr-container"><div class="qr"><img src="{{ $qrData }}" alt="QR"></div></div>

<div class="firmas">
<div class="firma"><div class="linea"></div><div class="nombre">{{ $config->director_nombre ?? 'Director(a)' }}</div><div class="cargo">Director(a) de la Escuela</div></div>
</div>

<div class="sello"><div class="sello-box">SELLO<br>INSTITUCIONAL</div></div>

<div class="pie">{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }} | {{ $config->direccion ?? '—' }} | Tel: {{ $config->telefono ?? '—' }} | Email: {{ $config->email ?? '—' }}</div>
</div></body></html>
