<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Personal;
use App\Models\Configuracion;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class CredencialController extends Controller
{
    // ==========================================
    // VALIDACIÓN PÚBLICA POR QR (sin autenticación)
    // ==========================================

    public function validar($token)
    {
        $alumno = Alumno::with('foto')->where('token_validacion', $token)->first();
        if ($alumno) {
            $config = Configuracion::first();
            return view('credenciales.validar', [
                'tipo' => 'alumno',
                'entidad' => $alumno,
                'config' => $config,
                'qrUrl' => url('/validar/' . $token),
            ]);
        }

        $personal = Personal::with('foto')->where('token_validacion', $token)->first();
        if ($personal) {
            $config = Configuracion::first();
            return view('credenciales.validar', [
                'tipo' => 'personal',
                'entidad' => $personal,
                'config' => $config,
                'qrUrl' => url('/validar/' . $token),
            ]);
        }

        abort(404, 'Token de validación no encontrado.');
    }

    // ==========================================
    // CREDENCIAL ESCOLAR - ALUMNO (PDF CR80)
    // ==========================================

    public function credencialAlumnoPdf($id)
    {
        $alumno = Alumno::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($alumno->token_validacion ?? url('/validar/' . $alumno->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($alumno);
        $vigencia = $this->getVigenciaDate($cicloActual);

        $pdf = Pdf::loadView('credenciales.credencial_alumno', compact('alumno', 'config', 'qrData', 'logoDataUri', 'fotoDataUri', 'vigencia'))
                  ->setPaper([0, 0, 242, 153], 'portrait');

        return $pdf->stream("credencial-alumno-{$alumno->matricula}.pdf");
    }

    // ==========================================
    // CONSTANCIA DE ESTUDIOS - ALUMNO (PDF)
    // ==========================================

    public function constanciaEstudiosAlumnoPdf($id)
    {
        $alumno = Alumno::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($alumno->token_validacion ?? url('/validar/' . $alumno->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($alumno);

        $pdf = Pdf::loadView('credenciales.constancia_estudios_alumno', compact('alumno', 'config', 'cicloActual', 'qrData', 'logoDataUri', 'fotoDataUri'))
                  ->setPaper('letter', 'portrait');

        return $pdf->stream("constancia-estudios-{$alumno->matricula}.pdf");
    }

    // ==========================================
    // CREDENCIAL DE TRABAJADOR - PERSONAL (PDF CR80)
    // ==========================================

    public function credencialPersonalPdf($id)
    {
        $personal = Personal::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($personal->token_validacion ?? url('/validar/' . $personal->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($personal);
        $vigencia = $this->getVigenciaDate($cicloActual);

        $pdf = Pdf::loadView('credenciales.credencial_personal', compact('personal', 'config', 'qrData', 'logoDataUri', 'fotoDataUri', 'vigencia'))
                  ->setPaper([0, 0, 242, 153], 'portrait');

        return $pdf->stream("credencial-trabajador-{$personal->curp}.pdf");
    }

    // ==========================================
    // CONSTANCIA LABORAL - PERSONAL (PDF)
    // ==========================================

    public function constanciaLaboralPersonalPdf($id)
    {
        $personal = Personal::with('foto')->findOrFail($id);
        $config = Configuracion::first();

        $qrData = $this->generarQrSvg($personal->token_validacion ?? url('/validar/' . $personal->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($personal);

        $pdf = Pdf::loadView('credenciales.constancia_laboral_personal', compact('personal', 'config', 'qrData', 'logoDataUri', 'fotoDataUri'))
                  ->setPaper('letter', 'portrait');

        return $pdf->stream("constancia-laboral-{$personal->curp}.pdf");
    }

    // ==========================================
    // CONSTANCIA DE ESTUDIOS - ALUMNO (IMPRESIÓN WEB)
    // ==========================================

    public function constanciaEstudiosAlumnoPrint($id)
    {
        $alumno = Alumno::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($alumno->token_validacion ?? url('/validar/' . $alumno->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($alumno);

        return view('credenciales.constancia_estudios_alumno_print', compact('alumno', 'config', 'cicloActual', 'qrData', 'logoDataUri', 'fotoDataUri'));
    }

    // ==========================================
    // CONSTANCIA LABORAL - PERSONAL (IMPRESIÓN WEB)
    // ==========================================

    public function constanciaLaboralPersonalPrint($id)
    {
        $personal = Personal::with('foto')->findOrFail($id);
        $config = Configuracion::first();

        $qrData = $this->generarQrSvg($personal->token_validacion ?? url('/validar/' . $personal->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($personal);

        return view('credenciales.constancia_laboral_personal_print', compact('personal', 'config', 'qrData', 'logoDataUri', 'fotoDataUri'));
    }

    // ==========================================
    // CREDENCIAL ESCOLAR - ALUMNO (IMPRESIÓN WEB)
    // ==========================================

    public function credencialAlumnoPrint($id)
    {
        $alumno = Alumno::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($alumno->token_validacion ?? url('/validar/' . $alumno->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($alumno);
        $vigencia = $this->getVigenciaDate($cicloActual);

        return view('credenciales.credencial_alumno_print', compact('alumno', 'config', 'cicloActual', 'qrData', 'logoDataUri', 'fotoDataUri', 'vigencia'));
    }

    // ==========================================
    // CREDENCIAL DE TRABAJADOR - PERSONAL (IMPRESIÓN WEB)
    // ==========================================

    public function credencialPersonalPrint($id)
    {
        $personal = Personal::with('foto')->findOrFail($id);
        $config = Configuracion::first();
        $cicloActual = $config ? $config->ciclo_actual : null;

        $qrData = $this->generarQrSvg($personal->token_validacion ?? url('/validar/' . $personal->id));
        $logoDataUri = $this->getImageDataUri($config->logo ?? null);
        $fotoDataUri = $this->getFotoDataUri($personal);
        $vigencia = $this->getVigenciaDate($cicloActual);

        return view('credenciales.credencial_personal_print', compact('personal', 'config', 'cicloActual', 'qrData', 'logoDataUri', 'fotoDataUri', 'vigencia'));
    }

    // ==========================================
    // MÉTODOS AUXILIARES
    // ==========================================

    /**
     * Genera un código QR en formato SVG como data URI base64 para DomPDF
     */
    private function generarQrSvg($texto): string
    {
        $options = new QROptions([
            'outputInterface' => \chillerlan\QRCode\Output\QRMarkupSVG::class,
            'version' => 5,
            'scale' => 6,
            'eccLevel' => 'L',
            'outputBase64' => true,
            'svgAddXmlHeader' => false,
        ]);

        $qrCode = new QRCode($options);
        $result = $qrCode->render($texto);

        return $result;
    }

    /**
     * Convierte una ruta de imagen a data URI base64 para DomPDF
     * Busca en storage/app/public/ y public/storage/ (symlink)
     */
    private function getImageDataUri($ruta = null): string|null
    {
        if (!$ruta) {
            return null;
        }

        $rutasPosibles = [
            public_path($ruta),
            public_path('storage/' . $ruta),
            storage_path('app/public/' . $ruta),
        ];

        foreach ($rutasPosibles as $rutaCompleta) {
            if (file_exists($rutaCompleta)) {
                $datos = file_get_contents($rutaCompleta);
                $mime = mime_content_type($rutaCompleta);
                return 'data:' . $mime . ';base64,' . base64_encode($datos);
            }
        }

        return null;
    }

    /**
     * Obtiene la foto de una entidad (alumno o personal) como data URI base64
     */
    private function getFotoDataUri($entidad): string|null
    {
        // Intentar desde relación polimórfica Foto
        $fotoRel = $entidad->foto()->first();
        if ($fotoRel) {
            $rutasPosibles = [
                public_path('storage/' . $fotoRel->ruta),
                storage_path('app/public/' . $fotoRel->ruta),
            ];
            foreach ($rutasPosibles as $rutaCompleta) {
                if (file_exists($rutaCompleta)) {
                    $datos = file_get_contents($rutaCompleta);
                    $mime = mime_content_type($rutaCompleta);
                    return 'data:' . $mime . ';base64,' . base64_encode($datos);
                }
            }
        }

        // Intentar desde columna legacy 'foto'
        $fotoCol = $entidad->attributes['foto'] ?? null;
        if ($fotoCol) {
            $rutasPosibles = [
                public_path($fotoCol),
                public_path('storage/' . $fotoCol),
                storage_path('app/public/' . $fotoCol),
            ];
            foreach ($rutasPosibles as $rutaCompleta) {
                if (file_exists($rutaCompleta)) {
                    $datos = file_get_contents($rutaCompleta);
                    $mime = mime_content_type($rutaCompleta);
                    return 'data:' . $mime . ';base64,' . base64_encode($datos);
                }
            }
        }

        return null;
    }

    /**
     * Calcula la fecha de vigencia: último día de agosto del ciclo actual
     */
    private function getVigenciaDate($cicloActual): string
    {
        if (!$cicloActual) {
            return '31/08/' . date('Y');
        }

        if (preg_match('/(\d{4})-\d{4}/', $cicloActual, $matches)) {
            $anioFin = (int)$matches[1] + 1;
        } else {
            $anioFin = (int)date('Y') + 1;
        }

        return '31/08/' . $anioFin;
    }
}