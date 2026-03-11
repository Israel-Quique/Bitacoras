<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class GasStationPolicy
{
    /**
     * Determine whether the user can view any gas stations.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the gas station.
     */
    public function view(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create gas stations.
     */
    public function create(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('No tiene permiso para crear gasolineras.');
    }

    /**
     * Determine whether the user can update the gas station.
     */
    public function update(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar gasolineras.');
    }

    /**
     * Determine whether the user can delete the gas station.
     */
    public function delete(User $user): Response
    {
        return $user->role === 'admin'
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar gasolineras.');
    }
}
