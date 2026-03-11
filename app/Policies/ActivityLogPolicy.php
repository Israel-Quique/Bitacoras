<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActivityLogPolicy
{
    /**
     * Determine whether the user can view any activity logs.
     */
    public function viewAny(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para ver el registro de actividades.');
    }

    /**
     * Determine whether the user can view the activity log.
     */
    public function view(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para ver este registro.');
    }
}
