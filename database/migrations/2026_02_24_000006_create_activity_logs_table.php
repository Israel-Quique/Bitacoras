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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('action', ['created', 'updated', 'deleted', 'viewed', 'exported'])->default('created');
            $table->string('model');
            $table->unsignedBigInteger('record_id');
            $table->json('changes_json')->nullable(); // Almacena los cambios en formato JSON
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->dateTime('fecha');
            $table->timestamps();
            
            // Índices para optimización
            $table->index('user_id');
            $table->index('model');
            $table->index('record_id');
            $table->index('action');
            $table->index('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
