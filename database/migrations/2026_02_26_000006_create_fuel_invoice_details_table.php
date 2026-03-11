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
        if (Schema::hasTable('fuel_invoice_details')) {
            return;
        }

        Schema::create('fuel_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fuel_invoice_id')->constrained('fuel_invoices')->onDelete('cascade');
            $table->decimal('cantidad', 12, 5);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_invoice_details');
    }
};
