<?php

namespace App\Providers;

use App\Models\Vehicle;
use App\Models\Driver;
//use App\Models\GasStation;
use App\Models\FuelLog;
use App\Models\MaintenanceLog;
use App\Models\ActivityLog;
use App\Policies\VehiclePolicy;
use App\Policies\DriverPolicy;
//use App\Policies\GasStationPolicy;
use App\Policies\FuelLogPolicy;
use App\Policies\MaintenanceLogPolicy;
use App\Policies\ActivityLogPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Vehicle::class => VehiclePolicy::class,
        Driver::class => DriverPolicy::class,
        //GasStation::class => GasStationPolicy::class,
        FuelLog::class => FuelLogPolicy::class,
        MaintenanceLog::class => MaintenanceLogPolicy::class,
        ActivityLog::class => ActivityLogPolicy::class,
        \App\Models\VehicleLog::class => \App\Policies\VehicleLogPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
