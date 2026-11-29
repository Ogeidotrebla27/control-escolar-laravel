<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Alumno;
use App\Models\Personal;
use App\Models\Tutor;
use App\Models\Configuracion;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    /**
     * Listar las bitácoras
     */
    public function index(Request $request)
    {
        $query = Bitacora::with(['entidad', 'user'])->orderBy('created_at', 'desc');

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        // Filtro por origen (manual/auto)
        if ($request->filled('origen')) {
            $query->where('origen', $request->origen);
        }

        // Filtro por tipo de entidad (Alumno, Escuela, Personal, Tutor, etc.)
        if ($request->filled('tipo')) {
            if ($request->tipo == 'escuela') {
                $query->whereNull('entidad_id')->orWhere('entidad_type', 'App\\Models\\Escuela');
            } elseif ($request->tipo == 'personal') {
                $query->where('entidad_type', Personal::class);
            } elseif ($request->tipo == 'tutor') {
                $query->where('entidad_type', Tutor::class);
            } else {
                $query->where('entidad_type', Alumno::class);
            }
        }

        $bitacoras = $query->paginate(15);
        return view('bitacoras.index', compact('bitacoras'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create(Request $request)
    {
        // Si viene desde la ficha de un alumno, pre-seleccionamos los datos
        $alumno = null;
        $personal = null;
        $tutor = null;
        if ($request->filled('alumno_id')) {
            $alumno = Alumno::findOrFail($request->alumno_id);
        }
        if ($request->filled('personal_id')) {
            $personal = Personal::findOrFail($request->personal_id);
        }
        if ($request->filled('tutor_id')) {
            $tutor = Tutor::findOrFail($request->tutor_id);
        }

        // Categorías según tipo de entidad
        $categoriasAlumno = ['conducta', 'felicitacion', 'logro', 'inscripcion', 'otro'];
        $categoriasPersonal = ['permiso', 'comision', 'participacion', 'oficio', 'capacitacion', 'incidencia', 'otro'];

        return view('bitacoras.create', compact('alumno', 'personal', 'tutor', 'categoriasAlumno', 'categoriasPersonal'));
    }

    /**
     * Guardar nueva bitácora
     */
    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|string',
            'descripcion' => 'required|string',
            'archivo_evidencia' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'notificar_padres' => 'boolean',
            'tipo_entidad' => 'required|in:alumno,escuela,personal,tutor',
            'alumno_id' => 'nullable|required_if:tipo_entidad,alumno|exists:alumnos,id',
            'personal_id' => 'nullable|required_if:tipo_entidad,personal|exists:personals,id',
            'tutor_id' => 'nullable|required_if:tipo_entidad,tutor|exists:tutores,id',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        // Asignar la entidad (Relación Polimórfica)
        if ($request->tipo_entidad == 'alumno') {
            $data['entidad_id'] = $request->alumno_id;
            $data['entidad_type'] = Alumno::class;
        } elseif ($request->tipo_entidad == 'personal') {
            $data['entidad_id'] = $request->personal_id;
            $data['entidad_type'] = Personal::class;
        } elseif ($request->tipo_entidad == 'tutor') {
            $data['entidad_id'] = $request->tutor_id;
            $data['entidad_type'] = Tutor::class;
        } elseif ($request->tipo_entidad == 'escuela') {
            $data['entidad_id'] = null;
            $data['entidad_type'] = 'App\\Models\\Escuela'; // Simulamos el modelo Escuela
        }

        // Guardar archivo de evidencia
        if ($request->hasFile('archivo_evidencia')) {
            $file = $request->file('archivo_evidencia');
            $nombreArchivo = 'evidencia_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bitacoras'), $nombreArchivo);
            $data['archivo_evidencia'] = 'uploads/bitacoras/' . $nombreArchivo;
        }

        // Por defecto, las entradas manuales tienen origen 'manual'
        $data['origen'] = $data['origen'] ?? 'manual';

        Bitacora::create($data);

        return redirect()->route('bitacoras.index')
                         ->with('success', 'Entrada de bitácora registrada correctamente.');
    }

    /**
     * Mostrar una entrada específica
     */
    public function show($id)
    {
        $bitacora = Bitacora::with(['entidad', 'user'])->findOrFail($id);
        $config = Configuracion::getConfig();

        // Obtener tutor responsable si la entidad es un alumno
        $tutorResponsable = null;
        if ($bitacora->entidad_type === Alumno::class && $bitacora->entidad) {
            $tutorResponsable = $bitacora->entidad->tutorResponsable()->first();
        } elseif ($bitacora->entidad_type === Tutor::class && $bitacora->entidad) {
            $tutorResponsable = $bitacora->entidad;
        }

        return view('bitacoras.show', compact('bitacora', 'config', 'tutorResponsable'));
    }

    /**
     * Eliminar entrada
     */
    public function destroy($id)
    {
        $bitacora = Bitacora::findOrFail($id);
        
        if ($bitacora->archivo_evidencia && file_exists(public_path($bitacora->archivo_evidencia))) {
            unlink(public_path($bitacora->archivo_evidencia));
        }
        
        $bitacora->delete();

        return redirect()->route('bitacoras.index')
                         ->with('success', 'Entrada de bitácora eliminada correctamente.');
    }

    // Los métodos edit y update no se usan en bitácora (solo se agregan y se leen)
    public function edit($id) {}
    public function update(Request $request, $id) {}
}
