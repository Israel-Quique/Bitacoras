<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditObserver
{
    /**
     * Handle the model "created" event.
     */
    public function created(Model $model): void
    {
        $this->logActivity('created', $model, $model->toArray());
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        // No registrar cambios en timestamps internos
        unset($changes['updated_at']);
        
        if (!empty($changes)) {
            $original = $model->getOriginal();
            $changesData = [];
            
            foreach ($changes as $key => $value) {
                $changesData[$key] = [
                    'old' => $original[$key] ?? null,
                    'new' => $value,
                ];
            }
            
            $this->logActivity('updated', $model, $changesData);
        }
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->logActivity('deleted', $model, $model->toArray());
    }

    /**
     * Handle the model "restored" event.
     */
    public function restored(Model $model): void
    {
        $this->logActivity('restored', $model, $model->toArray());
    }

    /**
     * Registrar actividad en la tabla activity_logs
     */
    private function logActivity(string $action, Model $model, array $data): void
    {
        try {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'model' => class_basename($model),
                'record_id' => $model->getKey(),
                'changes_json' => $data,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'fecha' => now(),
            ]);
        } catch (\Exception $e) {
            // Log silencioso para evitar interrumpir operaciones
            \Log::error('Error registrando actividad: ' . $e->getMessage());
        }
    }
}
