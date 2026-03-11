<div class="menu-group px-2 mt-3 mb-2">
    <small class="text-white-50 fw-bold">ADMINISTRACION</small>
</div>
<a href="{{ route('livewire.maintenance-types') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-types') ? 'active' : '' }}">
    <i class="fas fa-list me-2"></i> Tipos de Mantenimiento
</a>
<a href="{{ route('livewire.activity-logs') }}" class="nav-link {{ request()->routeIs('livewire.activity-logs') ? 'active' : '' }}">
    <i class="fas fa-history me-2"></i> Bitacora de Actividades
</a>
