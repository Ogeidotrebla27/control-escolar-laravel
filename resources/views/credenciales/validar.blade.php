<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Credencial - {{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: #1e3a8a;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 1.5rem; margin-bottom: 8px; }
        .header p { opacity: 0.9; font-size: 0.9rem; }
        .content { padding: 30px; text-align: center; }
        .foto { width: 120px; height: 150px; object-fit: cover; border-radius: 8px; margin: 0 auto 20px; border: 3px solid #e5e7eb; background: #f3f4f6; display: block; }
        .qr { margin: 25px 0; }
        .qr img { width: 120px; height: 120px; }
        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .badge-alumno { background: #dbeafe; color: #1e40af; }
        .badge-personal { background: #dcfce7; color: #166534; }
        .datos { text-align: left; margin-top: 25px; }
        .datos p { margin: 8px 0; color: #374151; }
        .datos strong { color: #111827; }
        .qr-code-container { margin: 20px 0; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; font-size: 0.8rem; color: #6b7280; border-top: 1px solid #e5e7eb; }
        .validado { color: #166534; font-weight: 700; font-size: 1.1rem; margin-bottom: 15px; }
        .no-encontrado { color: #dc2626; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 {{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }}</h1>
            <p>{{ $config->zona_escolar ?? '' }} · {{ $config->sector_educativo ?? '' }}</p>
        </div>

        <div class="content">
            @if($entidad)
                <div class="validado">✓ Credencial válida y verificada</div>

                <span class="badge badge-{{ $tipo }}">
                    {{ $tipo === 'alumno' ? 'ALUMNO' : 'PERSONAL DOCENTE / ADMINISTRATIVO' }}
                </span>

                @if($entidad->foto_url)
                    <img src="{{ $entidad->foto_url }}" alt="Foto" class="foto">
                @endif

                <div class="datos">
                    <p><strong>Nombre:</strong> {{ $entidad->nombre_completo }}</p>
                    @if($tipo === 'alumno')
                        <p><strong>CURP:</strong> {{ $entidad->curp }}</p>
                        <p><strong>Matrícula:</strong> {{ $entidad->matricula }}</p>
                        <p><strong>Grado / Grupo:</strong> {{ $entidad->grado_grupo }}</p>
                        <p><strong>Turno:</strong> {{ $entidad->turno }}</p>
                    @else
                        <p><strong>CURP:</strong> {{ $entidad->curp }}</p>
                        <p><strong>RFC:</strong> {{ $entidad->rfc }}</p>
                        <p><strong>Función:</strong> {{ $entidad->funcion }}</p>
                        <p><strong>Clave Presupuestal:</strong> {{ $entidad->clave_presupuestal ?? '—' }}</p>
                        <p><strong>Tipo de Plaza:</strong> {{ $entidad->tipo_plaza }}</p>
                        <p><strong>Turno:</strong> {{ $entidad->turno }}</p>
                        <p><strong>Estatus:</strong> {{ $entidad->estatus }}</p>
                    @endif
                </div>

                <div class="qr-code-container">
                    <img src="{{ $qrData ?? $entidad->token_validacion }}" alt="QR de validación" class="qr">
                    <p style="font-size: 0.8rem; color: #6b7280; margin-top: 8px;">Escanear para validar</p>
                </div>
            @else
                <div class="no-encontrado">✗ Credencial no encontrada o inválida</div>
                <p style="color: #6b7280; margin-top: 15px;">El token de validación no corresponde a ningún registro en el sistema.</p>
            @endif
        </div>

        <div class="footer">
            {{ $config->nombre_escuela ?? 'Escuela Primaria Cuauhtémoc' }} - Sistema de Control Escolar<br>
            Validación generada en: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
