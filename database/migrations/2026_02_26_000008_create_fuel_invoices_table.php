<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fuel_invoices')) {
            return;
        }

        Schema::create('fuel_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('numero_factura', 50);
            $table->dateTime('fecha_emision');
            $table->foreignId('gas_station_id')->constrained('gas_stations');
            $table->string('nombre_cliente', 255);
            $table->decimal('monto_total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_invoices');
    }
};

