<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicle_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drivers_id')->nullable()->constrained('drivers')->onDelete('set null');
            $table->foreignId('vehicles_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('fuel_log_id')->nullable()->constrained('fuel_logs')->onDelete('set null');
            $table->date('fecha');
            $table->decimal('kilometraje_salida', 10, 2);
            $table->decimal('kilometraje_llegada', 10, 2)->nullable();
            $table->string('recorrido_inicio', 255);
            $table->string('recorrido_destino', 255);
            $table->boolean('abastecimiento_combustible')->default(false);
            $table->text('firma_digital')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_log');
    }
};
