@extends('layouts.app')

@section('title', 'Detalle del Conductor - ' . $driver->nombre)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary me-3 shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="page-title mb-0">{{ $driver->nombre }}</h1>
        </div>
        <div>
            @can('update', $driver)
            <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-warning text-white shadow-sm">
                <i class="fas fa-edit me-2"></i>Editar Datos
            </a>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-light"></i>
                    </div>
                    <h4 class="fw-bold">{{ $driver->nombre }}</h4>
                    <span class="badge {{ $driver->activo ? 'bg-success' : 'bg-danger' }} rounded-pill mb-3">
                        {{ $driver->activo ? 'Cuenta Activa' : 'Cuenta Inactiva' }}
                    </span>
                    <hr class="opacity-10">
                    <div class="text-start">
                        <p class="mb-2 text-muted small uppercase fw-bold">Contacto</p>
                        <p class="mb-1"><strong><i class="fas fa-envelope me-2 text-muted"></i></strong> {{ $driver->email ?? 'Sin correo' }}</p>
                        <p class="mb-0"><strong><i class="fas fa-phone me-2 text-muted"></i></strong> {{ $driver->telefono ?? 'Sin teléfono' }}</p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 border-start border-4 {{ ($daysUntilExpiration ?? 0) <= 0 ? 'border-danger' : 'border-success' }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold small text-muted text-uppercase mb-3">Documentación</h5>
                    <p class="mb-1"><strong>Licencia:</strong> {{ $driver->licencia }}</p>
                    <p class="mb-1"><strong>Tipo:</strong> <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $driver->tipo_licencia ?? 'N/A' }}</span></p>
                    
                    @if($driver->fecha_vencimiento_licencia)
                        <p class="mb-1"><strong>Estado:</strong> 
                            <span class="{{ ($daysUntilExpiration ?? 0) <= 0 ? 'text-danger' : 'text-success' }} fw-bold">
                                {{ ($daysUntilExpiration ?? 0) <= 0 ? 'Vencida' : 'Vigente' }}
                            </span>
                        </p>
                        <p class="mb-0"><strong>Vence el:</strong> {{ $driver->fecha_vencimiento_licencia->format('d/m/Y') }}</p>
                        <small class="text-muted italic">
                            ({{ $daysUntilExpiration > 0 ? 'Faltan ' . $daysUntilExpiration . ' días' : 'Venció hace ' . abs($daysUntilExpiration) . ' días' }})
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-receipt me-2"></i>Historial de Consumo</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Fecha</th>
                                    <th>Vale #</th>
                                    <th>Vehículo</th>
                                    <th>Monto</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fuelLogs as $log)
                                <tr>
                                    <td class="ps-3">{{ $log->fecha->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $log->numero_vale }}</span></td>
                                    <td class="fw-bold">{{ $log->vehicle->placa ?? 'N/A' }}</td>
                                    <td class="text-success fw-bold">${{ number_format($log->total_calculado ?? $log->monto, 2) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('fuel-logs.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="p-5 text-center text-muted">
                                        <i class="fas fa-gas-pump fa-2x mb-2 opacity-25"></i>
                                        <p class="mb-0">Este conductor aún no tiene vales registrados.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($fuelLogs->hasPages())
                <div class="card-footer bg-white">
                    {{ $fuelLogs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection