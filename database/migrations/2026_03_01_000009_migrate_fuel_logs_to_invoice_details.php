<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Asegurar que fuel_invoice_details existe con la estructura completa
        if (!Schema::hasTable('fuel_invoice_details')) {
            Schema::create('fuel_invoice_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('fuel_invoice_id')->nullable()->constrained('fuel_invoices')->onDelete('cascade');
                $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('cascade');
                $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
                $table->foreignId('gas_station_id')->nullable()->constrained('gas_stations')->onDelete('set null');
                $table->dateTime('fecha_emision')->nullable();
                $table->decimal('cantidad', 10, 2)->nullable(); // galones
                $table->decimal('precio_unitario', 10, 2)->nullable();
                $table->decimal('subtotal', 12, 2)->nullable(); // total_calculado
                $table->decimal('galones', 10, 2)->nullable();
                $table->decimal('precio_galon', 10, 2)->nullable();
                $table->decimal('total_calculado', 10, 2)->nullable();
                $table->decimal('kilometraje', 10, 2)->nullable();
                $table->string('recibo', 255)->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamps();
                $table->softDeletes();
                
                $table->index(['fuel_invoice_id', 'created_at']);
                $table->index(['vehicle_id', 'fecha_emision']);
                $table->index(['driver_id', 'fecha_emision']);
            });
        } else {
            // Si ya existe pero le faltan columnas, añadirlas
            if (!Schema::hasColumn('fuel_invoice_details', 'fuel_invoice_id')) {
                Schema::table('fuel_invoice_details', function (Blueprint $table) {
                    $table->unsignedBigInteger('fuel_invoice_id')->nullable()->after('id');
                });
            }

            if (!Schema::hasColumn('fuel_invoice_details', 'vehicle_id')) {
                Schema::table('fuel_invoice_details', function (Blueprint $table) {
                    $table->unsignedBigInteger('vehicle_id')->nullable();
                    $table->unsignedBigInteger('driver_id')->nullable();
                    $table->unsignedBigInteger('gas_station_id')->nullable();
                });
            }

            if (!Schema::hasColumn('fuel_invoice_details', 'fecha_emision')) {
                Schema::table('fuel_invoice_details', function (Blueprint $table) {
                    $table->dateTime('fecha_emision')->nullable();
                });
            }

            // Copiar datos de fuel_logs si existe
            if (Schema::hasTable('fuel_logs')) {
                $fuelLogs = DB::table('fuel_logs')->get();
                foreach ($fuelLogs as $log) {
                    DB::table('fuel_invoice_details')->insertOrIgnore([
                        'vehicle_id' => $log->vehicle_id ?? null,
                        'driver_id' => $log->driver_id ?? null,
                        'gas_station_id' => $log->gas_station_id ?? null,
                        'fecha_emision' => $log->fecha_emision ?? $log->fecha ?? null,
                        'galones' => $log->galones ?? null,
                        'precio_galon' => $log->precio_galon ?? null,
                        'total_calculado' => $log->total_calculado ?? null,
                        'cantidad' => $log->galones ?? null,
                        'precio_unitario' => $log->precio_galon ?? null,
                        'subtotal' => $log->total_calculado ?? null,
                        'kilometraje' => $log->kilometraje ?? null,
                        'recibo' => $log->recibo ?? null,
                        'observaciones' => $log->observaciones ?? null,
                        'created_at' => $log->created_at ?? now(),
                        'updated_at' => $log->updated_at ?? now(),
                        'deleted_at' => $log->deleted_at ?? null,
                    ]);
                }
            }
        }

        // Eliminar tabla fuel_logs si existe
        if (Schema::hasTable('fuel_logs')) {
            Schema::dropIfExists('fuel_logs');
        }
    }

    public function down(): void
    {
        // Restaurar tabla fuel_logs (simplificada)
        if (!Schema::hasTable('fuel_logs')) {
            Schema::create('fuel_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('cascade');
                $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
                $table->dateTime('fecha')->nullable();
                $table->dateTime('fecha_emision')->nullable();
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
};
