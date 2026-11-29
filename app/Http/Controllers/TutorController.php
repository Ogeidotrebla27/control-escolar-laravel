<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;

class TutorController extends Controller
{
   public function index(Request $request)
{
    $ver = $request->input('ver', ''); // '', 'sin_alumnos', 'todos'

    // 🔥 Base query según filtro
    if ($ver === 'sin_alumnos') {
        $query = Tutor::doesntHave('alumnos')->with('alumnos');
    } elseif ($ver === 'todos') {
        $query = Tutor::with('alumnos');
    } else {
        // Por defecto: solo tutores con alumnos activos
        $query = Tutor::conAlumnosActivos()->with('alumnos');
    }

    // Filtro de búsqueda por nombre o CURP
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nombre', 'LIKE', "%{$search}%")
              ->orWhere('apellidos', 'LIKE', "%{$search}%")
              ->orWhere('curp', 'LIKE', "%{$search}%");
        });
    }

    $tutores = $query->orderBy('apellidos')->paginate(15)->appends($request->query());

    // Estadísticas (usando consultas directas a tabla pivote para filtrar correctamente)
    $totalTutores = Tutor::conAlumnosActivos()->count();
    
    // Contar madres/padres/responsables/viven_con_alumno usando join en tabla pivote
    $totalMadres = Tutor::conAlumnosActivos()
        ->whereHas('alumnos', function ($q) {
            $q->where('alumno_tutor.tipo_relacion', 'Madre');
        })->count();
    
    $totalPadres = Tutor::conAlumnosActivos()
        ->whereHas('alumnos', function ($q) {
            $q->where('alumno_tutor.tipo_relacion', 'Padre');
        })->count();
    
    $totalResponsables = Tutor::conAlumnosActivos()
        ->whereHas('alumnos', function ($q) {
            $q->where('alumno_tutor.es_responsable', true);
        })->count();
    
    $totalConVive = Tutor::conAlumnosActivos()
        ->whereHas('alumnos', function ($q) {
            $q->where('alumno_tutor.vive_con_alumno', true);
        })->count();
    
    $totalSinAlumnos = Tutor::doesntHave('alumnos')->count(); // Tutores sin ningún alumno vinculado

    return view('tutores.index', compact(
        'tutores',
        'totalTutores',
        'totalMadres',
        'totalPadres',
        'totalResponsables',
        'totalConVive',
        'totalSinAlumnos'
    ));
}

    public function create()
    {
        return view('tutores.create');
    }

    public function store(Request $request)
    {
        if ($request->filled('curp')) {
            $request->merge(['curp' => strtoupper(trim($request->curp))]);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:tutores,curp',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'ocupacion' => 'nullable|string|max:255',
            'lugar_trabajo' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'curp.required' => 'El CURP es obligatorio.',
            'curp.size' => 'El CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Ya existe un tutor registrado con ese CURP. Búscalo en el campo de búsqueda.',
            'email.email' => 'El correo electrónico no tiene un formato válido.',
        ]);

        // Capitalizar datos antes de guardar
        $data = $request->all();
        $data['nombre'] = ucwords(strtolower($data['nombre']));
        $data['apellidos'] = ucwords(strtolower($data['apellidos']));
        if (!empty($data['ocupacion'])) $data['ocupacion'] = ucwords(strtolower($data['ocupacion']));
        if (!empty($data['lugar_trabajo'])) $data['lugar_trabajo'] = ucwords(strtolower($data['lugar_trabajo']));
        if (!empty($data['direccion'])) $data['direccion'] = ucwords(strtolower($data['direccion']));
        
        $data['user_id'] = auth()->id();

        $tutor = Tutor::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Tutor creado correctamente.',
                'tutor' => $tutor,
            ], 201);
        }

        return redirect()->route('tutores.index')
                         ->with('success', 'Tutor creado correctamente.');
    }

    public function show($id)
    {
        $tutor = Tutor::with('alumnos')->findOrFail($id);
        return view('tutores.show', compact('tutor'));
    }

    public function edit($id)
    {
        $tutor = Tutor::findOrFail($id);
        return view('tutores.edit', compact('tutor'));
    }

    public function update(Request $request, $id)
    {
        $tutor = Tutor::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:tutores,curp,' . $id,
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'ocupacion' => 'nullable|string|max:255',
            'lugar_trabajo' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        
        // Capitalizar datos antes de guardar
        $data['nombre'] = ucwords(strtolower($data['nombre']));
        $data['apellidos'] = ucwords(strtolower($data['apellidos']));
        if (!empty($data['ocupacion'])) $data['ocupacion'] = ucwords(strtolower($data['ocupacion']));
        if (!empty($data['lugar_trabajo'])) $data['lugar_trabajo'] = ucwords(strtolower($data['lugar_trabajo']));
        if (!empty($data['direccion'])) $data['direccion'] = ucwords(strtolower($data['direccion']));

        $tutor->update($data);

        return redirect()->route('tutores.index')
                         ->with('success', 'Tutor actualizado correctamente.');
    }

    public function destroy($id)
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->delete();

        return redirect()->route('tutores.index')
                         ->with('success', 'Tutor eliminado correctamente.');
    }

    /**
     * Buscar tutores para autocompletado (AJAX) - solo tutores con alumnos activos
     */
    public function buscar(Request $request)
    {
        $search = $request->input('q');

        if (empty($search)) {
            return response()->json([]);
        }

        $tutores = Tutor::conAlumnosActivos()
                        ->where('nombre', 'LIKE', "%{$search}%")
                        ->orWhere('apellidos', 'LIKE', "%{$search}%")
                        ->orWhere('curp', 'LIKE', "%{$search}%")
                        ->orderBy('apellidos')
                        ->take(10)
                        ->get();

        return response()->json($tutores);
    }
}