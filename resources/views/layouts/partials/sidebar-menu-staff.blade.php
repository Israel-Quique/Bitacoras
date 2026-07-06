@php
    $defaults = [
        'otros' => request()->routeIs([
            'livewire.vehicles',
            'livewire.vehicle-brands',
            'livewire.vehicle-assignments',
            'livewire.users',
        ]),
        'bitacoras' => request()->routeIs([
            'dashboard',
            'livewire.drivers',
            'livewire.vehicle-logs',
            'map.*',
            'livewire.activity-logs',
        ]),
        'mantenimiento' => request()->routeIs([
            'livewire.maintenance-alerts',
            'livewire.maintenance-work-orders',
            'livewire.maintenance-calendar',
            'livewire.maintenance-appointments',
            'livewire.maintenance-logs',
            'livewire.maintenance-types',
        ]),
        'vales' => request()->routeIs([
            'livewire.fuel-logs',
        ]),
    ];
@endphp

<div
    x-data="{
        storageKey: 'vitacora_sidebar_menu_state',
        open: @js($defaults),
        init() {
            try {
                const saved = JSON.parse(localStorage.getItem(this.storageKey) || '{}');
                this.open = { ...this.open, ...saved };
            } catch (_) {}

            this.enforceActive();
            this.persist();
        },
        persist() {
            try {
                localStorage.setItem(this.storageKey, JSON.stringify(this.open));
            } catch (_) {}
        },
        toggle(key) {
            this.open[key] = !this.open[key];
            this.persist();
        },
        enforceActive() {
            if (this.$el.querySelector('#menuOtros .nav-link.active')) this.open.otros = true;
            if (this.$el.querySelector('#menuBitacoras .nav-link.active')) this.open.bitacoras = true;
            if (this.$el.querySelector('#menuMantenimiento .nav-link.active')) this.open.mantenimiento = true;
            if (this.$el.querySelector('#menuVales .nav-link.active')) this.open.vales = true;
        }
    }"
>
    <div class="menu-group px-2 mt-1 mb-2">
        <small class="text-white-50 fw-bold">OTROS</small>
    </div>
    <button class="menu-toggle" type="button" @click="toggle('otros')" :class="{ 'active': open.otros }" :aria-expanded="open.otros ? 'true' : 'false'" aria-controls="menuOtros">
        <i class="fas fa-layer-group me-2"></i> Otros
        <i class="fas fa-chevron-down float-end mt-1" :class="{ 'fa-rotate-180': open.otros }"></i>
    </button>
    <div id="menuOtros" class="submenu" x-show="open.otros">
        <a href="{{ route('livewire.vehicles') }}" class="nav-link {{ request()->routeIs('livewire.vehicles') ? 'active' : '' }}">
            <i class="fas fa-car me-2"></i> Vehiculos
        </a>
        <a href="{{ route('livewire.vehicle-brands') }}" class="nav-link {{ request()->routeIs('livewire.vehicle-brands') ? 'active' : '' }}">
            <i class="fas fa-tags me-2"></i> Marcas de Vehiculos
        </a>
        <a href="{{ route('livewire.vehicle-assignments') }}" class="nav-link {{ request()->routeIs('livewire.vehicle-assignments') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt me-2"></i> Asignaciones
        </a>
        <a href="{{ route('livewire.users') }}" class="nav-link {{ request()->routeIs('livewire.users') ? 'active' : '' }}">
            <i class="fas fa-user me-2"></i> Usuarios
        </a>
    </div>

    <div class="menu-group px-2 mt-3 mb-2">
        <small class="text-white-50 fw-bold">BITACORAS</small>
    </div>
    <button class="menu-toggle" type="button" @click="toggle('bitacoras')" :class="{ 'active': open.bitacoras }" :aria-expanded="open.bitacoras ? 'true' : 'false'" aria-controls="menuBitacoras">
        <i class="fas fa-book-open me-2"></i> Bitacoras
        <i class="fas fa-chevron-down float-end mt-1" :class="{ 'fa-rotate-180': open.bitacoras }"></i>
    </button>
    <div id="menuBitacoras" class="submenu" x-show="open.bitacoras">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line me-2"></i> Dashboard
        </a>
        <a href="{{ route('livewire.drivers') }}" class="nav-link {{ request()->routeIs('livewire.drivers') ? 'active' : '' }}">
            <i class="fas fa-users me-2"></i> Conductores
        </a>
        <a href="{{ route('livewire.vehicle-logs') }}" class="nav-link {{ request()->routeIs('livewire.vehicle-logs') ? 'active' : '' }}">
            <i class="fas fa-clipboard-list me-2"></i> Bitacora General
        </a>
        <a href="{{ route('map.index') }}" class="nav-link {{ request()->routeIs('map.*') ? 'active' : '' }}">
            <i class="fas fa-map-marked-alt me-2"></i> Mapa en Tiempo Real
        </a>
        <a href="{{ route('livewire.activity-logs') }}" class="nav-link {{ request()->routeIs('livewire.activity-logs') ? 'active' : '' }}">
            <i class="fas fa-history me-2"></i> Bitacora de Actividades
        </a>
    </div>

    <div class="menu-group px-2 mt-3 mb-2">
        <small class="text-white-50 fw-bold">MANTENIMIENTO</small>
    </div>
    <button class="menu-toggle" type="button" @click="toggle('mantenimiento')" :class="{ 'active': open.mantenimiento }" :aria-expanded="open.mantenimiento ? 'true' : 'false'" aria-controls="menuMantenimiento">
        <i class="fas fa-tools me-2"></i> Mantenimiento
        <i class="fas fa-chevron-down float-end mt-1" :class="{ 'fa-rotate-180': open.mantenimiento }"></i>
    </button>
    <div id="menuMantenimiento" class="submenu" x-show="open.mantenimiento">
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
            <i class="fas fa-calendar-check me-2"></i> Programacion
        </a>
        <a href="{{ route('livewire.maintenance-logs') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-logs') ? 'active' : '' }}">
            <i class="fas fa-clipboard-check me-2"></i> Historial Mantenimiento
        </a>
        <a href="{{ route('livewire.maintenance-types') }}" class="nav-link {{ request()->routeIs('livewire.maintenance-types') ? 'active' : '' }}">
            <i class="fas fa-list me-2"></i> Tipos de Mantenimiento
        </a>
    </div>

    <div class="menu-group px-2 mt-3 mb-2">
        <small class="text-white-50 fw-bold">VALES DE COMBUSTIBLE</small>
    </div>
    <button class="menu-toggle" type="button" @click="toggle('vales')" :class="{ 'active': open.vales }" :aria-expanded="open.vales ? 'true' : 'false'" aria-controls="menuVales">
        <i class="fas fa-receipt me-2"></i> Vales de Combustible
        <i class="fas fa-chevron-down float-end mt-1" :class="{ 'fa-rotate-180': open.vales }"></i>
    </button>
    <div id="menuVales" class="submenu" x-show="open.vales">
        <a href="{{ route('livewire.fuel-logs') }}" class="nav-link {{ request()->routeIs('livewire.fuel-logs') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar me-2"></i> Registro de Vales de Combustible
        </a>
    </div>
</div>
