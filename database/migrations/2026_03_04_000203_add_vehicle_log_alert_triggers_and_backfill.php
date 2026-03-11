<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->backfillNextKilometers();
        $this->backfillPreventiveAlerts();
        $this->backfillProgrammedAlerts();
        $this->createVehicleLogTriggers();
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_vehicle_log_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_vehicle_log_update');
    }

    private function backfillNextKilometers(): void
    {
        if (
            !Schema::hasTable('maintenance_logs') ||
            !Schema::hasTable('maintenance_types') ||
            !Schema::hasColumn('maintenance_logs', 'maintenance_type_id') ||
            !Schema::hasColumn('maintenance_logs', 'kilometraje') ||
            !Schema::hasColumn('maintenance_logs', 'proximo_kilometraje')
        ) {
            return;
        }

        $intervalPieces = [];
        if (Schema::hasColumn('maintenance_types', 'intervalo_km_fh')) {
            $intervalPieces[] = 'mt.intervalo_km_fh';
        }
        if (Schema::hasColumn('maintenance_types', 'intervalo_km_init')) {
            $intervalPieces[] = 'mt.intervalo_km_init';
        }
        if (Schema::hasColumn('maintenance_types', 'intervalo_km')) {
            $intervalPieces[] = 'mt.intervalo_km';
        }
        $intervalPieces[] = '0';
        $intervalExpr = 'COALESCE(' . implode(', ', $intervalPieces) . ')';

        DB::statement("
            UPDATE maintenance_logs ml
            INNER JOIN maintenance_types mt ON mt.id = ml.maintenance_type_id
            SET ml.proximo_kilometraje = (
                ml.kilometraje + {$intervalExpr}
            )
            WHERE ml.proximo_kilometraje IS NULL
              AND ml.kilometraje IS NOT NULL
        ");
    }

    private function backfillProgrammedAlerts(): void
    {
        if (
            !Schema::hasTable('maintenance_alerts') ||
            !Schema::hasTable('maintenance_appointments')
        ) {
            return;
        }

        DB::statement("
            INSERT INTO maintenance_alerts (
                vehicle_id,
                maintenance_type_id,
                maintenance_appointment_id,
                tipo,
                mensaje,
                leida,
                created_at,
                updated_at
            )
            SELECT
                ma.vehicle_id,
                ma.tipo_mantenimiento_id,
                ma.id,
                'Programado',
                CONCAT(
                    'Revision programada por accidente para vehiculo ',
                    COALESCE(v.placa, 'N/A'),
                    ' el ',
                    DATE_FORMAT(ma.fecha_programada, '%d/%m/%Y %H:%i')
                ),
                0,
                NOW(),
                NOW()
            FROM maintenance_appointments ma
            LEFT JOIN vehicles v ON v.id = ma.vehicle_id
            WHERE ma.es_accidente = 1
              AND NOT EXISTS (
                SELECT 1
                FROM maintenance_alerts a
                WHERE a.maintenance_appointment_id = ma.id
                  AND a.tipo = 'Programado'
              )
        ");
    }

    private function backfillPreventiveAlerts(): void
    {
        if (
            !Schema::hasTable('maintenance_alerts') ||
            !Schema::hasTable('maintenance_logs') ||
            !Schema::hasTable('maintenance_types') ||
            !Schema::hasTable('vehicles')
        ) {
            return;
        }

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
            WHERE ml.proximo_kilometraje IS NOT NULL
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

    private function createVehicleLogTriggers(): void
    {
        if (
            !Schema::hasTable('vehicle_log') ||
            !Schema::hasTable('vehicles') ||
            !Schema::hasTable('maintenance_logs') ||
            !Schema::hasTable('maintenance_types') ||
            !Schema::hasTable('maintenance_alerts')
        ) {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS after_vehicle_log_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_vehicle_log_update');

        DB::unprepared("
            CREATE TRIGGER after_vehicle_log_insert
            AFTER INSERT ON vehicle_log
            FOR EACH ROW
            BEGIN
                IF NEW.kilometraje_llegada IS NOT NULL THEN
                    UPDATE vehicles
                    SET kilometraje_actual = NEW.kilometraje_llegada
                    WHERE id = NEW.vehicles_id;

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
                            (ml.proximo_kilometraje - NEW.kilometraje_llegada),
                            ' km para mantenimiento de ',
                            COALESCE(mt.nombre, 'mantenimiento')
                        ),
                        0,
                        NEW.kilometraje_llegada,
                        ml.proximo_kilometraje,
                        (ml.proximo_kilometraje - NEW.kilometraje_llegada),
                        NOW(),
                        NOW()
                    FROM vehicles v
                    INNER JOIN maintenance_logs ml ON v.id = ml.vehicle_id
                    INNER JOIN maintenance_types mt ON ml.maintenance_type_id = mt.id
                    WHERE v.id = NEW.vehicles_id
                      AND ml.id = (
                        SELECT MAX(ml2.id)
                        FROM maintenance_logs ml2
                        WHERE ml2.vehicle_id = NEW.vehicles_id
                      )
                      AND ml.proximo_kilometraje IS NOT NULL
                      AND (ml.proximo_kilometraje - NEW.kilometraje_llegada) <= COALESCE(mt.km_alerta_previa, 15)
                      AND (ml.proximo_kilometraje - NEW.kilometraje_llegada) > 0
                      AND NOT EXISTS (
                        SELECT 1
                        FROM maintenance_alerts a
                        WHERE a.vehicle_id = v.id
                          AND a.maintenance_type_id = ml.maintenance_type_id
                          AND a.tipo = 'Preventivo'
                          AND a.kilometraje_objetivo = ml.proximo_kilometraje
                          AND a.leida = 0
                      );
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER after_vehicle_log_update
            AFTER UPDATE ON vehicle_log
            FOR EACH ROW
            BEGIN
                IF NEW.kilometraje_llegada IS NOT NULL AND (OLD.kilometraje_llegada IS NULL OR NEW.kilometraje_llegada <> OLD.kilometraje_llegada) THEN
                    UPDATE vehicles
                    SET kilometraje_actual = NEW.kilometraje_llegada
                    WHERE id = NEW.vehicles_id;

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
                            (ml.proximo_kilometraje - NEW.kilometraje_llegada),
                            ' km para mantenimiento de ',
                            COALESCE(mt.nombre, 'mantenimiento')
                        ),
                        0,
                        NEW.kilometraje_llegada,
                        ml.proximo_kilometraje,
                        (ml.proximo_kilometraje - NEW.kilometraje_llegada),
                        NOW(),
                        NOW()
                    FROM vehicles v
                    INNER JOIN maintenance_logs ml ON v.id = ml.vehicle_id
                    INNER JOIN maintenance_types mt ON ml.maintenance_type_id = mt.id
                    WHERE v.id = NEW.vehicles_id
                      AND ml.id = (
                        SELECT MAX(ml2.id)
                        FROM maintenance_logs ml2
                        WHERE ml2.vehicle_id = NEW.vehicles_id
                      )
                      AND ml.proximo_kilometraje IS NOT NULL
                      AND (ml.proximo_kilometraje - NEW.kilometraje_llegada) <= COALESCE(mt.km_alerta_previa, 15)
                      AND (ml.proximo_kilometraje - NEW.kilometraje_llegada) > 0
                      AND NOT EXISTS (
                        SELECT 1
                        FROM maintenance_alerts a
                        WHERE a.vehicle_id = v.id
                          AND a.maintenance_type_id = ml.maintenance_type_id
                          AND a.tipo = 'Preventivo'
                          AND a.kilometraje_objetivo = ml.proximo_kilometraje
                          AND a.leida = 0
                      );
                END IF;
            END
        ");
    }
};
