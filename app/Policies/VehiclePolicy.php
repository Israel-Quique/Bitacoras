<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VehicleAssignment;
use Illuminate\Auth\Access\Response;

class VehiclePolicy
{
    /**
     * Determine whether the user can view any vehicles.
     */
    public function viewAny(User $user): bool
    {
        // admins and reception can list everything, drivers see only their vehicles
        return in_array($user->role, ['admin', 'recepcion', 'conductor']);
    }

    /**
     * Determine whether the user can view the vehicle.
     */
    public function view(User $user, \App\Models\Vehicle $vehicle): bool
    {
        if (in_array($user->role, ['admin', 'recepcion'])) {
            return true;
        }

        if ($user->role === 'conductor') {
            $driverId = optional($user->resolvedDriver())->id;
            if (!$driverId) {
                return false;
            }

            return VehicleAssignment::query()
                ->where('driver_id', $driverId)
                ->where('vehicle_id', $vehicle->id)
                ->where('activo', true)
                ->where(function ($q) {
                    $today = now()->toDateString();
                    $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', $today);
                })
                ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can create vehicles.
     */
    public function create(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para crear vehículos.');
    }

    /**
     * Determine whether the user can update the vehicle.
     */
    public function update(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para actualizar vehículos.');
    }

    /**
     * Determine whether the user can delete the vehicle.
     */
    public function delete(User $user): Response
    {
        return in_array($user->role, ['admin', 'recepcion'])
            ? Response::allow()
            : Response::deny('No tiene permiso para eliminar vehículos.');
    }
}
