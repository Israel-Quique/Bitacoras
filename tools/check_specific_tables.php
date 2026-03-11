<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = ['gas_stations', 'activity_logs', 'fuel_invoice_details'];
foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        $cols = DB::select("SHOW COLUMNS FROM {$table}");
        echo "{$table}:\n";
        foreach ($cols as $c) {
            echo " - {$c->Field}\n";
        }
    } else {
        echo "{$table}: NOT EXISTS\n";
    }
    echo "\n";
}
