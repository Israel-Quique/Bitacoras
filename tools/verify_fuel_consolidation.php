<?php

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFICACIÓN DE CONSOLIDACIÓN FUEL_LOGS -> FUEL_INVOICE_DETAILS ===" . PHP_EOL . PHP_EOL;

// 1. Verificar existencia de tablas
echo "1. Tablas en la base de datos:" . PHP_EOL;
$tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()");
foreach ($tables as $table) {
    echo "   - " . $table->TABLE_NAME . PHP_EOL;
}

echo PHP_EOL . "2. Estado de tablas críticas:" . PHP_EOL;
echo "   - fuel_logs existe: " . (Schema::hasTable('fuel_logs') ? 'SÍ ❌' : 'NO ✅') . PHP_EOL;
echo "   - fuel_invoice_details existe: " . (Schema::hasTable('fuel_invoice_details') ? 'SÍ ✅' : 'NO ❌') . PHP_EOL;

// 3. Datos en fuel_invoice_details
if (Schema::hasTable('fuel_invoice_details')) {
    $count = DB::table('fuel_invoice_details')->count();
    echo PHP_EOL . "3. Datos en fuel_invoice_details:" . PHP_EOL;
    echo "   - Total registros: " . $count . PHP_EOL;
    
    // Columnas
    echo PHP_EOL . "4. Columnas en fuel_invoice_details:" . PHP_EOL;
    $columns = Schema::getColumnListing('fuel_invoice_details');
    foreach ($columns as $col) {
        echo "   - " . $col . PHP_EOL;
    }
    
    // Sample record
    if ($count > 0) {
        echo PHP_EOL . "5. Ejemplo de registro:" . PHP_EOL;
        $sample = DB::table('fuel_invoice_details')->first();
        echo "   - ID: " . $sample->id . PHP_EOL;
        echo "   - Vehicle ID: " . ($sample->vehicle_id ?? 'NULL') . PHP_EOL;
        echo "   - Driver ID: " . ($sample->driver_id ?? 'NULL') . PHP_EOL;
        echo "   - Cantidad/Galones: " . ($sample->cantidad ?? $sample->galones ?? 'NULL') . PHP_EOL;
        echo "   - Total: " . ($sample->subtotal ?? $sample->total_calculado ?? 'NULL') . PHP_EOL;
    }
} else {
    echo PHP_EOL . "❌ TABLA fuel_invoice_details NO EXISTE" . PHP_EOL;
}

echo PHP_EOL . "=== FIN VERIFICACIÓN ===" . PHP_EOL;
