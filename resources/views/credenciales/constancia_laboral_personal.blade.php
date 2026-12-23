<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Constancia Laboral - {{ $personal->nombre_completo }}</title><style>
*{margin:0;padding:0;box-sizing:border-box}body{font-family:'DejaVu Sans',sans-serif;font-size:9.5pt;color:#111}
@page{size:letter;margin:15mm}
.page{width:100%;padding:5mm}
.header{width:100%;border-bottom:2px solid #166534;padding-bottom:6px;margin-bottom:12px}
.header table{width:100%}
.header td.logo{width:15%;vertical-align:top;padding-right:4mm}
.header td.logo img{max-height:20mm;width:auto}
.header td.info{vertical-align:top;font-size:8pt}
.header td.info h1{font-size:12pt;font-weight:700;color:#166534;text-transform:uppercase;margin:0 0 1px 0}
.header td.info p{font-size:7pt;color:#555;margin:1px 0}
.titulo{text-align:center;font-size:12pt;font-weight:bold;margin:12px 0;color:#166534;text-transform:uppercase}
.cuerpo{text-align:justify;line-height:1.5;margin-bottom:14px}
.datos-tabla{width:100%;border-collapse:collapse;margin:12px 0;font-size:8.5pt}
.datos-tabla td{padding:4px 6px;border:1px solid #ccc;vertical-align:top}
.datos-tabla td.lbl{background:#f0fdf4;font-weight:bold;color:#166534;width:30%}
.firmas{margin-top:16px;display:flex;justify-content:space-between}
.firma{text-align:center;width:40%}
.firma .linea{width:45mm;border-bottom:1px solid #333;margin:0 auto 2px}
.firma .nombre{font-size:8pt;font-weight:bold}
.firma .cargo{font-size:7pt;color:#555}
.sello{margin-top:6px;text-align:center}
.sello .sello-box{border:2px dashed #166534;width:25mm;height:25mm;margin:0 auto;font-size:6pt;color:#166534;display:flex;align-items:center;justify-content:center;flex-direction:column}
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

<div class="titulo">Constancia Laboral</div>

<div class="cuerpo">
@if($fotoDataUri)<img src="{{ $fotoDataUri }}" alt="Foto" class="foto-const">@else<div class="ph-foto-const">Sin foto</div>@endif
Por la presente se certifica que el servidor público <strong>{{ $personal->nombre_completo }}</strong>, con CURP <strong>{{ $personal->curp }}</strong> y RFC <strong>{{ $personal->rfc }}</strong>, presta sus servicios en esta institución educativa con la función de <strong>{{ $personal->funcion }}</strong>, bajo el régimen de <strong>{{ $personal->tipo_plaza }}</strong>, con estatus <strong>{{ $personal->estatus }}</strong>.
<strong>Fecha de ingreso al servicio:</strong> {{ $personal->fecha_ingreso_servicio ? $personal->fecha_ingreso_servicio->format('d/m/Y') : '—' }}<br>
<strong>Fecha de ingreso al centro de trabajo:</strong> {{ $personal->fecha_ingreso_escuela ? $personal->fecha_ingreso_escuela->format('d/m/Y') : '—' }}<br>
<strong>Turno:</strong> {{ $personal->turno }}
La presente constancia se expide a solicitud del interesado para los fines legales que convoque.
</div>

<table class="datos-tabla">
<tr><td class="lbl">Nombre completo</td><td>{{ $personal->nombre_completo }}</td><td class="lbl">CURP</td><td>{{ $personal->curp }}</td></tr>
<tr><td class="lbl">RFC</td><td>{{ $personal->rfc }}</td><td class="lbl">Función</td><td>{{ $personal->funcion }}</td></tr>
<tr><td class="lbl">Tipo de plaza</td><td>{{ $personal->tipo_plaza }}</td><td class="lbl">Turno</td><td>{{ $personal->turno }}</td></tr>
<tr><td class="lbl">Ingreso al servicio</td><td>{{ $personal->fecha_ingreso_servicio ? $personal->fecha_ingreso_servicio->format('d/m/Y') : '—' }}</td><td class="lbl">Ingreso al centro</td><td>{{ $personal->fecha_ingreso_escuela ? $personal->fecha_ingreso_escuela->format('d/m/Y') : '—' }}</td></tr>
<tr><td class="lbl">Estatus</td><td>{{ $personal->estatus }}</td><td class="lbl">Fecha de emisión</td><td>{{ now()->format('d/m/Y') }}</td></tr>
</table>

<div class="qr-container"><div class="qr"><img src="{{ $qrData }}" alt="QR"></div></div>

<div class="firmas">
<div class="firma"><div class="linea"></div><div class="nombre">{{ $config->director_nombre ?? 'Director(a)' }}</div><div class="cargo">Director(a) de la Escuela</div></div>
</div>

<div class="sello"><div class="sello-box">SELLO<br>INSTITUCIONAL</div></div>

<div class="pie">{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }} | {{ $config->direccion ?? '—' }} | Tel: {{ $config->telefono ?? '—' }} | Email: {{ $config->email ?? '—' }}</div>
</div></body></html>
