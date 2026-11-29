<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BajaSolicitud extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'baja_solicituds';

    protected $fillable = [
        'alumno_id',
        'solicitante_id',
        'solicitante_type',
        'tipo_baja',
        'motivo',
        'fecha_solicitada',
        'fecha_efectiva',
        'estado',
        'autorizado_por',
        'fecha_autorizacion',
        'observaciones_autorizador',
        'folio',
        'archivo_adjunto',
    ];

    protected $casts = [
        'fecha_solicitada' => 'date',
        'fecha_efectiva' => 'date',
        'fecha_autorizacion' => 'datetime',
    ];

    // ==========================================
    // BOOT - Generar folio automático
    // ==========================================
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($solicitud) {
            if (empty($solicitud->folio)) {
                $solicitud->folio = static::generarFolio();
            }
            
            if (empty($solicitud->fecha_solicitada)) {
                $solicitud->fecha_solicitada = now()->toDateString();
            }
        });
    }

    /**
     * Genera folio único: BAJ-2025-01-0001
     */
    public static function generarFolio(): string
    {
        $anio = now()->format('Y');
        $mes = now()->format('m');
        $prefijo = "BAJ-{$anio}-{$mes}-";
        
        $ultimo = static::where('folio', 'like', $prefijo . '%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($ultimo) {
            $ultimoNumero = (int) Str::afterLast($ultimo->folio, '-');
            $nuevoNumero = $ultimoNumero + 1;
        } else {
            $nuevoNumero = 1;
        }
        
        return $prefijo . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
// ==========================================
    // RELACIONES
    // ==========================================

    /** Alumno relacionado */
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    /** Solicitante (polimórfico: User o Tutor) */
    public function solicitante(): MorphTo
    {
        return $this->morphTo();
    }

    /** Usuario que autorizó */
    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeEnRevision($query)
    {
        return $query->where('estado', 'en_revision');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }

    public function scopeRechazadas($query)
    {
        return $query->where('estado', 'rechazada');
    }

    public function scopeEjecutadas($query)
    {
        return $query->where('estado', 'ejecutada');
    }

    public function scopeCanceladas($query)
    {
        return $query->where('estado', 'cancelada');
    }

    public function scopePorAnioMes($query, $anio = null, $mes = null)
    {
        $anio = $anio ?? now()->format('Y');
        $mes = $mes ?? now()->format('m');
        return $query->where('folio', 'like', "BAJ-{$anio}-{$mes}-%");
    }

    public function scopeVisiblesParaUsuario($query, $user)
    {
        // Admin/Director/Administrativo ven todo
        if ($user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return $query;
        }
        
        // Tutor solo ve sus solicitudes
        if ($user->hasRole('Tutor')) {
            $tutor = $user->tutor;
            if ($tutor) {
                return $query->where('solicitante_type', Tutor::class)
                            ->where('solicitante_id', $tutor->id);
            }
        }
        
        // Usuario genérico (admin sin tutor) ve las suyas
        return $query->where('solicitante_type', User::class)
                    ->where('solicitante_id', $user->id);
    }

    // ==========================================
    // ACCESORES / HELPERS
    // ==========================================

    /** Clase CSS para badge de estado */
    public function getEstadoBadgeClassAttribute(): string
    {
        return match($this->estado) {
            'pendiente' => 'bg-yellow-100 text-yellow-800',
            'en_revision' => 'bg-blue-100 text-blue-800',
            'aprobada' => 'bg-green-100 text-green-800',
            'rechazada' => 'bg-red-100 text-red-800',
            'ejecutada' => 'bg-purple-100 text-purple-800',
            'cancelada' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /** Label legible del estado */
    public function getEstadoLabelAttribute(): string
    {
        return match($this->estado) {
            'pendiente' => 'Pendiente',
            'en_revision' => 'En Revisión',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada',
            'ejecutada' => 'Ejecutada',
            'cancelada' => 'Cancelada',
            default => ucfirst($this->estado),
        };
    }

    /** Label legible del tipo de baja */
    public function getTipoBajaLabelAttribute(): string
    {
        return match($this->tipo_baja) {
            'voluntaria' => 'Voluntaria',
            'traslado' => 'Traslado',
            'definitiva' => 'Definitiva',
            'otra' => 'Otra',
            default => ucfirst($this->tipo_baja),
        };
    }

    /** Nombre del solicitante */
    public function getSolicitanteNombreAttribute(): string
    {
        if ($this->solicitante_type === User::class) {
            return $this->solicitante?->name ?? 'Usuario eliminado';
        }
        return $this->solicitante?->nombre_completo ?? 'Tutor eliminado';
    }

    /** Verificar si se puede aprobar */
    public function getPuedeAprobarAttribute(): bool
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    /** Verificar si se puede rechazar */
    public function getPuedeRechazarAttribute(): bool
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    /** Verificar si se puede ejecutar */
    public function getPuedeEjecutarAttribute(): bool
    {
        return $this->estado === 'aprobada';
    }

    /** Verificar si se puede cancelar */
    public function getPuedeCancelarAttribute(): bool
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    /** Verificar si se puede reactivar (dar de alta) */
    public function getPuedeReactivarAttribute(): bool
    {
        return $this->estado === 'ejecutada' && $this->alumno?->estatus === 'Baja';
    }

    /** Obtener tutor responsable del alumno */
    public function getTutorResponsableAttribute()
    {
        return $this->alumno?->tutorResponsable()->first();
    }
}
    }