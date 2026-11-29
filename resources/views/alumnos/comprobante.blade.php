<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Inscripción</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        @page { 
            size: letter landscape; 
            margin: 0.4cm; 
        }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 9px; 
            color: #2c3e50; 
            line-height: 1.3; 
            background: #fff;
        }
        
        .page-container {
            width: 100%;
            overflow: hidden; /* clearfix para floats */
            min-height: 100vh;
        }
        
        .comprobante {
            width: 45%;
            float: left;
            padding: 0.4cm;
            box-sizing: border-box;
            position: relative;
            background: white;
        }
        
        .comprobante:first-child {
            border-right: 1px dashed #1B2A4A;
            margin-right: 2%; /* Espacio entre copias */
        }
        
        .comprobante-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 40px); /* menos espacio botones */
        }
        
        .marca-agua {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 72px;
            font-weight: 800;
            color: rgba(27, 42, 74, 0.06);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            font-family: 'Helvetica', 'Arial', sans-serif;
            letter-spacing: 2px;
        }
        
        .comprobante-content {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 10px 0;
            margin-bottom: 5px;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
            .page-container { height: auto; min-height: 0; }
        }
        
        .btn-print, .btn-close {
            border: none;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
            transition: all 0.2s;
        }
        
        .btn-print { background: #1B2A4A; color: white; }
        .btn-print:hover { background: #152038; transform: translateY(-1px); }
        .btn-close { background: #6c757d; color: white; }
        .btn-close:hover { background: #5a6268; transform: translateY(-1px); }

        /* ===== ESTILOS DEL COMPROBANTE ===== */
        
        .header { display: flex; align-items: center; border-bottom: 2px solid #1B2A4A; padding-bottom: 5px; margin-bottom: 8px; }
        .header .logo { width: 14%; text-align: center; flex-shrink: 0; }
        .header .logo img { max-height: 42px; width: auto; }
        .header .info { width: 86%; padding-left: 8px; }
        .header .info h1 { font-size: 12px; font-weight: 700; color: #1B2A4A; text-transform: uppercase; margin: 0 0 2px 0; line-height: 1.2; }
        .header .info p { font-size: 7.5px; color: #6c757d; margin: 1px 0; line-height: 1.3; }
        .header .info .lema { font-size: 7px !important; font-style: italic; color: #8898aa !important; }
        
        .separador { border-top: 1px solid #1B2A4A; margin: 5px 0 6px 0; opacity: 0.3; }
        
        .datos-principales { display: flex; margin-bottom: 8px; gap: 8px; }
        .datos-principales .foto { width: 16%; text-align: center; flex-shrink: 0; }
        .datos-principales .foto img { width: 2.2cm; height: 2.6cm; object-fit: cover; border: 2px solid #1B2A4A; border-radius: 3px; }
        .datos-principales .foto .sin-foto { width: 2.2cm; height: 2.6cm; border: 2px dashed #1B2A4A; border-radius: 3px; display: flex; align-items: center; justify-content: center; font-size: 7px; color: #1B2A4A; background: #f8fafc; }
        .datos-principales .info { width: 84%; padding-left: 6px; display: flex; flex-direction: column; justify-content: center; }
        .datos-principales .info .nombre { font-size: 13px; font-weight: 700; color: #1B2A4A; margin: 0 0 3px 0; line-height: 1.2; }
        .datos-principales .info .detalle { font-size: 8px; color: #6c757d; margin: 1px 0; line-height: 1.3; }
        .datos-principales .info .detalle strong { color: #2c3e50; }
        
        .cuerpo { display: flex; gap: 10px; flex: 1; min-height: 0; }
        .col { width: 50%; min-width: 0; display: flex; flex-direction: column; }
        .seccion { margin-bottom: 6px; flex-shrink: 0; }
        .seccion .titulo { font-size: 7.5px; font-weight: 700; text-transform: uppercase; color: #1B2A4A; border-bottom: 1.2px solid #1B2A4A; padding-bottom: 1.5px; margin-bottom: 3px; letter-spacing: 0.3px; }
        .seccion .campo { display: flex; padding: 1px 0; font-size: 8px; line-height: 1.3; }
        .seccion .campo .label { width: 38%; color: #6c757d; flex-shrink: 0; }
        .seccion .campo .valor { width: 62%; font-weight: 600; color: #1B2A4A; word-break: break-word; }
        
        .tutor-item { background: #f8fafc; padding: 2px 5px; margin-bottom: 2px; border-radius: 2px; font-size: 8px; border-left: 2px solid #1B2A4A; }
        .tutor-item .nombre { font-weight: 700; color: #1B2A4A; margin-bottom: 1px; }
        .tutor-item .detalle { font-size: 6.5px; color: #6c757d; line-height: 1.3; }
        
        .bitacora-item { border-left: 2px solid #1B2A4A; padding: 3px 6px; margin-bottom: 4px; background: #f9f9f9; border-radius: 0 2px 2px 0; font-size: 7.5px; }
        .bitacora-header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 2px; gap: 5px; }
        .bitacora-cat { font-size: 6.5px; font-weight: 700; text-transform: uppercase; padding: 1px 4px; border-radius: 2px; white-space: nowrap; flex-shrink: 0; }
        .cat-conducta { background: #fce4e4; color: #dc3545; }
        .cat-felicitacion { background: #e4fce4; color: #28a745; }
        .cat-logro { background: #fef3cd; color: #e0a800; }
        .cat-otro { background: #e4f0fc; color: #1B6FA0; }
        .bitacora-fecha { font-size: 6.5px; color: #6c757d; white-space: nowrap; }
        .bitacora-desc { font-size: 7.5px; line-height: 1.35; color: #2c3e50; }
        
        .firmas { margin-top: auto; padding-top: 8px; border-top: 1.5px solid #1B2A4A; display: flex; justify-content: space-around; gap: 10px; }
        .firma { text-align: center; width: 48%; min-width: 0; }
        .firma .linea { border-top: 1px solid #1B2A4A; width: 100%; margin: 18px auto 4px; }
        .firma .nombre { font-size: 8.5px; font-weight: 700; color: #1B2A4A; margin-bottom: 1px; }
        .firma .cargo { font-size: 6.5px; color: #6c757d; }
        
        .pie { margin-top: 6px; padding-top: 3px; border-top: 1px solid #dee2e6; display: flex; justify-content: space-between; font-size: 6px; color: #adb5bd; }
        
        .historial-minimal { margin-bottom: 10px; padding: 8px; background: #f8fafc; border-left: 3px solid #1B2A4A; border-radius: 3px; }
        .historial-minimal .nombre { font-size: 12px; font-weight: 700; color: #1B2A4A; margin-bottom: 3px; }
        .historial-minimal .detalles { font-size: 7.5px; color: #2c3e50; line-height: 1.4; }
        .historial-minimal .detalles strong { color: #1B2A4A; }
        
        .bitacora-historial .bitacora-item { margin-bottom: 3px; padding: 2px 5px; }
        .bitacora-historial .bitacora-cat { font-size: 6px; padding: 1px 3px; }
        .bitacora-historial .bitacora-desc { font-size: 7px; }
        .bitacora-historial .bitacora-fecha { font-size: 6px; }
        
        @media screen { .page-container { min-height: 100vh; } .comprobante { box-shadow: 0 0 20px rgba(0,0,0,0.1); } .comprobante:first-child { border-right: 1px dashed #1B2A4A; margin-right: 2%; } .comprobante-content { min-height: calc(100vh - 40px); } }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Imprimir (2 copias)</button>
        <button class="btn-close" onclick="window.close()">❌ Cerrar</button>
    </div>

    <div class="page-container">
        <div class="comprobante">
            <div class="marca-agua">ESCUELA</div>
            <div class="comprobante-content">
                @include('alumnos.partials.comprobante_contenido', ['copia' => 'escuela'])
            </div>
        </div>

        <div class="comprobante">
            <div class="marca-agua">TUTOR</div>
            <div class="comprobante-content">
                @include('alumnos.partials.comprobante_contenido', ['copia' => 'tutor'])
            </div>
        </div>
    </div>
</body>
</html>
