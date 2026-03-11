# 🔐 Credenciales de Acceso - Vitácora AGBO

## ✅ Credenciales Válidas

### Usuario Admin
```
Email:       admin@vitacora.com
Contraseña:  admin123
Rol:         admin (Administrador)
```

### Usuario Demo (Opcional)
```
Email:       demo@vitacora.com
Contraseña:  demo123
Rol:         user (Usuario regular)
```

---

## 🌐 Acceso a la Aplicación

### URL de Login
```
http://localhost:8000/login
```

### URLs Disponibles (Después de Login)

| Sección | URL |
|---------|-----|
| 🏠 Dashboard | `http://localhost:8000/dashboard` |
| 🚗 Gestión de Vehículos | `http://localhost:8000/livewire/vehicles` |
| 👨‍💼 Gestión de Conductores | `http://localhost:8000/livewire/drivers` |
| 📝 Bitácora de Viajes | `http://localhost:8000/livewire/vehicle-logs` |
| ⛽ Registros de Combustible | `http://localhost:8000/livewire/fuel-logs` |
| 🔧 Mantenimiento | `http://localhost:8000/livewire/maintenance-logs` |

---

## 🚀 Paso a Paso para Acceder

### 1. **Verificar que el servidor está corriendo**
```bash
# En terminal, desde el directorio del proyecto:
php artisan serve

# Deberías ver algo como:
# Started Laravel development server: http://127.0.0.1:8000
```

### 2. **Abrir el navegador**
- Dirígete a: `http://localhost:8000/login`

### 3. **Ingresar credenciales**
- **Email**: `admin@vitacora.com`
- **Contraseña**: `admin123`

### 4. **Hacer clic en "Log in"**

### 5. **¡Acceso concedido!**
- Serás redirigido al dashboard
- Desde allí puedes acceder a todas las funciones

---

## ✨ Funcionalidades Principales

Una vez ingresado, tendrás acceso a:

### 🚗 **Vehículos**
- Crear, editar y eliminar vehículos
- Registrar marca, modelo, placa
- Deactivar/activar vehículos

### 👨‍💼 **Conductores**
- Gestión completa de conductores
- Vincular con usuarios del sistema
- Controlar vencimiento de licencias

### 📝 **Bitácora**
- Registrar salidas y llegadas de vehículos
- Asignar conductores a viajes
- Calcular distancias automáticamente

### ⛽ **Combustible**
- Registrar cargas de combustible
- Cálculo automático de costos
- Seguimiento de rendimiento

### 🔧 **Mantenimiento**
- Programar servicios de mantenimiento
- Alertas de servicios próximos
- Control de vencimiento

### 📊 **Dashboard**
- Resumen estadístico
- Últimos registros
- Procheduleds próximos

---

## 🐛 Solución de Problemas

### Error: "Las credenciales no coinciden"
- Verifica que escribiste bien:
  - Email: `admin@vitacora.com` (sin espacios)
  - Contraseña: `admin123` (sin espacios)
- Asegúrate de que el servidor MySQL está corriendo
- Verifica la conexión en `.env`

### Error: "No se puede conectar a la base de datos"
```bash
# Verifica que MySQL está corriendo
# En Windows, busca "MySQL Server 8.0" en servicios

# O reinicia el servidor:
php artisan migrate:refresh
php artisan db:seed
```

### Página en blanco o error 500
```bash
# Limpia caché y logs:
php artisan cache:clear
php artisan config:clear

# Regenera key:
php artisan key:generate
```

### Assets CSS/JS no cargan
```bash
# Compila los assets:
npm install
npm run build

# O en desarrollo:
npm run dev
```

---

## 📱 Interfaz y Navegación

### Barra de Navegación Superior
- 🏠 **Dashboard** - Acceso directo al inicio
- 🚗 **Vehículos** - Gestión de vehículos
- 👨‍💼 **Conductores** - Gestión de conductores
- 📝 **Bitácora** - Registros de viajes
- ⛽ **Combustible** - Registros de combustible
- 🔧 **Mantenimiento** - Servicios de mantenimiento
- 👤 **Usuario** - Menú de perfil (esquina superior derecha)

### Componentes en cada Sección
- **Formulario** - Crear o editar registros
- **Tabla** - Listar registros con paginación
- **Botones de Acción** - Editar, Eliminar
- **Mensajes de Confirmación** - Flash messages de éxito

---

## 🔄 Flujo de Uso Típico

### Día típico de operaciones:

1. **Mañana - Preparar vehículos**
   - Ir a Vehículos
   - Verificar estado de vehículos
   - Asignar mantenimiento si es necesario

2. **Durante el día - Registrar viajes**
   - Ir a Bitácora
   - Crear nuevo viaje
   - Seleccionar vehículo y conductor
   - Ingresar origen y destino
   - Guardar

3. **Carga de combustible**
   - Ir a Combustible
   - Registrar galones y costo
   - El total se calcula automáticamente

4. **Cierre de día - Revisar estadísticas**
   - Ir a Dashboard
   - Ver resumen de la jornada
   - Revisar próximo mantenimiento

---

## 📞 Información de Conexión

### Bases de Datos
- **Base de Datos**: `VitacoraAGBC`
- **Host**: `127.0.0.1`
- **Puerto**: `3306`
- **Usuario DB**: `root`
- **Contraseña DB**: `CH1MU3L0`

### Servidor Web
- **Host**: `127.0.0.1`
- **Puerto**: `8000`
- **URL**: `http://localhost:8000`

### Base de Datos de Desarrollo
- **Tablas**: 16
- **Motor**: MySQL/MariaDB 12.2.2
- **Encoding**: UTF8MB4

---

## 🎯 Tips y Trucos

### Crear múltiples registros rápido
- Después de crear un registro, el formulario se limpia automáticamente
- Haz clic nuevamente para crear otro

### Editar registros
- Busca el registro en la tabla
- Haz clic en "Editar"
- El formulario se autocompletará
- Realiza cambios y haz clic en "Actualizar"

### Eliminar registros
- Haz clic en "Eliminar"
- Se pedirá confirmación
- Los registros se eliminan lógicamente (soft delete)

### Paginación
- Cada tabla muestra 10 registros por página
- Navega entre páginas en el pie de página

### Búsqueda
- Usa el navegador (Ctrl+F) para buscar en la tabla
- O crea filtros más adelante

---

## ⚠️ Notas Importantes

- **Soft Deletes**: Los registros eliminados no se borran, solo se marcan como eliminados
- **Validación**: Todos los campos obligatorios están validados
- **Únicas**: Email del usuario y placa del vehículo deben ser únicas
- **Reactivo**: Usa Livewire para actualizaciones sin recargar la página

---

**Última actualización: 25 de febrero de 2026**

¿Preguntas o problemas? Revisa la documentación completa en `README_LIVEWIRE.md` o `MIGRACION_LIVEWIRE.md`
