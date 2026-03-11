<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_alerts')) {
            return;
        }

        Schema::table('maintenance_alerts', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_alerts', 'status')) {
                $table->string('status', 20)->default('Activa')->after('leida');
                $table->index('status');
            }
            if (!Schema::hasColumn('maintenance_alerts', 'fecha_resolucion')) {
                $table->dateTime('fecha_resolucion')->nullable()->after('status');
            }
            if (!Schema::hasColumn('maintenance_alerts', 'usuario_id')) {
                $table->foreignId('usuario_id')->nullable()->after('fecha_resolucion')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('maintenance_alerts', 'ot_id')) {
                $table->foreignId('ot_id')->nullable()->after('usuario_id')->constrained('maintenance_work_orders')->nullOnDelete();
            }
        });

        DB::table('maintenance_alerts')
            ->where('leida', false)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '');
            })
            ->update(['status' => 'Activa']);

        DB::table('maintenance_alerts')
            ->where('leida', true)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '');
            })
            ->update(['status' => 'Resuelta']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('maintenance_alerts')) {
            return;
        }

        Schema::table('maintenance_alerts', function (Blueprint $table) {
            if (Schema::hasColumn('maintenance_alerts', 'ot_id')) {
                $table->dropConstrainedForeignId('ot_id');
            }
            if (Schema::hasColumn('maintenance_alerts', 'usuario_id')) {
                $table->dropConstrainedForeignId('usuario_id');
            }
            if (Schema::hasColumn('maintenance_alerts', 'fecha_resolucion')) {
                $table->dropColumn('fecha_resolucion');
            }
            if (Schema::hasColumn('maintenance_alerts', 'status')) {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            }
        });
    }
};

