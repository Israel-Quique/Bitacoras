<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\MaintenanceType;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MaintenanceTypeController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', MaintenanceType::class);
        
        $maintenanceTypes = MaintenanceType::latest()
            ->paginate(15);

        return view('maintenance-types.index', compact('maintenanceTypes'));
    }

    public function create()
    {
        // Verificamos que el usuario tenga permiso para crear
        $this->authorize('create', MaintenanceType::class);
        
        // Retornamos la vista que acabamos de crear
        return view('maintenance-types.create');
    }   

    public function store(Request $request)
    {
        $this->authorize('create', MaintenanceType::class);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:maintenance_types,nombre',
            'intervalo_km' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:500',
        ]);

        try {
            MaintenanceType::create($validated);
            return redirect()->route('maintenance-types.index')
                ->with('success', 'Tipo de mantenimiento creado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }

    public function edit(MaintenanceType $maintenanceType)
    {
        $this->authorize('update', $maintenanceType);
        return view('maintenance-types.edit', compact('maintenanceType'));
    }

    public function update(Request $request, MaintenanceType $maintenanceType)
    {
        $this->authorize('update', $maintenanceType);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:maintenance_types,nombre,' . $maintenanceType->id,
            'intervalo_km' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:500',
        ]);

        try {
            $maintenanceType->update($validated);
            return redirect()->route('maintenance-types.index')
                ->with('success', 'Tipo de mantenimiento actualizado.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(MaintenanceType $maintenanceType)
    {
        $this->authorize('delete', $maintenanceType);
        
        if ($maintenanceType->maintenanceLogs()->count() > 0) {
            return back()->with('error', 'No se puede eliminar: tiene registros asociados.');
        }

        $maintenanceType->delete();
        return redirect()->route('maintenance-types.index')->with('success', 'Eliminado correctamente.');
    }
}




