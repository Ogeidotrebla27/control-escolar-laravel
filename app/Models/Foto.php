<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'fotos';

    protected $fillable = [
        'fotografiable_type',
        'fotografiable_id',
        'ruta',
        'nombre_original',
        'tamaño_kb',
        'ancho',
        'alto',
    ];

    protected $casts = [
        'tamaño_kb' => 'integer',
        'ancho' => 'integer',
        'alto' => 'integer',
    ];

    /**
     * Entidad a la que pertenece la foto (alumno, tutor o personal)
     */
    public function fotografiable()
    {
        return $this->morphTo();
    }

    /**
     * URL completa para acceder a la foto (usa el symlink storage)
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->ruta);
    }

    /**
     * Verifica si el archivo existe físicamente
     */
    public function existe(): bool
    {
        return file_exists(public_path($this->ruta));
    }
}