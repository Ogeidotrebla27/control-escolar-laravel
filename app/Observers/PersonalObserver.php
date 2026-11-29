<?php

namespace App\Observers;

use App\Models\Bitacora;
use App\Models\Personal;
use Illuminate\Support\Facades\Auth;

class PersonalObserver
{
    protected $excludeFields = ['remember_token', 'password'];

    /**
     * Handle the Personal "created" event.
     */
    public function created(Personal $personal): void
    {
        $this->log($personal, 'Registro creado');
    }

    /**
     * Handle the Personal "updated" event.
     */
    public function updated(Personal $personal): void
    {
        $changes = array_diff_key($personal->getChanges(), array_flip($this->excludeFields));

        foreach ($changes as $field => $newValue) {
            $oldValue = $personal->getOriginal($field);
            $this->log($personal, "Campo '{$field}' cambió de '{$oldValue}' a '{$newValue}'");
        }
    }

    /**
     * Handle the Personal "deleted" event.
     */
    public function deleted(Personal $personal): void
    {
        $this->log($personal, 'Registro eliminado');
    }

    /**
     * Handle the Personal "restored" event.
     */
    public function restored(Personal $personal): void
    {
        $this->log($personal, 'Registro restaurado');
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