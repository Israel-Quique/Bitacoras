# Guía de Implementación Rápida - VitácoraAGBO

## 🚀 Quick Start (5 minutos)

### Paso 1: Preparar Base de Datos

```bash
# 1. Crear base de datos
mysql -u root -p
> CREATE DATABASE vitacora_agbo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> EXIT;

# 2. Actualizar .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vitacora_agbo
DB_USERNAME=root
DB_PASSWORD=CH1MU3L0
```

### Paso 2: Ejecutar Migraciones

```bash
php artisan migrate
# OUTPUT:
# Migrating: 2019_12_14_000001_create_personal_access_tokens_table
# Migrating: 2019_12_14_000002_create_failed_jobs_table
# Migrating: 2026_02_24_000001_create_vehicles_table
# Migrating: 2026_02_24_000002_create_drivers_table
# ... etc
```

### Paso 3: Crear Usuarios

```bash
php artisan tinker

# Crear Admin
User::create([
    'name' => 'Administrador',
    'email' => 'admin@vitacora.com',
    'password' => bcrypt('admin123'),
    'role' => 'admin'
]);

# Crear User Regular
User::create([
    'name' => 'Usuario',
    'email' => 'user@vitacora.com',
    'password' => bcrypt('user123'),
    'role' => 'user'
]);

exit
```

### Paso 4: Acceder al Sistema

```
URL: http://localhost:8000
Admin Email: admin@vitacora.com / admin123
User Email: user@vitacora.com / user123
```

---

## 📚 Ejemplos de Uso

### Crear un Vehículo (Código)

```php
// En un controlador o comando
use App\Models\Vehicle;

$vehicle = Vehicle::create([
    'placa' => 'ABC-123',
    'marca' => 'Toyota',
    'modelo' => 'Hilux',
    'tipo_combustible' => 'diesel',
    'color' => 'Blanco',
    'anio' => 2023,
    'capacidad_tanque' => 80,
    'activo' => true,
]);

// Se registra automáticamente en activity_logs:
// - user_id: ID del usuario actual
// - action: 'created'
// - model: 'Vehicle'
// - record_id: $vehicle->id
// - changes_json: {todo lo creado}
```

### Registrar Combustible

```php
use App\Models\FuelLog;

$fuelLog = FuelLog::create([
    'vehicle_id' => 1,
    'driver_id' => 1,
    'gas_station_id' => 1,
    'fecha' => now(),
    'galones' => 50,
    'precio_galon' => 3.50,
    // total_calculado se calcula automáticamente en el modelo
    'kilometraje' => 45000,
    'recibo' => 'RCP-2026-001',
]);

// El total se calcula automáticamente:
echo $fuelLog->total_calculado; // 175.00 (50 * 3.50)
```

### Calcular Rendimiento de Combustible

```php
$fuelLog = FuelLog::find(5);

// Calcula km/galón basado en el registro anterior
$efficiency = $fuelLog->getFuelEfficiency();
echo $efficiency; // 12.5 km/galón
```

### Obtener Datos de un Vehículo

```php
$vehicle = Vehicle::find(1);

// Último registro de combustible
$lastFuel = $vehicle->lastFuelLog();

// Próximo mantenimiento
$nextMaint = $vehicle->nextPendingMaintenance();

// Kilometraje actual
$km = $vehicle->getCurrentKilometrage();

// Todos los registros de combustible
$fuels = $vehicle->fuelLogs; // Colección

// Filtrar combustible del mes actual
$thisMonth = $vehicle->fuelLogs()
    ->whereBetween('fecha', [now()->startOfMonth(), now()->endOfMonth()])
    ->sum('total_calculado');

echo "Gasto este mes: \$$thisMonth";
```

### Verificar Estado de Licencia

```php
$driver = Driver::find(1);

if ($driver->isLicenseExpired()) {
    // Avisar que licencia vencida
    echo "⚠️ Licencia vencida";
}

$daysLeft = $driver->getDaysUntilExpiration();
if ($daysLeft && $daysLeft < 30) {
    echo "⚠️ Licencia vence en $daysLeft días";
}
```

### Obtener Mantenimientos Vencidos

```php
$upcoming = MaintenanceLog::where('proxima_fecha', '>', now())
    ->where('proxima_fecha', '<=', now()->addDays(7))
    ->with('vehicle')
    ->get();

foreach ($upcoming as $maint) {
    echo "{$maint->vehicle->placa}: {$maint->getTipoLegible()}";
}
```

### Auditoría: Ver Cambios

```php
use App\Models\ActivityLog;

// Todos los cambios de un vehículo
$changes = ActivityLog::where('model', 'Vehicle')
    ->where('record_id', 1)
    ->orderBy('fecha', 'desc')
    ->get();

foreach ($changes as $log) {
    echo $log->action; // created, updated, deleted
    echo $log->user->name ?? 'Sistema';
    echo json_encode($log->changes_json);
}

// Cambios hechos por un usuario
$userChanges = ActivityLog::where('user_id', 1)->get();

// Cambios de un día específico
$today = ActivityLog::whereDate('fecha', today())->get();
```

### Estadísticas en Dashboard

```php
// En DashboardController
$stats = [
    'total_vehicles' => Vehicle::where('activo', true)->count(),
    'total_fuel_spent' => FuelLog::sum('total_calculado'),
    'avg_fuel_cost' => FuelLog::avg('total_calculado'),
    'total_maintenance' => MaintenanceLog::sum('costo'),
    'fuel_this_month' => FuelLog::whereBetween('fecha', [
        now()->startOfMonth(),
        now()->endOfMonth()
    ])->sum('total_calculado'),
];
```

---

## 🔍 Queries Útiles

### Obtener Vehículos con Mayor Gasto

```php
Vehicle::withCount(['fuelLogs'])
    ->with(['fuelLogs' => function ($q) {
        $q->selectRaw('vehicle_id, SUM(total_calculado) as total');
    }])
    ->orderByDesc('fuel_logs_count')
    ->limit(5)
    ->get();
```

### Conductores con Licencia Próxima a Vencer

```php
Driver::where('fecha_vencimiento_licencia', '>', now())
    ->where('fecha_vencimiento_licencia', '<=', now()->addDays(30))
    ->get();
```

### Gasolineras Más Utilizadas

```php
GasStation::withCount('fuelLogs')
    ->orderByDesc('fuel_logs_count')
    ->limit(10)
    ->get();
```

### Análisis de Consumo por Mes

```php
FuelLog::selectRaw('
    MONTH(fecha) as mes,
    YEAR(fecha) as anio,
    COUNT(*) as cantidad,
    SUM(galones) as total_galones,
    SUM(total_calculado) as total_gasto
')
->where('fecha', '>=', now()->subMonths(12))
->groupByRaw('YEAR(fecha), MONTH(fecha)')
->orderBy('anio', 'asc')
->orderBy('mes', 'asc')
->get();
```

---

## 🛡️ Autorización (Policies)

### En Controladores

```php
// Proteger método
public function destroy(Vehicle $vehicle)
{
    $this->authorize('delete', $vehicle);
    // Solo admin puede llegar aquí
    $vehicle->delete();
}
```

### En Vistas Blade

```blade
@can('edit', $vehicle)
    <a href="{{ route('vehicles.edit', $vehicle) }}">Editar</a>
@endcan

@can('delete', $vehicle)
    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST">
        @csrf @method('DELETE')
        <button type="submit">Eliminar</button>
    </form>
@endcan

@cannot('delete', $vehicle)
    <p>No tienes permiso para eliminar</p>
@endcannot
```

### Verificar en Código

```php
if (auth()->user()->can('create', Vehicle::class)) {
    // Usuario puede crear vehículos
}

if (auth()->user()->cannot('delete', $vehicle)) {
    return redirect()->back()->with('error', 'No permitido');
}
```

---

## 🔧 Personalización Común

### Agregar Campo a Vehículos

```php
// 1. Crear migración
php artisan make:migration add_matricula_to_vehicles

// 2. En migración
Schema::table('vehicles', function (Blueprint $table) {
    $table->string('matricula')->nullable()->after('placa');
});

// 3. Ejecutar
php artisan migrate

// 4. Actualizar modelo
protected $fillable = [
    'placa', 'matricula', 'marca', ... // agregar 'matricula'
];
```

### Cambiar Tipos de Mantenimiento

```php
// En MaintenanceLogController:
$tipos = [
    'cambio_aceite' => 'Cambio de Aceite',
    'servicio_completo' => 'Servicio Completo', // Nuevo
    'reparacion' => 'Reparación', // Nuevo
];
```

### Crear Reporte PDF

```bash
composer require barryvdh/laravel-dompdf
```

```php
// En controlador
use PDF;

public function generateReport()
{
    $fuelLogs = FuelLog::all();
    $pdf = PDF::loadView('reports.fuel', compact('fuelLogs'));
    return $pdf->download('combustible.pdf');
}
```

---

## 📊 API REST (Opcional)

### Crear Rutas API

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('vehicles', VehicleController::class);
    Route::apiResource('fuel-logs', FuelLogController::class);
});
```

### Respuestas JSON

```php
// En FuelLogController
public function index()
{
    return response()->json([
        'data' => FuelLog::with('vehicle')->paginate(),
        'success' => true,
    ]);
}

public function show(FuelLog $fuelLog)
{
    return response()->json([
        'data' => $fuelLog->load('vehicle', 'driver', 'gasStation'),
        'success' => true,
    ]);
}
```

---

## 🐛 Debugging

### Ver Queries Ejecutadas

```php
// En .env durante desarrollo
DB_QUERY_LOG=true

// En código
\DB::enableQueryLog();
// ... código ...
dd(\DB::getQueryLog());
```

### Ver Observador en Acción

```php
// Tinker
FuelLog::create(['vehicle_id' => 1, 'galones' => 50, ...]);

// Ver que se registró en activity_logs
ActivityLog::latest()->first();
```

### Errores Comunes

- **"No query results found"**: Usado `first()` cuando hay múltiples
- **"Call to undefined relationship"**: Falta definir relación en modelo
- **"Access denied"**: Policy denegó acceso, no error de base de datos
- **"Integrity constraint violation"**: FK no existe o está activo

---

## 📞 Comandos Útiles

```bash
# Ejecutar comando personalizado
php artisan tinker

# Ver todas las rutas
php artisan route:list

# Ver models
php artisan model:show Vehicle

# Limpiar cache
php artisan cache:clear
php artisan config:clear

# Revertir migraciones
php artisan migrate:rollback

# Reset completo
php artisan migrate:refresh --seed
```

---

## ✅ Checklist Pre-Producción

- [ ] Variables .env correctas
- [ ] Base de datos respaldada
- [ ] Usuarios creados (admin y regular)
- [ ] Pruebas CRUD completas
- [ ] Autorización verificada
- [ ] Auditoría funcionando
- [ ] Email configurado (si aplica)
- [ ] Logs configurados
- [ ] HTTPS habilitado
- [ ] Backup automatizado

---

**¡Listo para usar!** 🎉
