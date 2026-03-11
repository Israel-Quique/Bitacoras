<?php

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Verificación de Consolidación y Accesores ===" . PHP_EOL . PHP_EOL;

// Test 1: Validar tabla existe y tiene datos
echo "1. Estado de tabla fuel_invoice_details:" . PHP_EOL;
$schema = \Illuminate\Support\Facades\Schema::class;
if (\Illuminate\Support\Facades\Schema::hasTable('fuel_invoice_details')) {
    $count = \App\Models\FuelLog::count();
    echo "   - Existe: SÍ ✅" . PHP_EOL;
    echo "   - Registros: " . $count . PHP_EOL;
} else {
    echo "   - Existe: NO ❌" . PHP_EOL;
}

// Test 2: Crear un registro de prueba
echo PHP_EOL . "2. Prueba de creación con accesores:" . PHP_EOL;
try {
    // No crear realmente, solo simular
    $fuelLog = new \App\Models\FuelLog();
    $fuelLog->vehicle_id = 1;
    $fuelLog->driver_id = 1;
    $fuelLog->gas_station_id = 1;
    $fuelLog->fecha_emision = now();
    // Usar alias
    $fuelLog->galones = 50.50;  // Esto debería mapear a cantidad
    $fuelLog->precio_galon = 10.50;  // Esto debería mapear a precio_unitario
    
    echo "   - Atributo 'galones' establecido a 50.50" . PHP_EOL;
    echo "   - Atributo 'precio_galon' establecido a 10.50" . PHP_EOL;
    echo "   - Mapped 'cantidad': " . ($fuelLog->cantidad ?? $fuelLog->attributes['cantidad'] ?? 'N/A') . PHP_EOL;
    echo "   - Mapped 'precio_unitario': " . ($fuelLog->precio_unitario ?? $fuelLog->attributes['precio_unitario'] ?? 'N/A') . PHP_EOL;
    
} catch (\Exception $e) {
    echo "   - Error: " . $e->getMessage() . PHP_EOL;
}

// Test 3: Validar accesores
echo PHP_EOL . "3. Validación de accesores en modelo:" . PHP_EOL;
$reflector = new ReflectionClass(\App\Models\FuelLog::class);
$methods = $reflector->getMethods();
$accessors = [];
foreach ($methods as $method) {
    if (preg_match('/^get(\w+)Attribute$/', $method->getName(), $matches)) {
        $accessors[] = lcfirst($matches[1]);
    }
}
echo "   Accesores encontrados: " . implode(', ', $accessors) . PHP_EOL;

// Test 4: Validar estructura de fillable
echo PHP_EOL . "4. Columnas en fillable:" . PHP_EOL;
$fillable = (new \App\Models\FuelLog())->getFillable();
echo "   - " . implode(PHP_EOL . "   - ", $fillable) . PHP_EOL;

echo PHP_EOL . "=== Fin Verificación ===" . PHP_EOL;
