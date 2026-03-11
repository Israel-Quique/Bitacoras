<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\FuelLog;
use App\Models\MaintenanceLog;
use App\Models\Vehicle;
use App\Models\VehicleLog;

class AdminDashboard extends Component
{
    public function render()
    {
        return view('livewire.admin-dashboard', [
            'totalFuelLogs' => FuelLog::count(),
            'totalGastos' => FuelLog::sum('costo'),
            'totalVehicles' => Vehicle::count(),
            'totalViajes' => VehicleLog::count(),
        ]);
    }
}