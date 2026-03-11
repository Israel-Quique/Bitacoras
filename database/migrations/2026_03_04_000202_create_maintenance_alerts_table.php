<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('maintenance_alerts')) {
            return;
        }

        Schema::create('maintenance_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('maintenance_type_id')->nullable()->constrained('maintenance_types')->nullOnDelete();
            $table->foreignId('maintenance_appointment_id')->nullable()->constrained('maintenance_appointments')->nullOnDelete();
            $table->string('tipo', 30); // Preventivo / Programado
            $table->string('mensaje', 255);
            $table->boolean('leida')->default(false);
            $table->decimal('kilometraje_actual', 10, 2)->nullable();
            $table->decimal('kilometraje_objetivo', 10, 2)->nullable();
            $table->decimal('faltante_km', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'tipo', 'leida']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_alerts');
    }
};

