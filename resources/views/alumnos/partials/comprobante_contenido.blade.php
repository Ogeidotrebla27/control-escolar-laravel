<?php
/** 
 * Partial: Contenido del comprobante de inscripción
 * Se usa dos veces: una para "escuela" y otra para "tutor"
 * Variable $copia disponible: 'escuela' | 'tutor'
 */
$config = $config ?? App\Models\Configuracion::first();
$tipo = $tipo ?? 'completa';

// Helper: convertir logo a data URI para que funcione en HTML y PDF
$logoSrc = '';
$logoPath = $config->logo ?? 'assets/img/logo.png';
$fullPath = public_path($logoPath);
if (file_exists($fullPath)) {
    $mime = mime_content_type($fullPath);
    $data = base64_encode(file_get_contents($fullPath));
    $logoSrc = "data:{$mime};base64,{$data}";
}
?>

<!-- ENCABEZADO INSTITUCIONAL -->
<div class="header">
    <div class="logo">
        @if($logoSrc)
            <img src="{{ $logoSrc }}" alt="Logo">
        @endif
    </div>
    <div class="info">
        <h1>{{ $config->nombre_escuela ?? 'Escuela Primaria' }}</h1>
        <p class="tipo-doc">COMPROBANTE DE INSCRIPCIÓN</p>
        <p>C.C.T.: {{ $config->clave_centro_trabajo ?? '______' }} | Z.E.: {{ $config->zona_escolar ?? '___' }}</p>
        <p>{{ $config->direccion ?? 'Dirección' }}</p>
        <p class="lema">"{{ $config->lema ?? 'Educación para el futuro' }}"</p>
    </div>
</div>

<div class="separador"></div>

<!-- DATOS DEL ALUMNO -->
@if($tipo == 'historial')
    <div class="historial-minimal">
        <p class="nombre">{{ $alumno->apellidos }} {{ $alumno->nombre }}</p>
        <p class="detalles"><strong>CURP:</strong> {{ $alumno->curp }} | <strong>Grupo:</strong> {{ $alumno->grado }}^° "{{ $alumno->grupo }}" | <strong>Matrícula:</strong> {{ $alumno->matricula ?? '—' }}</p>
    </div>
@else
    <div class="datos-principales">
        <div class="foto">
            @if($alumno->foto && file_exists(public_path($alumno->foto)))
                <img src="{{ public_path($alumno->foto) }}" alt="Foto del alumno">
            @else
                <div class="sin-foto">SIN FOTO</div>
            @endif
        </div>
        <div class="info">
            <p class="nombre">{{ $alumno->nombre }} {{ $alumno->apellidos }}</p>
            <p class="detalle">{{ $alumno->grado }}^° "{{ $alumno->grupo }}" - Turno {{ $alumno->turno }}</p>
            <p class="detalle"><strong>CURP:</strong> {{ $alumno->curp }}</p>
            <p class="detalle"><strong>Matrícula:</strong> {{ $alumno->matricula ?? '—' }}</p>
        </div>
    </div>

    <div class="separador"></div>

    <div class="cuerpo">
        <div class="col">
            <div class="seccion">
                <div class="titulo">Datos Personales</div>
                <div class="campo"><span class="label">Fecha Nacimiento</span><span class="valor">{{ $alumno->fecha_nacimiento }}</span></div>
                <div class="campo"><span class="label">Domicilio</span><span class="valor">{{ $alumno->domicilio ?? '—' }}</span></div>
            </div>
            <div class="seccion">
                <div class="titulo">Datos Médicos</div>
                <div class="campo"><span class="label">Alergias</span><span class="valor">{{ $alumno->alergias ?? 'Ninguna' }}</span></div>
            </div>
        </div>

        <div class="col">
            <div class="seccion">
                <div class="titulo">Tutores Autorizados</div>
                @forelse($alumno->tutores as $tutor)
                    <div class="tutor-item">
                        <div class="nombre">{{ $tutor->apellidos }} {{ $tutor->nombre }}</div>
                        <div class="detalle">{{ $tutor->pivot->tipo_relacion }} | Tel: {{ $tutor->telefono ?? '—' }}</div>
                    </div>
                @empty
                    <div class="tutor-item" style="border-left-color: #ffc107; color: #856404; background: #fff8e1;">
                        No hay tutores registrados
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif

<!-- FIRMAS (SOLO SI NO ES 'historial') -->
@if($tipo != 'historial')
<div class="firmas">
    <div class="firma">
        <div class="linea"></div>
        <p class="nombre">{{ $config->director_nombre ?? 'Director(a)' }}</p>
        <p class="cargo">Director(a) de la Escuela</p>
    </div>
    <div class="firma">
        <div class="linea"></div>
        <p class="nombre">
            @if($copia == 'escuela')
                Tutor Responsable
            @else
                {{ $alumno->tutores->first()->apellidos ?? 'Tutor' }} {{ $alumno->tutores->first()->nombre ?? 'Responsable' }}
            @endif
        </p>
        <p class="cargo">Firma del Tutor</p>
    </div>
</div>
@endif

<!-- PIE DE PÁGINA -->
<div class="pie">
    <span>Comprobante generado: {{ date('d/m/Y H:i') }}</span>
    <span>ID: {{ $alumno->id }} | Copia: {{ ucfirst($copia) }}</span>
</div>
