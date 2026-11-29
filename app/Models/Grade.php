<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'grades';

    protected $fillable = [
        'student_id',
        'school_cycle_id',
        'formative_field_id',
        'period',
        'score',
        'observations',
        'user_id',
    ];

    protected $casts = [
        'score' => 'decimal:1',
        'period' => 'integer',
    ];

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Alumno al que pertenece la calificación
     */
    public function student()
    {
        return $this->belongsTo(Alumno::class, 'student_id');
    }

    /**
     * Ciclo escolar de la calificación
     */
    public function schoolCycle()
    {
        return $this->belongsTo(SchoolCycle::class, 'school_cycle_id');
    }

    /**
     * Campo formativo de la calificación
     */
    public function formativeField()
    {
        return $this->belongsTo(FormativeField::class, 'formative_field_id');
    }

    /**
     * Usuario que capturó/modificó la calificación
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Filtrar por periodo específico (1, 2, 3)
     */
    public function scopePeriodo($query, int $period)
    {
        return $query->where('period', $period);
    }

    /**
     * Filtrar por ciclo escolar
     */
    public function scopeCiclo($query, int $schoolCycleId)
    {
        return $query->where('school_cycle_id', $schoolCycleId);
    }

    /**
     * Filtrar por alumno
     */
    public function scopeAlumno($query, int $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Filtrar por campo formativo
     */
    public function scopeCampo($query, int $fieldId)
    {
        return $query->where('formative_field_id', $fieldId);
    }

    /**
     * Ordenados por alumno (apellidos) y campo formativo
     */
    public function scopeOrdenados($query)
    {
        return $query->join('alumnos', 'grades.student_id', '=', 'alumnos.id')
            ->join('formative_fields', 'grades.formative_field_id', '=', 'formative_fields.id')
            ->orderBy('alumnos.apellidos')
            ->orderBy('alumnos.nombre')
            ->orderBy('formative_fields.orden')
            ->select('grades.*');
    }

    // ==========================================
    // MUTATORS
    // ==========================================

    /**
     * Validar que la calificación esté en rango 5.0 - 10.0
     */
    public function setScoreAttribute($value)
    {
        $score = is_numeric($value) ? (float) $value : null;
        
        if ($score !== null) {
            if ($score < 5.0 || $score > 10.0) {
                throw new \InvalidArgumentException('La calificación debe estar entre 5.0 y 10.0');
            }
            // Redondear a 1 decimal
            $score = round($score, 1);
        }
        
        $this->attributes['score'] = $score;
    }

    // ==========================================
    // ACCESORES
    // ==========================================

    /**
     * Verifica si la calificación es aprobatoria (>= 6.0)
     */
    public function getEsAprobatoriaAttribute(): bool
    {
        return $this->score !== null && $this->score >= 6.0;
    }

    /**
     * Calificación formateada para mostrar
     */
    public function getScoreFormateadoAttribute(): string
    {
        return $this->score !== null ? number_format($this->score, 1, '.', '') : '—';
    }

    /**
     * Etiqueta del periodo
     */
    public function getPeriodoLabelAttribute(): string
    {
        return "Periodo {$this->period}";
    }
}
