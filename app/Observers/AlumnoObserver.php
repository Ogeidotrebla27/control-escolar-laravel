<?php

namespace App\Observers;

use App\Models\Alumno;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class AlumnoObserver
{
    protected $excludeFields = ['remember_token', 'password'];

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