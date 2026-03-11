<?php

namespace App\Policies;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DriverPolicy
{
    /**
     * Determine whether the user can view any drivers.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    /**
     * Determine whether the user can view the driver.
     */
    public function view(User $user, Driver $driver): bool
    {
        if (in_array($user->role, ['admin', 'recepcion'])) {
            return true;
        }

        if ($user->role === 'conductor') {
            return (int) optional($user->resolvedDriver())->id === (int) $driver->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create drivers.
     */
    public function create(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para crear conductores.');
    }

    /**
     * Determine whether the user can update the driver.
     */
    public function update(User $user, Driver $driver): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar conductores.');
    }

    /**
     * Determine whether the user can delete the driver.
     */
    public function delete(User $user, Driver $driver): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar conductores.');
    }
}
