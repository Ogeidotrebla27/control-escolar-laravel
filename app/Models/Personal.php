<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Personal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personals';

    protected $fillable = [
        'user_id',
        'nombre',
        'apellidos',
        'curp',
        'rfc',
        'funcion',
        'clave_presupuestal',
        'sostenimiento',
        'fecha_ingreso_servicio',
        'fecha_ingreso_zona',
        'fecha_ingreso_escuela',
        'estatus',
        'tipo_plaza',
        'turno',
        'observaciones',
        'created_by',
        'updated_by',

        // Validación QR
        'token_validacion',
    ];

    protected $casts = [
        'fecha_ingreso_servicio' => 'date',
        'fecha_ingreso_zona' => 'date',
        'fecha_ingreso_escuela' => 'date',
    ];

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Usuario del sistema (para login)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Usuario que creó el registro
     */
    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Usuario que actualizó el registro
     */
    public function actualizador()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Bitácora del personal (polimórfica)
     */
    public function bitacoras()
    {
        return $this->morphMany(Bitacora::class, 'entidad');
    }


    /** Foto del personal (polimórfica) */
    public function foto()
    {
        return $this->morphOne(Foto::class, 'fotografiable');
    }

    /** URL de la foto (desde relación polimórfica) */
    public function getFotoUrlAttribute(): ?string
    {
        $fotoRel = $this->foto()->first();
        if ($fotoRel) {
            return $fotoRel->url;
        }
        return null;
    }

    // ==========================================
    // ACCESORES
    // ==========================================

    /**
     * Nombre completo
     */
    public function getNombreCompletoAttribute()
    {
        return $this->nombre . ' ' . $this->apellidos;
    }

    /**
     * Funciones disponibles
     */
    public static function getFunciones()
    {
        return [
            'Director',
            'Subdirector',
            'Docente',
            'Docente de especialidad',
            'Administrativo',
            'Servicios generales',
        ];
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeActivos($query)
    {
        return $query->where('estatus', 'Activo');
    }

    public function scopePorFuncion($query, $funcion)
    {
        return $query->where('funcion', $funcion);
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

    public function setFuncionAttribute($value)
    {
        $this->attributes['funcion'] = ucwords(strtolower($value));
    }

    public function setClavePresupuestalAttribute($value)
    {
        $this->attributes['clave_presupuestal'] = $value ? strtoupper($value) : null;
    }

    public function setObservacionesAttribute($value)
    {
        $this->attributes['observaciones'] = $value ? ucfirst(strtolower($value)) : null;
    }
}
