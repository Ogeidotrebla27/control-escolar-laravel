<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolCycle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'school_cycles';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Calificaciones de este ciclo escolar
     */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'school_cycle_id');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Ciclo escolar activo
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Ciclo escolar actual (el activo o el más reciente)
     */
    public function scopeActual($query)
    {
        return $query->where('activo', true)->latest('fecha_inicio');
    }

    /**
     * Ordenados por fecha de inicio descendente
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('fecha_inicio', 'desc');
    }

    // ==========================================
    // ACCESORES Y MUTATORS
    // ==========================================

    /**
     * Asegurar que solo un ciclo esté activo
     */
    protected static function booted()
    {
        static::saving(function ($cycle) {
            if ($cycle->activo) {
                static::where('activo', true)->where('id', '!=', $cycle->id)->update(['activo' => false]);
            }
        });
    }

    /**
     * Nombre formateado para mostrar
     */
    public function getNombreFormateadoAttribute(): string
    {
        return $this->nombre;
    }
}
