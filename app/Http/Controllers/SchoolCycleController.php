<?php

namespace App\Http\Controllers;

use App\Models\SchoolCycle;
use Illuminate\Http\Request;

class SchoolCycleController extends Controller
{
    /**
     * Listar todos los ciclos escolares.
     */
    public function index()
    {
        $ciclos = SchoolCycle::ordenados()->get();

        return view('school_cycles.index', compact('ciclos'));
    }

    /**
     * Mostrar formulario para crear un nuevo ciclo escolar.
     */
    public function create()
    {
        return view('school_cycles.create');
    }

    /**
     * Guardar un nuevo ciclo escolar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:100|unique:school_cycles,nombre',
            'fecha_inicio' => 'required|date',
            'fecha_fin'  => 'required|date|after:fecha_inicio',
            'activo'     => 'boolean',
            'observaciones' => 'nullable|string|max:255',
        ]);

        SchoolCycle::create($request->only([
            'nombre', 'fecha_inicio', 'fecha_fin', 'activo', 'observaciones',
        ]));

        return redirect()->route('ciclos-escolares.index')
            ->with('success', 'Ciclo escolar creado correctamente.');
    }

    /**
     * Mostrar formulario para editar un ciclo escolar.
     */
    public function edit(SchoolCycle $ciclo)
    {
        return view('school_cycles.edit', compact('ciclo'));
    }

    /**
     * Actualizar un ciclo escolar.
     */
    public function update(Request $request, SchoolCycle $ciclo)
    {
        $request->validate([
            'nombre'     => 'required|string|max:100|unique:school_cycles,nombre,'.$ciclo->id,
            'fecha_inicio' => 'required|date',
            'fecha_fin'  => 'required|date|after:fecha_inicio',
            'activo'     => 'boolean',
            'observaciones' => 'nullable|string|max:255',
        ]);

        $ciclo->update($request->only([
            'nombre', 'fecha_inicio', 'fecha_fin', 'activo', 'observaciones',
        ]));

        return redirect()->route('ciclos-escolares.index')
            ->with('success', 'Ciclo escolar actualizado correctamente.');
    }

    /**
     * Eliminar un ciclo escolar.
     */
    public function destroy(SchoolCycle $ciclo)
    {
        if ($ciclo->activo) {
            return back()->with('error', 'No se puede eliminar el ciclo escolar activo.');
        }

        $ciclo->delete();

        return redirect()->route('ciclos-escolares.index')
            ->with('success', 'Ciclo escolar eliminado correctamente.');
    }

    /**
     * Activar un ciclo escolar (desactiva los demás automáticamente).
     */
    public function activar(SchoolCycle $ciclo)
    {
        SchoolCycle::where('activo', true)->update(['activo' => false]);
        $ciclo->update(['activo' => true]);

        return redirect()->route('ciclos-escolares.index')
            ->with('success', 'Ciclo escolar activado correctamente.');
    }
}