@extends('layouts.app')

@section('title', 'Vehículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-car me-2"></i>Vehículos
    </h1>
    @can('create', App\Models\Vehicle::class)
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Vehículo
    </a>
    @endcan
</div>

<div class="card">
    <div class="card-body p-0">
        @if($vehicles->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Placa</th>
                            <th>Marca/Modelo</th>
                            <th>Tipo Combustible</th>
                            <th>Color</th>
                            <th>Año</th>
                            <th>Km Inicial</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                        <tr>
                            <td>
                                <strong>{{ $vehicle->placa }}</strong>
                            </td>
                            <td>
                                {{ $vehicle->marca }} {{ $vehicle->modelo }}
                            </td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($vehicle->tipo_combustible) }}</span>
                            </td>
                            <td>{{ $vehicle->color ?? '-' }}</td>
                            <td>{{ $vehicle->anio ?? '-' }}</td>
                            <td>{{ number_format((float) ($vehicle->kilometraje ?? 0), 2) }}</td>
                            <td>
                                @if($vehicle->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-icon btn-sm btn-outline-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                    @if(auth()->user()->role === 'conductor') Perfil @endif
                                </a>
                                @can('update', $vehicle)
                                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-icon btn-sm btn-outline-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('delete', $vehicle)
                                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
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
                {{ $vehicles->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-inbox me-2" style="font-size: 2rem; opacity: 0.5;"></i>
                <p>No hay vehículos registrados</p>
            </div>
        @endif
    </div>
</div>
@endsection
