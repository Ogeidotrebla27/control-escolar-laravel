<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormativeField extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'formative_fields';

    protected $fillable = [
        'clave',
        'nombre',
        'descripcion',
        'orden',
        'activo',
        'parent_id',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer',
    ];

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Campo formativo padre (para sub-disciplinas en Secundaria)
     */
    public function parent()
    {
        return $this->belongsTo(FormativeField::class, 'parent_id');
    }

    /**
     * Sub-disciplinas/hijos (para escalabilidad a Secundaria)
     */
    public function children()
    {
        return $this->hasMany(FormativeField::class, 'parent_id')->orderBy('orden');
    }

    /**
     * Calificaciones de este campo formativo
     */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'formative_field_id');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Campos formativos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Campos formativos raíz (sin padre - los 4 principales de NEM)
     */
    public function scopeRaices($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Ordenados por campo 'orden'
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden');
    }

    // ==========================================
    // ACCESORES
    // ==========================================

    /**
     * Verifica si es un campo raíz (de los 4 principales)
     */
    public function getEsRaizAttribute(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Nombre corto para encabezados de tabla
     */
    public function getNombreCortoAttribute(): string
    {
        return match($this->clave) {
            'LENG' => 'Lenguajes',
            'CIEN' => 'Saberes y Pensamiento Científico',
            'ETNA' => 'Ética, Naturaleza y Sociedades',
            'HUCO' => 'De lo Humano y lo Comunitario',
            default => $this->nombre,
        };
    }

    /**
     * Nombre completo con clave
     */
    public function getNombreConClaveAttribute(): string
    {
        return "{$this->clave} - {$this->nombre}";
    }
}
