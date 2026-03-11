<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\MaintenanceLog;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Schema;

class MaintenanceLogController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', MaintenanceLog::class);
        
        $maintenanceLogs = MaintenanceLog::with('vehicle')
            ->latest('fecha')
            ->paginate(15);

        return view('maintenance-logs.index', compact('maintenanceLogs'));
    }

    public function create()
    {
        $this->authorize('create', MaintenanceLog::class);
        
        $vehicles = Vehicle::where('activo', true)
            ->get(['id', 'placa', 'marca_id', 'kilometraje_inicial', 'kilometraje_actual', 'kilometraje']);
        $tipos = $this->getTiposMantenimiento();

        return view('maintenance-logs.create', compact('vehicles', 'tipos'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', MaintenanceLog::class);
        
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'tipo' => 'required|string',
            'fecha' => 'required|date',
            'proxima_fecha' => 'nullable|date|after_or_equal:fecha',
            'costo' => 'required|numeric|min:0',
            'kilometraje' => 'required|numeric|min:0',
            'taller' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'comprobante' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string|max:500',
        ]);

        try {
            $validated['fecha'] = Carbon::parse($validated['fecha'])->toDateString();
            if (!empty($validated['proxima_fecha'])) {
                $validated['proxima_fecha'] = Carbon::parse($validated['proxima_fecha'])->toDateString();
            }

            $maintenanceLog = MaintenanceLog::create($validated);
            $this->updateVehicleKilometraje((int) $validated['vehicle_id'], (float) $validated['kilometraje']);
            return redirect()->route('maintenance-logs.index')
                ->with('success', 'Registro creado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function show(MaintenanceLog $maintenanceLog)
    {
        $this->authorize('view', $maintenanceLog);
        $maintenanceLog->load('vehicle');

        return view('maintenance-logs.show', compact('maintenanceLog'));
    }

    public function edit(MaintenanceLog $maintenanceLog)
    {
        $this->authorize('update', $maintenanceLog);
        $vehicles = Vehicle::where('activo', true)
            ->get(['id', 'placa', 'marca_id', 'kilometraje_inicial', 'kilometraje_actual', 'kilometraje']);
        $tipos = $this->getTiposMantenimiento();

        return view('maintenance-logs.edit', compact('maintenanceLog', 'vehicles', 'tipos'));
    }

    public function update(Request $request, MaintenanceLog $maintenanceLog)
    {
        $this->authorize('update', $maintenanceLog);
        
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'tipo' => 'required|string',
            'fecha' => 'required|date',
            'proxima_fecha' => 'nullable|date|after_or_equal:fecha',
            'costo' => 'required|numeric|min:0',
            'kilometraje' => 'required|numeric|min:0',
            'taller' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string|max:500',
        ]);

        try {
            $validated['fecha'] = Carbon::parse($validated['fecha'])->toDateString();
            if (!empty($validated['proxima_fecha'])) {
                $validated['proxima_fecha'] = Carbon::parse($validated['proxima_fecha'])->toDateString();
            }

            $maintenanceLog->update($validated);
            $this->updateVehicleKilometraje((int) $validated['vehicle_id'], (float) $validated['kilometraje']);
            return redirect()->route('maintenance-logs.index')
                ->with('success', 'Registro actualizado.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy(MaintenanceLog $maintenanceLog)
    {
        $this->authorize('delete', $maintenanceLog);
        $maintenanceLog->delete();
        return redirect()->route('maintenance-logs.index')->with('success', 'Eliminado.');
    }

    public function upcoming()
    {
        $this->authorize('viewAny', MaintenanceLog::class);

        $maintenanceLogs = MaintenanceLog::with('vehicle')
            ->whereNotNull('proxima_fecha')
            ->where('proxima_fecha', '>', now())
            ->where('proxima_fecha', '<=', now()->addDays(7))
            ->orderBy('proxima_fecha', 'asc')
            ->paginate(15);

        return view('maintenance-logs.index', compact('maintenanceLogs'));
    }

    private function getTiposMantenimiento() {
        return [
            'cambio_aceite' => 'Cambio de Aceite',
            'revision_frenos' => 'Revisión de Frenos',
            'alineacion' => 'Alineación / Balanceo',
            'revision_motor' => 'Revisión de Motor',
            'otro' => 'Otro',
        ];
    }

    private function updateVehicleKilometraje(int $vehicleId, float $kmActual): void
    {
        $vehicle = Vehicle::find($vehicleId);
        if (!$vehicle) {
            return;
        }

        $hasInicial = Schema::hasColumn('vehicles', 'kilometraje_inicial');
        $hasActual = Schema::hasColumn('vehicles', 'kilometraje_actual');
        $hasLegacy = Schema::hasColumn('vehicles', 'kilometraje');

        $updates = [];

        if ($hasInicial && $vehicle->kilometraje_inicial === null) {
            $updates['kilometraje_inicial'] = $kmActual;
        }

        if ($hasActual) {
            $prev = $vehicle->kilometraje_actual !== null ? (float) $vehicle->kilometraje_actual : null;
            if ($prev === null || $kmActual >= $prev) {
                $updates['kilometraje_actual'] = $kmActual;
            }
        }

        if ($hasLegacy) {
            $prevLegacy = $vehicle->kilometraje !== null ? (float) $vehicle->kilometraje : null;
            if ($prevLegacy === null || $kmActual >= $prevLegacy) {
                $updates['kilometraje'] = $kmActual;
            }
        }

        if (!empty($updates)) {
            $vehicle->update($updates);
        }
    }
}






