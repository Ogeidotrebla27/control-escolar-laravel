<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'alumnos';

    protected $fillable = [
        // Datos personales
        'nombre',
        'apellidos',
        'curp',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'sexo',
        'nacionalidad',
        
        // Datos escolares
        'matricula',
        'grado',
        'grupo',
        'turno',
        'fecha_inscripcion',
        'tipo_inscripcion',
        'estatus',
        'tipo_baja',
        'motivo_baja',
        'fecha_baja',
        'baja_autorizado_por',
        
        // Documentación
        'pdf_documentos',
        'estatus_documentos',
        
        // Datos médicos
        'alergias',
        'enfermedades_cronicas',
        'medicamentos',
        'seguro_medico',
        
        // Contacto de emergencia
        'contacto_emergencia_nombre',
        'contacto_emergencia_telefono',
        
        // Observaciones
        'observaciones',
        
        // Multimedia
        'foto',
        
        // Validación QR
        'token_validacion',

        // Auditoría
        'user_id',
    ];

    // ==========================================
    // RELACIONES
    // ==========================================
    
    /**
     * Tutores del alumno (muchos a muchos)
     */
    public function tutores()
    {
        return $this->belongsToMany(Tutor::class, 'alumno_tutor')
                    ->withPivot('tipo_relacion', 'es_responsable', 'vive_con_alumno')
                    ->withTimestamps();
    }

    /**
     * Tutor responsable principal
     */
    public function tutorResponsable()
    {
        return $this->belongsToMany(Tutor::class, 'alumno_tutor')
                    ->wherePivot('es_responsable', true)
                    ->withPivot('tipo_relacion', 'es_responsable', 'vive_con_alumno')
                    ->withTimestamps();
    }

    /**
     * Usuario que registró al alumno
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Usuario que autorizó la baja
     */
    public function bajaAutorizador()
    {
        return $this->belongsTo(User::class, 'baja_autorizado_por');
    }

    // ==========================================
    // SCOPES PARA BAJA
    // ==========================================

    public function scopeBajas($query)
    {
        return $query->where('estatus', 'Baja');
    }

    public function scopeNoBajas($query)
    {
        return $query->where('estatus', '!=', 'Baja');
    }

    // ==========================================
    // ACCESORES
    // ==========================================
    
    /**
     * Nombre completo del alumno
     */
    public function getNombreCompletoAttribute()
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    /**
     * Grado y grupo formateado
     */
    public function getGradoGrupoAttribute()
    {
        return $this->grado . '° ' . $this->grupo;
    }

    // ==========================================
    // SCOPES (filtros)
    // ==========================================
    
    public function scopeRegulares($query)
    {
        return $query->where('estatus', 'Regular');
    }

    public function scopeIrregulares($query)
    {
        return $query->where('estatus', 'Irregular');
    }

    public function scopePorGrupo($query, $grado, $grupo)
    {
        return $query->where('grado', $grado)->where('grupo', $grupo);
    }
// ==========================================
// MUTATORS (Capitalizar automáticamente)
// ==========================================

public function setNombreAttribute($value)
{
    $this->attributes['nombre'] = ucwords(strtolower($value));
}

public function setApellidosAttribute($value)
{
    $this->attributes['apellidos'] = ucwords(strtolower($value));
}

public function setLugarNacimientoAttribute($value)
{
    $this->attributes['lugar_nacimiento'] = $value ? ucwords(strtolower($value)) : null;
}

public function setNacionalidadAttribute($value)
{
    $this->attributes['nacionalidad'] = $value ? ucwords(strtolower($value)) : 'Mexicana';
}

public function setObservacionesAttribute($value)
{
    $this->attributes['observaciones'] = $value ? ucfirst(strtolower($value)) : null;
}

public function setAlergiasAttribute($value)
{
    $this->attributes['alergias'] = $value ? ucfirst(strtolower($value)) : null;
}

public function setEnfermedadesCronicasAttribute($value)
{
    $this->attributes['enfermedades_cronicas'] = $value ? ucfirst(strtolower($value)) : null;
}

public function setMedicamentosAttribute($value)
{
    $this->attributes['medicamentos'] = $value ? ucfirst(strtolower($value)) : null;
}

public function setContactoEmergenciaNombreAttribute($value)
{
    $this->attributes['contacto_emergencia_nombre'] = $value ? ucwords(strtolower($value)) : null;
}
    // ==========================================
    // ACCESORES PARA BAJA
    // ==========================================

    /** Label legible del tipo de baja del alumno */
    public function getTipoBajaLabelAttribute(): string
    {
        return match($this->tipo_baja) {
            'voluntaria' => 'Voluntaria',
            'traslado' => 'Traslado',
            'defuncion' => 'Defunción',
            'egreso' => 'Egreso',
            'faltas_reglamento' => 'Faltas al Reglamento',
            'otra' => 'Otra',
            default => $this->tipo_baja ? ucfirst(str_replace('_', ' ', $this->tipo_baja)) : '—',
        };
    }

    /** Verificar si el alumno está dado de baja */
    public function getEstaDeBajaAttribute(): bool
    {
        return $this->estatus === 'Baja';
    }

    // ==========================================
    // RELACIÓN CON BITÁCORA
    // ==========================================
    public function bitacoras()
    {
        return $this->morphMany(Bitacora::class, 'entidad');
    }

    // ==========================================
    // RELACIÓN DE FOTO (polimórfica)
    // ==========================================

    /** Foto del alumno */
    public function foto()
    {
        return $this->morphOne(Foto::class, 'fotografiable');
    }

    /** URL de la foto (desde relación polimórfica o columna legacy) */
    public function getFotoUrlAttribute(): ?string
    {
        $fotoRel = $this->foto()->first();
        if ($fotoRel) {
            return $fotoRel->url;
        }
        if ($this->attributes['foto'] ?? null) {
            return asset($this->attributes['foto']);
        }
        return null;
    }

    // ==========================================
    // RELACIONES DE CALIFICACIONES
    // ==========================================

    /**
     * Calificaciones del alumno
     */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    /**
     * Calificaciones del alumno en un ciclo escolar específico
     */
    public function gradesCiclo($schoolCycleId)
    {
        return $this->grades()->where('school_cycle_id', $schoolCycleId);
    }
}
