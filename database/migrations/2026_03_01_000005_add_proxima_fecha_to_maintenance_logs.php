<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_logs')) {
            return;
        }

        if (!Schema::hasColumn('maintenance_logs', 'proxima_fecha')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                $table->date('proxima_fecha')->nullable()->after('fecha');
            });

            // Índice para optimizar consultas de alertas
            DB::statement('CREATE INDEX idx_proxima_fecha ON maintenance_logs(proxima_fecha)');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('maintenance_logs') && Schema::hasColumn('maintenance_logs', 'proxima_fecha')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                $table->dropColumn('proxima_fecha');
            });
        }
    }
};
