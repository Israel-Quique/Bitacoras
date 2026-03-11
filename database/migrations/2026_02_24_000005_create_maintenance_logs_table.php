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
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->string('tipo', 100)->nullable();
            $table->date('fecha')->nullable();
            $table->date('proxima_fecha')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->decimal('kilometraje', 10, 2)->nullable();
            $table->string('taller', 255)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('comprobante', 255)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('vehicle_id');
            $table->index('fecha');
            $table->index('proxima_fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};
