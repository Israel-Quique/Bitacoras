@extends('layouts.app')

@section('title', 'Tipos de Mantenimiento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-cogs me-2"></i>Configuración de Mantenimientos
    </h1>
    @can('create', App\Models\MaintenanceType::class)
    <a href="{{ route('maintenance-types.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Tipo
    </a>
    @endcan
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($maintenanceTypes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre del Servicio</th>
                            <th>Intervalo Sugerido</th>
                            <th>Descripción</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($maintenanceTypes as $type)
                        <tr>
                            <td><strong>{{ $type->nombre }}</strong></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="fas fa-road me-1"></i>{{ number_format($type->intervalo_km) }} km
                                </span>
                            </td>
                            <td><small class="text-muted">{{ Str::limit($type->descripcion, 50) ?? '-' }}</small></td>
                            <td class="text-center">
                                @can('update', $type)
                                <a href="{{ route('maintenance-types.edit', $type) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                
                                @can('delete', $type)
                                <form action="{{ route('maintenance-types.destroy', $type) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este tipo?')">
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
            <div class="p-3 border-top">
                {{ $maintenanceTypes->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <p>No hay tipos de mantenimiento configurados.</p>
            </div>
        @endif
    </div>
</div>
@endsection