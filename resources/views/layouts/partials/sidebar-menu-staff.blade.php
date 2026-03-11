<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="fas fa-chart-line me-2"></i> Dashboard
</a>

<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">GESTION</small>
</div>
<a href="{{ route('livewire.vehicles') }}" class="nav-link {{ request()->routeIs('livewire.vehicles') ? 'active' : '' }}">
    <i class="fas fa-car me-2"></i> Vehiculos
</a>
<a href="{{ route('livewire.vehicle-brands') }}" class="nav-link {{ request()->routeIs('livewire.vehicle-brands') ? 'active' : '' }}">
    <i class="fas fa-tags me-2"></i> Marcas de Vehiculos
</a>
<a href="{{ route('livewire.drivers') }}" class="nav-link {{ request()->routeIs('livewire.drivers') ? 'active' : '' }}">
    <i class="fas fa-users me-2"></i> Conductores
</a>
<a href="{{ route('livewire.vehicle-assignments') }}" class="nav-link {{ request()->routeIs('livewire.vehicle-assignments') ? 'active' : '' }}">
    <i class="fas fa-exchange-alt me-2"></i> Asignacion de Vehiculos
</a>

<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">COMBUSTIBLE</small>
</div>
<a href="{{ route('livewire.fuel-logs') }}" class="nav-link {{ request()->routeIs('livewire.fuel-logs') ? 'active' : '' }}">
    <i class="fas fa-receipt me-2"></i> Vales de Combustible
</a>
<a href="{{ route('map.index') }}" class="nav-link {{ request()->routeIs('map.*') ? 'active' : '' }}">
    <i class="fas fa-map-marked-alt me-2"></i> Mapa en Tiempo Real
</a>

<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">MANTENIMIENTO</small>
</div>
<a href="{{ route('livewire.maintenance-alerts') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-alerts') ? 'active' : '' }}">
    <i class="fas fa-bell me-2"></i> Alertas de Mantenimiento
</a>
<a href="{{ route('livewire.maintenance-work-orders') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-work-orders') ? 'active' : '' }}">
    <i class="fas fa-file-signature me-2"></i> Ordenes de Trabajo
</a>
<a href="{{ route('livewire.maintenance-calendar') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-calendar') ? 'active' : '' }}">
    <i class="fas fa-calendar-alt me-2"></i> Calendario de Mantenimiento
</a>
<a href="{{ route('livewire.maintenance-appointments') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-appointments') ? 'active' : '' }}">
    <i class="fas fa-calendar-alt me-2"></i> Programacion
</a>
<a href="{{ route('livewire.maintenance-logs') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-logs') ? 'active' : '' }}">
    <i class="fas fa-tools me-2"></i> Historial Mantenimiento
</a>

<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">SISTEMA</small>
</div>
<a href="{{ route('livewire.users') }}" class="nav-link {{ request()->routeIs('livewire.users') ? 'active' : '' }}">
    <i class="fas fa-user me-2"></i> Usuarios
</a>
