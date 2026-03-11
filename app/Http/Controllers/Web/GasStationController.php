<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\GasStation;
use Illuminate\Http\Request;
use Exception;

class GasStationController extends Controller
{
    public function index()
    {
        $stations = GasStation::orderBy('razon_social')->paginate(15);
        return view('gas-stations.index', compact('stations'));
    }

    public function create()
    {
        return view('gas-stations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nit_emisor' => 'required|string|max:20',
            'razon_social' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'latitud' => 'nullable|numeric',
            'longitud' => 'nullable|numeric',
            'activa' => 'boolean',
        ]);

        try {
            GasStation::create($data);
            return redirect()->route('gas-stations.index')->with('success', 'Estación agregada.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function edit(GasStation $gasStation)
    {
        return view('gas-stations.edit', compact('gasStation'));
    }

    public function update(Request $request, GasStation $gasStation)
    {
        $data = $request->validate([
            'nit_emisor' => 'required|string|max:20',
            'razon_social' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'latitud' => 'nullable|numeric',
            'longitud' => 'nullable|numeric',
            'activa' => 'boolean',
        ]);

        try {
            $gasStation->update($data);
            return redirect()->route('gas-stations.index')->with('success', 'Estación actualizada.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(GasStation $gasStation)
    {
        try {
            $gasStation->delete();
            return redirect()->route('gas-stations.index')->with('success', 'Estación eliminada.');
        } catch (Exception $e) {
            return back()->with('error', 'No se pudo eliminar: ' . $e->getMessage());
        }
    }
}





