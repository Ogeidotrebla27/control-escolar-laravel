<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Inscripción</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        @page { 
            size: letter landscape; 
            margin: 0.3cm; 
        }
        
        body { 
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif; 
            font-size: 9px; 
            color: #2c3e50; 
            line-height: 1.3; 
            background: #fff;
        }
        
        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 8px 0;
            margin-bottom: 5px;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
        
        .btn-print, .btn-close {
            border: none;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-print { background: #1B2A4A; color: white; }
        .btn-close { background: #6c757d; color: white; }

        /* TABLA PRINCIPAL - 2 columnas (compatibilidad 100% Dompdf) */
        .page-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        
        .page-table td {
            width: 50%;
            vertical-align: top;
            padding: 0.3cm;
        }
        
        .page-table td:first-child {
            border-right: 1px dashed #1B2A4A;
            padding-right: 0.4cm;
        }
        
        .page-table td:last-child {
            padding-left: 0.4cm;
        }

        .comprobante {
            position: relative;
            background: white;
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
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            letter-spacing: 2px;
        }

        .comprobante-content {
            position: relative;
            z-index: 1;
        }

        /* === ESTILOS CONTENIDO === */
        
        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #1B2A4A;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        
        .header .logo { width: 14%; text-align: center; flex-shrink: 0; }
        .header .logo img { max-height: 42px; width: auto; }
        .header .info { width: 86%; padding-left: 8px; }
        .header .info h1 { font-size: 12px; font-weight: 700; color: #1B2A4A; text-transform: uppercase; margin: 0 0 2px 0; line-height: 1.2; }
        .header .info .tipo-doc { font-size: 10px; font-weight: 700; color: #1B2A4A; margin: 2px 0 4px 0; }
        .header .info p { font-size: 7.5px; color: #6c757d; margin: 1px 0; line-height: 1.3; }
        .header .info .lema { font-size: 7px !important; font-style: italic; color: #8898aa !important; }
        
        .separador { border-top: 1px solid #1B2A4A; margin: 5px 0 6px 0; opacity: 0.3; }
        
        .datos-principales {
            display: flex;
            margin-bottom: 8px;
            gap: 8px;
        }
        
        .datos-principales .foto {
            width: 16%;
            text-align: center;
            flex-shrink: 0;
        }
        
        .datos-principales .foto img {
            width: 2.2cm;
            height: 2.6cm;
            object-fit: cover;
            border: 2px solid #1B2A4A;
            border-radius: 3px;
        }
        
        .datos-principales .foto .sin-foto {
            width: 2.2cm;
            height: 2.6cm;
            border: 2px dashed #1B2A4A;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 7px;
            color: #1B2A4A;
            background: #f8fafc;
        }
        
        .datos-principales .info { 
            width: 84%; 
            padding-left: 6px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .datos-principales .info .nombre { 
            font-size: 13px; 
            font-weight: 700; 
            color: #1B2A4A; 
            margin: 0 0 3px 0; 
            line-height: 1.2;
        }
        
        .datos-principales .info .detalle {
            font-size: 8px;
            color: #6c757d;
            margin: 1px 0;
            line-height: 1.3;
        }
        
        .datos-principales .info .detalle strong { color: #2c3e50; }
        
        .cuerpo {
            display: flex;
            gap: 10px;
        }
        
        .col { 
            width: 50%; 
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        
        .seccion { margin-bottom: 6px; }
        .seccion .titulo { 
            font-size: 7.5px; 
            font-weight: 700; 
            text-transform: uppercase; 
            color: #1B2A4A; 
            border-bottom: 1.2px solid #1B2A4A; 
            padding-bottom: 1.5px; 
            margin-bottom: 3px; 
            letter-spacing: 0.3px;
        }
        
        .seccion .campo { display: flex; padding: 1px 0; font-size: 8px; line-height: 1.3; }
        .seccion .campo .label { width: 38%; color: #6c757d; flex-shrink: 0; }
        .seccion .campo .valor { width: 62%; font-weight: 600; color: #1B2A4A; word-break: break-word; }
        
        .tutor-item { background: #f8fafc; padding: 2px 5px; margin-bottom: 2px; border-radius: 2px; font-size: 8px; border-left: 2px solid #1B2A4A; }
        .tutor-item .nombre { font-weight: 700; color: #1B2A4A; margin-bottom: 1px; }
        .tutor-item .detalle { font-size: 6.5px; color: #6c757d; line-height: 1.3; }
        
        .firmas { 
            margin-top: 20px; 
            padding-top: 8px; 
            border-top: 1.5px solid #1B2A4A; 
            display: flex; 
            justify-content: space-around; 
            gap: 10px;
        }
        
        .firma { 
            text-align: center; 
            width: 48%; 
            min-width: 0;
        }
        
        .firma .linea { 
            border-top: 1px solid #1B2A4A; 
            width: 100%; 
            margin: 18px auto 4px; 
        }
        
        .firma .nombre { font-size: 8.5px; font-weight: 700; color: #1B2A4A; margin-bottom: 1px; }
        .firma .cargo { font-size: 6.5px; color: #6c757d; }
        
        .pie { 
            margin-top: 6px; 
            padding-top: 3px; 
            border-top: 1px solid #dee2e6; 
            display: flex; 
            justify-content: space-between; 
            font-size: 6px; 
            color: #adb5bd;
        }
        
        .historial-minimal {
            margin-bottom: 10px;
            padding: 8px;
            background: #f8fafc;
            border-left: 3px solid #1B2A4A;
            border-radius: 3px;
        }
        
        .historial-minimal .nombre { font-size: 12px; font-weight: 700; color: #1B2A4A; margin-bottom: 3px; }
        .historial-minimal .detalles { font-size: 7.5px; color: #2c3e50; line-height: 1.4; }
        .historial-minimal .detalles strong { color: #1B2A4A; }
        
        @media screen { 
            .comprobante { box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Imprimir (2 copias)</button>
        <button class="btn-close" onclick="window.close()">Cerrar</button>
    </div>

    <table class="page-table">
        <tr>
            <!-- COPIA 1: ESCUELA -->
            <td>
                <div class="comprobante">
                    <div class="marca-agua">ESCUELA</div>
                    <div class="comprobante-content">
                        @include('alumnos.partials.comprobante_contenido', ['copia' => 'escuela'])
                    </div>
                </div>
            </td>
            
            <!-- COPIA 2: TUTOR -->
            <td>
                <div class="comprobante">
                    <div class="marca-agua">TUTOR</div>
                    <div class="comprobante-content">
                        @include('alumnos.partials.comprobante_contenido', ['copia' => 'tutor'])
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
