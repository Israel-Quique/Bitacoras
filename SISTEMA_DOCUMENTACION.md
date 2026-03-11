# Sistema de Control de Combustible y Mantenimiento - VitácoraAGBO

## 📋 Descripción General

Sistema completo de gestión de combustible y mantenimiento para flotas vehiculares, desarrollado en Laravel 11 con MariaDB. Incluye auditoría automática, gestión de roles y un dashboard intuitivo.

---

## 🏗️ Arquitectura

### Migraciones de Base de Datos

Se han creado las siguientes migraciones:

1. **users** (actualizada)
   - Campo `role` (enum: 'admin', 'user') para control de permisos

2. **vehicles**
   - Almacena información de vehículos (placa, marca, modelo, tipo de combustible)
   - Incluye campos opcionales: color, año, capacidad de tanque

3. **drivers**
   - Información de conductores (nombre, número de licencia)
   - Relación con usuarios del sistema
   - Información de licencia (tipo, fecha de vencimiento)

4. **gas_stations**
   - Registro de gasolineras (nombre, ubicación, coordenadas GPS)
   - Información de contacto

5. **fuel_logs**
   - Registro de cada carga de combustible
   - Calcula automáticamente: `total_calculado = galones × precio_galon`
   - Incluye información del vehículo, conductor, gasolinera y kilometraje

6. **maintenance_logs**
   - Registro de mantenimientos realizados
   - Tipos predefinidos (cambio aceite, revisión frenos, etc.)
   - Seguimiento de próximas fechas de mantenimiento

7. **activity_logs**
   - Sistema de bitácora automatizada
   - Registra creación, actualización, eliminación de registros
   - Almacena cambios en formato JSON

---

## 📊 Modelos Eloquent

### Vehicle
- **Relaciones**: 
  - `fuelLogs()`: hasMany
  - `maintenanceLogs()`: hasMany
- **Métodos útiles**:
  - `lastFuelLog()`: Obtiene el último registro de combustible
  - `nextPendingMaintenance()`: Próximo mantenimiento próximo
  - `getCurrentKilometrage()`: Kilometraje actual

### Driver
- **Relaciones**:
  - `user()`: belongsTo
  - `fuelLogs()`: hasMany
- **Métodos útiles**:
  - `isLicenseExpired()`: Verifica vencimiento de licencia
  - `getDaysUntilExpiration()`: Días hasta vencimiento

### GasStation
- **Relaciones**:
  - `fuelLogs()`: hasMany
- **Métodos útiles**:
  - `getTotalRevenue()`: Total recaudado
  - `getTransactionsCount()`: Cantidad de transacciones

### FuelLog
- **Relaciones**:
  - `vehicle()`: belongsTo
  - `driver()`: belongsTo
  - `gasStation()`: belongsTo
- **Características**:
  - Calcula automáticamente `total_calculado` en el método `boot()`
  - Método `getFuelEfficiency()`: Calcula km/galón

### MaintenanceLog
- **Relaciones**:
  - `vehicle()`: belongsTo
- **Métodos útiles**:
  - `getStatusAttribute()`: Estado actual (vencido, próximo, pendiente, completado)
  - `isUpcoming()`: ¿A 7 días o menos?
  - `isOverdue()`: ¿Vencido?
  - `getTipoLegible()`: Tipo en texto legible

### ActivityLog
- **Relaciones**:
  - `user()`: belongsTo
- **Características**:
  - Registra todas las acciones automáticamente
  - Almacena cambios en `changes_json`
  - Información de IP y user agent

---

## 👁️ Observer para Auditoría

**Archivo**: `app/Observers/AuditObserver.php`

El Observer implementa auditoría automática para los modelos:
- Vehicle, Driver, GasStation, FuelLog, MaintenanceLog

**Eventos monitoreados**:
- `created`: Registra creación de nuevos registros
- `updated`: Registra cambios con datos anteriores y nuevos
- `deleted`: Registra eliminación de registros
- `restored`: Registra restauración de soft deletes

**Información almacenada**:
- user_id: Usuario que realizó la acción
- action: Tipo de acción
- model: Nombre del modelo
- record_id: ID del registro
- changes_json: Cambios realizados
- ip_address: IP del usuario
- user_agent: Navegador/cliente
- fecha: Timestamp de la acción

---

## 🔐 Sistema de Roles y Autorización

Implementado mediante Laravel Policies:

### Roles
- **admin**: Acceso completo a CRUD y bitácora
- **user**: Acceso limitado (solo lectura y creación de vales)

### Policies Creadas

1. **VehiclePolicy**
   - viewAny: Todos pueden ver
   - create: Solo admin
   - update: Solo admin
   - delete: Solo admin

2. **DriverPolicy**
   - Restricciones igual que Vehicle

3. **GasStationPolicy**
   - Restricciones igual que Vehicle

4. **FuelLogPolicy**
   - create: Admin y user
   - update: Solo admin
   - delete: Solo admin

5. **MaintenanceLogPolicy**
   - Restricciones: Solo admin puede crear y actualizar

6. **ActivityLogPolicy**
   - viewAny: Solo admin
   - view: Solo admin

### Autorización en Controladores

Los controladores utilizan `$this->authorize()` para verificar permisos:

```php
@can('create', App\Models\Vehicle::class)
    // Mostrar botón de crear
@endcan
```

---

## 🎮 Controladores Resource

### VehicleController
- `index()`: Listado de vehículos
- `create()`: Formulario crear
- `store()`: Guardar vehículo
- `show()`: Detalle con combustible y mantenimiento
- `edit()`: Formulario editar
- `update()`: Actualizar
- `destroy()`: Eliminar

### DriverController
- Mismos métodos que Vehicle

### GasStationController
- Mismos métodos que Vehicle

### FuelLogController
- Métodos CRUD estándar
- Método adicional `byVehicle()`: API para obtener registros por vehículo

### MaintenanceLogController
- Métodos CRUD estándar
- Método adicional `upcoming()`: Mantenimientos próximos

### ActivityLogController
- `index()`: Bitácora completa
- `show()`: Detalle de actividad
- `byModel()`: Filtrar por modelo
- `byAction()`: Filtrar por acción
- `byUser()`: Filtrar por usuario
- `api()`: Endpoint JSON

### DashboardController
- `index()`: Vista principal con estadísticas

---

## 🌐 Rutas

### Rutas Públicas
- `/`: Inicio (login si no autenticado)

### Rutas Autenticadas (middleware 'auth')

**Principales**:
```
GET    /dashboard                              - Dashboard principal
GET    /vehicles                               - Listado
POST   /vehicles                               - Crear
GET    /vehicles/create                        - Formulario crear
GET    /vehicles/{id}                          - Detalle
PUT    /vehicles/{id}                          - Actualizar
GET    /vehicles/{id}/edit                     - Formulario editar
DELETE /vehicles/{id}                          - Eliminar
```

Lo mismo para:
- `/drivers`
- `/gas-stations`
- `/fuel-logs` + `/fuel-logs/by-vehicle/{vehicle}`
- `/maintenance-logs` + `/maintenance-logs/upcoming`

**Rutas Admin** (middleware 'can:viewAny,ActivityLog'):
- `/activity-logs` - Listado
- `/activity-logs/{id}` - Detalle
- `/activity-logs/by-model` - Filtrar por modelo
- `/activity-logs/by-action` - Filtrar por acción
- `/activity-logs/by-user` - Filtrar por usuario
- `/api/activity-logs` - API JSON

---

## 🎨 Vistas Blade

### Layout Principal
- `layouts/app.blade.php`: Layout con navbar, sidebar y autenticación

### Dashboard
- `dashboard.blade.php`: 
  - Card de resumen (vales, mantenimientos, gastos, etc.)
  - Tabla de mantenimientos próximos
  - Tabla de vehículos con mayor consumo
  - Últimas actividades registradas

### Vehicles
- `vehicles/index.blade.php`: Listado con paginación
- `vehicles/create.blade.php`: Formulario crear/editar
- `vehicles/edit.blade.php`: Hereda de create
- `vehicles/show.blade.php`: Detalle con pestañas de registros

---

## 💻 Flujo de Trabajo Típico

### 1. Crear Vehículo
```
Admin → /vehicles/create → Completa formulario → Vehículo guardado
↓
AuditObserver registra: 'created' en activity_logs
```

### 2. Registrar Combustible
```
User → /fuel-logs/create → Completa formulario
↓
FuelLog.boot() calcula: total_calculado = galones × precio_galon
↓
AuditObserver registra: 'created' en activity_logs
```

### 3. Editar Mantenimiento
```
Admin → /maintenance-logs/{id}/edit → Actualiza
↓
AuditObserver registra: 'updated' con changes_json
```

### 4. Ver Bitácora
```
Admin → /activity-logs → Filtra por modelo/acción/usuario
↓
Visualiza todos los cambios realizados
```

---

## 🚀 Instalación y Configuración

### 1. Clona o descarga el proyecto
```bash
cd VitacoraAGBO
```

### 2. Instala dependencias
```bash
composer install
npm install
```

### 3. Copia el archivo .env
```bash
cp .env.example .env
```

### 4. Genera app key
```bash
php artisan key:generate
```

### 5. Configura la base de datos en .env
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vitacora_agbo
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Ejecuta las migraciones
```bash
php artisan migrate
```

### 7. Crea usuario admin (opcional, con seeder)
```bash
php artisan db:seed
```

### 8. Inicia servidor
```bash
php artisan serve
```

---

## 🔑 Usuarios por Defecto

El sistema ahora soporta cuatro roles de usuario: `admin`, `user`, `driver` y `conductor`.
Al registrarse con el rol **driver** o **conductor** el usuario es enviado automáticamente al formulario de registro de conductores (`views.drivers.create`).

Si deseas crear usuarios por defecto, crea un Seeder:

```php
// database/seeders/UserSeeder.php
User::create([
    'name' => 'Admin',
    'email' => 'admin@exemple.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);

User::create([
    'name' => 'Usuario',
    'email' => 'user@example.com',
    'password' => bcrypt('password'),
    'role' => 'user',
]);
```

Ejecuta: `php artisan db:seed --class=UserSeeder`

---

## 📱 Características Principales

✅ **Gestión de Vehículos**: Crear, editar, eliminar vehículos
✅ **Gestión de Conductores**: Registro y seguimiento de licencias
✅ **Registros de Combustible**: Log completo con análisis de rendimiento
✅ **Mantenimiento**: Seguimiento y alertas de próximos mantenimientos
✅ **Auditoría Automática**: Cada cambio es registrado
✅ **Dashboard Analítico**: Visualización de estadísticas
✅ **Control de Roles**: Admin vs User
✅ **Validación**: En cliente y servidor
✅ **Paginación**: En todos los listados
✅ **Interfaz Moderna**: Bootstrap 5 + Font Awesome

---

## 🔧 Personalización

### Agregar Nuevo Modelo a la Auditoría

En `app/Providers/AppServiceProvider.php`:
```php
NuevoModelo::observe(AuditObserver::class);
```

### Cambiar Estilos

Edita `resources/views/layouts/app.blade.php` (variables CSS)

### Agregar Nuevos Roles

En migración `0001_01_01_000000_create_users_table.php`:
```php
$table->enum('role', ['admin', 'user', 'gerente'])->default('user');
```

---

## 📝 Notas Importantes

1. **Integridad Referencial**: Los registros de combustible y mantenimiento se eliminarán cuando se elimine un vehículo (CASCADE)
2. **Soft Deletes**: Todos los modelos principales usan soft deletes
3. **Timestamps**: Todos los registros incluyen `created_at` y `updated_at`
4. **Índices**: Se incluyen índices en campos frecuentemente consultados
5. **JSON**: Los cambios en la auditoría se almacenan como JSON para flexibilidad

---

## 🤝 Soporte

Para reportar errores o sugerencias, contacta al equipo de desarrollo.

---

**Versión**: 1.0.0  
**Laravel**: 11.x  
**Base de Datos**: MariaDB  
**Última actualización**: 24 de febrero de 2026
