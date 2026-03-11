<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_types')) {
            Schema::create('maintenance_types', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 255);
                $table->integer('intervalo_km')->nullable();
                $table->text('descripcion')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_types');
    }
};
