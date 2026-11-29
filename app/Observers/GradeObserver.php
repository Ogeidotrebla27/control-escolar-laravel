<?php

namespace App\Observers;

use App\Models\Grade;
use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class GradeObserver
{
    protected $excludeFields = [
        'updated_at',
    ];

    /**
     * Handle the Grade "created" event.
     */
    public function created(Grade $grade): void
    {
        $this->log($grade, 'calificacion_creada', 
            "Calificación registrada: {$grade->formativeField->nombre_corto} {$grade->periodo_label} = {$grade->score_formateado}. Alumno: {$grade->student->nombre_completo} ({$grade->student->matricula}). Ciclo: {$grade->schoolCycle->nombre_formateado}",
            'auto'
        );
    }

    /**
     * Handle the Grade "updated" event.
     */
    public function updated(Grade $grade): void
    {
        $changes = array_diff_key($grade->getChanges(), array_flip($this->excludeFields));

        if (empty($changes)) {
            return;
        }

        foreach ($changes as $field => $newValue) {
            $oldValue = $grade->getOriginal($field);
            
            if ($field === 'score') {
                $oldValue = $oldValue !== null ? number_format($oldValue, 1, '.', '') : '—';
                $newValue = $newValue !== null ? number_format($newValue, 1, '.', '') : '—';
                $this->log($grade, 'calificacion_actualizada',
                    "Calificación actualizada: {$grade->formativeField->nombre_corto} {$grade->periodo_label} = {$oldValue} → {$newValue}. Alumno: {$grade->student->nombre_completo} ({$grade->student->matricula}). Ciclo: {$grade->schoolCycle->nombre_formateado}",
                    'auto'
                );
            } elseif ($field === 'observations') {
                $this->log($grade, 'calificacion_actualizada',
                    "Observaciones actualizadas: {$grade->formativeField->nombre_corto} {$grade->periodo_label}. Alumno: {$grade->student->nombre_completo} ({$grade->student->matricula})",
                    'auto'
                );
            } else {
                $this->log($grade, 'calificacion_actualizada',
                    "Campo '{$field}' cambió de '{$oldValue}' a '{$newValue}'. Alumno: {$grade->student->nombre_completo}",
                    'auto'
                );
            }
        }
    }

    /**
     * Handle the Grade "deleted" event.
     */
    public function deleted(Grade $grade): void
    {
        $this->log($grade, 'calificacion_eliminada',
            "Calificación eliminada: {$grade->formativeField->nombre_corto} {$grade->periodo_label} = {$grade->score_formateado}. Alumno: {$grade->student->nombre_completo} ({$grade->student->matricula}). Ciclo: {$grade->schoolCycle->nombre_formateado}",
            'auto'
        );
    }

    /**
     * Handle the Grade "restored" event.
     */
    public function restored(Grade $grade): void
    {
        $this->log($grade, 'calificacion_restaurada',
            "Calificación restaurada: {$grade->formativeField->nombre_corto} {$grade->periodo_label} = {$grade->score_formateado}. Alumno: {$grade->student->nombre_completo}",
            'auto'
        );
    }

    /**
     * Log the change to bitacora.
     */
    protected function log($model, string $categoria, string $descripcion, string $origen = 'auto'): void
    {
        Bitacora::create([
            'categoria' => $categoria,
            'entidad_type' => get_class($model),
            'entidad_id' => $model->id,
            'descripcion' => $descripcion,
            'origen' => $origen,
            'user_id' => Auth::id() ?? 1,
        ]);
    }
}
