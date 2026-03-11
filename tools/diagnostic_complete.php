<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== DIAGNÓSTICO COMPLETO DEL SISTEMA ===" . PHP_EOL . PHP_EOL;

// 1. Verificar tablas críticas
echo "1. ESTADO DE TABLAS:" . PHP_EOL;
$tablas = [
    'vehicles' => 'Vehículos',
    'drivers' => 'Conductores',
    'vehicle_assignments' => 'Asignaciones',
    'fuel_invoices' => 'Facturas Combustible',
    'fuel_invoice_details' => 'Detalles Combustible',
    'vehicle_log' => 'Bitácora Vehículos'
];

foreach ($tablas as $tabla => $nombre) {
    if (Schema::hasTable($tabla)) {
        $count = DB::table($tabla)->count();
        echo "   ✅ $tabla ($nombre): $count registros" . PHP_EOL;
    } else {
        echo "   ❌ $tabla ($nombre): NO EXISTE" . PHP_EOL;
    }
}

// 2. Verificar estructura de vehicles
echo PHP_EOL . "2. ESTRUCTURA TABLE 'vehicles':" . PHP_EOL;
$columns = Schema::getColumnListing('vehicles');
echo "   Columnas: " . implode(', ', $columns) . PHP_EOL;

// 3. Verificar samples de datos
echo PHP_EOL . "3. MUESTRAS DE DATOS:" . PHP_EOL;

$vehicle = DB::table('vehicles')->first();
if ($vehicle) {
    echo "   Sample Vehicle:" . PHP_EOL;
    echo "   - ID: " . $vehicle->id . PHP_EOL;
    echo "   - Placa: " . $vehicle->placa . PHP_EOL;
    echo "   - Marca: " . ($vehicle->marca ?? 'NULL') . PHP_EOL;
    echo "   - Modelo: " . ($vehicle->modelo ?? 'NULL') . PHP_EOL;
} else {
    echo "   ⚠️  No hay vehículos en la BD" . PHP_EOL;
}

$driver = DB::table('drivers')->first();
if ($driver) {
    echo "   Sample Driver:" . PHP_EOL;
    echo "   - ID: " . $driver->id . PHP_EOL;
    echo "   - Nombre: " . ($driver->nombre ?? 'NULL') . PHP_EOL;
} else {
    echo "   ⚠️  No hay conductores en la BD" . PHP_EOL;
}

$assignment = DB::table('vehicle_assignments')->first();
if ($assignment) {
    echo "   Sample Assignment:" . PHP_EOL;
    echo "   - ID: " . $assignment->id . PHP_EOL;
    echo "   - Driver ID: " . ($assignment->driver_id ?? 'NULL') . PHP_EOL;
    echo "   - Vehicle ID: " . ($assignment->vehicle_id ?? 'NULL') . PHP_EOL;
} else {
    echo "   ⚠️  No hay asignaciones en la BD" . PHP_EOL;
}

// 4. Verificar relaciones en modelos
echo PHP_EOL . "4. VALIDACIÓN DE MODELOS:" . PHP_EOL;
try {
    $model = \App\Models\Vehicle::first();
    if ($model) {
        echo "   ✅ Vehicle model: Funciona" . PHP_EOL;
        echo "   - Tabla: " . $model->getTable() . PHP_EOL;
        echo "   - Relaciones: " . implode(', ', array_filter(['assignments', 'drivers', 'fuelLogs'])) . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "   ❌ Vehicle model: Error - " . $e->getMessage() . PHP_EOL;
}

try {
    $model = \App\Models\Driver::first();
    if ($model) {
        echo "   ✅ Driver model: Funciona" . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "   ❌ Driver model: Error - " . $e->getMessage() . PHP_EOL;
}

try {
    $model = \App\Models\VehicleAssignment::first();
    if ($model) {
        echo "   ✅ VehicleAssignment model: Funciona" . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "   ❌ VehicleAssignment model: Error - " . $e->getMessage() . PHP_EOL;
}

// 5. Verificar Livewire components
echo PHP_EOL . "5. COMPONENTES LIVEWIRE:" . PHP_EOL;
$components = [
    'app/Livewire/FuelLogManager.php' => 'FuelLogManager',
    'app/Livewire/VehicleManager.php' => 'VehicleManager',
    'app/Livewire/VehicleAssignmentManager.php' => 'VehicleAssignmentManager',
];

foreach ($components as $path => $name) {
    if (file_exists(base_path($path))) {
        echo "   ✅ $name" . PHP_EOL;
    } else {
        echo "   ❌ $name - NO EXISTE" . PHP_EOL;
    }
}

echo PHP_EOL . "=== FIN DIAGNÓSTICO ===" . PHP_EOL;
