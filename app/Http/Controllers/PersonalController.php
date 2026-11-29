<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PersonalController extends Controller
{
    /**
     * Listar todo el personal
     */
    public function index(Request $request)
{
    $query = Personal::with(['user', 'creador'])
                    ->orderBy('apellidos')
                    ->orderBy('nombre');

    // Filtro por búsqueda (nombre, apellidos, CURP, RFC, función)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nombre', 'LIKE', "%{$search}%")
              ->orWhere('apellidos', 'LIKE', "%{$search}%")
              ->orWhere('curp', 'LIKE', "%{$search}%")
              ->orWhere('rfc', 'LIKE', "%{$search}%")
              ->orWhere('funcion', 'LIKE', "%{$search}%");
        });
    }

    // Filtro por función
    if ($request->filled('funcion')) {
        $query->where('funcion', $request->funcion);
    }

    // Filtro por estatus
    if ($request->filled('estatus')) {
        $query->where('estatus', $request->estatus);
    }

    // Filtro por sostenimiento
    if ($request->filled('sostenimiento')) {
        $query->where('sostenimiento', $request->sostenimiento);
    }

    $personal = $query->paginate(15);

    return view('personal.index', compact('personal'));
}
    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $roles = Role::whereNotIn('name', ['Administrador'])->pluck('name');
        return view('personal.create', compact('roles'));
    }

    /**
     * Guardar nuevo personal
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:personals,curp',
            'rfc' => 'required|string|max:13|unique:personals,rfc',
            'funcion' => 'required|in:Director,Subdirector,Docente,Docente de especialidad,Administrativo,Servicios generales',
            'clave_presupuestal' => 'nullable|string|max:50',
            'sostenimiento' => 'required|in:Federal,Estatal,Municipal,Particular',
            'fecha_ingreso_servicio' => 'nullable|date',
            'fecha_ingreso_zona' => 'nullable|date',
            'fecha_ingreso_escuela' => 'nullable|date',
            'estatus' => 'required|in:Activo,Baja,Licencia,Comisión,Jubilado',
            'tipo_plaza' => 'required|in:Base,Interino,Contrato,Honorarios,Supernumerario',
            'turno' => 'required|in:Matutino,Vespertino,Ambos',
            'observaciones' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => 'nullable|string|exists:roles,name',
        ], [
            'curp.size' => 'El CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Ya existe personal registrado con ese CURP.',
            'rfc.unique' => 'Ya existe personal registrado con ese RFC.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
        ]);

        $data = $request->except(['password', 'email', 'rol']);

        // Capitalizar
        $data['nombre'] = ucwords(strtolower($data['nombre']));
        $data['apellidos'] = ucwords(strtolower($data['apellidos']));
        $data['funcion'] = ucwords(strtolower($data['funcion']));
        if (!empty($data['clave_presupuestal'])) $data['clave_presupuestal'] = strtoupper($data['clave_presupuestal']);

        $data['created_by'] = auth()->id();

        // Crear usuario si se proporcionó email
        if ($request->filled('email')) {
            $user = User::create([
                'name' => $data['nombre'] . ' ' . $data['apellidos'],
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);
            
            if ($request->filled('rol')) {
                $user->assignRole($request->rol);
            }
            
            $data['user_id'] = $user->id;
        }

        Personal::create($data);

        return redirect()->route('personal.index')
                         ->with('success', 'Personal registrado correctamente.');
    }

    public function show($id)
    {
        $personal = Personal::with(['user', 'creador', 'actualizador', 'bitacoras.user'])->findOrFail($id);
        return view('personal.show', compact('personal'));
    }

    public function edit($id)
    {
        $personal = Personal::with('user')->findOrFail($id);
        $roles = Role::whereNotIn('name', ['Administrador'])->pluck('name');
        return view('personal.edit', compact('personal', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $personal = Personal::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'curp' => 'required|string|size:18|unique:personals,curp,' . $id,
            'rfc' => 'required|string|max:13|unique:personals,rfc,' . $id,
            'funcion' => 'required|in:Director,Subdirector,Docente,Docente de especialidad,Administrativo,Servicios generales',
            'clave_presupuestal' => 'nullable|string|max:50',
            'sostenimiento' => 'required|in:Federal,Estatal,Municipal,Particular',
            'fecha_ingreso_servicio' => 'nullable|date',
            'fecha_ingreso_zona' => 'nullable|date',
            'fecha_ingreso_escuela' => 'nullable|date',
            'estatus' => 'required|in:Activo,Baja,Licencia,Comisión,Jubilado',
            'tipo_plaza' => 'required|in:Base,Interino,Contrato,Honorarios,Supernumerario',
            'turno' => 'required|in:Matutino,Vespertino,Ambos',
            'observaciones' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:users,email,' . ($personal->user_id ?? 'NULL'),
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => 'nullable|string|exists:roles,name',
        ]);

        $data = $request->except(['password', 'email', 'rol']);

        $data['nombre'] = ucwords(strtolower($data['nombre']));
        $data['apellidos'] = ucwords(strtolower($data['apellidos']));
        $data['funcion'] = ucwords(strtolower($data['funcion']));
        if (!empty($data['clave_presupuestal'])) $data['clave_presupuestal'] = strtoupper($data['clave_presupuestal']);

        $data['updated_by'] = auth()->id();

        if ($personal->user_id && $request->filled('email')) {
            $user = $personal->user;
            $user->name = $data['nombre'] . ' ' . $data['apellidos'];
            $user->email = $request->email;
            if ($request->filled('password')) $user->password = Hash::make($request->password);
            $user->save();
            if ($request->filled('rol')) $user->syncRoles([$request->rol]);
        } elseif (!$personal->user_id && $request->filled('email')) {
            $user = User::create([
                'name' => $data['nombre'] . ' ' . $data['apellidos'],
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);
            if ($request->filled('rol')) $user->assignRole($request->rol);
            $data['user_id'] = $user->id;
        }

        $personal->update($data);

        return redirect()->route('personal.index')
                         ->with('success', 'Personal actualizado correctamente.');
    }

    public function destroy($id)
    {
        $personal = Personal::findOrFail($id);
        $personal->delete();
        return redirect()->route('personal.index')
                         ->with('success', 'Personal eliminado correctamente (papelera).');
    }

    /**
     * Buscar personal para autocompletado (AJAX)
     */
    public function buscar(Request $request)
    {
        $search = $request->input('q');

        if (empty($search)) {
            return response()->json([]);
        }

        $personal = Personal::where('nombre', 'LIKE', "%{$search}%")
                            ->orWhere('apellidos', 'LIKE', "%{$search}%")
                            ->orWhere('curp', 'LIKE', "%{$search}%")
                            ->orWhere('rfc', 'LIKE', "%{$search}%")
                            ->orWhere('funcion', 'LIKE', "%{$search}%")
                            ->orderBy('apellidos')
                            ->take(10)
                            ->get();

        return response()->json($personal);
    }
}