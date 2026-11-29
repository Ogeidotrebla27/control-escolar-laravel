<?php
/** 
 * Partial: Contenido del comprobante de inscripción
 * Se usa dos veces: una para "escuela" y otra para "tutor"
 * Variable $copia disponible: 'escuela' | 'tutor'
 */
$config = $config ?? App\Models\Configuracion::first();
$tipo = $tipo ?? 'completa';
?>

<!-- ENCABEZADO INSTITUCIONAL -->
<div class="header">
    <div class="logo">
        @php $logoPath = $config->logo ?? 'assets/img/logo.png'; @endphp
        @if(file_exists(public_path($logoPath)))
            <img src="{{ asset($logoPath) }}" alt="Logo">
        @endif
    </div>
    <div class="info">
        <h1>{{ $config->nombre_escuela ?? 'Escuela Primaria' }}</h1>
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
        <p class="detalles"><strong>CURP:</strong> {{ $alumno->curp }} | <strong>Grupo:</strong> {{ $alumno->grado }}° "{{ $alumno->grupo }}" | <strong>Matrícula:</strong> {{ $alumno->matricula ?? '—' }}</p>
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
            <p class="detalle">{{ $alumno->grado }}° "{{ $alumno->grupo }}" - Turno {{ $alumno->turno }}</p>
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
<!-- HISTORIAL DE BITÁCORA (SOLO SI ES 'completa' O 'historial') -->
@if($tipo == 'completa' || $tipo == 'historial')
    <div class="separador" style="margin-top: 10px;"></div>
    <div class="seccion {{ $tipo == 'historial' ? 'bitacora-historial' : '' }}">
        <div class="titulo" style="font-size: 9px; margin-bottom: 6px;">Historial de Bitácora</div>
        @forelse($alumno->bitacoras->sortByDesc('created_at') as $bitacora)
            <div class="bitacora-item">
                <div class="bitacora-header">
                    <span class="bitacora-cat 
                        @if($bitacora->categoria == 'conducta') cat-conducta 
                        @elseif($bitacora->categoria == 'felicitacion') cat-felicitacion
                        @elseif($bitacora->categoria == 'logro') cat-logro
                        @else cat-otro @endif">
                        {{ str_replace('_', ' ', $bitacora->categoria) }}
                    </span>
                    <span class="bitacora-fecha">{{ $bitacora->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="bitacora-desc">{{ $bitacora->descripcion }}</div>
                <div class="bitacora-fecha">Registrado por: {{ $bitacora->user->name ?? 'Sistema' }}</div>
            </div>
        @empty
            <p style="font-size: 8px; color: #6c757d; text-align: center; padding: 10px;">No hay entradas en la bitácora.</p>
        @endforelse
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