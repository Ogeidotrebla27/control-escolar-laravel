<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Tutor;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AlumnoController extends Controller
{
    /**
     * Listar todos los alumnos
     */
    public function index(Request $request)
    {
        $query = Alumno::with('tutores');

        // Filtro por búsqueda (nombre, apellidos, CURP, matrícula)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('apellidos', 'LIKE', "%{$search}%")
                  ->orWhere('curp', 'LIKE', "%{$search}%")
                  ->orWhere('matricula', 'LIKE', "%{$search}%");
            });
        }

        // Filtro por grado
        if ($request->filled('grado')) {
            $query->where('grado', $request->grado);
        }

        // Filtro por grupo
        if ($request->filled('grupo')) {
            $query->where('grupo', $request->grupo);
        }

        // Filtro por estatus
        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        }

        // Filtro por estatus de documentos
        if ($request->filled('estatus_documentos')) {
            $query->where('estatus_documentos', $request->estatus_documentos);
        }

        $alumnos = $query->orderBy('apellidos')->paginate(20);

        // Estadísticas generales (siempre sobre TODOS los alumnos)
        $totalAlumnos = Alumno::count();
        $totalRegulares = Alumno::where('estatus', 'Regular')->count();
        $totalIrregulares = Alumno::where('estatus', 'Irregular')->count();
        $totalBajas = Alumno::where('estatus', 'Baja')->count();
        $totalHombres = Alumno::where('sexo', 'H')->count();
        $totalMujeres = Alumno::where('sexo', 'M')->count();
        $totalDocsCompletos = Alumno::where('estatus_documentos', 'Completo')->count();
        $totalDocsIncompletos = Alumno::where('estatus_documentos', 'Incompleto')->count();

        return view('alumnos.index', compact(
            'alumnos',
            'totalAlumnos',
            'totalRegulares',
            'totalIrregulares',
            'totalBajas',
            'totalHombres',
            'totalMujeres',
            'totalDocsCompletos',
            'totalDocsIncompletos'
        ));
    }
    /**
     * Mostrar formulario de creaci\u00f3n
     */
    public function create()
    {
        $tutores = Tutor::conAlumnosActivos()->orderBy('apellidos')->get();
        return view('alumnos.create', compact('tutores'));
    }

    /**
     * Guardar nuevo alumno
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:alumnos,curp',
            'fecha_nacimiento' => 'required|date',
            'grado' => 'required|string|max:10',
            'grupo' => 'required|string|max:10',
            'fecha_inscripcion' => 'required|date',
            'estatus' => 'required|in:Regular,Irregular',
            'estatus_documentos' => 'required|in:Completo,Incompleto',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_documentos' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $data = $request->except(['tutores']);

        // Generar matr\u00edcula autom\u00e1tica
        $anio = date('Y');
        $ultimoAlumno = Alumno::whereYear('created_at', $anio)->orderBy('id', 'desc')->first();
        
        if ($ultimoAlumno && $ultimoAlumno->matricula) {
            $ultimoConsecutivo = intval(substr($ultimoAlumno->matricula, 4));
            $nuevoConsecutivo = $ultimoConsecutivo + 1;
        } else {
            $nuevoConsecutivo = 1;
        }
        
        $data['matricula'] = $anio . str_pad($nuevoConsecutivo, 4, '0', STR_PAD_LEFT);

        // Guardar foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nombreArchivo = 'foto_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/alumnos/fotos'), $nombreArchivo);
            $data['foto'] = 'uploads/alumnos/fotos/' . $nombreArchivo;
        }

        // Guardar PDF de documentos
        if ($request->hasFile('pdf_documentos')) {
            $file = $request->file('pdf_documentos');
            $nombreArchivo = 'doc_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/alumnos/documentos'), $nombreArchivo);
            $data['pdf_documentos'] = 'uploads/alumnos/documentos/' . $nombreArchivo;
        }

        // Generar token de validación único para QR de credencial/constancia
        $data['token_validacion'] = bin2hex(random_bytes(16));

        $alumno = Alumno::create($data);

        // Guardar tutores (relaci\u00f3n many-to-many con datos pivote)
        if ($request->has('tutores')) {
            $tutoresData = [];
            foreach ($request->tutores as $tutorId => $tutorData) {
                if (isset($tutorData['seleccionado']) && $tutorData['seleccionado'] == 1) {
                    $tutoresData[$tutorId] = [
                        'tipo_relacion' => $tutorData['tipo_relacion'] ?? 'Tutor',
                        'es_responsable' => isset($tutorData['es_responsable']) ? 1 : 0,
                        'vive_con_alumno' => isset($tutorData['vive_con_alumno']) ? 1 : 0,
                    ];
                }
            }
            $alumno->tutores()->attach($tutoresData);
        }

        return redirect()->route('alumnos.index')
                         ->with('success', 'Alumno registrado correctamente.');
    }

    /**
     * Mostrar alumno
     */
    public function show($id)
    {
        $alumno = Alumno::with(['tutores', 'bitacoras.user', 'foto'])->findOrFail($id);
        return view('alumnos.show', compact('alumno'));
    }

    /**
     * Mostrar formulario de edici\u00f3n
     */
    public function edit($id)
    {
        $alumno = Alumno::with('tutores')->findOrFail($id);
        $tutores = Tutor::conAlumnosActivos()->orderBy('apellidos')->get();
        $tutoresVinculados = $alumno->tutores;
        return view('alumnos.edit', compact('alumno', 'tutores', 'tutoresVinculados'));
    }

    /**
     * Actualizar alumno
     */
    public function update(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:alumnos,curp,' . $alumno->id,
            'fecha_nacimiento' => 'required|date',
            'grado' => 'required|string|max:10',
            'grupo' => 'required|string|max:10',
            'fecha_inscripcion' => 'required|date',
            'estatus' => 'required|in:Regular,Irregular,Baja',
            'estatus_documentos' => 'required|in:Completo,Incompleto',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_documentos' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $data = $request->except(['tutores']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nombreArchivo = 'foto_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/alumnos/fotos'), $nombreArchivo);
            $data['foto'] = 'uploads/alumnos/fotos/' . $nombreArchivo;
        }

        if ($request->hasFile('pdf_documentos')) {
            $file = $request->file('pdf_documentos');
            $nombreArchivo = 'doc_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/alumnos/documentos'), $nombreArchivo);
            $data['pdf_documentos'] = 'uploads/alumnos/documentos/' . $nombreArchivo;
        }

        $alumno->update($data);

        // Guardar tutores (Sincronizaci\u00f3n)
        $tutoresData = [];
        if ($request->has('tutores')) {
            foreach ($request->tutores as $tutorId => $tutorData) {
                if (isset($tutorData['seleccionado']) && $tutorData['seleccionado'] == 1) {
                    $tutoresData[$tutorId] = [
                        'tipo_relacion' => $tutorData['tipo_relacion'] ?? 'Tutor',
                        'es_responsable' => isset($tutorData['es_responsable']) ? 1 : 0,
                        'vive_con_alumno' => isset($tutorData['vive_con_alumno']) ? 1 : 0,
                    ];
                }
            }
        }
        
        $alumno->tutores()->sync($tutoresData);

        return redirect()->route('alumnos.index')
                         ->with('success', 'Alumno actualizado correctamente.');
    }

    /**
     * Eliminar alumno
     */
    public function destroy($id)
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->tutores()->detach();
        $alumno->delete();

        return redirect()->route('alumnos.index')
                         ->with('success', 'Alumno eliminado correctamente.');
    }

    /**
 * Mostrar ficha para imprimir
 */
    public function print(Request $request, $id)
    {
        $alumno = Alumno::with(['tutores', 'bitacoras.user', 'foto'])->findOrFail($id);
        
        $tipo = $request->input('tipo', 'simple'); 

        return view('alumnos.print', compact('alumno', 'tipo'));
    }

    /**
     * Buscar tutores para el autocompletado (AJAX)
     */
    public function buscarTutores(Request $request)
    {
        $search = $request->input('q');
        
        if (empty($search)) {
            return response()->json([]);
        }

        $palabras = array_filter(array_map('trim', explode(' ', $search)));
        
        if (empty($palabras)) {
            return response()->json([]);
        }

        $query = Tutor::conAlumnosActivos();
        
        foreach ($palabras as $palabra) {
            $query->where(function($q) use ($palabra) {
                $q->where('nombre', 'LIKE', "%{$palabra}%")
                  ->orWhere('apellidos', 'LIKE', "%{$palabra}%")
                  ->orWhere('curp', 'LIKE', "%{$palabra}%");
            });
        }

        $tutores = $query->orderBy('apellidos')
                         ->take(10)
                         ->get();

        return response()->json($tutores);
    }

    /**
     * Buscar alumnos para autocompletado (AJAX)
     */
    public function buscar(Request $request)
    {
        $search = $request->input('q');
        
        if (empty($search)) {
            return response()->json([]);
        }

        $alumnos = Alumno::where('nombre', 'LIKE', "%{$search}%")
                        ->orWhere('apellidos', 'LIKE', "%{$search}%")
                        ->orWhere('curp', 'LIKE', "%{$search}%")
                        ->orderBy('apellidos')
                        ->take(10)
                        ->get();

        return response()->json($alumnos);
    }

    /**
     * Generar comprobante de inscripci\u00f3n - VISTA HTML (con botones funcionales)
     */
    public function comprobante($id)
    {
        $alumno = Alumno::with(['tutores', 'user'])->findOrFail($id);
        $config = \App\Models\Configuracion::first();
        $tipo = 'completa';
        
        return view('alumnos.comprobante', compact('alumno', 'config', 'tipo'));
    }

    /**
     * Generar comprobante de inscripci\u00f3n - PDF DIRECTO (para descarga/impresi\u00f3n autom\u00e1tica)
     */
    public function comprobantePdf($id)
    {
        $alumno = Alumno::with(['tutores', 'user'])->findOrFail($id);
        $config = \App\Models\Configuracion::first();
        $tipo = 'completa';
        
        $pdf = Pdf::loadView('alumnos.comprobante', compact('alumno', 'config', 'tipo'))
                  ->setPaper('letter', 'landscape');
        
        return $pdf->stream("comprobante-inscripcion-{$alumno->matricula}.pdf");
    }

    // ==========================================
    // BAJA DIRECTA DE ALUMNO
    // ==========================================

    /**
     * Mostrar confirmación de baja directa
     */
    public function bajaDirecta($id)
    {
        $alumno = Alumno::with(['tutores', 'bajaAutorizador'])->findOrFail($id);
        
        // Solo permitir baja si no está ya dado de baja
        if ($alumno->estatus === 'Baja') {
            return redirect()->route('alumnos.index')
                             ->with('error', 'El alumno ya tiene estatus "Baja".');
        }

        $tutorResponsable = $alumno->tutorResponsable()->first();
        $tiposBaja = [
            'voluntaria' => 'Voluntaria',
            'traslado' => 'Traslado a otra escuela',
            'defuncion' => 'Defunción',
            'egreso' => 'Egreso (terminó estudios)',
            'faltas_reglamento' => 'Faltas al Reglamento',
            'otra' => 'Otra',
        ];

        return view('alumnos.partials.modal_baja', compact('alumno', 'tutorResponsable', 'tiposBaja'));
    }

    /**
     * Ejecutar baja directa del alumno
     */
    public function ejecutarBaja(Request $request, $id)
    {
        $alumno = Alumno::with(['tutores'])->findOrFail($id);
        
        if ($alumno->estatus === 'Baja') {
            return redirect()->route('alumnos.index')
                             ->with('error', 'El alumno ya tiene estatus "Baja".');
        }

        $request->validate([
            'tipo_baja' => 'required|in:voluntaria,traslado,defuncion,egreso,faltas_reglamento,otra',
            'motivo_baja' => 'required|string|max:1000',
            'fecha_baja' => 'required|date|before_or_equal:today',
        ]);

        $estatusAnterior = $alumno->estatus;
        $tutorResponsable = $alumno->tutorResponsable()->first();

        $alumno->update([
            'estatus' => 'Baja',
            'tipo_baja' => $request->tipo_baja,
            'motivo_baja' => $request->motivo_baja,
            'fecha_baja' => $request->fecha_baja,
            'baja_autorizado_por' => auth()->id(),
        ]);

        // El Observer (AlumnoObserver) registra automáticamente en bitácora al detectar cambio de estatus a "Baja"
        // Ver: app/Observers/AlumnoObserver.php -> logBaja()

        return redirect()->route('alumnos.comprobante.baja', $alumno->id)
                         ->with('success', 'Baja ejecutada correctamente. Se ha generado el comprobante para impresión.');
    }

    /**
     * Comprobante de baja - Vista HTML (2 copias: ESCUELA / TUTOR)
     */
    public function comprobanteBaja($id)
    {
        $alumno = Alumno::with(['tutores', 'bajaAutorizador'])->findOrFail($id);
        $config = \App\Models\Configuracion::first();
        
        if ($alumno->estatus !== 'Baja') {
            return redirect()->route('alumnos.index')
                             ->with('error', 'El alumno no tiene estatus "Baja".');
        }

        return view('alumnos.comprobante-baja', compact('alumno', 'config'));
    }

    /**
     * Comprobante de baja - PDF DIRECTO
     */
    public function comprobanteBajaPdf($id)
    {
        $alumno = Alumno::with(['tutores', 'bajaAutorizador'])->findOrFail($id);
        $config = \App\Models\Configuracion::first();
        
        $pdf = Pdf::loadView('alumnos.comprobante-baja', compact('alumno', 'config'))
                  ->setPaper('letter', 'landscape');
        
        return $pdf->stream("comprobante-baja-{$alumno->matricula}.pdf");
    }

    /**
     * Reactivar alumno (dar de alta)
     */
    public function reactivar($id)
    {
        $alumno = Alumno::with(['tutores', 'bajaAutorizador'])->findOrFail($id);
        
        if ($alumno->estatus !== 'Baja') {
            return redirect()->route('alumnos.index')
                             ->with('error', 'El alumno no tiene estatus "Baja".');
        }

        $tipoBajaAnterior = $alumno->tipo_baja;
        $motivoBajaAnterior = $alumno->motivo_baja;
        $estatusAnterior = $alumno->estatus;

        $alumno->update([
            'estatus' => 'Regular',
            'tipo_baja' => null,
            'motivo_baja' => null,
            'fecha_baja' => null,
            'baja_autorizado_por' => null,
        ]);

        // El Observer (AlumnoObserver) registra automáticamente en bitácora al detectar reactivación
        // Ver: app/Observers/AlumnoObserver.php -> logReactivacion()

        return redirect()->route('alumnos.show', $alumno->id)
                         ->with('success', 'Alumno reactivado correctamente. Ahora tiene estatus "Regular".');
    }

    /** Subir foto de alumno desde cámara (base64) o archivo tradicional */
    public function subirFoto(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);

        $request->validate([
            'foto_data' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Caso 1: Subida tradicional mediante input de archivo
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nombreArchivo = 'alumno_' . $alumno->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $storageDir = storage_path('app/public/alumnos/fotos');
            if (!is_dir($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            $rutaRelativa = 'alumnos/fotos/' . $nombreArchivo;
            $rutaCompleta = storage_path('app/public/' . $rutaRelativa);
            $file->move($rutaCompleta->getParent(), $nombreArchivo);

            $tamañoKb = ceil(filesize($rutaCompleta) / 1024);

            $alumno->foto()->delete();

            $foto = $alumno->foto()->create([
                'fotografiable_type' => Alumno::class,
                'fotografiable_id' => $alumno->id,
                'ruta' => $rutaRelativa,
                'nombre_original' => $file->getClientOriginalName(),
                'tamaño_kb' => $tamañoKb,
                'ancho' => $file->getWidth() ?? 450,
                'alto' => $file->getHeight() ?? 600,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto guardada correctamente',
                'foto_url' => $foto->url,
                'tamaño_kb' => $tamañoKb,
            ]);
        }

        // Caso 2: Subida desde cámara (base64)
        $request->validate([
            'foto_data' => 'required|string',
        ]);

        $dataUrl = $request->foto_data;
        if (!preg_match('/^data:image\/jpeg;base64,/', $dataUrl)) {
            return response()->json(['success' => false, 'message' => 'Formato de imagen inválido'], 400);
        }

        $base64 = str_replace('data:image/jpeg;base64,', '', $dataUrl);
        $imageData = base64_decode($base64);

        if ($imageData === false) {
            return response()->json(['success' => false, 'message' => 'No se pudo decodificar la imagen'], 400);
        }

        $storageDir = storage_path('app/public/alumnos/fotos');
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $nombreArchivo = 'alumno_' . $alumno->id . '_' . time() . '.jpg';
        $rutaRelativa = 'alumnos/fotos/' . $nombreArchivo;
        $rutaCompleta = storage_path('app/public/' . $rutaRelativa);

        file_put_contents($rutaCompleta, $imageData);

        $tamañoKb = ceil(filesize($rutaCompleta) / 1024);

        $alumno->foto()->delete();

        $foto = $alumno->foto()->create([
            'fotografiable_type' => Alumno::class,
            'fotografiable_id' => $alumno->id,
            'ruta' => $rutaRelativa,
            'nombre_original' => 'captura_' . date('Ymd_His') . '.jpg',
            'tamaño_kb' => $tamañoKb,
            'ancho' => 450,
            'alto' => 600,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto guardada correctamente',
            'foto_url' => $foto->url,
            'tamaño_kb' => $tamañoKb,
        ]);
    }
}
