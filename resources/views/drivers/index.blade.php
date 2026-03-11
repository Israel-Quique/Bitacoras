@extends('layouts.app')

@section('title', 'Gestión de Conductores')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0">Listado de Conductores</h1>
        @if(auth()->user()->role !== 'conductor')
        <a href="{{ route('drivers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Conductor
        </a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Licencia</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                        <tr>
                            <td>{{ $driver->nombre }}</td>
                            <td>{{ $driver->licencia }}</td>
                            <td>{{ $driver->telefono ?? 'N/A' }}</td>
                            <td>{{ $driver->email ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $driver->activo ? 'bg-success' : 'bg-danger' }}">
                                    {{ $driver->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('drivers.show', $driver) }}" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                    @if(auth()->user()->role === 'conductor') Perfil @endif
                                </a>
                                @if(auth()->user()->role !== 'conductor')
                                <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay conductores registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $drivers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection