<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            !Schema::hasTable('maintenance_logs') ||
            !Schema::hasTable('maintenance_types') ||
            !Schema::hasColumn('maintenance_logs', 'maintenance_type_id')
        ) {
            return;
        }

        // 1) Vincular logs existentes por nombre de tipo.
        DB::statement("
            UPDATE maintenance_logs ml
            INNER JOIN maintenance_types mt
                ON TRIM(LOWER(CONVERT(mt.nombre USING utf8mb4))) COLLATE utf8mb4_unicode_ci
                 = TRIM(LOWER(CONVERT(ml.tipo USING utf8mb4))) COLLATE utf8mb4_unicode_ci
            SET ml.maintenance_type_id = mt.id
            WHERE ml.maintenance_type_id IS NULL
              AND ml.tipo IS NOT NULL
              AND ml.tipo <> ''
        ");

        if (Schema::hasColumn('maintenance_logs', 'proximo_kilometraje') && Schema::hasColumn('maintenance_logs', 'kilometraje')) {
            $intervalParts = [];
            if (Schema::hasColumn('maintenance_types', 'intervalo_km_fh')) {
                $intervalParts[] = 'mt.intervalo_km_fh';
            }
            if (Schema::hasColumn('maintenance_types', 'intervalo_km_init')) {
                $intervalParts[] = 'mt.intervalo_km_init';
            }
            if (Schema::hasColumn('maintenance_types', 'intervalo_km')) {
                $intervalParts[] = 'mt.intervalo_km';
            }
            $intervalParts[] = '0';
            $intervalExpr = 'COALESCE(' . implode(', ', $intervalParts) . ')';

            // 2) Recalcular proximo_kilometraje.
            DB::statement("
                UPDATE maintenance_logs ml
                INNER JOIN maintenance_types mt ON mt.id = ml.maintenance_type_id
                SET ml.proximo_kilometraje = (ml.kilometraje + {$intervalExpr})
                WHERE ml.maintenance_type_id IS NOT NULL
                  AND ml.kilometraje IS NOT NULL
                  AND (ml.proximo_kilometraje IS NULL OR ml.proximo_kilometraje = 0)
            ");
        }

        // 3) Insertar alertas preventivas para los casos que ya estén en umbral.
        if (
            Schema::hasTable('maintenance_alerts') &&
            Schema::hasColumn('maintenance_logs', 'proximo_kilometraje') &&
            Schema::hasColumn('vehicles', 'kilometraje_actual')
        ) {
            DB::statement("
                INSERT INTO maintenance_alerts (
                    vehicle_id,
                    maintenance_type_id,
                    tipo,
                    mensaje,
                    leida,
                    kilometraje_actual,
                    kilometraje_objetivo,
                    faltante_km,
                    created_at,
                    updated_at
                )
                SELECT
                    v.id,
                    ml.maintenance_type_id,
                    'Preventivo',
                    CONCAT(
                        'Faltan ',
                        (ml.proximo_kilometraje - v.kilometraje_actual),
                        ' km para mantenimiento de ',
                        COALESCE(mt.nombre, 'mantenimiento')
                    ),
                    0,
                    v.kilometraje_actual,
                    ml.proximo_kilometraje,
                    (ml.proximo_kilometraje - v.kilometraje_actual),
                    NOW(),
                    NOW()
                FROM vehicles v
                INNER JOIN maintenance_logs ml
                    ON ml.vehicle_id = v.id
                   AND ml.id = (
                        SELECT MAX(ml2.id)
                        FROM maintenance_logs ml2
                        WHERE ml2.vehicle_id = v.id
                   )
                INNER JOIN maintenance_types mt ON mt.id = ml.maintenance_type_id
                WHERE ml.maintenance_type_id IS NOT NULL
                  AND ml.proximo_kilometraje IS NOT NULL
                  AND v.kilometraje_actual IS NOT NULL
                  AND (ml.proximo_kilometraje - v.kilometraje_actual) <= COALESCE(mt.km_alerta_previa, 15)
                  AND (ml.proximo_kilometraje - v.kilometraje_actual) > 0
                  AND NOT EXISTS (
                    SELECT 1
                    FROM maintenance_alerts a
                    WHERE a.vehicle_id = v.id
                      AND a.maintenance_type_id = ml.maintenance_type_id
                      AND a.tipo = 'Preventivo'
                      AND a.kilometraje_objetivo = ml.proximo_kilometraje
                      AND a.leida = 0
                  )
            ");
        }
    }

    public function down(): void
    {
        // No se revierte por seguridad de datos.
    }
};
