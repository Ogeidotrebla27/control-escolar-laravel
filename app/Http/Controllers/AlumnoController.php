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

        // Filtro por b\u00fasqueda (nombre, apellidos, CURP, matr\u00edcula)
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

        // Estad\u00edsticas generales (siempre sobre TODOS los alumnos)
        $totalAlumnos = Alumno::count();
        $totalRegulares = Alumno::where('estatus', 'Regular')->count();
        $totalIrregulares = Alumno::where('estatus', 'Irregular')->count();
        $totalHombres = Alumno::where('sexo', 'H')->count();
        $totalMujeres = Alumno::where('sexo', 'M')->count();
        $totalDocsCompletos = Alumno::where('estatus_documentos', 'Completo')->count();
        $totalDocsIncompletos = Alumno::where('estatus_documentos', 'Incompleto')->count();

        return view('alumnos.index', compact(
            'alumnos',
            'totalAlumnos',
            'totalRegulares',
            'totalIrregulares',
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
        $tutores = Tutor::orderBy('apellidos')->get();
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
        $alumno = Alumno::with(['tutores', 'bitacoras.user'])->findOrFail($id);
        return view('alumnos.show', compact('alumno'));
    }

    /**
     * Mostrar formulario de edici\u00f3n
     */
    public function edit($id)
    {
        $alumno = Alumno::with('tutores')->findOrFail($id);
        $tutores = Tutor::orderBy('apellidos')->get();
        return view('alumnos.edit', compact('alumno', 'tutores'));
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
            'estatus' => 'required|in:Regular,Irregular',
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
        $alumno = Alumno::with(['tutores', 'bitacoras.user'])->findOrFail($id);
        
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

        $query = Tutor::query();
        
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
}
