@extends('layouts.app')

@section('title', 'Vehículo - ' . $vehicle->placa)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-car me-2"></i>{{ $vehicle->placa }}
    </h1>
    @can('update', $vehicle)
    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary">
        <i class="fas fa-edit me-2"></i>Editar
    </a>
    @endcan
</div>

<!-- Información del Vehículo -->
<div class="row mb-4">
    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Información General</h6>
                <p class="mb-2">
                    <strong>Marca/Modelo:</strong><br>
                    {{ $vehicle->marca }} {{ $vehicle->modelo }}
                </p>
                <p class="mb-2">
                    <strong>Tipo Combustible:</strong><br>
                    <span class="badge bg-info">{{ ucfirst($vehicle->tipo_combustible) }}</span>
                </p>
                <p class="mb-2">
                    <strong>Color:</strong><br>
                    {{ $vehicle->color ?? '-' }}
                </p>
                <p class="mb-0">
                    <strong>Año:</strong><br>
                    {{ $vehicle->anio ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Estadísticas</h6>
                <p class="mb-2">
                    <strong>Kilometraje Actual:</strong><br>
                    <span class="h5 text-primary">{{ number_format($vehicle->getCurrentKilometrage()) }} km</span>
                </p>
                <p class="mb-2">
                    <strong>Total Vales:</strong><br>
                    {{ $vehicle->fuelLogs()->count() }}
                </p>
                <p class="mb-0">
                    <strong>Total Mantenimientos:</strong><br>
                    {{ $vehicle->maintenanceLogs()->count() }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Estado</h6>
                <p class="mb-2">
                    <strong>Estado Vehículo:</strong><br>
                    @if($vehicle->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </p>
                @if($nextMaintenance)
                <p class="mb-0">
                    <strong>Próximo Mantenimiento:</strong><br>
                    <span class="badge bg-warning">{{ $nextMaintenance->proxima_fecha->format('d/m/Y') }}</span>
                </p>
                @else
                <p class="mb-0">
                    <strong>Próximo Mantenimiento:</strong><br>
                    <span class="text-muted">Sin programar</span>
                </p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Registros de Combustible -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-receipt me-2"></i>Registros de Combustible
                </h5>
                @can('create', App\Models\FuelLog::class)
                <a href="{{ route('fuel-logs.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i>Nuevo Vale
                </a>
                @endcan
            </div>
            <div class="card-body p-0">
                @if($fuelLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Gasolinera</th>
                                    <th>Galones</th>
                                    <th>Precio/Galón</th>
                                    <th>Total</th>
                                    <th>Kilometraje</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fuelLogs as $log)
                                <tr>
                                    <td>{{ optional($log->invoice?->fecha_emision)->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td>{{ $log->gasStation->razon_social ?? $log->gasStation->nombre ?? '-' }}</td>
                                    <td>{{ number_format($log->galones, 2) }}</td>
                                    <td>${{ number_format($log->precio_galon, 2) }}</td>
                                    <td><strong>${{ number_format($log->total_calculado, 2) }}</strong></td>
                                    <td>{{ number_format((float) ($log->vehicleLog?->kilometraje_llegada ?? $log->vehicleLog?->kilometraje_salida ?? 0)) }} km</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center p-3">
                        {{ $fuelLogs->links() }}
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-inbox me-2" style="font-size: 1.5rem; opacity: 0.5;"></i>
                        <p class="mb-0">No hay registros de combustible</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Registros de Mantenimiento -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-tools me-2"></i>Registros de Mantenimiento
                </h5>
                @can('create', App\Models\MaintenanceLog::class)
                <a href="{{ route('maintenance-logs.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i>Nuevo Mantenimiento
                </a>
                @endcan
            </div>
            <div class="card-body p-0">
                @if($maintenanceLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Taller</th>
                                    <th>Costo</th>
                                    <th>Próxima Fecha</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenanceLogs as $log)
                                <tr>
                                    <td>{{ $log->fecha->format('d/m/Y H:i') }}</td>
                                    <td>{{ $log->getTipoLegible() }}</td>
                                    <td>{{ $log->taller ?? '-' }}</td>
                                    <td><strong>${{ number_format($log->costo, 2) }}</strong></td>
                                    <td>{{ $log->proxima_fecha ? $log->proxima_fecha->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        @switch($log->getStatusAttribute())
                                            @case('vencido')
                                                <span class="badge bg-danger">Vencido</span>
                                                @break
                                            @case('proximo')
                                                <span class="badge bg-warning">Próximo</span>
                                                @break
                                            @case('pendiente')
                                                <span class="badge bg-info">Pendiente</span>
                                                @break
                                            @default
                                                <span class="badge bg-success">Completado</span>
                                        @endswitch
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center p-3">
                        {{ $maintenanceLogs->links() }}
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-inbox me-2" style="font-size: 1.5rem; opacity: 0.5;"></i>
                        <p class="mb-0">No hay registros de mantenimiento</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
