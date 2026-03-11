<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('vehicle_log', function (Blueprint $table) {
            // Usamos LONGTEXT o JSON dependiendo de tu versión de MySQL
            $table->longText('ruta_json')->nullable()->after('logitud_destino');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_log', function (Blueprint $table) {
            $table->dropColumn('ruta_json');            
        });
    }
};
