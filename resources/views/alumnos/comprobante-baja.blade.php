<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Baja - {{ $alumno->matricula }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        @page { 
            size: letter landscape; 
            margin: 10mm 8mm; 
        }
        
        body { 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 10.5px; 
            color: #2c3e50; 
            line-height: 1.35; 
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
            padding: 10mm 8mm;
        }
        
        .page-table td:first-child {
            border-right: 1px dashed #1B2A4A;
            padding-right: 12mm;
        }
        
        .page-table td:last-child {
            padding-left: 12mm;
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
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 2px;
        }

        .comprobante-content {
            position: relative;
            z-index: 1;
        }

        /* ===== HEADER OFICIAL (pantalla e impresión) ===== */
        .header {
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #1B2A4A;
        }
        
        .header .flex {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            gap: 12px;
        }
        
        .header .logo {
            flex: 0 0 auto;
            width: 100px;
        }
        
        .header .logo img {
            max-height: 70px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        
        .header .info {
            flex: 1 1 auto;
            min-width: 0;
        }
        
        .header h1 {
            font-size: 14px;
            font-weight: 700;
            color: #1B2A4A;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .header .tipo-doc {
            font-size: 9px;
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        
        .header p {
            font-size: 10px;
            margin: 2px 0;
            color: #2c3e50;
            line-height: 1.3;
        }
        
        .header .lema {
            font-size: 8.5px;
            color: #6c757d;
            font-style: italic;
            margin-top: 2px !important;
        }
        
        /* ===== DATOS IDENTIFICACIÓN ===== */
        .datos-identificacion {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 12px;
            padding: 8px;
            background: #f8fafc;
            border: 1px solid #dee2e6;
            border-radius: 3px;
            font-size: 8.5px;
        }
        
        .datos-identificacion > div {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .datos-identificacion .label {
            color: #6c757d;
            font-weight: 600;
            font-size: 7.5px;
            text-transform: uppercase;
        }
        
        .datos-identificacion .valor {
            color: #2c3e50;
            font-weight: 500;
            word-break: break-word;
        }

        .datos-alumno .info .detalle {
            font-size: 8.5px;
            color: #6c757d;
            margin: 2px 0;
            line-height: 1.4;
        }
        
        .datos-alumno .info .detalle strong { color: #2c3e50; }

        .hechos-relatados {
            background: #f0f0f0;
            border: 1px solid #999;
            padding: 10px;
            margin-bottom: 12px;
        }
        
        .hechos-relatados .titulo {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #1B2A4A;
            border-bottom: 1px solid #1B2A4A;
            padding-bottom: 3px;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }
        
        .hechos-relatados .contenido {
            font-size: 9px;
            line-height: 1.5;
            white-space: pre-wrap;
            color: #1a1a1a;
        }

        .datos-baja {
            background: #f8fafc;
            border-left: 3px solid #1B2A4A;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 3px;
        }
        
        .datos-baja .titulo {
            font-size: 9px;
            font-weight: 700;
            color: #1B2A4A;
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        
        .datos-baja .campo {
            display: flex;
            font-size: 8.5px;
            margin: 3px 0;
            line-height: 1.4;
        }
        .datos-baja .campo .label {
            width: 30%;
            color: #6c757d;
            font-weight: 600;
            flex-shrink: 0;
        }
        .datos-baja .campo .valor {
            width: 70%;
            color: #2c3e50;
            word-break: break-word;
        }

        .tutor-info {
            background: #f8fafc;
            border: 1px solid #dee2e6;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 3px;
        }
        
        .tutor-info .titulo {
            font-size: 9px;
            font-weight: 700;
            color: #1B2A4A;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .tutor-info .campo {
            font-size: 8.5px;
            margin: 2px 0;
        }

        .firmas {
            margin-top: 16px;
            padding-top: 10px;
            border-top: 1.5px solid #1B2A4A;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        
        .firma {
            text-align: center;
            min-width: 0;
        }
        
        .firma .linea {
            border-top: 1px solid #1B2A4A;
            width: 100%;
            margin: 28px auto 6px;
            min-height: 30px;
        }
        
        .firma .nombre { font-size: 9px; font-weight: 700; color: #1B2A4A; margin-bottom: 1px; }
        .firma .cargo { font-size: 7.5px; color: #6c757d; }

        .pie {
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px solid #999;
            display: flex;
            justify-content: space-between;
            font-size: 7px;
            color: #6c757d;
        }

        @media screen { 
            .comprobante { box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        }

        /* ===== IMPRESIÓN: forzar estilos críticos ===== */
        @media print {
            /* Forzar grid de firmas en impresión */
            .firmas {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 8px !important;
            }
            .firma { display: block !important; width: 100% !important; min-width: 0 !important; }
            
            .header .flex {
                display: flex !important;
                flex-direction: row !important;
                align-items: flex-start !important;
                gap: 12px !important;
            }
            .header .logo {
                flex: 0 0 auto !important;
                width: 100px !important;
            }
            .header .info {
                flex: 1 1 auto !important;
                min-width: 0 !important;
            }
            .header .logo img {
                max-height: 70px !important;
                width: auto !important;
            }
            
            .datos-identificacion {
                display: grid !important;
                grid-template-columns: repeat(4, 1fr) !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Imprimir (2 copias)</button>
        <button class="btn-close" onclick="window.location.href='{{ route('alumnos.show', $alumno->id) }}'">Cerrar</button>
    </div>

    <table class="page-table">
        <tr>
            <!-- COPIA 1: ESCUELA -->
            <td>
                <div class="comprobante">
                    <div class="marca-agua">ESCUELA</div>
                    <div class="comprobante-content">
                        @include('alumnos.partials.comprobante_baja_contenido', ['copia' => 'escuela'])
                    </div>
                </div>
            </td>
            
            <!-- COPIA 2: TUTOR -->
            <td>
                <div class="comprobante">
                    <div class="marca-agua">TUTOR</div>
                    <div class="comprobante-content">
                        @include('alumnos.partials.comprobante_baja_contenido', ['copia' => 'tutor'])
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
        }