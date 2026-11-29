<?php

namespace App\Http\Controllers;

use App\Models\BajaSolicitud;
use App\Models\Alumno;
use App\Models\Tutor;
use App\Models\Bitacora;
use App\Models\Configuracion;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BajaSolicitudController extends Controller
{
    /**
     * Listar solicitudes de baja
     */
    public function index(Request $request)
    {
        $query = BajaSolicitud::with(['alumno', 'solicitante', 'autorizador'])
            ->visiblesParaUsuario(Auth::user());

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('alumno', function ($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('apellidos', 'LIKE', "%{$search}%")
                  ->orWhere('curp', 'LIKE', "%{$search}%")
                  ->orWhere('matricula', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo_baja')) {
            $query->where('tipo_baja', $request->tipo_baja);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_solicitada', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_solicitada', '<=', $request->fecha_hasta);
        }

        $solicitudes = $query->orderBy('created_at', 'desc')->paginate(20);

        // Estadísticas
        $stats = [
            'total' => BajaSolicitud::visiblesParaUsuario(Auth::user())->count(),
            'pendientes' => BajaSolicitud::visiblesParaUsuario(Auth::user())->pendientes()->count(),
            'en_revision' => BajaSolicitud::visiblesParaUsuario(Auth::user())->enRevision()->count(),
            'aprobadas' => BajaSolicitud::visiblesParaUsuario(Auth::user())->aprobadas()->count(),
            'ejecutadas' => BajaSolicitud::visiblesParaUsuario(Auth::user())->ejecutadas()->count(),
            'rechazadas' => BajaSolicitud::visiblesParaUsuario(Auth::user())->rechazadas()->count(),
            'canceladas' => BajaSolicitud::visiblesParaUsuario(Auth::user())->canceladas()->count(),
        ];

        return view('baja-solicitudes.index', compact('solicitudes', 'stats'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $tiposBaja = [
            'voluntaria' => 'Voluntaria',
            'traslado' => 'Traslado',
            'definitiva' => 'Definitiva',
            'otra' => 'Otra',
        ];

        return view('baja-solicitudes.create', compact('tiposBaja'));
    }

    /**
     * Guardar nueva solicitud
     */
    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'tipo_baja' => 'required|in:voluntaria,traslado,definitiva,otra',
            'motivo' => 'required|string|max:1000',
            'fecha_efectiva' => 'required|date|after_or_equal:today',
            'archivo_adjunto' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $alumno = Alumno::findOrFail($request->alumno_id);

        // Verificar que el alumno esté en estatus Regular
        if ($alumno->estatus !== 'Regular') {
            return back()->withErrors(['alumno_id' => 'El alumno debe tener estatus Regular para solicitar baja.'])->withInput();
        }

        $data = $request->except('archivo_adjunto');

        // Determinar solicitante
        $user = Auth::user();
        if ($user->hasRole('Tutor')) {
            $tutor = $user->tutor;
            if ($tutor && $alumno->tutores()->where('tutores.id', $tutor->id)->exists()) {
                $data['solicitante_id'] = $tutor->id;
                $data['solicitante_type'] = Tutor::class;
            } else {
                $data['solicitante_id'] = $user->id;
                $data['solicitante_type'] = User::class;
            }
        } else {
            $data['solicitante_id'] = $user->id;
            $data['solicitante_type'] = User::class;
        }

        // Guardar archivo adjunto
        if ($request->hasFile('archivo_adjunto')) {
            $file = $request->file('archivo_adjunto');
            $nombreArchivo = 'baja_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bajas'), $nombreArchivo);
            $data['archivo_adjunto'] = 'uploads/bajas/' . $nombreArchivo;
        }

        $solicitud = BajaSolicitud::create($data);

        // Registrar en bitácora
        Bitacora::create([
            'categoria' => 'baja_alumno',
            'entidad_id' => $alumno->id,
            'entidad_type' => Alumno::class,
            'descripcion' => "Solicitud de baja creada: {$solicitud->tipo_baja_label} - {$solicitud->motivo}. Folio: {$solicitud->folio}",
            'origen' => 'auto',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('baja-solicitudes.show', $solicitud)
                         ->with('success', 'Solicitud de baja creada correctamente. Folio: ' . $solicitud->folio);
    }

    public function show(BajaSolicitud $solicitud)
    {
        $this->authorize('view', $solicitud);
        $solicitud->load(['alumno.tutores', 'solicitante', 'autorizador']);
        return view('baja-solicitudes.show', compact('solicitud'));
    }

    public function aprobar(Request $request, BajaSolicitud $solicitud)
    {
        $this->authorize('aprobar', $solicitud);
        $request->validate(['observaciones_autorizador' => 'nullable|string|max:1000']);
        $solicitud->update(['estado' => 'aprobada', 'autorizado_por' => Auth::id(), 'fecha_autorizacion' => now(), 'observaciones_autorizador' => $request->observaciones_autorizador]);
        return redirect()->route('baja-solicitudes.show', $solicitud)->with('success', 'Solicitud aprobada correctamente. Ahora puede ejecutarse.');
    }

    public function rechazar(Request $request, BajaSolicitud $solicitud)
    {
        $this->authorize('rechazar', $solicitud);
        $request->validate(['observaciones_autorizador' => 'required|string|max:1000']);
        $solicitud->update(['estado' => 'rechazada', 'autorizado_por' => Auth::id(), 'fecha_autorizacion' => now(), 'observaciones_autorizador' => $request->observaciones_autorizador]);
        return redirect()->route('baja-solicitudes.show', $solicitud)->with('success', 'Solicitud rechazada correctamente.');
    }

    public function ejecutar(Request $request, BajaSolicitud $solicitud)
    {
        $this->authorize('ejecutar', $solicitud);
        $alumno = $solicitud->alumno;
        $estatusAnterior = $alumno->estatus;
        $alumno->update(['estatus' => 'Baja']);
        $solicitud->update(['estado' => 'ejecutada']);
        Bitacora::create(['categoria' => 'baja_alumno', 'entidad_id' => $alumno->id, 'entidad_type' => Alumno::class, 'descripcion' => "Baja ejecutada: {$solicitud->tipo_baja_label} - {$solicitud->motivo}. Folio: {$solicitud->folio}. Autorizado por: {$solicitud->autorizador->name ?? 'Sistema'}. Fecha efectiva: {$solicitud->fecha_efectiva}. Estatus anterior: {$estatusAnterior}", 'origen' => 'auto', 'user_id' => Auth::id()]);
        return redirect()->route('baja-solicitudes.show', $solicitud)->with('success', 'Baja ejecutada correctamente. El alumno ahora tiene estatus "Baja". Se ha generado comprobante disponible para impresión.');
    }

    public function cancelar(Request $request, BajaSolicitud $solicitud)
    {
        $this->authorize('cancelar', $solicitud);
        $request->validate(['observaciones_autorizador' => 'nullable|string|max:1000']);
        $solicitud->update(['estado' => 'cancelada', 'observaciones_autorizador' => $request->observaciones_autorizador]);
        return redirect()->route('baja-solicitudes.show', $solicitud)->with('success', 'Solicitud cancelada correctamente.');
    }

    public function reactivar(Request $request, BajaSolicitud $solicitud)
    {
        $this->authorize('reactivar', $solicitud);
        $request->validate(['observaciones_autorizador' => 'nullable|string|max:1000']);
        $alumno = $solicitud->alumno;
        $estatusAnterior = $alumno->estatus;
        $alumno->update(['estatus' => 'Regular']);
        Bitacora::create(['categoria' => 'alta_alumno', 'entidad_id' => $alumno->id, 'entidad_type' => Alumno::class, 'descripcion' => "Reingreso de alumno dado de baja. Folio baja original: {$solicitud->folio}. Motivo baja: {$solicitud->tipo_baja_label} - {$solicitud->motivo}. Autorizado por: " . Auth::user()->name . ". Estatus anterior: {$estatusAnterior}", 'origen' => 'auto', 'user_id' => Auth::id()]);
        return redirect()->route('baja-solicitudes.show', $solicitud)->with('success', 'Alumno reactivado correctamente. Ahora tiene estatus "Regular".');
    }

    public function buscarAlumnos(Request $request)
    {
        $search = $request->input('q');
        if (empty($search)) { return response()->json([]); }
        $alumnos = Alumno::where('estatus', 'Regular')->where(function($q) use ($search) { $q->where('nombre', 'LIKE', "%{$search}%")->orWhere('apellidos', 'LIKE', "%{$search}%")->orWhere('curp', 'LIKE', "%{$search}%")->orWhere('matricula', 'LIKE', "%{$search}%"); })->orderBy('apellidos')->take(10)->get(['id', 'nombre', 'apellidos', 'curp', 'matricula', 'grado', 'grupo']);
        return response()->json($alumnos);
    }

    public function comprobante(BajaSolicitud $solicitud)
    {
        $this->authorize('imprimir', $solicitud);
        $solicitud->load(['alumno.tutores', 'solicitante', 'autorizador']);
        $config = Configuracion::first();
        $qrCode = QrCode::format('svg')->size(80)->margin(2)->generate(route('baja-solicitudes.comprobante', $solicitud->id));
        return view('baja-solicitudes.comprobante', compact('solicitud', 'config', 'qrCode'));
    }

    public function comprobantePdf(BajaSolicitud $solicitud)
    {
        $this->authorize('imprimir', $solicitud);
        $solicitud->load(['alumno.tutores', 'solicitante', 'autorizador']);
        $config = Configuracion::first();
        $qrCode = QrCode::format('svg')->size(80)->margin(2)->generate(route('baja-solicitudes.comprobante', $solicitud->id));
        $pdf = Pdf::loadView('baja-solicitudes.comprobante', compact('solicitud', 'config', 'qrCode'))->setPaper('letter', 'landscape');
        return $pdf->stream("comprobante-baja-{$solicitud->folio}.pdf");
    }

    public function print(BajaSolicitud $solicitud)
    {
        $this->authorize('imprimir', $solicitud);
        $solicitud->load(['alumno.tutores', 'solicitante', 'autorizador']);
        $config = Configuracion::first();
        return view('baja-solicitudes.print', compact('solicitud', 'config'));
    }
}