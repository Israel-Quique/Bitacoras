@extends('layouts.app')

@section('title', 'Programación de Citas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-calendar-check me-2"></i>Programación de Citas
    </h1>
    @can('create', App\Models\MaintenanceAppointment::class)
    <a href="{{ route('maintenance-appointments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nueva Cita
    </a>
    @endcan
</div>

<div class="card">
    <div class="card-body p-0">
        @if($maintenanceAppointments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Vehículo</th>
                            <th>Conductor</th>
                            <th>Tipo de Mantenimiento</th>
                            <th>Fecha Programada</th>
                            <th>Estado</th>
                            <th>Tipo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($maintenanceAppointments as $appointment)
                        <tr>
                            <td>
                                <strong>{{ $appointment->vehicle->placa ?? 'N/A' }}</strong>
                            </td>
                            <td>{{ $appointment->driver->nombre ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $appointment->tipoMantenimiento->nombre ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                {{ $appointment->fecha_programada->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                @if($appointment->isOverdue())
                                    <span class="badge bg-danger">VENCIDA</span>
                                @elseif($appointment->estado === 'Completada')
                                    <span class="badge bg-success">COMPLETADA</span>
                                @elseif($appointment->estado === 'Cancelada')
                                    <span class="badge bg-dark">CANCELADA</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $appointment->estado }}</span>
                                @endif
                            </td>
                            <td>
                                @if($appointment->es_accidente)
                                    <span class="badge bg-danger-subtle text-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Accidente
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-dark">Mantenimiento</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('maintenance-appointments.show', $appointment) }}" class="btn btn-icon btn-sm btn-outline-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('update', $appointment)
                                <a href="{{ route('maintenance-appointments.edit', $appointment) }}" class="btn btn-icon btn-sm btn-outline-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete', $appointment)
                                <form action="{{ route('maintenance-appointments.destroy', $appointment) }}" method="POST" class="d-inline">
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
                {{ $maintenanceAppointments->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-inbox me-2" style="font-size: 2rem; opacity: 0.5;"></i>
                <p>No hay citas programadas</p>
            </div>
        @endif
    </div>
</div>
@endsection
