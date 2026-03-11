<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\ActivityLog;
use App\Models\Driver;
use App\Models\FuelInvoice;
use App\Models\FuelLog;
use App\Models\GasStation;
use App\Models\MaintenanceLog;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Resumen general
        $totalVehicles = Vehicle::where('activo', true)->count();
        $totalDrivers = Driver::where('activo', true)->count();
        $totalGasStations = GasStation::count();

        // Combustible
        $totalFuelInvoices = FuelInvoice::count();
        $totalFuelLogs = FuelLog::count();
        $totalLitrosCombustible = (float) FuelLog::sum('cantidad');
        $totalGastosCombustible = (float) FuelLog::sum('subtotal');
        $promedioPorVale = $totalFuelInvoices > 0
            ? ((float) FuelInvoice::sum('monto_total') / $totalFuelInvoices)
            : 0;

        $ultimoMesFuelLogs = (float) FuelLog::query()
            ->join('fuel_invoices as fi', 'fuel_invoice_details.fuel_invoice_id', '=', 'fi.id')
            ->where('fi.fecha_emision', '>=', now()->subMonth())
            ->sum('fuel_invoice_details.subtotal');

        // Mantenimiento
        $totalMaintenanceLogs = MaintenanceLog::count();
        $totalGastosMantenimiento = (float) MaintenanceLog::sum('costo');
        $promedioPorMantenimiento = $totalMaintenanceLogs > 0
            ? ($totalGastosMantenimiento / $totalMaintenanceLogs)
            : 0;

        $mantenimientosProximos = MaintenanceLog::where('proxima_fecha', '>', now())
            ->where('proxima_fecha', '<=', now()->addDays(7))
            ->with('vehicle')
            ->orderBy('proxima_fecha')
            ->get();

        // Asignaciones activas
        $asignacionesActivas = DB::table('vehicle_assignments')
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            })
            ->count();

        // Ultimas facturas
        $ultimasFacturas = FuelInvoice::query()
            ->select('id', 'numero_factura', 'fecha_emision', 'nombre_cliente', 'monto_total')
            ->orderByDesc('fecha_emision')
            ->limit(10)
            ->get();

        // Ultimas actividades
        $ultimasActividades = ActivityLog::with('user')
            ->latest('fecha')
            ->limit(10)
            ->get();

        // Combustible por mes (ultimos 6 meses)
        $fuelByMonth = FuelLog::query()
            ->join('fuel_invoices as fi', 'fuel_invoice_details.fuel_invoice_id', '=', 'fi.id')
            ->selectRaw('MONTH(fi.fecha_emision) as mes, YEAR(fi.fecha_emision) as anio, SUM(fuel_invoice_details.subtotal) as total')
            ->where('fi.fecha_emision', '>=', now()->subMonths(6))
            ->groupByRaw('YEAR(fi.fecha_emision), MONTH(fi.fecha_emision)')
            ->orderBy('anio')
            ->orderBy('mes')
            ->get();

        // Vehiculos con mayor consumo (ultimos 30 dias)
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

        return view('dashboard', compact(
            'totalVehicles',
            'totalDrivers',
            'totalGasStations',
            'totalFuelInvoices',
            'totalFuelLogs',
            'totalLitrosCombustible',
            'totalGastosCombustible',
            'promedioPorVale',
            'ultimoMesFuelLogs',
            'totalMaintenanceLogs',
            'totalGastosMantenimiento',
            'promedioPorMantenimiento',
            'asignacionesActivas',
            'mantenimientosProximos',
            'ultimasFacturas',
            'ultimasActividades',
            'fuelByMonth',
            'vehiculosMayorConsumo'
        ));
    }
}





