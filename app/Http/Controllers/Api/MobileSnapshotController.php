<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MobileDbSnapshot;
use App\Models\User;
use App\Services\MobileSyncProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class MobileSnapshotController extends Controller
{
    /**
     * Maneja la recepción de chunks desde la App móvil.
     * Basado en la estructura detectada en Telescope (changes_json).
     */
    public function store(Request $request, MobileSyncProcessor $processor)
    {
        // 1. Identificación del usuario
        // Usamos la fachada Auth directamente para evitar el error de Intelephense
        $user = Auth::user();
        
        // Forzamos que sea una instancia de User o usamos el ID 26 de prueba
        /** @var int $userId */
        $userId = ($user instanceof User) ? $user->id : 26;

        // 2. Gestión de la Snapshot Key
        // Según Telescope, tu App envía 'record_id'
        $key = $request->input('snapshot_key') ?? $request->input('record_id');

        if (!$key) {
            $key = 'snap_' . $userId . '_' . now()->format('Ymd_His');
        }

        try {
            // 3. Guardar el respaldo del Snapshot
            $snapshot = MobileDbSnapshot::create([
                'user_id'       => $userId,
                'snapshot_key'  => $key,
                'action'        => $request->input('action', 'LOCAL_DB_SNAPSHOT_CHUNK'),
                'model'         => $request->input('model', 'unknown'),
                'payload_json'  => json_encode($request->all(), JSON_UNESCAPED_UNICODE),
            ]);

            // 4. PROCESAMIENTO
            $processor->processSnapshot($key);

            return response()->json([
                'status' => 'success',
                'message' => 'Datos procesados correctamente',
                'snapshot_id' => $snapshot->id,
                'key_used' => $key
            ], 201);
        } catch (\Exception $e) {
            Log::error("Error en MobileSnapshotController: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
