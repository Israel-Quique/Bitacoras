<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\Driver;
use Illuminate\Http\Request;
use Exception;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DriverController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of drivers.
     */
    public function index()
    {
        $this->authorize('viewAny', Driver::class);
        
        // Conductor va directo a su perfil (sin listado)
        if (auth()->user()?->role === 'conductor') {
            $driver = auth()->user()->resolvedDriver();
            if ($driver) {
                return redirect()->route('drivers.show', $driver);
            }

            return redirect()->route('dashboard')
                ->with('error', 'No se encontro un perfil de conductor asociado a este usuario.');
        }

        $drivers = Driver::with('user', 'fuelLogs')->paginate(15);

        return view('drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create()
    {
        $this->authorize('create', Driver::class);
        
        return view('drivers.create');
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Driver::class);
        
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id|unique:drivers,user_id',
            'nombre' => 'required|string|max:100',
            'licencia' => 'required|string|unique:drivers,licencia|max:50',
            'tipo_licencia' => 'nullable|in:A,B,C1,C,D1,D,E',
            'fecha_vencimiento_licencia' => 'nullable|date|after_or_equal:today',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        try {
            $driver = Driver::create($validated);

            return redirect()->route('drivers.show', $driver)
                ->with('success', 'Conductor creado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear el conductor: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified driver.
     */
    public function show(Driver $driver)
    {
        $this->authorize('view', $driver);
        
        $fuelLogs = $driver->fuelLogs()->latest('created_at')->paginate(10);
        $licenseStatus = $driver->isLicenseExpired() ? 'Vencida' : 'Activa';
        $daysUntilExpiration = $driver->getDaysUntilExpiration();

        return view('drivers.show', compact('driver', 'fuelLogs', 'licenseStatus', 'daysUntilExpiration'));
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(Driver $driver)
    {
        $this->authorize('update', $driver);
        
        return view('drivers.edit', compact('driver'));
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, Driver $driver)
    {
        $this->authorize('update', $driver);
        
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id|unique:drivers,user_id,' . $driver->id,
            'nombre' => 'required|string|max:100',
            'licencia' => 'required|string|unique:drivers,licencia,' . $driver->id . '|max:50',
            'tipo_licencia' => 'nullable|in:A,B,C1,C,D1,D,E',
            'fecha_vencimiento_licencia' => 'nullable|date|after_or_equal:today',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'activo' => 'nullable|boolean',
        ]);

        try {
            $driver->update($validated);

            return redirect()->route('drivers.show', $driver)
                ->with('success', 'Conductor actualizado exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el conductor: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy(Driver $driver)
    {
        $this->authorize('delete', $driver);
        
        try {
            $driver->delete();

            return redirect()->route('drivers.index')
                ->with('success', 'Conductor eliminado exitosamente.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Error al eliminar el conductor: ' . $e->getMessage());
        }
    }
}





