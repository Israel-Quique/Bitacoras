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
            if (!Schema::hasColumn('maintenance_types', 'cada_km')) {
                $table->integer('cada_km')->nullable()->after('vehicle_class_id');
            }
        });

        if (Schema::hasColumn('maintenance_types', 'intervalo_km_init')) {
            DB::table('maintenance_types')
                ->whereNull('cada_km')
                ->whereNotNull('intervalo_km_init')
                ->update(['cada_km' => DB::raw('intervalo_km_init')]);
        } elseif (Schema::hasColumn('maintenance_types', 'intervalo_km')) {
            DB::table('maintenance_types')
                ->whereNull('cada_km')
                ->whereNotNull('intervalo_km')
                ->update(['cada_km' => DB::raw('intervalo_km')]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('maintenance_types')) {
            return;
        }

        Schema::table('maintenance_types', function (Blueprint $table) {
            if (Schema::hasColumn('maintenance_types', 'cada_km')) {
                $table->dropColumn('cada_km');
            }
        });
    }
};

