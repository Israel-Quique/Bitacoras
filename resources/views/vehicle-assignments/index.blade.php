@extends('layouts.app')

@section('title', 'Asignación de Vehículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-link me-2"></i>Asignación de Vehículos
    </h1>
    @can('create', App\Models\VehicleAssignment::class)
    <a href="{{ route('vehicle-assignments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nueva Asignación
    </a>
    @endcan
</div>

<div class="card">
    <div class="card-body p-0">
        @if($vehicleAssignments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Vehículo</th>
                            <th>Conductor</th>
                            <th>Tipo de Asignación</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicleAssignments as $assignment)
                        <tr>
                            <td>
                                <strong>{{ $assignment->vehicle->placa ?? 'N/A' }}</strong>
                                <br>
                                <span class="text-muted small">{{ $assignment->vehicle->marca }} {{ $assignment->vehicle->modelo }}</span>
                            </td>
                            <td>{{ $assignment->driver->nombre ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($assignment->tipo_asignacion) }}</span>
                            </td>
                            <td>{{ $assignment->fecha_inicio->format('d/m/Y') }}</td>
                            <td>
                                @if($assignment->fecha_fin)
                                    {{ $assignment->fecha_fin->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($assignment->isActive())
                                    <span class="badge bg-success">Activa</span>
                                @else
                                    <span class="badge bg-secondary">Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vehicle-assignments.show', $assignment) }}" class="btn btn-icon btn-sm btn-outline-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('update', $assignment)
                                <a href="{{ route('vehicle-assignments.edit', $assignment) }}" class="btn btn-icon btn-sm btn-outline-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete', $assignment)
                                <form action="{{ route('vehicle-assignments.destroy', $assignment) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Está seguro?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $vehicleAssignments->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-inbox me-2" style="font-size: 2rem; opacity: 0.5;"></i>
                <p>No hay asignaciones registradas</p>
            </div>
        @endif
    </div>
</div>
@endsection
