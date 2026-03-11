<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo 'roles: ' . DB::table('roles')->count() . PHP_EOL;
echo 'fuel_exists: ' . (Schema::hasTable('fuel_logs') ? 'yes' : 'no') . PHP_EOL;
if (Schema::hasTable('fuel_logs')) {
	echo 'fuel_logs_count: ' . DB::table('fuel_logs')->count() . PHP_EOL;
}
