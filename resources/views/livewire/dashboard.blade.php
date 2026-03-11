<div>
    <div class="page-title mb-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard Operativo</h1>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Vehiculos Activos</div>
                            <div class="stat-value">{{ $totalVehicles }}</div>
                        </div>
                        <div style="font-size:2rem;opacity:.25;"><i class="fas fa-car"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Conductores Activos</div>
                            <div class="stat-value">{{ $totalDrivers }}</div>
                        </div>
                        <div style="font-size:2rem;opacity:.25;"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Vales (Facturas)</div>
                            <div class="stat-value">{{ $totalFuelInvoices }}</div>
                        </div>
                        <div style="font-size:2rem;opacity:.25;"><i class="fas fa-file-invoice"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card stat-card danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Asignaciones Activas</div>
                            <div class="stat-value">{{ $asignacionesActivas }}</div>
                        </div>
                        <div style="font-size:2rem;opacity:.25;"><i class="fas fa-link"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card"><div class="card-body">
                <div class="text-muted small">Litros Registrados</div>
                <div class="h4 fw-bold mb-0">{{ number_format($totalLitrosCombustible, 2) }} L</div>
            </div></div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card"><div class="card-body">
                <div class="text-muted small">Gasto Combustible</div>
                <div class="h4 fw-bold mb-0">BOB {{ number_format($totalFuelCost, 2) }}</div>
                <small class="text-muted">Ultimo mes: BOB {{ number_format($ultimoMesFuelLogs, 2) }}</small>
            </div></div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card"><div class="card-body">
                <div class="text-muted small">Promedio por Vale</div>
                <div class="h4 fw-bold mb-0">BOB {{ number_format($promedioPorVale, 2) }}</div>
                <small class="text-muted">Detalles registrados: {{ $totalFuelLogs }}</small>
            </div></div>
        </div>
        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card"><div class="card-body">
                <div class="text-muted small">Mantenimiento</div>
                <div class="h4 fw-bold mb-0">BOB {{ number_format($totalGastosMantenimiento, 2) }}</div>
                <small class="text-muted">Registros: {{ $totalMaintenanceLogs }} | Promedio: BOB {{ number_format($promedioPorMantenimiento, 2) }}</small><br>
                <small class="text-danger">Alertas pendientes: {{ $pendingMaintenanceAlerts }}</small>
            </div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Ultimas Facturas</h5>
                    <a href="{{ route('livewire.fuel-logs') }}" class="btn btn-sm btn-primary">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Nro</th><th>Fecha</th><th>Cliente</th><th>Total</th></tr></thead>
                            <tbody>
                                @forelse($ultimasFacturas as $factura)
                                <tr>
                                    <td>{{ $factura->numero_factura }}</td>
                                    <td>{{ optional($factura->fecha_emision)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $factura->nombre_cliente }}</td>
                                    <td>BOB {{ number_format((float) $factura->monto_total, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No hay facturas registradas</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-fire text-danger me-2"></i>Vehiculos con Mayor Consumo</h5>
                    <a href="{{ route('livewire.vehicles') }}" class="btn btn-sm btn-primary">Ver vehiculos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Vehiculo</th><th>Galones/Litros</th><th>Detalle</th></tr></thead>
                            <tbody>
                                @forelse($vehiculosMayorConsumo as $item)
                                <tr>
                                    <td><strong>{{ $item->placa }}</strong><br><small class="text-muted">{{ $item->marca }} {{ $item->modelo }}</small></td>
                                    <td>{{ number_format((float) $item->total_galones, 2) }}</td>
                                    <td><span class="badge bg-light text-dark">Top 30 dias</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Sin datos de consumo</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-check text-warning me-2"></i>Mantenimientos Proximos</h5>
                    <a href="{{ route('livewire.maintenance-logs') }}" class="btn btn-sm btn-primary">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Vehiculo</th><th>Tipo</th><th>Fecha</th></tr></thead>
                            <tbody>
                                @forelse($upcomingMaintenance as $manto)
                                <tr>
                                    <td>{{ $manto->vehicle->placa ?? 'N/A' }}</td>
                                    <td>{{ $manto->tipo }}</td>
                                    <td>{{ optional($manto->proxima_fecha)->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No hay mantenimientos proximos</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bell text-danger me-2"></i>Alertas de Mantenimiento</h5>
                    <div class="text-muted small">Preventivo / Programado</div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Vehiculo</th><th>Tipo</th><th>Mensaje</th></tr></thead>
                            <tbody>
                                @forelse($maintenanceAlerts as $alert)
                                <tr>
                                    <td>{{ $alert->vehicle?->placa ?? 'N/A' }}</td>
                                    <td>{{ $alert->tipo }}</td>
                                    <td>{{ $alert->mensaje }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Sin alertas pendientes</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Combustible por Mes</h5>
                    <div class="text-muted small">Ultimos 6 meses</div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Mes</th><th>Total</th></tr></thead>
                            <tbody>
                                @forelse($fuelByMonth as $row)
                                <tr>
                                    <td>{{ str_pad((string) $row->mes, 2, '0', STR_PAD_LEFT) }}/{{ $row->anio }}</td>
                                    <td>BOB {{ number_format((float) $row->total, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" class="text-center text-muted py-4">Sin datos mensuales</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Ultimas Actividades</h5>
            <a href="{{ route('livewire.activity-logs') }}" class="btn btn-sm btn-primary">Bitacora completa</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Usuario</th><th>Accion</th><th>Modelo</th><th>Fecha</th></tr></thead>
                    <tbody>
                        @forelse($ultimasActividades as $activity)
                        <tr>
                            <td>{{ $activity->user->name ?? 'Sistema' }}</td>
                            <td>{{ $activity->action }}</td>
                            <td>{{ $activity->model }}</td>
                            <td>{{ optional($activity->fecha)->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No hay actividades registradas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
