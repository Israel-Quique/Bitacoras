<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">PERFIL</small>
</div>
<a href="{{ route('livewire.vehicles') }}" class="nav-link {{ request()->routeIs('livewire.vehicles') ? 'active' : '' }}">
    <i class="fas fa-car me-2"></i> Vehiculos
</a>
<a href="{{ route('livewire.drivers') }}" class="nav-link {{ request()->routeIs('livewire.drivers') ? 'active' : '' }}">
    <i class="fas fa-users me-2"></i> Mi Perfil de Conductor
</a>

<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">OPERACION</small>
</div>
<a href="{{ route('livewire.fuel-logs') }}" class="nav-link {{ request()->routeIs('livewire.fuel-logs') ? 'active' : '' }}">
    <i class="fas fa-receipt me-2"></i> Vales de Combustible
</a>
<a href="{{ route('map.index') }}" class="nav-link {{ request()->routeIs('map.*') ? 'active' : '' }}">
    <i class="fas fa-map-marked-alt me-2"></i> Mapa en Tiempo Real
</a>
