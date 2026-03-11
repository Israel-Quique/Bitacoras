<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\VehicleLog;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceAlert;
use App\Models\FuelLog;
use App\Models\FuelInvoice;
use App\Models\GasStation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalVehicles = Vehicle::where('activo', true)->count();
        $totalDrivers = Driver::where('activo', true)->count();
        $totalGasStations = GasStation::count();
        $totalUsers = \App\Models\User::count();

        $totalFuelInvoices = FuelInvoice::count();
        $totalFuelLogs = FuelLog::count();
        $totalLitrosCombustible = (float) FuelLog::sum('cantidad');
        $totalFuelCost = (float) FuelLog::sum('subtotal');
        $promedioPorVale = $totalFuelInvoices > 0
            ? ((float) FuelInvoice::sum('monto_total') / $totalFuelInvoices)
            : 0;

        $ultimoMesFuelLogs = (float) FuelLog::query()
            ->join('fuel_invoices as fi', 'fuel_invoice_details.fuel_invoice_id', '=', 'fi.id')
            ->where('fi.fecha_emision', '>=', now()->subMonth())
            ->sum('fuel_invoice_details.subtotal');

        $totalMaintenanceLogs = MaintenanceLog::count();
        $totalGastosMantenimiento = (float) MaintenanceLog::sum('costo');
        $promedioPorMantenimiento = $totalMaintenanceLogs > 0
            ? ($totalGastosMantenimiento / $totalMaintenanceLogs)
            : 0;

        $asignacionesActivas = DB::table('vehicle_assignments')
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            })
            ->count();

        $ultimasFacturas = FuelInvoice::query()
            ->select('id', 'numero_factura', 'fecha_emision', 'nombre_cliente', 'monto_total')
            ->orderByDesc('fecha_emision')
            ->limit(10)
            ->get();

        $ultimasActividades = ActivityLog::with('user')
            ->latest('fecha')
            ->limit(10)
            ->get();

        $fuelByMonth = FuelLog::query()
            ->join('fuel_invoices as fi', 'fuel_invoice_details.fuel_invoice_id', '=', 'fi.id')
            ->selectRaw('MONTH(fi.fecha_emision) as mes, YEAR(fi.fecha_emision) as anio, SUM(fuel_invoice_details.subtotal) as total')
            ->where('fi.fecha_emision', '>=', now()->subMonths(6))
            ->groupByRaw('YEAR(fi.fecha_emision), MONTH(fi.fecha_emision)')
            ->orderBy('anio')
            ->orderBy('mes')
            ->get();

        $vehiculosMayorConsumo = FuelLog::query()
            ->join('fuel_invoices as fi', 'fuel_invoice_details.fuel_invoice_id', '=', 'fi.id')
            ->join('vehicle_log as vl', 'fuel_invoice_details.id', '=', 'vl.fuel_log_id')
            ->join('vehicles', 'vl.vehicles_id', '=', 'vehicles.id')
            ->leftJoin('vehicle_brands', 'vehicles.marca_id', '=', 'vehicle_brands.id')
            ->selectRaw('vehicles.id as vehicle_id, vehicles.placa, COALESCE(vehicle_brands.nombre, "") as marca, vehicles.modelo, SUM(fuel_invoice_details.cantidad) as total_galones')
            ->where('fi.fecha_emision', '>=', now()->subDays(30))
            ->groupBy('vehicles.id', 'vehicles.placa', 'vehicle_brands.nombre', 'vehicles.modelo')
            ->orderByDesc('total_galones')
            ->limit(5)
            ->get();

        $recentLogs = VehicleLog::with(['vehicle', 'driver'])
            ->orderBy('fecha', 'desc')
            ->limit(5)
            ->get();

        $upcomingMaintenance = MaintenanceLog::where('proxima_fecha', '>', now())
            ->orderBy('proxima_fecha', 'asc')
            ->limit(5)
            ->get();

        $overdueMaintenance = MaintenanceLog::where('proxima_fecha', '<', now())
            ->count();

        if (Schema::hasTable('maintenance_alerts')) {
            $maintenanceAlerts = MaintenanceAlert::query()
                ->with(['vehicle', 'maintenanceType'])
                ->where('status', MaintenanceAlert::STATUS_ACTIVE)
                ->orderByDesc('created_at')
                ->limit(8)
                ->get();

            $pendingMaintenanceAlerts = MaintenanceAlert::query()
                ->where('status', MaintenanceAlert::STATUS_ACTIVE)
                ->count();
        } else {
            $maintenanceAlerts = collect();
            $pendingMaintenanceAlerts = 0;
        }

        return view('livewire.dashboard', [
            'totalVehicles' => $totalVehicles,
            'totalDrivers' => $totalDrivers,
            'totalGasStations' => $totalGasStations,
            'totalUsers' => $totalUsers,
            'totalFuelInvoices' => $totalFuelInvoices,
            'recentLogs' => $recentLogs,
            'upcomingMaintenance' => $upcomingMaintenance,
            'overdueMaintenance' => $overdueMaintenance,
            'maintenanceAlerts' => $maintenanceAlerts,
            'pendingMaintenanceAlerts' => $pendingMaintenanceAlerts,
            'totalFuelLogs' => $totalFuelLogs,
            'totalFuelCost' => $totalFuelCost,
            'totalLitrosCombustible' => $totalLitrosCombustible,
            'promedioPorVale' => $promedioPorVale,
            'ultimoMesFuelLogs' => $ultimoMesFuelLogs,
            'totalMaintenanceLogs' => $totalMaintenanceLogs,
            'totalGastosMantenimiento' => $totalGastosMantenimiento,
            'promedioPorMantenimiento' => $promedioPorMantenimiento,
            'asignacionesActivas' => $asignacionesActivas,
            'ultimasFacturas' => $ultimasFacturas,
            'ultimasActividades' => $ultimasActividades,
            'fuelByMonth' => $fuelByMonth,
            'vehiculosMayorConsumo' => $vehiculosMayorConsumo,
        ]);
    }
}
