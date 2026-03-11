# 🚗 Vitácora AGBO - Sistema Livewire

## Descripción General

Sistema de gestión de vehículos y conductores con componentes **Livewire** para seguimiento de:
- Vehículos y sus eventos de expedición
- Conductores y sus licencias
- Combustible y costos operativos
- Mantenimiento preventivo
- Bitácora completa de viajes

---

## 🚀 Inicio Rápido

### Requisitos
- PHP 8.2+
- MySQL/MariaDB
- Composer
- Node.js (para assets)

### Configuración Inicial

1. **Clonar/Descargar el proyecto**
```bash
cd VitacoraAGBO
```

2. **Instalar dependencias**
```bash
composer install
npm install
```

3. **Configurar archivo .env**
```bash
cp .env.example .env
php artisan key:generate
```

*(El .env ya tiene la configuración de MySQL)*

4. **Crear la base de datos**
```bash
php artisan migrate
```

5. **Compilar assets**
```bash
npm run build
```

6. **Iniciar servidor**
```bash
php artisan serve
```

7. **Acceder a la aplicación**
```
http://localhost:8000
```

---

## 📋 Funcionalidades Principales

### 🚗 Gestión de Vehículos (`/livewire/vehicles`)
- Crear, editar y eliminar vehículos
- Registrar: marca, modelo, placa, tipo combustible, capacidad tanque
- Activar/desactivar vehículos
- **Validación**: Placa única, campos obligatorios

**Atributos:**
- Placa (único)
- Marca, Modelo
- Tipo de combustible
- Color, Año
- Capacidad del tanque (galones)
- Estado activo/inactivo

---

### 🧑‍💼 Gestión de Conductores (`/livewire/drivers`)
- CRUD completo de conductores
- Vinculación con usuarios del sistema
- Información de licencia (tipo, vencimiento)
- Seguimiento de contacto

**Atributos:**
- Nombre
- Licencia y tipo
- Fecha vencimiento licencia
- Teléfono, Email
- Usuario vinculado (opcional)
- Estado (activo/inactivo)

---

### 📝 Bitácora de Vehículos (`/livewire/vehicle-logs`)
- Registro de cada salida/llegada de vehículos
- Asignación de conductor (opcional)
- Distancia recorrida calculada automáticamente
- Indicador de abastecimiento de combustible

**Atributos:**
- Vehículo (requerido)
- Conductor (opcional)
- Fecha de viaje
- Kilometraje salida/llegada
- Origen y destino
- ¿Abastecimiento de combustible?
- Firma digital (opcional)

---

### ⛽ Registros de Combustible (`/livewire/fuel-logs`)
- Registrar cada carga de combustible
- Cálculo automático de costo total
- Seguimiento de rendimiento
- **Cálculo**: Total = Galones × Precio por galón

**Atributos:**
- Fecha y hora
- Galones cargados
- Precio por galón
- Total (calculado automáticamente)
- Kilometraje al cargar
- Recibo (número/referencia)
- Observaciones

---

### 🔧 Mantenimiento (`/livewire/maintenance-logs`)
- Seguimiento de servicios de mantenimiento
- Alertas de próximas fechas
- Indicador de servicios vencidos

**Atributos:**
- Vehículo
- Tipo de servicio
- Fecha de servicio
- Próxima fecha de servicio
- Costo
- Taller
- Descripción y observaciones
- Comprobante (referencia)

**Estados:**
- 🟢 Pendiente (más de 7 días)
- 🟡 Próximo (7 días o menos)
- 🔴 Vencido (pasó la fecha)
- ✅ Completado (sin próxima fecha)

---

### 📊 Dashboard (`/dashboard`)
- Resumen estadístico del sistema
- Últimos registros de viajes
- Próximo mantenimiento a realizar
- Tarjetas de estado rápido
- Accesos directos a funciones

---

## 📱 Interfaz de Usuario

### Componentes Comunes
- ✅ Forms reactivos con Livewire
- ✅ Tablas paginadas (10 items por página)
- ✅ Botones de acción (Editar, Eliminar)
- ✅ Validación en tiempo real
- ✅ Mensaje de confirmación antes de eliminar

### Diseño
- Responsive (Mobile-first)
- Tailwind CSS
- Iconografía clara
- Feedback visual inmediato

---

## 🗄️ Estructura de Base de Datos

```
VitacoraAGBC
├── users (Usuarios del sistema)
├── vehicles (Vehículos registrados)
├── drivers (Conductores)
├── vehicle_log (Bitácora de viajes - principal)
├── fuel_logs (Registros de combustible)
├── maintenance_logs (Mantenimiento)
├── gas_stations (Gasolineras)
├── activity_logs (Auditoría)
├── cache (Caché de Laravel)
├── jobs (Colas de trabajo)
└── migrations (Control de migraciones)
```

---

## 🔑 Características de Livewire

### Implementado:
- ✅ Validación reactiva
- ✅ Paginación integrada
- ✅ Cálculos automáticos
- ✅ Actualizaciones en tiempo real
- ✅ Gestión de estado
- ✅ Manejo de errores
- ✅ Flash messages

### Ventajas:
- Sin JavaScript adicional requerido
- Interfaz reactiva sin cargas de página
- Sincronización automática con servidor
- Validación del lado del servidor

---

## 🔐 Autenticación

Proyecto usa **Laravel Breeze** con autenticación estándar:

**Rutas Públicas:**
- `/login` - Formulario de login
- `/register` - Registro de usuario

**Rutas Protegidas:**
- Todas las rutas de `/livewire/*` requieren autenticación
- `/dashboard` - Requiere autenticación

---

## 🐛 Troubleshooting

### "Table already exists"
```bash
php artisan db:wipe --force
php artisan migrate
```

### Componente Livewire no se carga
```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
```

### Assets CSS/JS no aplican
```bash
npm run build
php artisan cache:clear
```

### Errores de validación
Verificar que los campos obligatorios tengan datos correctos. Ver mensajes de error en la interfaz.

---

## 📝 Notas Técnicas

### Soft Deletes
Los siguientes modelos usan soft deletes (eliminación lógica):
- Vehicles
- Drivers
- FuelLogs
- MaintenanceLogs

El modelo `VehicleLog` NO usa soft deletes (es la bitácora principal).

### Relaciones
```
User → HasOne Driver
Vehicle → HasMany VehicleLog
Vehicle → HasMany MaintenanceLog
Driver → HasMany VehicleLog
FuelLog → HasMany VehicleLog
```

### Validaciones Únicas
- Email de usuario: único
- Placa de vehículo: único
- Licencia de conductor: no es única (permitir múltiples)

---

## 🔄 Flujo de Uso Típico

### Paso 1: Configurar Datos Iniciales
1. Ir a `/livewire/drivers` → Crear conductores
2. Ir a `/livewire/vehicles` → Crear vehículos

### Paso 2: Registrar Viaje
1. Ir a `/livewire/vehicle-logs` → Crear nuevo registro
2. Seleccionar vehículo y conductor
3. Ingresar kilómetros de salida
4. Guardar

### Paso 3: Cargar Combustible
1. Ir a `/livewire/fuel-logs` → Crear carga
2. Ingresar galones y precio
3. El total se calcula automáticamente
4. Guardar

### Paso 4: Registrar Mantenimiento
1. Ir a `/livewire/maintenance-logs` → Nuevo servicio
2. Seleccionar vehículo y tipo de mantenimiento
3. Ingresar costo y próxima fecha
4. Guardar

### Paso 5: Revisar Dashboard
1. Ir a `/dashboard`
2. Ver resumen de estados
3. Acceder directamente a secciones necesarias

---

## 📞 Contacto / Soporte

Para reportar problemas o sugerencias:
- Revisar archivo `MIGRACION_LIVEWIRE.md` para detalles técnicos completos
- Verificar logs en `storage/logs/laravel.log`

---

## 📜 Licencia

Proyecto desarrollado para AGBO - Todas reservados.

---

**Última actualización: 25 de febrero de 2026**
