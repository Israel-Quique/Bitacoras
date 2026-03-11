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
        if (!Schema::hasTable('fuel_logs')) {
            Schema::create('fuel_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
                $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
                $table->dateTime('fecha');
                $table->decimal('galones', 10, 2)->nullable();
                $table->decimal('precio_galon', 10, 2)->nullable();
                $table->decimal('total_calculado', 10, 2)->nullable();
                $table->decimal('kilometraje', 10, 2)->nullable();
                $table->string('recibo', 255)->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('fuel_logs')) {
            Schema::dropIfExists('fuel_logs');
        }
    }
};
