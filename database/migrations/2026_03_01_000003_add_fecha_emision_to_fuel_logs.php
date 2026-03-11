<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fuel_logs')) {
            return;
        }

        if (!Schema::hasColumn('fuel_logs', 'fecha_emision')) {
            Schema::table('fuel_logs', function (Blueprint $table) {
                $table->dateTime('fecha_emision')->nullable()->after('fecha');
            });

            // Backfill from existing `fecha` if present
            if (Schema::hasColumn('fuel_logs', 'fecha')) {
                DB::statement('UPDATE fuel_logs SET fecha_emision = fecha WHERE fecha_emision IS NULL');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('fuel_logs') && Schema::hasColumn('fuel_logs', 'fecha_emision')) {
            Schema::table('fuel_logs', function (Blueprint $table) {
                $table->dropColumn('fecha_emision');
            });
        }
    }
};
