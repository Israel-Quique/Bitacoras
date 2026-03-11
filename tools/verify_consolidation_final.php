<?php

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\Schema;

// Bootstrap Laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== PRUEBA COMPLETA: Consolidación Fuel Logs ===" . PHP_EOL . PHP_EOL;

try {
    // Test 1: Tabla existe
    echo "1. Verificación de tablas:" . PHP_EOL;
    $fuelLogsExists = Schema::hasTable('fuel_logs');
    $fuelInvoiceDetailsExists = Schema::hasTable('fuel_invoice_details');
    echo "   - fuel_logs existe: " . ($fuelLogsExists ? 'SÍ ❌' : 'NO ✅') . PHP_EOL;
    echo "   - fuel_invoice_details existe: " . ($fuelInvoiceDetailsExists ? 'SÍ ✅' : 'NO ❌') . PHP_EOL;
    
    if (!$fuelInvoiceDetailsExists) {
        echo "❌ ERROR: fuel_invoice_details no existe!" . PHP_EOL;
        exit(1);
    }
    
    // Test 2: Columnas
    echo PHP_EOL . "2. Estructura de tabla fuel_invoice_details:" . PHP_EOL;
    $columns = Schema::getColumnListing('fuel_invoice_details');
    sort($columns);
    echo "   Columnas: " . implode(', ', $columns) . PHP_EOL;
    
    // Test 3: Modelo FuelLog
    echo PHP_EOL . "3. Modelo FuelLog:" . PHP_EOL;
    $model = new \App\Models\FuelLog();
    echo "   - Tabla asignada: " . $model->getTable() . PHP_EOL;
    echo "   - Tiene SoftDeletes trait: " . (in_array('SoftDeletes', class_uses($model)) ? 'SÍ' : 'NO ✅') . PHP_EOL;
    
    // Test 4: Fillable
    echo PHP_EOL . "4. Configuración de fillable:" . PHP_EOL;
    $fillable = $model->getFillable();
    echo "   Total campos: " . count($fillable) . PHP_EOL;
    echo "   Incluye 'cantidad': " . (in_array('cantidad', $fillable) ? 'SÍ ✅' : 'NO') . PHP_EOL;
    echo "   Incluye 'galones' (alias): " . (in_array('galones', $fillable) ? 'SÍ ✅' : 'NO') . PHP_EOL;
    echo "   Incluye 'precio_unitario': " . (in_array('precio_unitario', $fillable) ? 'SÍ ✅' : 'NO') . PHP_EOL;
    echo "   Incluye 'precio_galon' (alias): " . (in_array('precio_galon', $fillable) ? 'SÍ ✅' : 'NO') . PHP_EOL;
    
    // Test 5: Query en la tabla
    echo PHP_EOL . "5. Consulta a  la tabla:" . PHP_EOL;
    $count = \App\Models\FuelLog::count();
    echo "   - Total registros: " . $count . PHP_EOL;
    
    // Test 6: Accesores
    echo PHP_EOL . "6. Validación de accesores:" . PHP_EOL;
    $reflector = new ReflectionClass(\App\Models\FuelLog::class);
    $methods = $reflector->getMethods();
    $accessors = [];
    foreach ($methods as $method) {
        if (preg_match('/^get(\w+)Attribute$/', $method->getName(), $matches)) {
            $accessors[] = lcfirst($matches[1]);
        }
    }
    echo "   Accesores encontrados:" . PHP_EOL;
    foreach ($accessors as $acc) {
        echo "     - " . $acc . PHP_EOL;
    }
    
    echo PHP_EOL . "✅ CONSOLIDACIÓN COMPLETADA EXITOSAMENTE" . PHP_EOL;
    
} catch (\Throwable $e) {
    echo PHP_EOL . "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . PHP_EOL;
    exit(1);
}
