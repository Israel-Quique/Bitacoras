<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_appointments')) {
            Schema::create('maintenance_appointments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('cascade');
                $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
                $table->foreignId('tipo_mantenimiento_id')->nullable()->constrained('maintenance_types')->onDelete('set null');
                $table->dateTime('fecha_programada')->nullable();
                $table->boolean('es_accidente')->default(false);
                $table->text('descripcion_problema')->nullable();
                $table->string('estado', 50)->default('Pendiente'); // Pendiente, Realizado, Cancelado
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_appointments');
    }
};
