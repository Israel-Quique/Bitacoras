<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_logs')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_logs', 'maintenance_type_id')) {
                $table->foreignId('maintenance_type_id')
                    ->nullable()
                    ->after('vehicle_id')
                    ->constrained('maintenance_types')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('maintenance_logs', 'proximo_kilometraje')) {
                $table->decimal('proximo_kilometraje', 10, 2)->nullable()->after('kilometraje');
                $table->index('proximo_kilometraje');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('maintenance_logs')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            if (Schema::hasColumn('maintenance_logs', 'proximo_kilometraje')) {
                $table->dropIndex(['proximo_kilometraje']);
                $table->dropColumn('proximo_kilometraje');
            }

            if (Schema::hasColumn('maintenance_logs', 'maintenance_type_id')) {
                $table->dropConstrainedForeignId('maintenance_type_id');
            }
        });
    }
};

