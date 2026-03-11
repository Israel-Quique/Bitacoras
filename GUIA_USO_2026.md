# 🚀 Guía de Uso - VitacoraAGBO (Actualizada 01/03/2026)

## ✅ Estado del Sistema

El sistema VitacoraAGBO está completamente funcional con todas las características implementadas:

### ✨ Funcionalidades Principales

#### 1. **Dashboard** 📊
- Vista general de la flota
- Estadísticas de vehículos, conductores y combustible
- Últimas actividades registradas
- Gráficos de consumo mensual

**Acceso:** `/dashboard` (Automático al login)

---

#### 2. **Gestión de Vehículos** 🚗
- Crear, editar y eliminar vehículos
- Registrar: Placa, Marca, Modelo, Tipo Combustible, Color, Año, Capacidad
- Activar/Desactivar vehículos
- Ver historial completo

**Acceso:** Dashboard → Menú superior → "Vehículos" o `/livewire/vehicles`

**Ejemplo de Datos:**
```
Placa: ABC-123
Marca: Toyota
Modelo: Hilux 2024
Combustible: Diesel
Capacidad: 80 galones
```

---

#### 3. **Gestión de Conductores** 👤
- Crear, editar y eliminar conductores
- Registrar: Nombre, Licencia, Tipo, Fecha Vencimiento, Teléfono
- Vincular a usuario del sistema
- Control de licencias vencidas

**Acceso:** Dashboard → Menú superior → "Conductores" o `/livewire/drivers`

**Auto-vinculación:**
- Cada conductor se crea con un usuario del sistema
- Login automático con credencial de correo

---

#### 4. **NUEVO: Asignación de Vehículos** 🔗
**[NUEVA FUNCIONALIDAD]** Vincular conductores con vehículos

- Crear asignaciones temporal/permanente
- Configurar fecha inicio y fin
- Un conductor = Un vehículo activo (a la vez)
- Historial de asignaciones
- Status: Activo/Inactivo

**Acceso:** Dashboard → Menú superior → "Asignaciones" o `/livewire/vehicle-assignments`

**Flujo Típico:**
```
1. Crear Conductor (ej: Juan)
2. Crear Vehículo (ej: Toyota ABC-123)
3. Asignar: Juan → Toyota-ABC123 (Fijo, desde 2026-02-01)
4. Juan puede registrar viajes con este vehículo
```

**Cambio de Vehículo:**
```
1. Establecer fecha_fin para asignación anterior
2. Crear nueva asignación con mismo conductor
3. El sistema automáticamente usa la asignación activa
```

---

#### 5. **Vales de Combustible** ⛽
- Registrar compras de combustible
- Vincular a vehículos y conductores
- Cálculo automático de montos
- Detalles: Cantidad, Precio Unitario, Subtotal

**Acceso:** Dashboard → Menú superior → "Combustible" o `/livewire/fuel-logs`

**Campos:**
```
Fecha Emisión: Auto-completado con hoy
Cantidad: Galones comprados (decimal)
Precio Unitario: Precio por galón
Subtotal: Auto-calculado (cantidad × precio)
Km: Odómetro del vehículo (opcional)
Recibo: Número de comprobante
Observaciones: Notas adicionales
```

**Automático:**
- Subtotal se calcula al guardar: `cantidad × precio_unitario`
- Se mapea a tabla `fuel_invoice_details` (consolidado)

---

#### 6. **Bitácora de Viajes** 📍
- Registro de cada viaje del vehículo
- Inicio y fin con odómetro
- Recorrido realizado (origen/destino)
- Consumo de combustible
- Firma digital (soporte para QR)

**Acceso:** Dashboard → Menú superior → "Bitácora" o `/livewire/vehicle-logs`

---

#### 7. **Mantenimiento** 🔧
- Registrar servicios de mantenimiento
- Tipos de mantenimiento disponibles
- Citas/Recordatorios próximos
- Historial por vehículo

**Sub-módulos:**
- **Registros:** `/livewire/maintenance-logs` - Histórico
- **Tipos:** `/livewire/maintenance-types` - Definir tipos (Cambio aceite, Filtro, etc)
- **Citas:** `/livewire/maintenance-appointments` - Agendar servicios

---

#### 8. **Usuarios** 👥
- Crear y gestionar usuarios del sistema
- Asignar roles: Admin, Conductor, Recepción, etc.
- Control de acceso por rol
- Auditoría de actividades

**Acceso:** Dashboard → Menú superior → "Usuarios" o `/livewire/users`

---

## 📱 Flujo de Uso Típico

### Escenario: Nuevo Conductor con Vehículo Asignado

**Paso 1: Crear Conductor**
```
1. Ir a "Conductores"
2. Llenar: Nombre, Licencia, Teléfono, Email
3. Guardar
4. Sistema crea usuario automáticamente
```

**Paso 2: Crear Vehículo**
```
1. Ir a "Vehículos"
2. Llenar: Placa, Marca, Modelo, Capacidad Tanque
3. Guardar
```

**Paso 3: Asignar Vehículo a Conductor**
```
1. Ir a "Asignaciones"
2. Seleccionar Conductor y Vehículo
3. Tipo: "Fijo" o dejar en blanco
4. Fecha Inicio: Hoy o anterior
5. Fecha Fin: Dejar vacío (permanente) o fecha específica
6. Guardar
```

**Paso 4: Registrar Viaje**
```
1. Ir a "Bitácora"
2. Los datos se cargan automáticamente del vehículo asignado
3. Llenar: Km salida, Km llegada, Recorrido
4. Guardar
```

**Paso 5: Registrar Combustible**
```
1. Ir a "Combustible"
2. Seleccionar Vehículo (aparecen los asignados)
3. Llenar: Cantidad, Precio Unitario
4. Subtotal se calcula automáticamente
5. Guardar
```

---

## 🔐 Credenciales de Acceso

### Admin
```
Email:    admin@vitacoraagbo.com
Password: admin123
```

### Conductores (Ejemplos)
```
Email:    juan@example.com
Password: conductor123
---
Email:    maria@example.com
Password: conductor123
---
Email:    carlos@example.com
Password: conductor123
```

---

## 🛠️ Datos Actuales en Sistema

### Conductores (3)
1. Juan Pérez García - LIC-001-2024 - Activo
2. María López Rodríguez - LIC-002-2024 - Activo
3. Carlos Martínez Silva - LIC-003-2024 - Activo

### Vehículos (3)
1. ABC-123 - Toyota Hilux 2024 - Diesel - 80 gal
2. XYZ-789 - Hino 500 Series - Diesel - 150 gal
3. LMN-456 - Chevrolet NKR - Diesel - 120 gal

### Asignaciones (3)
1. Juan Pérez → Toyota ABC-123 (Fijo)
2. María López → Hino XYZ-789 (Fijo)
3. Carlos Martínez → Chevrolet LMN-456 (Fijo)

### Facturas de Combustible (3)
- Cada vehículo: 50 galones @ $12.50/gal = $625.00

---

## ⚙️ Configuración Técnica

### Requisitos Cumplidos ✅
- PHP 8.2+
- Laravel 11
- Livewire 3
- MySQL 5.7+
- Bootstrap 5 (UI)

### Base de Datos
```
Tabla principal: vitacoraagbc

Tablas activas (12):
✅ users - Autenticación del sistema
✅ roles - Roles y permisos
✅ drivers - Datos de conductores
✅ vehicles - Datos de vehículos
✅ vehicle_assignments - Asignaciones conductor→vehículo
✅ vehicle_log - Bitácora de viajes
✅ fuel_invoices - Facturas de combustible
✅ fuel_invoice_details - Detalles de combustible (consolidado)
✅ maintenance_logs - Registros de mantenimiento
✅ maintenance_types - Tipos de mantenimiento disponibles
✅ maintenance_appointments - Citas de mantenimiento
✅ activity_logs - Auditoría de cambios
✅ gas_stations - Estaciones de combustible
```

---

## 🐛 Resolución de Problemas

### El conductor no aparece en asignaciones
**Causa:** El conductor está marcado como inactivo
**Solución:** Ir a "Conductores" → Editar → Marcar "Activo"

### El vehículo no muestra en dropdown
**Causa:** El vehículo está inactivo
**Solución:** Ir a "Vehículos" → Editar → Marcar "Activo"

### El subtotal no se calcula
**Causa:** Faltan valores de cantidad o precio
**Solución:** Asegurar ambos campos tengan valores numéricos válidos

### No puedo asignar 2 vehículos al mismo conductor
**Causa:** El sistema solo permite 1 asignación activa por conductor
**Solución:** Terminar la asignación anterior con fecha_fin antes de crear nueva

---

## 📊 Reportes Disponibles

### Dashboard
- Total de vehículos/conductores activos
- Gasto total en combustible
- Promedio por vale
- Consumo últimos 30 días
- Vehículos con mayor consumo (top 5)

### Por Módulo
- **Combustible:** Filtro por fecha, vehículo, conductor
- **Mantenimiento:** Próximas citas, histórico por vehículo
- **Bitácora:** Registro de recorridos con distancias

---

## 🔄 Mantenimiento de Datos

### Backup Automático
- Database: Verificar con hosting provider
- Archivos: Configurado en storage/

### Limpieza Periódica
- Registros con más de 1 año: Se pueden archivar
- Vehículos/Conductores inactivos: Marcar como inactivos (no eliminar)

---

## 📞 Soporte

Para dudas sobre funcionalidades:
1. Revisar este documento
2. Consultar documentación en `/DOCUMENTACION.md`
3. Ver comentarios en código de modelos/componentes

---

**Última Actualización:** 1 de Marzo de 2026
**Versión:** 2.1.0
**Estado:** ✅ PRODUCCIÓN LISTA
