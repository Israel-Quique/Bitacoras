<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class MaintenanceLogPolicy
{
    /**
     * Determine whether the user can view any maintenance logs.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the maintenance log.
     */
    public function view(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create maintenance logs.
     */
    public function create(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para crear registros de mantenimiento.');
    }

    /**
     * Determine whether the user can update the maintenance log.
     */
    public function update(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar registros de mantenimiento.');
    }

    /**
     * Determine whether the user can delete the maintenance log.
     */
    public function delete(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar registros de mantenimiento.');
    }
}
