<?php

namespace App\Observers;

use App\Models\Bitacora;
use App\Models\Tutor;
use Illuminate\Support\Facades\Auth;

class TutorObserver
{
    protected $excludeFields = ['remember_token', 'password'];

    /**
     * Handle the Tutor "created" event.
     */
    public function created(Tutor $tutor): void
    {
        $this->log($tutor, 'Registro creado');
    }

    /**
     * Handle the Tutor "updated" event.
     */
    public function updated(Tutor $tutor): void
    {
        $changes = array_diff_key($tutor->getChanges(), array_flip($this->excludeFields));

        foreach ($changes as $field => $newValue) {
            $oldValue = $tutor->getOriginal($field);
            $this->log($tutor, "Campo '{$field}' cambió de '{$oldValue}' a '{$newValue}'");
        }
    }

    /**
     * Handle the Tutor "deleted" event.
     */
    public function deleted(Tutor $tutor): void
    {
        $this->log($tutor, 'Registro eliminado');
    }

    /**
     * Handle the Tutor "restored" event.
     */
    public function restored(Tutor $tutor): void
    {
        $this->log($tutor, 'Registro restaurado');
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