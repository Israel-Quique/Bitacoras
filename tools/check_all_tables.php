<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = ['roles', 'users', 'drivers', 'vehicles', 'gas_stations', 'maintenance_types', 'vehicle_assignments', 'maintenance_appointments', 'maintenance_logs', 'activity_logs', 'fuel_invoices', 'fuel_invoice_details', 'vehicle_log', 'vehicle_logs'];

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        $count = DB::table($table)->count();
        echo "✓ {$table} ({$count} rows)\n";
    } else {
        echo "✗ {$table} NOT EXISTS\n";
    }
}
