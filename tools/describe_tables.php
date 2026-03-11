<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

function describe($table) {
    try {
        $cols = DB::select("SHOW COLUMNS FROM `{$table}`");
        echo "Table: {$table}\n";
        foreach ($cols as $c) {
            echo " - {$c->Field} ({$c->Type})\n";
        }
    } catch (Exception $e) {
        echo "Table {$table} missing or error: " . $e->getMessage() . "\n";
    }
}

describe('fuel_logs');
describe('vehicle_log');
