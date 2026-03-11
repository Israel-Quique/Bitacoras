<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vehicle_log')) {
            return;
        }

        // If the incorrect column exists and the correct one doesn't, rename it
        if (Schema::hasColumn('vehicle_log', 'fuelo_invoice_detail') && !Schema::hasColumn('vehicle_log', 'fuel_log_id')) {
            // rename column using raw SQL to avoid requiring doctrine/dbal
            DB::statement('ALTER TABLE vehicle_log CHANGE `fuelo_invoice_detail` `fuel_log_id` BIGINT UNSIGNED NULL');

            // add FK if not exists
            try {
                DB::statement('ALTER TABLE vehicle_log ADD CONSTRAINT fk_vlog_fuel FOREIGN KEY (fuel_log_id) REFERENCES fuel_invoice_details(id) ON DELETE SET NULL');
            } catch (\Throwable $e) {
                // ignore if constraint exists
            }
        }

        // If neither column exists, ensure fuel_log_id is present (nullable)
        if (!Schema::hasColumn('vehicle_log', 'fuel_log_id')) {
            try {
                DB::statement('ALTER TABLE vehicle_log ADD COLUMN `fuel_log_id` BIGINT UNSIGNED NULL');
                DB::statement('ALTER TABLE vehicle_log ADD CONSTRAINT fk_vlog_fuel FOREIGN KEY (fuel_log_id) REFERENCES fuel_invoice_details(id) ON DELETE SET NULL');
            } catch (\Throwable $e) {
                // ignore errors
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vehicle_log') && Schema::hasColumn('vehicle_log', 'fuel_log_id')) {
            try {
                DB::statement('ALTER TABLE vehicle_log DROP FOREIGN KEY fk_vlog_fuel');
            } catch (\Throwable $e) {
            }

            try {
                DB::statement('ALTER TABLE vehicle_log CHANGE `fuel_log_id` `fuelo_invoice_detail` BIGINT UNSIGNED NULL');
            } catch (\Throwable $e) {
            }
        }
    }
};
