<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escaneo extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumno_id',
        'personal_id',
        'tipo_evento',
        'token_valido',
        'ip_origen',
        'dispositivo',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    public function entidad()
    {
        return $this->alumno_id ? $this->alumno : $this->personal;
    }

    public function tipoEventoLabel(): string
    {
        return match ($this->tipo_evento) {
            'entrada' => 'Entrada',
            'salida' => 'Salida',
            'biblioteca' => 'Biblioteca',
            'control' => 'Control',
            default => ucfirst($this->tipo_evento),
        };
    }
}
