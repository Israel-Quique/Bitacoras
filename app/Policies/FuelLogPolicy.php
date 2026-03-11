<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class FuelLogPolicy
{
    /**
     * Determine whether the user can view any fuel logs.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    /**
     * Determine whether the user can view the fuel log.
     */
    public function view(User $user): bool
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    /**
     * Determine whether the user can create fuel logs.
     */
    public function create(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor'])
            ? Response::allow()
            : Response::deny('No tiene permiso para crear registros de combustible.');
    }

    /**
     * Determine whether the user can update the fuel log.
     */
    public function update(User $user): Response
    {
        if ($user->role === 'admin') {
            return Response::allow();
        }
        return in_array($user->role, ['recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar registros de combustible.');
    }

    /**
     * Determine whether the user can delete the fuel log.
     */
    public function delete(User $user): Response
    {
        if ($user->role === 'admin') {
            return Response::allow();
        }
        return in_array($user->role, ['recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar registros de combustible.');
    }
}
