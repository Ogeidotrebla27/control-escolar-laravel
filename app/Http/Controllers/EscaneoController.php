<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Escaneo;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EscaneoController extends Controller
{
    /**
     * Mostrar vista del escáner QR (modo kiosco opcional con ?kiosco=1)
     */
    public function index(Request $request)
    {
        $kiosco = $request->boolean('kiosco');

        return view('escaneo.index', compact('kiosco'));
    }

    /**
     * Procesar escaneo de QR y registrar en bitácora
     */
    public function registrar(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'tipo_evento' => 'required|in:entrada,salida,biblioteca,control',
            'dispositivo' => 'nullable|string|max:255',
        ]);

        $token = $request->input('token');
        $tipoEvento = $request->input('tipo_evento');
        $dispositivo = $request->input('dispositivo', 'Desconocido');

        // Buscar por token en alumnos
        $alumno = Alumno::where('token_validacion', $token)->first();
        $personal = Personal::where('token_validacion', $token)->first();

        $entidad = $alumno ?? $personal;
        $tipoEntidad = $alumno ? 'alumno' : 'personal';

        if (!$entidad) {
            return response()->json([
                'success' => false,
                'message' => 'Token de validación no encontrado o inválido.',
            ], 404);
        }

        // Registrar en bitácora de escaneos
        $escaneo = Escaneo::create([
            'alumno_id' => $alumno ? $alumno->id : null,
            'personal_id' => $personal ? $personal->id : null,
            'tipo_evento' => $tipoEvento,
            'token_valido' => $token,
            'ip_origen' => $request->ip(),
            'dispositivo' => $dispositivo,
        ]);

        return response()->json([
            'success' => true,
            'tipo' => $tipoEntidad,
            'entidad' => $entidad,
            'token' => $token,
            'tipo_evento' => $tipoEvento,
            'tipo_evento_label' => $escaneo->tipoEventoLabel(),
            'fecha' => now()->format('d/m/Y H:i'),
            'redirect_url' => route('validar', ['token' => $token]),
        ]);
    }

    /**
     * Mostrar bitácora de escaneos
     */
    public function bitacora(Request $request)
    {
        $query = Escaneo::with(['alumno', 'personal']);

        // Filtros opcionales
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        if ($request->filled('tipo_evento')) {
            $query->where('tipo_evento', $request->tipo_evento);
        }
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->whereHas('alumno', function ($sub) use ($buscar) {
                    $sub->where('nombre_completo', 'like', "%{$buscar}%")
                        ->orWhere('matricula', 'like', "%{$buscar}%");
                })->orWhereHas('personal', function ($sub) use ($buscar) {
                    $sub->where('nombre_completo', 'like', "%{$buscar}%")
                        ->orWhere('curp', 'like', "%{$buscar}%");
                })->orWhere('token_valido', 'like', "%{$buscar}%");
            });
        }

        $escaneos = $query->latest()->paginate(20)->withQueryString();

        $tiposEvento = [
            'entrada' => 'Entrada',
            'salida' => 'Salida',
            'biblioteca' => 'Biblioteca',
            'control' => 'Control',
        ];

        return view('escaneo.bitacora', compact('escaneos', 'tiposEvento'));
    }
}
