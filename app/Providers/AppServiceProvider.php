<?php

namespace App\Providers;

use App\Models\Vehicle;
use App\Models\Driver;
//use App\Models\GasStation;
use App\Models\FuelLog;
use App\Models\MaintenanceLog;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar observers para la bitácora de auditoría
        Vehicle::observe(AuditObserver::class);
        Driver::observe(AuditObserver::class);
        FuelLog::observe(AuditObserver::class);
        MaintenanceLog::observe(AuditObserver::class);
    }
}
