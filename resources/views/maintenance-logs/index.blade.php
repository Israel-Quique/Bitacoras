@extends('layouts.app')

@section('title', 'Historial de Mantenimientos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-tools me-2"></i>Mantenimientos de Vehiculo
    </h1>
    @can('create', App\Models\MaintenanceLog::class)
    <a href="{{ route('maintenance-logs.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Registrar Mantenimiento
    </a>
    @endcan
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if(isset($maintenanceLogs) && $maintenanceLogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Vehículo</th>
                            <th>Tipo de Servicio</th>
                            <th>Fecha Realizada</th>
                            <th>Kilometraje</th>
                            <th>Costo</th>
                            <th>Estado / Próximo</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($maintenanceLogs as $log)
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $log->vehicle->placa ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border">
                                    {{ $log->getTipoLegible() }}
                                </span>
                            </td>
                            <td>{{ $log->fecha->format('d/m/Y') }}</td>
                            <td>{{ number_format($log->kilometraje) }} km</td>
                            <td class="fw-bold">BOB{{ number_format($log->costo, 2) }}</td>
                            <td>
                                @if($log->isOverdue())
                                    <span class="badge bg-danger">VENCIDO</span>
                                @elseif($log->isUpcoming())
                                    <span class="badge bg-warning text-dark">PRÓXIMO</span>
                                @else
                                    <span class="badge bg-success">AL DÍA</span>
                                @endif
                                <div class="small text-muted mt-1">
                                    Sig: {{ $log->proxima_fecha ? $log->proxima_fecha->format('d/m/Y') : 'N/A' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('maintenance-logs.show', $log) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $log)
                                    <a href="{{ route('maintenance-logs.edit', $log) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endcan
                                    @can('delete', $log)
                                    <form action="{{ route('maintenance-logs.destroy', $log) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar registro?')">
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
            <div class="p-3">{{ $maintenanceLogs->links() }}</div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-wrench fa-3x mb-3 opacity-25"></i>
                <h5>Sin mantenimientos registrados</h5>
            </div>
        @endif
    </div>
</div>
@endsection
