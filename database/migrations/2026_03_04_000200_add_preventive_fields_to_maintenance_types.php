<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_types')) {
            return;
        }

        Schema::table('maintenance_types', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_types', 'intervalo_km_init')) {
                $table->integer('intervalo_km_init')->nullable()->after('intervalo_km');
            }
            if (!Schema::hasColumn('maintenance_types', 'intervalo_km_fh')) {
                $table->integer('intervalo_km_fh')->nullable()->after('intervalo_km_init');
            }
            if (!Schema::hasColumn('maintenance_types', 'km_alerta_previa')) {
                $table->integer('km_alerta_previa')->default(15)->after('intervalo_km_fh');
            }
        });

        if (Schema::hasColumn('maintenance_types', 'intervalo_km')) {
            DB::table('maintenance_types')
                ->whereNull('intervalo_km_init')
                ->update(['intervalo_km_init' => DB::raw('intervalo_km')]);

            DB::table('maintenance_types')
                ->whereNull('intervalo_km_fh')
                ->update(['intervalo_km_fh' => DB::raw('intervalo_km')]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('maintenance_types')) {
            return;
        }

        Schema::table('maintenance_types', function (Blueprint $table) {
            if (Schema::hasColumn('maintenance_types', 'km_alerta_previa')) {
                $table->dropColumn('km_alerta_previa');
            }
            if (Schema::hasColumn('maintenance_types', 'intervalo_km_fh')) {
                $table->dropColumn('intervalo_km_fh');
            }
            if (Schema::hasColumn('maintenance_types', 'intervalo_km_init')) {
                $table->dropColumn('intervalo_km_init');
            }
        });
    }
};
