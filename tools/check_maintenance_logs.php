<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$cols = DB::select('SHOW COLUMNS FROM maintenance_logs');
echo "maintenance_logs columns:\n";
foreach ($cols as $c) {
    echo " - {$c->Field} ({$c->Type})\n";
}
