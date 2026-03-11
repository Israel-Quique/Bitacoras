@extends('layouts.app')

@section('title', 'Historial de Vales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-receipt me-2"></i>Vales de Combustible
    </h1>
    @can('create', App\Models\FuelLog::class)
    {{-- Corregido: La ruta debe ser la de crear vales, no vehículos --}}
    <a href="{{ route('fuel-logs.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Registrar Vale
    </a>
    @endcan
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        {{-- CAMBIO 1: Usar la variable correcta (plural y minúscula) --}}
        @if(isset($fuelLogs) && $fuelLogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Número Factura</th>
                            <th>Fecha Emisión</th>
                            <th>Estación</th>
                            <th>Cliente</th>
                            <th>Monto</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fuelLogs as $log)
                        <tr>
                            <td>{{ $log->numero_factura ?? '-' }}</td>
                            <td>{{ $log->fecha_emision ? $log->fecha_emision->format('d/m/Y') : '-' }}</td>
                            <td>{{ $log->gasStation->razon_social ?? $log->gasStation->nombre ?? 'N/A' }}</td>
                            <td>{{ $log->nombre_cliente ?? '-' }}</td>
                            <td class="fw-bold text-success">BOB{{ number_format($log->monto_total ?? 0, 2) }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('fuel-logs.show', $log) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('fuel-logs.edit', $log) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    
                                    <form action="{{ route('fuel-logs.destroy', $log) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta factura?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white">
                {{ $fuelLogs->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-gas-pump fa-3x mb-3 opacity-25"></i>
                <h5>No hay vales registrados</h5>
                <p>Aún no se han cargado movimientos de combustible.</p>
            </div>
        @endif
    </div>
</div>
@endsection