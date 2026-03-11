<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vehicle_classes')) {
            Schema::create('vehicle_classes', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('marca_id')->nullable();
                $table->string('modelo', 50);
                $table->integer('anio');
                $table->string('nombre', 180);
                $table->boolean('activo')->default(true);
                $table->timestamps();

                $table->unique(['marca_id', 'modelo', 'anio'], 'vehicle_classes_unique_triplet');
                $table->index(['activo', 'marca_id', 'anio'], 'vehicle_classes_active_brand_year_idx');
            });
        }

        if (Schema::hasTable('vehicle_classes') && Schema::hasTable('vehicle_brands')) {
            try {
                Schema::table('vehicle_classes', function (Blueprint $table) {
                    $table->foreign('marca_id', 'vehicle_classes_vehicle_brands_fk')
                        ->references('id')
                        ->on('vehicle_brands')
                        ->nullOnDelete();
                });
            } catch (\Throwable) {
            }
        }

        if (Schema::hasTable('vehicles') && !Schema::hasColumn('vehicles', 'vehicle_class_id')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->unsignedBigInteger('vehicle_class_id')->nullable()->after('marca_id');
                $table->index('vehicle_class_id', 'vehicles_vehicle_class_id_idx');
            });
        }

        if (Schema::hasTable('vehicles')) {
            try {
                Schema::table('vehicles', function (Blueprint $table) {
                    $table->foreign('vehicle_class_id', 'vehicles_vehicle_classes_fk')
                        ->references('id')
                        ->on('vehicle_classes')
                        ->nullOnDelete();
                });
            } catch (\Throwable) {
            }
        }

        if (Schema::hasTable('maintenance_types') && !Schema::hasColumn('maintenance_types', 'vehicle_class_id')) {
            Schema::table('maintenance_types', function (Blueprint $table) {
                $table->unsignedBigInteger('vehicle_class_id')->nullable()->after('nombre');
                $table->index('vehicle_class_id', 'maintenance_types_vehicle_class_id_idx');
            });
        }

        if (Schema::hasTable('maintenance_types')) {
            try {
                Schema::table('maintenance_types', function (Blueprint $table) {
                    $table->foreign('vehicle_class_id', 'maintenance_types_vehicle_classes_fk')
                        ->references('id')
                        ->on('vehicle_classes')
                        ->nullOnDelete();
                });
            } catch (\Throwable) {
            }
        }

        // Backfill classes from existing vehicles (marca+modelo+anio)
        if (Schema::hasTable('vehicles') && Schema::hasTable('vehicle_classes')) {
            $vehicles = DB::table('vehicles')
                ->select('id', 'marca_id', 'modelo', 'anio')
                ->whereNotNull('marca_id')
                ->whereNotNull('modelo')
                ->whereNotNull('anio')
                ->get();

            foreach ($vehicles as $vehicle) {
                $modelo = trim((string) $vehicle->modelo);
                if ($modelo === '') {
                    continue;
                }

                $brandName = DB::table('vehicle_brands')->where('id', (int) $vehicle->marca_id)->value('nombre');
                $nombreClase = trim((string) ($brandName ? ($brandName . ' ' . $vehicle->anio . ' - ' . $modelo) : ($modelo . ' ' . $vehicle->anio)));

                $existing = DB::table('vehicle_classes')
                    ->where('marca_id', (int) $vehicle->marca_id)
                    ->where('modelo', $modelo)
                    ->where('anio', (int) $vehicle->anio)
                    ->first();

                $classId = null;
                if ($existing) {
                    $classId = (int) $existing->id;
                } else {
                    $classId = (int) DB::table('vehicle_classes')->insertGetId([
                        'marca_id' => (int) $vehicle->marca_id,
                        'modelo' => $modelo,
                        'anio' => (int) $vehicle->anio,
                        'nombre' => $nombreClase,
                        'activo' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('vehicles')
                    ->where('id', (int) $vehicle->id)
                    ->update(['vehicle_class_id' => $classId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('maintenance_types') && Schema::hasColumn('maintenance_types', 'vehicle_class_id')) {
            try {
                Schema::table('maintenance_types', function (Blueprint $table) {
                    $table->dropForeign('maintenance_types_vehicle_classes_fk');
                });
            } catch (\Throwable) {
            }

            Schema::table('maintenance_types', function (Blueprint $table) {
                $table->dropIndex('maintenance_types_vehicle_class_id_idx');
                $table->dropColumn('vehicle_class_id');
            });
        }

        if (Schema::hasTable('vehicles') && Schema::hasColumn('vehicles', 'vehicle_class_id')) {
            try {
                Schema::table('vehicles', function (Blueprint $table) {
                    $table->dropForeign('vehicles_vehicle_classes_fk');
                });
            } catch (\Throwable) {
            }

            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropIndex('vehicles_vehicle_class_id_idx');
                $table->dropColumn('vehicle_class_id');
            });
        }

        if (Schema::hasTable('vehicle_classes')) {
            try {
                Schema::table('vehicle_classes', function (Blueprint $table) {
                    $table->dropForeign('vehicle_classes_vehicle_brands_fk');
                });
            } catch (\Throwable) {
            }
            Schema::dropIfExists('vehicle_classes');
        }
    }
};

