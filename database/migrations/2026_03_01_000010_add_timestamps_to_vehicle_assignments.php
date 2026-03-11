<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicle_assignments', function (Blueprint $table) {
            // Agregar timestamps si no existen
            if (!Schema::hasColumn('vehicle_assignments', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehicle_assignments', function (Blueprint $table) {
            if (Schema::hasColumn('vehicle_assignments', 'created_at')) {
                $table->dropTimestamps();
            }
        });
    }
};
