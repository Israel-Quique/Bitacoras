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
        Schema::table('fuel_logs', function (Blueprint $table) {
            // Rename legacy column when present.
            if (Schema::hasColumn('fuel_logs', 'fecha')) {
                $table->renameColumn('fecha', 'fecha_emision');
            }

            // Add relation first so later "after(...)" clauses can safely target it.
            if (! Schema::hasColumn('fuel_logs', 'gas_station_id')) {
                $gasStationColumn = $table->foreignId('gas_station_id')->nullable()->constrained()->onDelete('set null');
                if (Schema::hasColumn('fuel_logs', 'driver_id')) {
                    $gasStationColumn->after('driver_id');
                } else {
                    $gasStationColumn->after('id');
                }
            }

            if (! Schema::hasColumn('fuel_logs', 'numero_factura')) {
                $table->string('numero_factura', 50)->nullable()->after('id');
            }

            if (! Schema::hasColumn('fuel_logs', 'nombre_cliente')) {
                $nombreClienteColumn = $table->string('nombre_cliente', 255)->nullable();
                if (Schema::hasColumn('fuel_logs', 'gas_station_id')) {
                    $nombreClienteColumn->after('gas_station_id');
                } elseif (Schema::hasColumn('fuel_logs', 'numero_factura')) {
                    $nombreClienteColumn->after('numero_factura');
                } else {
                    $nombreClienteColumn->after('id');
                }
            }

            if (! Schema::hasColumn('fuel_logs', 'monto_total')) {
                $montoTotalColumn = $table->decimal('monto_total', 12, 2)->nullable();
                if (Schema::hasColumn('fuel_logs', 'nombre_cliente')) {
                    $montoTotalColumn->after('nombre_cliente');
                } else {
                    $montoTotalColumn->after('id');
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_logs', function (Blueprint $table) {
            if (Schema::hasColumn('fuel_logs', 'gas_station_id')) {
                $table->dropForeign(['gas_station_id']);
                $table->dropColumn('gas_station_id');
            }

            if (Schema::hasColumn('fuel_logs', 'numero_factura')) {
                $table->dropColumn('numero_factura');
            }

            if (Schema::hasColumn('fuel_logs', 'nombre_cliente')) {
                $table->dropColumn('nombre_cliente');
            }

            if (Schema::hasColumn('fuel_logs', 'monto_total')) {
                $table->dropColumn('monto_total');
            }

            // Rename back for rollback compatibility.
            if (Schema::hasColumn('fuel_logs', 'fecha_emision')) {
                $table->renameColumn('fecha_emision', 'fecha');
            }
        });
    }
};
