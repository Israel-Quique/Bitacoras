<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\FuelLogController;
use App\Http\Controllers\Web\ActivityLogController;
use App\Http\Controllers\Web\MapController;
use App\Http\Controllers\Web\QrDecoderController;
use App\Models\Driver;
use Illuminate\Support\Facades\Storage;

// Rutas de autenticacion
require __DIR__.'/auth.php';

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    // Dashboard Livewire
    Route::view('/dashboard', 'livewire.pages.dashboard')->name('dashboard');

    // Modulos Livewire
    Route::view('/livewire/vehicles', 'livewire.pages.vehicles')->name('livewire.vehicles');
    Route::view('/livewire/vehicle-brands', 'livewire.pages.vehicle-brands')->name('livewire.vehicle-brands');
    Route::view('/livewire/drivers', 'livewire.pages.drivers')->name('livewire.drivers');
    Route::redirect('/livewire/vehicle-logs', '/livewire/fuel-logs')->name('livewire.vehicle-logs');
    Route::view('/livewire/fuel-logs', 'livewire.pages.fuel-logs')->name('livewire.fuel-logs');
    Route::view('/livewire/maintenance-logs', 'livewire.pages.maintenance-logs')->name('livewire.maintenance-logs');
    Route::view('/livewire/maintenance-alerts', 'livewire.pages.maintenance-alerts')->name('livewire.maintenance-alerts');
    Route::view('/livewire/maintenance-work-orders', 'livewire.pages.maintenance-work-orders')->name('livewire.maintenance-work-orders');
    Route::view('/livewire/maintenance-calendar', 'livewire.pages.maintenance-calendar')->name('livewire.maintenance-calendar');
    Route::view('/livewire/maintenance-types', 'livewire.pages.maintenance-types')->name('livewire.maintenance-types');
    Route::view('/livewire/vehicle-assignments', 'livewire.pages.vehicle-assignments')->name('livewire.vehicle-assignments');
    Route::view('/livewire/maintenance-appointments', 'livewire.pages.maintenance-appointments')->name('livewire.maintenance-appointments');
    Route::view('/livewire/users', 'livewire.pages.users')->name('livewire.users');
    Route::view('/livewire/activity-logs', 'livewire.pages.activity-logs')->name('livewire.activity-logs');
    Route::view('/map', 'livewire.pages.map')->name('map.index');
    Route::view('/livewire/map', 'livewire.pages.map')->name('livewire.map');
    Route::get('/map/data', [MapController::class, 'data'])->name('map.data');

    // Alias de rutas clasicas -> Livewire (para no romper enlaces existentes)
    Route::redirect('/vehicles', '/livewire/vehicles')->name('vehicles.index');
    Route::redirect('/vehicles/create', '/livewire/vehicles')->name('vehicles.create');
    Route::get('/vehicles/{vehicle}/edit', fn () => redirect()->route('livewire.vehicles'))->name('vehicles.edit');
    Route::get('/vehicles/{vehicle}', fn () => redirect()->route('livewire.vehicles'))->name('vehicles.show');

    Route::redirect('/users', '/livewire/users')->name('users.index');
    Route::redirect('/users/create', '/livewire/users')->name('users.create');
    Route::get('/users/{user}/edit', fn () => redirect()->route('livewire.users'))->name('users.edit');
    Route::get('/users/{user}', fn () => redirect()->route('livewire.users'))->name('users.show');

    Route::redirect('/drivers', '/livewire/drivers')->name('drivers.index');
    Route::redirect('/drivers/create', '/livewire/drivers')->name('drivers.create');
    Route::get('/drivers/{driver}/edit', fn () => redirect()->route('livewire.drivers'))->name('drivers.edit');
    Route::get('/drivers/{driver}', fn () => redirect()->route('livewire.drivers'))->name('drivers.show');
    Route::get('/drivers/{driver}/memorandum', function (Driver $driver) {
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        if ($user->role === 'conductor') {
            $driverId = (int) ($user->resolvedDriver()?->id ?? 0);
            if ($driverId <= 0 || $driverId !== (int) $driver->id) {
                abort(403);
            }
        } elseif (!in_array($user->role, ['admin', 'recepcion'], true)) {
            abort(403);
        }

        $path = trim((string) ($driver->memorandum_path ?? ''));
        if ($path === '') {
            abort(404, 'El conductor no tiene memorandum registrado.');
        }

        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($path)) {
            return $publicDisk->download($path);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return redirect()->away($path);
        }

        $candidates = [
            storage_path('app/public/' . ltrim($path, '/\\')),
            storage_path('app/' . ltrim($path, '/\\')),
            $path,
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return response()->download($candidate);
            }
        }

        abort(404, 'No se encontro el archivo de memorandum.');
    })->name('drivers.memorandum.download');

    Route::redirect('/fuel-logs', '/livewire/fuel-logs')->name('fuel-logs.index');
    Route::redirect('/fuel-logs/create', '/livewire/fuel-logs')->name('fuel-logs.create');
    Route::get('/fuel-logs/bitacora/pdf', [FuelLogController::class, 'bitacoraPdf'])->name('fuel-logs.bitacora.pdf');
    Route::get('/fuel-logs/{fuel_log}/edit', fn () => redirect()->route('livewire.fuel-logs'))->name('fuel-logs.edit');
    Route::get('/fuel-logs/{fuel_log}', fn () => redirect()->route('livewire.fuel-logs'))->name('fuel-logs.show');

    Route::redirect('/maintenance-logs/upcoming', '/livewire/maintenance-logs')->name('maintenance-logs.upcoming');
    Route::redirect('/maintenance-logs', '/livewire/maintenance-logs')->name('maintenance-logs.index');
    Route::redirect('/maintenance-logs/create', '/livewire/maintenance-logs')->name('maintenance-logs.create');
    Route::get('/maintenance-logs/{maintenance_log}/edit', fn () => redirect()->route('livewire.maintenance-logs'))->name('maintenance-logs.edit');
    Route::get('/maintenance-logs/{maintenance_log}', fn () => redirect()->route('livewire.maintenance-logs'))->name('maintenance-logs.show');

    // Endpoints auxiliares que usa el frontend Livewire
    Route::post('/fuel-logs/scrape-from-qr', [FuelLogController::class, 'scrapeFromQr'])->name('fuel-logs.scrape-from-qr');
    Route::post('/qr/decode-from-image', [QrDecoderController::class, 'decodeFromImage'])->name('api.qr.decode');
    Route::get('/fuel-logs/by-vehicle/{vehicle}', [FuelLogController::class, 'byVehicle'])->name('fuel-logs.by-vehicle');

    // Bitacora de actividades
    Route::middleware('can:viewAny,App\\Models\\ActivityLog')->group(function () {
        Route::redirect('/activity-logs', '/livewire/activity-logs')->name('activity-logs.index');
        Route::get('/activity-logs/{activity_log}', fn () => redirect()->route('livewire.activity-logs'))->name('activity-logs.show');
        Route::get('/activity-logs/by-model', [ActivityLogController::class, 'byModel'])->name('activity-logs.by-model');
        Route::get('/activity-logs/by-action', [ActivityLogController::class, 'byAction'])->name('activity-logs.by-action');
        Route::get('/activity-logs/by-user', [ActivityLogController::class, 'byUser'])->name('activity-logs.by-user');
        Route::get('/activity-logs/api', [ActivityLogController::class, 'api'])->name('activity-logs.api');
    });
});
