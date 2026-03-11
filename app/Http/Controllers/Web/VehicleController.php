<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\VehicleBrand;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class VehicleController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of vehicles.
     */
    public function index()
    {
        $this->authorize('viewAny', Vehicle::class);

        if (auth()->user()?->role === 'conductor') {
            $driver = auth()->user()->resolvedDriver();
            if (!$driver) {
                return redirect()->route('dashboard')
                    ->with('error', 'No se encontro un perfil de conductor asociado a este usuario.');
            }

            $today = now()->toDateString();
            $vehicleId = VehicleAssignment::query()
                ->where('driver_id', $driver->id)
                ->where('activo', true)
                ->where(function ($q) use ($today) {
                    $q->whereNull('fecha_inicio')->orWhereDate('fecha_inicio', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', $today);
                })
                ->orderByDesc('fecha_inicio')
                ->value('vehicle_id');

            if (!$vehicleId) {
                return redirect()->route('dashboard')
                    ->with('error', 'No tiene un vehiculo asignado actualmente.');
            }

            return redirect()->route('vehicles.show', $vehicleId);
        }

        $vehicles = Vehicle::with('fuelLogs', 'maintenanceLogs')->paginate(15);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $this->authorize('create', Vehicle::class);
        $brands = VehicleBrand::query()->orderBy('nombre')->get(['id', 'nombre']);
        return view('vehicles.create', compact('brands'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Vehicle::class);

        $validated = $request->validate([
            'placa' => 'required|string|unique:vehicles,placa|max:20',
            'marca_id' => 'required|integer|exists:vehicle_brands,id',
            'modelo' => 'required|string|max:50',
            'tipo_combustible' => 'required|in:gasolina,diesel,gas,hibrido,electrico',
            'color' => 'nullable|string|max:30',
            'anio' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'capacidad_tanque' => 'nullable|numeric|min:0|max:1000',
            'kilometraje' => 'nullable|numeric|min:0',
        ]);

        try {
            $km = $validated['kilometraje'] ?? null;
            unset($validated['kilometraje']);

            $vehicle = Vehicle::create(array_merge($validated, [
                'kilometraje_inicial' => $km,
                'kilometraje_actual' => $km,
            ]));

            return redirect()->route('vehicles.show', $vehicle)
                ->with('success', 'Vehiculo creado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear el vehiculo: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        $this->authorize('view', $vehicle);

        $fuelLogs = $vehicle->fuelLogs()->latest('created_at')->paginate(10);
        $maintenanceLogs = $vehicle->maintenanceLogs()->latest('fecha')->paginate(10);
        $nextMaintenance = $vehicle->nextPendingMaintenance();

        return view('vehicles.show', compact('vehicle', 'fuelLogs', 'maintenanceLogs', 'nextMaintenance'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);
        $brands = VehicleBrand::query()->orderBy('nombre')->get(['id', 'nombre']);
        return view('vehicles.edit', compact('vehicle', 'brands'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

        $validated = $request->validate([
            'placa' => 'required|string|unique:vehicles,placa,' . $vehicle->id . '|max:20',
            'marca_id' => 'required|integer|exists:vehicle_brands,id',
            'modelo' => 'required|string|max:50',
            'tipo_combustible' => 'required|in:gasolina,diesel,gas,hibrido,electrico',
            'color' => 'nullable|string|max:30',
            'anio' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'capacidad_tanque' => 'nullable|numeric|min:0|max:1000',
            'kilometraje' => 'nullable|numeric|min:0',
            'activo' => 'nullable|boolean',
        ]);

        try {
            $km = $validated['kilometraje'] ?? null;
            unset($validated['kilometraje']);

            if ($km !== null) {
                $validated['kilometraje_actual'] = $km;
                if ($vehicle->kilometraje_inicial === null) {
                    $validated['kilometraje_inicial'] = $km;
                }
            }

            $vehicle->update($validated);

            return redirect()->route('vehicles.show', $vehicle)
                ->with('success', 'Vehiculo actualizado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el vehiculo: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $this->authorize('delete', $vehicle);

        try {
            $vehicle->delete();

            return redirect()->route('vehicles.index')
                ->with('success', 'Vehiculo eliminado exitosamente.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Error al eliminar el vehiculo: ' . $e->getMessage());
        }
    }
}





