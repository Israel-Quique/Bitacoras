<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class VehicleLogPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    public function view(User $user): bool
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    public function create(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor'])
            ? Response::allow()
            : Response::deny('No tiene permiso para crear registros de bitácora.');
    }

    public function update(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar registros de bitácora.');
    }

    public function delete(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar registros de bitácora.');
    }
}
