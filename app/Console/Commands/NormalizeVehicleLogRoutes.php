<?php

namespace App\Console\Commands;

use App\Models\VehicleLog;
use Illuminate\Console\Command;

class NormalizeVehicleLogRoutes extends Command
{
    protected $signature = 'vehicle-log:normalize-routes {--dry-run : Solo muestra cuantos registros cambiaria} {--chunk=500 : Tamano de lote}';

    protected $description = 'Normaliza recorrido_inicio/recorrido_destino y coordenadas de vehicle_log para mantener formato consistente.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $chunk = max(100, (int) $this->option('chunk'));

        $scanned = 0;
        $changed = 0;

        VehicleLog::query()
            ->orderBy('id')
            ->chunkById($chunk, function ($logs) use (&$scanned, &$changed, $dryRun) {
                foreach ($logs as $log) {
                    $scanned++;

                    $before = $this->snapshot($log);
                    $log->normalizeRouteData();
                    $after = $this->snapshot($log);

                    if ($before === $after) {
                        continue;
                    }

                    $changed++;

                    if (!$dryRun) {
                        $log->timestamps = false;
                        $log->save();
                    }
                }
            });

        if ($dryRun) {
            $this->info("Dry-run finalizado. Revisados: {$scanned}. Cambiarian: {$changed}.");
            return self::SUCCESS;
        }

        $this->info("Normalizacion finalizada. Revisados: {$scanned}. Actualizados: {$changed}.");
        return self::SUCCESS;
    }

    private function snapshot(VehicleLog $log): array
    {
        return [
            'recorrido_inicio' => (string) ($log->recorrido_inicio ?? ''),
            'latitud_inicio' => $log->latitud_inicio,
            'logitud_inicio' => $log->logitud_inicio,
            'recorrido_destino' => (string) ($log->recorrido_destino ?? ''),
            'latitud_destino' => $log->latitud_destino,
            'logitud_destino' => $log->logitud_destino,
        ];
    }
}

