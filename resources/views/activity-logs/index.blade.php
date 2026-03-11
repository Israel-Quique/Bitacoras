@extends('layouts.app')

@section('title', 'Bitácora de Vehículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-route me-2"></i>Bitácora de Recorridos
    </h1>
    @can('create', App\Models\VehicleLog::class)
    <a href="{{ route('vehicle-logs.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Registrar Viaje
    </a>
    @endcan
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        @if(isset($vehicleLogs) && $vehicleLogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Fecha</th>
                            <th>Vehículo</th>
                            <th>Ruta (Origen - Destino)</th>
                            <th>Kilometraje (Salida/Llegada)</th>
                            <th>Distancia</th>
                            <th>Combustible</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicleLogs as $log)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $log->log_date->format('d/m/Y') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="fas fa-car me-1"></i>{{ $log->vehicle->placa ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div class="small text-dark fw-medium">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $log->start_location }}
                                </div>
                                <div class="small text-muted">
                                    <i class="fas fa-flag-checkered text-dark me-1"></i>{{ $log->destination_location }}
                                </div>
                            </td>
                            <td>
                                <div class="small">S: {{ number_format($log->departure_mileage, 1) }} km</div>
                                <div class="small text-muted">LL: {{ number_format($log->arrival_mileage, 1) }} km</div>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    {{ number_format($log->total_distance_km, 1) }} km
                                </span>
                            </td>
                            <td>
                                @if($log->fuel_refill > 0)
                                    <span class="text-primary fw-bold">
                                        <i class="fas fa-gas-pump me-1"></i>{{ number_format($log->fuel_refill, 2) }} gal
                                    </span>
                                @else
                                    <span class="text-muted small">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('vehicle-logs.show', $log) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($log->signature_path)
                                        <span class="btn btn-sm btn-outline-secondary disabled">
                                            <i class="fas fa-signature"></i>
                                        </span>
                                    @endif
                                    @can('delete', $log)
                                    <form action="{{ route('vehicle-logs.destroy', $log) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este registro de bitácora?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                {{ $vehicleLogs->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-clipboard-list fa-3x mb-3 opacity-25"></i>
                <h5>No hay viajes registrados</h5>
                <p class="mb-0">Los recorridos de la flota aparecerán aquí.</p>
            </div>
        @endif
    </div>
</div>
@endsection