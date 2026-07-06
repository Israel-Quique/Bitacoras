<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Control de Combustible y Mantenimiento')</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #003366;
            --secondary-color: #ffcc00;
            --accent-color: #00509d;
            --danger-color: #d62828;
            --warning-color: #ffcc00;
            --info-color: #00509d;
            --body-bg: #f5f8fc;
            --sidebar-bg: #003366;
            --sidebar-text: #f4f7fb;
            --heading-color: #003366;
            --text-color: #1f2d3d;
        }
        body { background-color: var(--body-bg); font-family: 'Open Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: var(--text-color); font-size: 1.06rem; }
        .navbar { background-color: var(--primary-color); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        .navbar .nav-link, .navbar .navbar-brand { color: #ecf0f1 !important; }
        .sidebar { background-color: var(--sidebar-bg); min-height: 100vh; padding-top: 14px; font-size: 0.93rem; }
        .sidebar a {
            color: var(--sidebar-text);
            padding: 9px 14px;
            display: block;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            line-height: 1.25;
            font-size: 0.92rem;
        }
        .sidebar button.menu-toggle {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
            color: var(--sidebar-text);
            padding: 9px 14px;
            display: block;
            border-left: 3px solid transparent;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            line-height: 1.25;
            font-size: 0.92rem;
        }
        .sidebar a:hover, .sidebar a.active { background-color: #0a4a86; color: #fff; border-left-color: var(--secondary-color); }
        .sidebar button.menu-toggle:hover,
        .sidebar button.menu-toggle.active {
            background-color: #0a4a86;
            color: #fff;
            border-left-color: var(--secondary-color);
        }
        .sidebar .submenu .nav-link {
            padding-left: 32px;
            font-size: 0.89rem;
        }
        .sidebar .menu-group small { font-size: 0.7rem; letter-spacing: 0.04em; }
        .card { border: none; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
        .stat-card { background-color: var(--accent-color); color: #fff; }
        .stat-card.success { background-color: var(--secondary-color); }
        .stat-card.danger { background-color: var(--danger-color); }
        .stat-card.warning { background-color: var(--warning-color); }
        .stat-value { font-size: 1.75rem; font-weight: 700; }
        .stat-label { font-size: 0.875rem; opacity: 0.8; }
        .table-responsive {
            border-radius: 8px;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }
        .table thead { background-color: #e5edf6; font-weight: 600; }
        .table tbody tr:nth-of-type(odd) { background-color: #f8f9fa; }
        .table th, .table td { font-size: 1.08rem; }
        .table-responsive .table { min-width: 760px; }
        .btn-icon { width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background-color: var(--accent-color); color: #fff; }
        .btn-icon:hover { background-color: #003f7d; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); color: #fff; }
        .btn-primary:hover { background-color: #00264d; border-color: #00264d; }
        .btn-secondary { background-color: var(--secondary-color); border-color: var(--secondary-color); color: #1f2937; }
        .btn-secondary:hover { background-color: #e0b300; border-color: #e0b300; color: #111827; }
        .alert { border-radius: 8px; border: none; }
        .main-content { padding: 15px; max-width: none; width: 100%; margin: 0; }
        .main-content.main-content-wide { max-width: none; width: 100%; padding-left: 15px; padding-right: 15px; }
        .main-content > .container-fluid { padding-left: 15px; padding-right: 15px; }
        .page-title { font-size: 2.35rem; font-weight: 700; color: var(--heading-color); margin-bottom: 30px; }
        @media (max-width: 992px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100% !important; min-height: auto; padding-top: 10px; }
            .sidebar .nav.flex-column { display: flex; flex-direction: row; flex-wrap: wrap; gap: 4px; padding: 0 8px 12px 8px; }
            .sidebar .nav.flex-column > a,
            .sidebar .nav.flex-column > button.menu-toggle { width: calc(50% - 2px); border-left: 0; border-radius: 6px; padding: 10px 12px; }
            .sidebar .nav.flex-column > div { width: 100%; margin-top: 12px !important; margin-bottom: 6px !important; padding-left: 4px !important; }
            .main-content { max-width: 100%; padding: 15px; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 15px; }
            .page-title { font-size: 1.5rem; }
            .stat-value { font-size: 1.5rem; }
            .sidebar .nav.flex-column > a,
            .sidebar .nav.flex-column > button.menu-toggle { width: 100%; }
            .btn, .form-control, .form-select { font-size: 1rem; }
            .card .card-header { font-size: 1rem; }
            .table th, .table td { font-size: 1.02rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
<div class="app-shell d-flex">
    <nav class="sidebar flex-shrink-0" style="width: 230px;">
        <div class="px-3 mb-4">
            <h5 class="text-white mb-0 fw-bold" style="letter-spacing:0.5px; font-size:1.25rem;">
                <i class="fas fa-gas-pump me-2"></i>VitacoraAGBO
            </h5>
            <small class="text-white-50">Control Empresarial</small>
        </div>

        <div class="nav flex-column">
            @include('layouts.partials.sidebar-menu-staff')
        </div>
    </nav>

    <div class="flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <div class="ms-auto d-flex align-items-center">
                    <span class="text-white me-3">
                        {{ auth()->user()->name }}
                        <span class="badge bg-info ms-2">{{ auth()->user()->role }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesion
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <div class="main-content view-flux {{ request()->routeIs('livewire.fuel-logs') || request()->routeIs('livewire.maintenance-calendar') ? 'main-content-wide' : '' }}">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-circle me-2"></i>Errores:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</div>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    (function () {
        function wrapTables(root) {
            const scope = root || document;
            scope.querySelectorAll('table.table').forEach(function (table) {
                if (table.closest('.table-responsive')) return;
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            wrapTables(document);
        });

        document.addEventListener('livewire:navigated', function () {
            wrapTables(document);
        });

        document.addEventListener('livewire:update', function () {
            wrapTables(document);
        });
    })();
</script>
@livewireScripts
@stack('scripts')
</body>
</html>
