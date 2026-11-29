<?php

namespace App\Observers;

use App\Models\Alumno;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class AlumnoObserver
{
    protected $excludeFields = [
        'remember_token', 
        'password',
        'tipo_baja',
        'motivo_baja',
        'fecha_baja',
        'baja_autorizado_por',
        'updated_at'
    ];

    /**
     * Handle the Alumno "created" event.
     */
    public function created(Alumno $alumno): void
    {
        $this->log($alumno, 'Registro creado');
    }

    /**
     * Handle the Alumno "updated" event.
     */
    public function updated(Alumno $alumno): void
    {
        $changes = array_diff_key($alumno->getChanges(), array_flip($this->excludeFields));

        // Detectar cambio de estatus a "Baja"
        if (isset($changes['estatus']) && $changes['estatus'] === 'Baja' && $alumno->getOriginal('estatus') !== 'Baja') {
            $this->logBaja($alumno, $alumno->getOriginal('estatus'));
            return;
        }

        // Detectar reactivación (cambio de "Baja" a "Regular")
        if (isset($changes['estatus']) && $changes['estatus'] === 'Regular' && $alumno->getOriginal('estatus') === 'Baja') {
            $this->logReactivacion($alumno);
            return;
        }

        // Log genérico para otros cambios
        foreach ($changes as $field => $newValue) {
            $oldValue = $alumno->getOriginal($field);
            $this->log($alumno, "Campo '{$field}' cambió de '{$oldValue}' a '{$newValue}'");
        }
    }

    /**
     * Handle the Alumno "deleted" event.
     */
    public function deleted(Alumno $alumno): void
    {
        $this->log($alumno, 'Registro eliminado');
    }

    /**
     * Handle the Alumno "restored" event.
     */
    public function restored(Alumno $alumno): void
    {
        $this->log($alumno, 'Registro restaurado');
    }

    /**
     * Log específico para baja de alumno
     */
    protected function logBaja(Alumno $alumno, string $estatusAnterior): void
    {
        Bitacora::create([
            'categoria' => 'baja_alumno',
            'entidad_type' => get_class($alumno),
            'entidad_id' => $alumno->id,
            'descripcion' => "Baja de alumno ejecutada: {$alumno->tipo_baja_label} - {$alumno->motivo_baja}. Autorizado por: " . (Auth::user()->name ?? 'SISTEMA') . ". Fecha efectiva: {$alumno->fecha_baja}. Estatus anterior: {$estatusAnterior}",
            'origen' => 'auto',
            'user_id' => Auth::id() ?? 1,
        ]);
    }

    /**
     * Log específico para reactivación (alta) de alumno
     */
    protected function logReactivacion(Alumno $alumno): void
    {
        $tipoBajaAnterior = $alumno->getOriginal('tipo_baja');
        $motivoBajaAnterior = $alumno->getOriginal('motivo_baja');
        
        Bitacora::create([
            'categoria' => 'alta_alumno',
            'entidad_type' => get_class($alumno),
            'entidad_id' => $alumno->id,
            'descripcion' => "Reingreso de alumno dado de baja. Baja anterior: " . ($tipoBajaAnterior ? ucfirst(str_replace('_', ' ', $tipoBajaAnterior)) : 'N/A') . " - {$motivoBajaAnterior}. Autorizado por: " . (Auth::user()->name ?? 'SISTEMA') . ". Estatus anterior: Baja",
            'origen' => 'auto',
            'user_id' => Auth::id() ?? 1,
        ]);
    }

    /**
     * Log the change to bitacora.
     */
    protected function log($model, string $descripcion, string $origen = 'auto'): void
    {
        Bitacora::create([
            'categoria' => 'auditoria_sistema',
            'entidad_type' => get_class($model),
            'entidad_id' => $model->id,
            'descripcion' => $descripcion,
            'origen' => $origen,
            'user_id' => Auth::id() ?? 1,
        ]);
    }
}