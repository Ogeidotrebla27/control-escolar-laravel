<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Credencial Trabajador - {{ $personal->nombre_completo }}</title><style>
*{margin:0;padding:0;box-sizing:border-box}body{font-family:'DejaVu Sans',sans-serif;background:#f0fdf4;background-image:linear-gradient(rgba(22,101,52,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(22,101,52,0.03) 1px, transparent 1px);background-size:10mm 10mm;}
@page{size:letter;margin:12mm}
.sheet{width:100%;min-height:72mm;border:none;position:relative;overflow:hidden}
.frente{width:47%;height:56mm;border:2px solid #166534;position:relative;overflow:hidden;float:left;margin-right:2%;padding:3mm;box-sizing:border-box;page-break-inside:avoid;background:#ffffff}
.frente .encabezado{display:flex;align-items:center;margin-bottom:2mm}
.frente .escudo{width:7mm;height:7mm;object-fit:contain;margin-right:2mm}
.frente .datos-esc{font-size:6pt;line-height:1.1}
.frente .datos-esc .nom{font-weight:bold;font-size:6.5pt}
.frente .datos-esc .cct{font-size:5pt}
.frente .cuerpo-foto{display:flex;align-items:center;margin-bottom:1mm}
.frente .foto-izq{width:16mm;height:20mm;border:1px solid #999;margin-right:2mm;object-fit:cover;background:#f3f4f6;flex-shrink:0}
.frente .ph-foto{width:16mm;height:20mm;border:1px dashed #999;margin-right:2mm;display:flex;align-items:center;justify-content:center;font-size:5pt;color:#999;background:#f3f4f6;flex-shrink:0}
.frente .datos-per{flex:1;font-size:6.5pt;line-height:1.2}
.frente .datos-per table{width:100%;border-collapse:collapse}
.frente .datos-per td{padding:0.3mm 0;vertical-align:top}
.frente .datos-per td.lbl{width:14mm;color:#166534;font-weight:bold}
.frente .qr{position:absolute;bottom:2mm;right:2mm;width:24mm;height:24mm}
.frente .qr img{width:100%;height:100%}
.frente .vig{position:absolute;bottom:1mm;left:2mm;font-size:5pt;color:#166534;font-weight:bold}
.reverso{width:47%;height:56mm;border:2px solid #166534;position:relative;overflow:hidden;float:right;padding:3mm;box-sizing:border-box;page-break-inside:avoid;background:#ffffff}
.reverso .tit-rev{background:#166534;color:#fff;text-align:center;font-size:6.5pt;font-weight:bold;padding:0.5mm;margin-bottom:2mm}
.reverso .instr{font-size:6pt;text-align:center;color:#166534;font-weight:bold;margin-bottom:2mm}
.reverso .firma-sello{margin-top:2mm}
.reverso .firma-dir{text-align:center;font-size:6pt;width:45%}
.reverso .linea-firma{width:30mm;border-top:1px solid #333;margin:0 auto 1mm}
.reverso .sello-area{border:2px dashed #166534;width:24mm;height:24mm;text-align:center;font-size:5pt;color:#166534;display:flex;align-items:center;justify-content:center;flex-direction:column;margin-left:auto}
.reverso .qr-rev{margin-top:2mm;text-align:center}
.reverso .qr-rev img{width:16mm;height:16mm}
.reverso .url-val{font-size:5pt;color:#666;text-align:center;margin-top:0.5mm;word-break:break-all}
.reverso .fecha-em{font-size:5.5pt;color:#333;text-align:center;margin-top:0.5mm}
.clear{clear:both}
</style></head><body>
<div class="sheet">
<div class="frente"><div class="encabezado">
@if($logoDataUri)<img src="{{ $logoDataUri }}" alt="Escudo" class="escudo">@endif
<div class="datos-esc"><div class="nom">{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</div>
<div class="cct">C.C.T.: {{ $config->clave_centro_trabajo ?? '—' }} | Z.E.: {{ $config->zona_escolar ?? '—' }} | S.E.: {{ $config->sector_educativo ?? '—' }}</div>
<div>{{ $config->direccion ?? '—' }}</div>
<div style="font-size:4.5pt;font-style:italic;">{{ $config->lema ?? '' }}</div></div></div>
<div class="cuerpo-foto">
@if($fotoDataUri)<img src="{{ $fotoDataUri }}" alt="Foto" class="foto-izq">@else<div class="ph-foto">Sin foto</div>@endif
<div class="datos-per"><table>
<tr><td class="lbl">Nombre:</td><td>{{ $personal->nombre_completo }}</td></tr>
<tr><td class="lbl">CURP:</td><td>{{ $personal->curp }}</td></tr>
<tr><td class="lbl">RFC:</td><td>{{ $personal->rfc }}</td></tr>
<tr><td class="lbl">Función:</td><td>{{ $personal->funcion }}</td></tr>
<tr><td class="lbl">Plaza:</td><td>{{ $personal->tipo_plaza }}</td></tr>
<tr><td class="lbl">Turno:</td><td>{{ $personal->turno }}</td></tr>
</table></div></div>
<div class="qr"><img src="{{ $qrData }}" alt="QR"></div>
<div class="vig">Vigente hasta: {{ $vigencia }}</div></div>

<div class="reverso"><div class="tit-rev">REVERSO - CREDENCIAL DE TRABAJADOR</div><div class="instr">Valida con firma y sello del director</div>
<div class="qr-rev"><img src="{{ $qrData }}" alt="QR"><div class="url-val">{{ config('app.url','https://soycuauhtemoc.org') }}/validar/{{ $personal->token_validacion }}</div></div>
<div class="fecha-em">Fecha de emisión: {{ now()->format('d/m/Y') }}</div>
<div class="firma-sello">
<div class="firma-dir"><div class="linea-firma"></div><div>{{ $config->director_nombre ?? 'Director(a)' }}</div><div style="font-size:4.5pt;color:#666;">{{ $config->director_cedula ?? 'Cédula: ——' }}</div></div>
<div class="sello-area"><div>SELLO<br>INSTITUCIONAL</div></div>
</div></div>

<div class="clear"></div>
  </div>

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
</body></html>
