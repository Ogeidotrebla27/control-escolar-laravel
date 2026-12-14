<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\FormativeField;
use App\Models\Grade;
use App\Models\SchoolCycle;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Servicio centralizado para lógica de calificaciones NEM
 */
class GradeService
{
    /**
     * Guarda o actualiza calificaciones masivamente para un grupo
     *
     * @param array $gradesData Estructura: [student_id => [field_id => ['score' => x.x, 'observations' => '...']]]
     * @param int $schoolCycleId
     * @param int $period (1, 2, 3)
     * @param int $userId
     * @return array ['created' => n, 'updated' => n, 'errors' => []]
     */
    public function saveBulk(array $gradesData, int $schoolCycleId, int $period, int $userId): array
    {
        $result = ['created' => 0, 'updated' => 0, 'errors' => []];
        
        DB::transaction(function () use ($gradesData, $schoolCycleId, $period, $userId, &$result) {
            foreach ($gradesData as $studentId => $fields) {
                // Verificar que el alumno existe
                $alumno = Alumno::find($studentId);
                if (!$alumno) {
                    $result['errors'][] = "Alumno ID {$studentId} no encontrado";
                    continue;
                }

                foreach ($fields as $fieldId => $data) {
                    $score = $data['score'] ?? null;
                    $observations = $data['observations'] ?? null;

                    // Validar score si se proporciona
                    if ($score !== null && $score !== '') {
                        $score = (float) $score;
                        if ($score < 5.0 || $score > 10.0) {
                            $result['errors'][] = "Calificación inválida para alumno {$studentId}, campo {$fieldId}: debe ser 5.0-10.0";
                            continue;
                        }
                        $score = round($score, 1);
                    } else {
                        $score = null;
                    }

                    // Upsert: crear o actualizar
                    $grade = Grade::updateOrCreate(
                        [
                            'student_id' => $studentId,
                            'school_cycle_id' => $schoolCycleId,
                            'formative_field_id' => $fieldId,
                            'period' => $period,
                        ],
                        [
                            'score' => $score,
                            'observations' => $observations,
                            'user_id' => $userId,
                        ]
                    );

                    if ($grade->wasRecentlyCreated) {
                        $result['created']++;
                    } else {
                        $result['updated']++;
                    }
                }
            }
        });

        return $result;
    }

    /**
     * Obtiene todas las calificaciones de un alumno en un ciclo escolar
     * Agrupadas por campo formativo
     */
    public function getGradesByStudentAndCycle(int $studentId, int $schoolCycleId): Collection
    {
        return Grade::with('formativeField')
            ->where('student_id', $studentId)
            ->where('school_cycle_id', $schoolCycleId)
            ->orderBy('period')
            ->orderBy('formative_field_id')
            ->get()
            ->groupBy('formative_field_id');
    }

    /**
     * Promedio del alumno por periodo (promedio de los 4 campos formativos)
     */
    public function getPromedioAlumnoPorPeriodo(int $studentId, int $schoolCycleId, int $period): ?float
    {
        $grades = Grade::where('student_id', $studentId)
            ->where('school_cycle_id', $schoolCycleId)
            ->where('period', $period)
            ->whereNotNull('score')
            ->get();

        if ($grades->isEmpty()) {
            return null;
        }

        $sum = $grades->sum('score');
        $count = $grades->count();

        return round($sum / $count, 2);
    }

    /**
     * Promedio del alumno por campo formativo en el ciclo (promedio de los 3 periodos)
     */
    public function getPromedioAlumnoPorCampo(int $studentId, int $schoolCycleId, int $fieldId): ?float
    {
        $grades = Grade::where('student_id', $studentId)
            ->where('school_cycle_id', $schoolCycleId)
            ->where('formative_field_id', $fieldId)
            ->whereNotNull('score')
            ->get();

        if ($grades->isEmpty()) {
            return null;
        }

        $sum = $grades->sum('score');
        $count = $grades->count();

        return round($sum / $count, 2);
    }

    /**
     * Promedio general del ciclo escolar (promedio de todos los campos y periodos)
     */
    public function getPromedioGeneralCiclo(int $studentId, int $schoolCycleId): ?float
    {
        $grades = Grade::where('student_id', $studentId)
            ->where('school_cycle_id', $schoolCycleId)
            ->whereNotNull('score')
            ->get();

        if ($grades->isEmpty()) {
            return null;
        }

        $sum = $grades->sum('score');
        $count = $grades->count();

        return round($sum / $count, 2);
    }

    /**
     * Historial completo del alumno para Kardex
     * Agrupado por ciclo -> campo formativo -> periodos
     */
    public function getHistorialCompleto(int $studentId): Collection
    {
        $grades = Grade::with(['schoolCycle', 'formativeField'])
            ->where('student_id', $studentId)
            ->orderBy('school_cycle_id')
            ->orderBy('formative_field_id')
            ->orderBy('period')
            ->get();

        return $grades->groupBy('school_cycle_id')->map(function ($cycleGrades, $cycleId) {
            $cycle = $cycleGrades->first()->schoolCycle;
            
            return [
                'ciclo' => $cycle,
                'campos' => $cycleGrades->groupBy('formative_field_id')->map(function ($fieldGrades, $fieldId) use ($cycleId) {
                    $field = $fieldGrades->first()->formativeField;
                    
                    $periodos = [];
                    foreach ($fieldGrades as $grade) {
                        $periodos[$grade->period] = [
                            'score' => $grade->score,
                            'observations' => $grade->observations,
                            'score_formateado' => $grade->score_formateado,
                            'es_aprobatoria' => $grade->es_aprobatoria,
                        ];
                    }

                    // Calcular promedio del campo
                    $promedioCampo = $this->getPromedioAlumnoPorCampo($fieldGrades->first()->student_id, $cycleId, $fieldId);

                    return [
                        'campo' => $field,
                        'periodos' => $periodos,
                        'promedio' => $promedioCampo,
                    ];
                })->values(),
                'promedio_general' => $this->getPromedioGeneralCiclo($cycleGrades->first()->student_id, $cycleId),
            ]; 
        })->values();
    }

    /**
     * Calificaciones del ciclo actual para Constancia de Estudios
     * Retorna array listo para la vista
     */
    public function getCalificacionesCicloActual(int $studentId, int $schoolCycleId): array
    {
        $fields = FormativeField::activos()->raices()->ordenados()->get();
        
        $result = [
            'campos' => [],
            'promedios_periodo' => [1 => null, 2 => null, 3 => null],
            'promedio_general' => null,
        ];

        foreach ($fields as $field) {
            $periodos = [];
            foreach ([1, 2, 3] as $period) {
                $grade = Grade::where('student_id', $studentId)
                    ->where('school_cycle_id', $schoolCycleId)
                    ->where('formative_field_id', $field->id)
                    ->where('period', $period)
                    ->first();

                $periodos[$period] = [
                    'score' => $grade?->score,
                    'score_formateado' => $grade?->score_formateado ?? '—',
                    'observations' => $grade?->observations,
                    'es_aprobatoria' => $grade?->es_aprobatoria ?? false,
                ];
            }

            $promedioCampo = $this->getPromedioAlumnoPorCampo($studentId, $schoolCycleId, $field->id);

            $result['campos'][] = [
                'campo' => $field,
                'periodos' => $periodos,
                'promedio' => $promedioCampo,
            ];
        }

        // Promedios por periodo
        foreach ([1, 2, 3] as $period) {
            $result['promedios_periodo'][$period] = $this->getPromedioAlumnoPorPeriodo($studentId, $schoolCycleId, $period);
        }

        // Promedio general
        $result['promedio_general'] = $this->getPromedioGeneralCiclo($studentId, $schoolCycleId);

        return $result;
    }

    /**
     * Obtiene matriz de calificaciones por grupo para la sábana de captura
     */
    public function getMatrizGrupo(int $schoolCycleId, int $period, int $grado, string $grupo): Collection
    {
        $students = Alumno::where('grado', $grado)
            ->where('grupo', $grupo)
            ->where('estatus', '!=', 'Baja')
            ->orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        $fields = FormativeField::activos()->raices()->ordenados()->get();

        // Cargar calificaciones existentes
        $existingGrades = Grade::where('school_cycle_id', $schoolCycleId)
            ->where('period', $period)
            ->whereIn('student_id', $students->pluck('id'))
            ->whereIn('formative_field_id', $fields->pluck('id'))
            ->get()
            ->keyBy(function ($g) {
                return "{$g->student_id}-{$g->formative_field_id}";
            });

        return $students->map(function ($student) use ($fields, $existingGrades) {
            $calificaciones = [];
            foreach ($fields as $field) {
                $key = "{$student->id}-{$field->id}";
                $grade = $existingGrades->get($key);
                
                $calificaciones[$field->id] = [
                    'score' => $grade?->score,
                    'score_formateado' => $grade?->score_formateado ?? '',
                    'observations' => $grade?->observations ?? '',
                ];
            }

            return [
                'alumno' => $student,
                'calificaciones' => $calificaciones,
            ];
        });
    }
}
