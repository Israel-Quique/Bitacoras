<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\FuelLogApiController;
use App\Http\Controllers\Api\FuelScrapeApiController;
use App\Http\Controllers\Api\MobileDbSnapshotController;
use App\Http\Controllers\Api\MobileCrudApiController;
use App\Http\Controllers\Api\MobileUtilityController;
use App\Http\Controllers\Api\QrDecoderApiController;
use App\Http\Controllers\Api\VehicleLogApiController;
use App\Http\Controllers\Api\MobileSnapshotController;

use Illuminate\Support\Facades\Route;

// routes/api.php
Route::post('/mobile/login', [AuthTokenController::class, 'login']);

// MUEVE ESTA LÍNEA AQUÍ (Fuera del grupo de middleware)
Route::post('/mobile/snapshot', [MobileSnapshotController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mobile/me', [AuthTokenController::class, 'me']);
    Route::get('/mobile/bootstrap', [AuthTokenController::class, 'bootstrap']);
    Route::post('/mobile/logout', [AuthTokenController::class, 'logout']);

    Route::get('/fuel-logs', [FuelLogApiController::class, 'index']);
    Route::post('/fuel-logs', [FuelLogApiController::class, 'store']);
    Route::get('/fuel-logs/{fuelLog}', [FuelLogApiController::class, 'show']);
    Route::get('/fuel-logs/by-vehicle/{vehicle}', [FuelLogApiController::class, 'byVehicle']);
    Route::post('/fuel-logs/scrape-from-qr', [FuelScrapeApiController::class, 'scrapeFromQr']);

    Route::get('/vehicle-logs', [VehicleLogApiController::class, 'index']);
    Route::post('/vehicle-logs', [VehicleLogApiController::class, 'store']);
    Route::post('/vehicle-logs/point-to-point', [VehicleLogApiController::class, 'pointToPoint']);
    Route::get('/vehicle-logs/{vehicleLog}', [VehicleLogApiController::class, 'show']);

    Route::post('/qr/decode-from-image', [QrDecoderApiController::class, 'decodeFromImage']);
    Route::put('/siat/consulta-factura', [MobileUtilityController::class, 'siatConsultaFactura']);

    Route::post('/emergency-alerts', [MobileUtilityController::class, 'emergencyAlert']);
    Route::get('/activity-logs', [MobileUtilityController::class, 'activityIndex']);
    Route::post('/activity-logs', [MobileUtilityController::class, 'activityStore']);
    Route::post('/mobile/location/heartbeat', [MobileUtilityController::class, 'locationHeartbeat']);
    Route::post('/mobile/bitacora/load', [MobileUtilityController::class, 'bitacoraLoad']);
    Route::post('/mobile/db-snapshot/chunk', [MobileDbSnapshotController::class, 'chunk']);
    Route::post('/mobile/db-snapshot/finish', [MobileDbSnapshotController::class, 'finish']);

    Route::get('/mobile/resources', [MobileCrudApiController::class, 'resources']);
    Route::get('/drivers', [MobileCrudApiController::class, 'index'])->defaults('resource', 'drivers');
    Route::get('/mobile/{resource}', [MobileCrudApiController::class, 'index']);
    Route::post('/mobile/{resource}', [MobileCrudApiController::class, 'store']);
    Route::get('/mobile/{resource}/{id}', [MobileCrudApiController::class, 'show'])
        ->whereNumber('id');
    Route::put('/mobile/{resource}/{id}', [MobileCrudApiController::class, 'update'])
        ->whereNumber('id');
    Route::patch('/mobile/{resource}/{id}', [MobileCrudApiController::class, 'update'])
        ->whereNumber('id');
    Route::delete('/mobile/{resource}/{id}', [MobileCrudApiController::class, 'destroy'])
        ->whereNumber('id');
    //Route::post('/mobile/snapshot', [MobileSnapshotController::class, 'store']);
});
