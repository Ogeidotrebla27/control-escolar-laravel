@php
    $tutorResponsable = $alumno->tutorResponsable()->first();
    $autorizador = $alumno->bajaAutorizador;
    $fechaBaja = $alumno->fecha_baja ? \Carbon\Carbon::parse($alumno->fecha_baja)->format('d/m/Y') : '—';
    $folio = 'BAJ-' . date('Ymd', strtotime($alumno->fecha_baja ?? now())) . '-' . str_pad($alumno->id, 4, '0', STR_PAD_LEFT);
    $autorizadorNombre = $autorizador?->name ?? 'SISTEMA';
@endphp

<!-- ============ HEADER OFICIAL ============ -->
<div class="header">
    <div class="flex">
        <div class="logo">
            @if($config->logo)
                <img src="{{ asset($config->logo) }}" alt="Logo Escuela">
            @endif
        </div>
        <div class="info">
            <h1>Comprobante de Baja Escolar</h1>
            <div class="tipo-doc">Copia para {{ ucfirst($copia) }}</div>
            <p><strong>{{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</strong></p>
            <p class="lema">{{ $config->lema_escuela ?? 'Educación para la vida' }}</p>
        </div>
    </div>
</div>

<div class="datos-identificacion">
    <div>
        <span class="label">FOLIO:</span>
        <span class="valor">{{ $folio }}</span>
    </div>
    <div>
        <span class="label">FECHA EMISIÓN:</span>
        <span class="valor">{{ now()->format('d/m/Y H:i') }}</span>
    </div>
    <div>
        <span class="label">CICLO:</span>
        <span class="valor">{{ $config->ciclo_actual ?? \App\Models\Configuracion::generarCicloEscolar() }}</span>
    </div>
    <div>
        <span class="label">CCT:</span>
        <span class="valor">{{ $config->clave_centro_trabajo ?? 'N/A' }}</span>
    </div>
</div>

<!-- ============ DATOS DE LA BAJA ============ -->
<div class="datos-baja">
    <div class="titulo">datos de la baja</div>
    <div class="campo"><span class="label">Tipo de baja:</span><span class="valor">{{ $alumno->tipo_baja_label }}</span></div>
    <div class="campo"><span class="label">Motivo:</span><span class="valor">{{ $alumno->motivo_baja }}</span></div>
    <div class="campo"><span class="label">Fecha efectiva:</span><span class="valor">{{ $fechaBaja }}</span></div>
    <div class="campo"><span class="label">Autorizado por:</span><span class="valor">{{ $autorizadorNombre }}</span></div>
    <div class="campo"><span class="label">Fecha autorización:</span><span class="valor">{{ $alumno->updated_at->format('d/m/Y H:i') }}</span></div>
    <div class="campo"><span class="label">Estatus anterior:</span><span class="valor">Regular</span></div>
</div>

<!-- ============ TUTOR RESPONSABLE ============ -->
@if($tutorResponsable)
<div class="tutor-info">
    <div class="titulo">tutor responsable</div>
    <div class="campo"><strong>Nombre:</strong> {{ $tutorResponsable->apellidos }} {{ $tutorResponsable->nombre }}</div>
    <div class="campo"><strong>CURP:</strong> {{ $tutorResponsable->curp }}</div>
    <div class="campo"><strong>Teléfono:</strong> {{ $tutorResponsable->telefono }} @if($tutorResponsable->email) | <strong>Email:</strong> {{ $tutorResponsable->email }} @endif</div>
    <div class="campo"><strong>Domicilio:</strong> {{ $tutorResponsable->domicilio }}</div>
</div>
@endif

<div class="separador"></div>

<!-- ============ FIRMAS (3 firmas: Capturó, Tutor, Director) ============ -->
<div class="firmas">
    <!-- FIRMA 1: Capturó / Elaboró -->
    <div class="firma">
        <div class="linea"></div>
        <div class="nombre">{{ auth()->user()->name ?? 'SISTEMA' }}</div>
        <div class="cargo">ELABORÓ / CAPTURÓ</div>
        <div class="cargo">Director / Administrativo</div>
    </div>

    <!-- FIRMA 2: Tutor Responsable -->
    <div class="firma">
        <div class="linea"></div>
        @if($tutorResponsable)
            <div class="nombre">{{ $tutorResponsable->apellidos }} {{ $tutorResponsable->nombre }}</div>
            <div class="cargo">TUTOR RESPONSABLE</div>
        @else
            <div class="cargo" style="color: #999; font-style: italic;">NO APLICA / NO DISPONIBLE</div>
        @endif
    </div>

    <!-- FIRMA 3: Director -->
    <div class="firma">
        <div class="linea"></div>
        @if($config->director_nombre)
            <div class="nombre">{{ $config->director_nombre }}</div>
            <div class="cargo">DIRECTOR(A) DE LA ESCUELA</div>
            @if($config->director_cedula)
                <div class="cargo">Cédula: {{ $config->director_cedula }}</div>
            @endif
        @else
            <div class="cargo" style="color: #999; font-style: italic;">DIRECTOR (NO CONFIGURADO)</div>
        @endif
    </div>
</div>

<!-- ============ PIE DE PÁGINA ============ -->
<div class="pie">
    <span>DOCUMENTO GENERADO AUTOMÁTICAMENTE EL {{ now()->format('d/m/Y H:i:s') }} | ALUMNO: {{ $alumno->matricula }} | FOLIO: {{ $folio }}</span>
    <span>ESTE DOCUMENTO ES PARTE DEL EXPEDIENTE OFICIAL DE LA INSTITUCIÓN</span>
</div>
<div class="separador"></div>

<!-- ============ DATOS DEL ALUMNO ============ -->
<div class="datos-alumno">
    <div class="foto">
        @if($alumno->foto)
            <img src="{{ asset($alumno->foto) }}" alt="Foto alumno">
        @else
            <div class="sin-foto">SIN FOTO</div>
        @endif
    </div>
    <div class="info">
        <div class="nombre">{{ $alumno->apellidos }} {{ $alumno->nombre }}</div>
        <div class="detalle"><strong>CURP:</strong> {{ $alumno->curp }}</div>
        <div class="detalle"><strong>Matrícula:</strong> {{ $alumno->matricula }} | <strong>Grado/Grupo:</strong> {{ $alumno->grado }}° "{{ $alumno->grupo }}" | <strong>Turno:</strong> {{ $alumno->turno }}</div>
        <div class="detalle"><strong>Fecha Nacimiento:</strong> {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->format('d/m/Y') }} | <strong>Sexo:</strong> {{ $alumno->sexo === 'H' ? 'Hombre' : 'Mujer' }}</div>
        <div class="detalle"><strong>Fecha Inscripción:</strong> {{ \Carbon\Carbon::parse($alumno->fecha_inscripcion)->format('d/m/Y') }} | <strong>Tipo:</strong> {{ $alumno->tipo_inscripcion }}</div>
    </div>
</div>

<div class="separador"></div>