<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\FormativeField;
use App\Models\Grade;
use App\Models\SchoolCycle;
use App\Services\GradeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EvaluationController extends Controller
{
    protected GradeService $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
        $this->middleware('can:ver calificaciones')->only(['index', 'matrix', 'kardex', 'kardexPdf']);
        $this->middleware('can:crear calificaciones')->only(['storeMatrix']);
        $this->middleware('can:editar calificaciones')->only(['storeMatrix']);
    }

    // ==========================================
    // DASHBOARD / ÍNDICE
    // ==========================================

    /**
     * Dashboard de evaluaciones con filtros
     */
    public function index(Request $request)
    {
        $schoolCycles = SchoolCycle::ordenados()->get();
        $activeCycle = SchoolCycle::activo()->first();
        
        $selectedCycleId = $request->input('school_cycle_id', $activeCycle?->id);
        $selectedGrado = $request->input('grado');
        $selectedGrupo = $request->input('grupo');
        $selectedPeriod = $request->input('period');

        $groups = [];
        if ($selectedCycleId) {
            // Obtener grupos que tienen alumnos activos (sin school_cycle_id en alumnos, usar todos los activos)
            $groups = Alumno::where('estatus', '!=', 'Baja')
                ->select('grado', 'grupo')
                ->distinct()
                ->orderBy('grado')
                ->orderBy('grupo')
                ->get()
                ->groupBy('grado');
        }

        return view('evaluations.index', compact(
            'schoolCycles',
            'selectedCycleId',
            'selectedGrado',
            'selectedGrupo',
            'selectedPeriod',
            'groups'
        ));
    }

    // ==========================================
    // SÁBANA DE CAPTURA (MATRIZ)
    // ==========================================

    /**
     * Muestra la sábana de captura por grupo
     */
    public function matrix(Request $request)
    {
        $request->validate([
            'school_cycle_id' => 'required|exists:school_cycles,id',
            'grado' => 'required|integer|between:1,6',
            'grupo' => 'required|string|in:A,B,C,D,E,F',
            'period' => 'required|integer|between:1,3',
        ]);

        $schoolCycle = SchoolCycle::findOrFail($request->school_cycle_id);
        $grado = $request->grado;
        $grupo = $request->grupo;
        $period = $request->period;

        $matriz = $this->gradeService->getMatrizGrupo($schoolCycle->id, $period, $grado, $grupo);
        $fields = FormativeField::activos()->raices()->ordenados()->get();

        return view('evaluations.matrix', compact(
            'schoolCycle',
            'grado',
            'grupo',
            'period',
            'matriz',
            'fields'
        ));
    }

    /**
     * Guarda las calificaciones de la sábana de captura (POST masivo)
     */
    public function storeMatrix(Request $request)
    {
        $request->validate([
            'school_cycle_id' => 'required|exists:school_cycles,id',
            'grado' => 'required|integer|between:1,6',
            'grupo' => 'required|string|in:A,B,C,D,E,F',
            'period' => 'required|integer|between:1,3',
            'grades' => 'required|array',
        ]);

        $schoolCycle = SchoolCycle::findOrFail($request->school_cycle_id);
        $period = $request->period;
        $gradesData = $request->input('grades', []);

        // Estructura esperada: grades[student_id][field_id] = ['score' => x.x, 'observations' => '...']
        $result = $this->gradeService->saveBulk($gradesData, $schoolCycle->id, $period, auth()->id());

        $message = "Calificaciones guardadas: {$result['created']} nuevas, {$result['updated']} actualizadas";
        if (!empty($result['errors'])) {
            $message .= '. Errores: ' . implode('; ', $result['errors']);
            return back()->with('warning', $message)->withInput();
        }

        return back()->with('success', $message);
    }

    // ==========================================
    // KARDEX DEL ALUMNO
    // ==========================================

    /**
     * Vista web del Kardex del alumno
     */
    public function kardex(Alumno $alumno)
    {
        $historial = $this->gradeService->getHistorialCompleto($alumno->id);
        $activeCycle = SchoolCycle::activo()->first();
        
        return view('evaluations.kardex', compact('alumno', 'historial', 'activeCycle'));
    }

    /**
     * PDF del Kardex del alumno
     */
    public function kardexPdf(Alumno $alumno)
    {
        $historial = $this->gradeService->getHistorialCompleto($alumno->id);
        $config = \App\Models\Configuracion::first();
        $activeCycle = SchoolCycle::activo()->first();

        $pdf = Pdf::loadView('evaluations.pdf.kardex', compact('alumno', 'historial', 'config', 'activeCycle'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream("kardex-{$alumno->matricula}.pdf");
    }
}
