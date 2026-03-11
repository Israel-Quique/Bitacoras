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
        Schema::table('gas_stations', function (Blueprint $table) {
            // agregar campos del nuevo diseño
            if (! Schema::hasColumn('gas_stations', 'nit_emisor')) {
                $table->string('nit_emisor', 20)->nullable()->after('id');
            }
            if (! Schema::hasColumn('gas_stations', 'razon_social')) {
                $table->string('razon_social', 255)->nullable()->after('nit_emisor');
            }
            if (! Schema::hasColumn('gas_stations', 'direccion')) {
                $table->string('direccion', 255)->nullable()->after('razon_social');
            }

            // opcionalmente podemos conservar nombre/ubicacion para compatibilidad
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gas_stations', function (Blueprint $table) {
            if (Schema::hasColumn('gas_stations', 'direccion')) {
                $table->dropColumn('direccion');
            }
            if (Schema::hasColumn('gas_stations', 'razon_social')) {
                $table->dropColumn('razon_social');
            }
            if (Schema::hasColumn('gas_stations', 'nit_emisor')) {
                $table->dropColumn('nit_emisor');
            }
        });
    }
};