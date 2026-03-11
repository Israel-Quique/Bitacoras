-- ============================================================================
-- VITÁCORA AGBO - ESQUEMA DE BASE DE DATOS ACTUALIZADO
-- Fecha: 25 de febrero de 2026
-- Motor: MySQL/MariaDB
-- Base de Datos: VitacoraAGBC
-- ============================================================================

-- 1. Tabla de Usuarios (Referenciada por Drivers)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- 2. Tabla de Vehículos
CREATE TABLE vehicles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(20) NOT NULL UNIQUE,
    marca VARCHAR(50),
    modelo VARCHAR(50),
    tipo_combustible VARCHAR(30),
    color VARCHAR(30),
    anio INT,
    capacidad_tanque DECIMAL(10,2),
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- 3. Tabla de Conductores
CREATE TABLE drivers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    nombre VARCHAR(255) NOT NULL,
    licencia VARCHAR(50),
    tipo_licencia VARCHAR(20),
    fecha_vencimiento_licencia DATE,
    telefono VARCHAR(20),
    email VARCHAR(255),
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    CONSTRAINT fk_drivers_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Tabla de Registro de Combustible
CREATE TABLE fuel_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL,
    galones DECIMAL(10,2),
    precio_galon DECIMAL(10,2),
    total_calculado DECIMAL(10,2),
    kilometraje DECIMAL(10,2),
    recibo VARCHAR(255),
    observaciones TEXT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- 5. TABLA VEHICLE_LOG (Bitácora Principal - LA MÁS IMPORTANTE)
-- Esta es la tabla que registra cada viaje/expedición de un vehículo
-- Relaciones: 
--   - drivers_id: Conductor que realizó el viaje (puede ser NULL)
--   - vehicles_id: Vehículo que realizó el viaje (requerido)
--   - fuel_log_id: Si hay abastecimiento, referencia al registro de combustible
CREATE TABLE vehicle_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    drivers_id BIGINT UNSIGNED NULL, 
    vehicles_id BIGINT UNSIGNED NOT NULL,
    fuel_log_id BIGINT UNSIGNED NULL, 
    fecha DATE NOT NULL,
    kilometraje_salida DECIMAL(10, 2) NOT NULL,
    kilometraje_llegada DECIMAL(10, 2) NULL,
    recorrido_inicio VARCHAR(255) NOT NULL,
    recorrido_destino VARCHAR(255) NOT NULL,
    abastecimiento_combustible BOOLEAN DEFAULT FALSE,
    firma_digital TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    -- Relaciones (Constraints)
    CONSTRAINT fk_vlog_vehicles FOREIGN KEY (vehicles_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    CONSTRAINT fk_vlog_drivers FOREIGN KEY (drivers_id) REFERENCES drivers(id) ON DELETE SET NULL,
    CONSTRAINT fk_vlog_fuel FOREIGN KEY (fuel_log_id) REFERENCES fuel_logs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Tabla de Mantenimiento
CREATE TABLE maintenance_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_id BIGINT UNSIGNED NOT NULL,
    tipo VARCHAR(100),
    fecha DATE,
    proxima_fecha DATE,
    costo DECIMAL(10,2),
    kilometraje DECIMAL(10,2),
    taller VARCHAR(255),
    descripcion TEXT,
    comprobante VARCHAR(255),
    observaciones TEXT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    CONSTRAINT fk_maint_vehicles FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Tabla de Gasolineras (Auxiliar - opcional)
CREATE TABLE gas_stations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    ubicacion VARCHAR(255),
    ciudad VARCHAR(255),
    provincia VARCHAR(255),
    telefono VARCHAR(20),
    email VARCHAR(255),
    latitud DECIMAL(10, 8),
    longitud DECIMAL(11, 8),
    activa BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- ============================================================================
-- ÍNDICES PARA OPTIMIZACIÓN
-- ============================================================================

-- Índices en vehicle_log
ALTER TABLE vehicle_log ADD INDEX idx_vehicles_id (vehicles_id);
ALTER TABLE vehicle_log ADD INDEX idx_drivers_id (drivers_id);
ALTER TABLE vehicle_log ADD INDEX idx_fecha (fecha);
ALTER TABLE vehicle_log ADD INDEX idx_fuel_log_id (fuel_log_id);

-- Índices en fuel_logs
ALTER TABLE fuel_logs ADD INDEX idx_fecha (fecha);

-- Índices en maintenance_logs
ALTER TABLE maintenance_logs ADD INDEX idx_vehicle_id (vehicle_id);
ALTER TABLE maintenance_logs ADD INDEX idx_fecha (fecha);
ALTER TABLE maintenance_logs ADD INDEX idx_proxima_fecha (proxima_fecha);

-- Índices en drivers
ALTER TABLE drivers ADD INDEX idx_user_id (user_id);

-- ============================================================================
-- DOCUMENTACIÓN DE CAMBIOS
-- ============================================================================

/*
CAMBIOS PRINCIPALES RESPECTO A VERSIÓN ANTERIOR:

1. TABLA VEHICLE_LOG (Nueva):
   - Es ahora la tabla principal de bitácora
   - Reemplaza la anterior "vehicle_logs" (nota: era plural)
   - Estructura simplificada pero más clara
   - Relaciones simples: Driver, Vehicle, FuelLog

2. SIMPLIFICACIÓN DE FUEL_LOGS:
   - Eliminó relaciones directas a vehicles y drivers
   - Ahora es independiente
   - Se conecta a vehicle_log solo cuando hay abastecimiento
   - Campos obligatorios reducidos

3. DRIVERS:
   - user_id ahora es nullable (conductor sin usuario en sistema)
   - licencia ya no es UNIQUE (permite duplicados)
   - Todos los campos son más permisivos para flexibilidad

4. FUEL_LOGS y MAINTENANCE_LOGS:
   - Todos los campos son NULLABLE excepto llave foránea
   - Permite eliminar parcialmente registros incompletos

5. SOFT DELETES:
   - Implementados en: vehicles, drivers, fuel_logs, maintenance_logs
   - NO implementado en: vehicle_log (es la bitácora principal)
   - Permite recuperar datos eliminados

6. TIPOS DE DATOS:
   - Decimales: DECIMAL(10,2) para precisión monetaria
   - VARCHAR con límites específicos para validación
   - TIMESTAMPS sin indices innecesarios

FLUJO TÍPICO:
┌─────────────────────────────────────────────────────────────────┐
│ 1. Driver sale de operaciones con un Vehicle                    │
│    → Se crea registro en vehicle_log (kilometraje_salida)       │
│                                                                 │
│ 2. Si hay carga de combustible                                  │
│    → Se crea registro en fuel_logs                              │
│    → Se vincula a vehicle_log via fuel_log_id                   │
│                                                                 │
│ 3. Driver regresa                                               │
│    → Se actualiza vehicle_log (kilometraje_llegada)             │
│    → Se calcula distancia recorrida                             │
│                                                                 │
│ 4. Si hay mantenimiento próximo                                 │
│    → Se registra en maintenance_logs                            │
│    → Sistema alerta si está vencido                             │
└─────────────────────────────────────────────────────────────────┘

NOTAS IMPORTANTES:
- drivers_id en vehicle_log puede ser NULL (viajes sin conductor asignado)
- vehicles_id es OBLIGATORIO (siempre saber qué vehículo)
- fuel_log_id es NULL si no hay abastecimiento
- soft_deletes: usar ->withTrashed() en Eloquent para ver eliminados

*/

-- ============================================================================
-- CONSULTAS ÚTILES
-- ============================================================================

-- Ver últimos 10 viajes
-- SELECT * FROM vehicle_log ORDER BY fecha DESC LIMIT 10;

-- Ver viajes por vehículo en mes actual
-- SELECT * FROM vehicle_log WHERE vehicles_id = ? AND MONTH(fecha) = MONTH(NOW());

-- Ver combustible total gastado en mes
-- SELECT SUM(total_calculado) FROM fuel_logs WHERE MONTH(fecha) = MONTH(NOW());

-- Ver mantenimiento próximo (7 días)
-- SELECT * FROM maintenance_logs WHERE proxima_fecha BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY);

-- Ver conductores con licencia vencida
-- SELECT * FROM drivers WHERE fecha_vencimiento_licencia < NOW() AND activo = TRUE;

-- Distancia total recorrida por vehículo
-- SELECT vehicles_id, SUM(kilometraje_llegada - kilometraje_salida) as total_km 
-- FROM vehicle_log WHERE kilometraje_llegada IS NOT NULL GROUP BY vehicles_id;
