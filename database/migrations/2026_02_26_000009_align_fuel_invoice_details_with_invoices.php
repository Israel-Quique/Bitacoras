<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fuel_invoice_details')) {
            return;
        }

        Schema::table('fuel_invoice_details', function (Blueprint $table) {
            if (!Schema::hasColumn('fuel_invoice_details', 'fuel_invoice_id')) {
                $table->unsignedBigInteger('fuel_invoice_id')->nullable()->after('id');
            }
        });

        if (Schema::hasColumn('fuel_invoice_details', 'fuel_log_id')) {
            DB::statement('UPDATE fuel_invoice_details SET fuel_invoice_id = fuel_log_id WHERE fuel_invoice_id IS NULL');
        }

        Schema::table('fuel_invoice_details', function (Blueprint $table) {
            try {
                $table->foreign('fuel_invoice_id')
                    ->references('id')
                    ->on('fuel_invoices')
                    ->onDelete('cascade');
            } catch (\Throwable $e) {
                // La FK puede existir ya en algunos entornos; ignoramos en ese caso.
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('fuel_invoice_details')) {
            return;
        }

        Schema::table('fuel_invoice_details', function (Blueprint $table) {
            if (Schema::hasColumn('fuel_invoice_details', 'fuel_invoice_id')) {
                try {
                    $table->dropForeign(['fuel_invoice_id']);
                } catch (\Throwable $e) {
                }
                $table->dropColumn('fuel_invoice_id');
            }
        });
    }
};

