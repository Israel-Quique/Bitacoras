<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vehicle_brands')) {
            Schema::create('vehicle_brands', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->string('pais_origen')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('vehicles')) {
            Schema::table('vehicles', function (Blueprint $table) {
                if (!Schema::hasColumn('vehicles', 'marca_id')) {
                    $table->unsignedBigInteger('marca_id')->nullable()->index();
                }

                if (!Schema::hasColumn('vehicles', 'kilometraje')) {
                    $table->decimal('kilometraje', 10, 2)->nullable();
                }
            });

            // Migra marcas de texto existentes hacia catalogo de marcas.
            if (Schema::hasColumn('vehicles', 'marca')) {
                $marcas = DB::table('vehicles')
                    ->select('marca')
                    ->whereNotNull('marca')
                    ->where('marca', '!=', '')
                    ->distinct()
                    ->pluck('marca');

                foreach ($marcas as $marcaNombre) {
                    $brandId = DB::table('vehicle_brands')
                        ->where('nombre', $marcaNombre)
                        ->value('id');

                    if (!$brandId) {
                        $brandId = DB::table('vehicle_brands')->insertGetId([
                            'nombre' => $marcaNombre,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('vehicles')
                        ->where('marca', $marcaNombre)
                        ->whereNull('marca_id')
                        ->update(['marca_id' => $brandId]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vehicles')) {
            Schema::table('vehicles', function (Blueprint $table) {
                if (Schema::hasColumn('vehicles', 'marca_id')) {
                    $table->dropColumn('marca_id');
                }

                if (Schema::hasColumn('vehicles', 'kilometraje')) {
                    $table->dropColumn('kilometraje');
                }
            });
        }

        if (Schema::hasTable('vehicle_brands')) {
            Schema::dropIfExists('vehicle_brands');
        }
    }
};

