<?php

namespace App\Policies;

use App\Models\BajaSolicitud;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BajaSolicitudPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Tutor']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BajaSolicitud $solicitud): bool
    {
        // Admin/Director/Administrativo ven todo
        if ($user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return true;
        }

        // Tutor solo ve sus solicitudes
        if ($user->hasRole('Tutor')) {
            $tutor = $user->tutor;
            if ($tutor) {
                return $solicitud->solicitante_type === Tutor::class && 
                       $solicitud->solicitante_id === $tutor->id;
            }
        }

        // Usuario genérico ve las suyas
        return $solicitud->solicitante_type === User::class && 
               $solicitud->solicitante_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Administrador', 'Director', 'Administrativo', 'Tutor']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BajaSolicitud $solicitud): bool
    {
        // Solo se puede editar en estado pendiente
        if (!in_array($solicitud->estado, ['pendiente'])) {
            return false;
        }

        // Admin/Director/Administrativo pueden editar cualquiera
        if ($user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return true;
        }

        // Tutor solo edita las suyas
        if ($user->hasRole('Tutor')) {
            $tutor = $user->tutor;
            if ($tutor) {
                return $solicitud->solicitante_type === Tutor::class && 
                       $solicitud->solicitante_id === $tutor->id;
            }
        }

        return $solicitud->solicitante_type === User::class && 
               $solicitud->solicitante_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BajaSolicitud $solicitud): bool
    {
        // Solo se puede eliminar en estado pendiente
        if ($solicitud->estado !== 'pendiente') {
            return false;
        }

        return $user->hasRole('Administrador');
    }

    /**
     * Determine whether the user can approve the solicitud.
     */
    public function aprobar(User $user, BajaSolicitud $solicitud): bool
    {
        if (!$user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return false;
        }
        return $solicitud->puede_aprobar;
    }

    /**
     * Determine whether the user can reject the solicitud.
     */
    public function rechazar(User $user, BajaSolicitud $solicitud): bool
    {
        if (!$user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return false;
        }
        return $solicitud->puede_rechazar;
    }

    /**
     * Determine whether the user can execute the solicitud.
     */
    public function ejecutar(User $user, BajaSolicitud $solicitud): bool
    {
        if (!$user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return false;
        }
        return $solicitud->puede_ejecutar;
    }

    /**
     * Determine whether the user can cancel the solicitud.
     */
    public function cancelar(User $user, BajaSolicitud $solicitud): bool
    {
        if (!$solicitud->puede_cancelar) {
            return false;
        }

        // Admin puede cancelar cualquier
        if ($user->hasRole('Administrador')) {
            return true;
        }

        // Solicitante puede cancelar la suya
        if ($user->hasRole('Tutor')) {
            $tutor = $user->tutor;
            if ($tutor) {
                return $solicitud->solicitante_type === Tutor::class && 
                       $solicitud->solicitante_id === $tutor->id;
            }
        }

        return $solicitud->solicitante_type === User::class && 
               $solicitud->solicitante_id === $user->id;
    }

    /**
     * Determine whether the user can reactivate (dar de alta) the alumno.
     */
    public function reactivar(User $user, BajaSolicitud $solicitud): bool
    {
        if (!$user->hasAnyRole(['Administrador', 'Director', 'Administrativo'])) {
            return false;
        }
        return $solicitud->puede_reactivar;
    }

    /**
     * Determine whether the user can print/comprobante.
     */
    public function imprimir(User $user, BajaSolicitud $solicitud): bool
    {
        return $this->view($user, $solicitud);
    }
}