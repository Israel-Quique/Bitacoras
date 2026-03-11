@extends('layouts.app')

@section('title', 'Mantenimiento - ' . ($maintenanceLog->vehicle->placa ?? 'Detalle'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-tools me-2 text-primary"></i>Mantenimiento #{{ $maintenanceLog->id }}
    </h1>
    <div>
        <a href="{{ route('maintenance-logs.index') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
        @can('update', $maintenanceLog)
        <a href="{{ route('maintenance-logs.edit', $maintenanceLog) }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i>Editar Registro
        </a>
        @endcan
    </div>
</div>

<div class="row mb-4">
    {{-- Tarjeta 1: Datos del Vehículo --}}
    <div class="col-lg-4 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title mb-3 text-muted uppercase small fw-bold">Vehículo Relacionado</h6>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary-subtle p-3 rounded me-3">
                        <i class="fas fa-car fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">{{ $maintenanceLog->vehicle->placa }}</h5>
                        <span class="text-muted">{{ $maintenanceLog->vehicle->marca }} {{ $maintenanceLog->vehicle->modelo }}</span>
                    </div>
                </div>
                <p class="mb-1 small"><strong>Kilometraje al momento:</strong> {{ number_format($maintenanceLog->kilometraje) }} km</p>
                <p class="mb-0 small"><strong>Taller:</strong> {{ $maintenanceLog->taller ?? 'No especificado' }}</p>
            </div>
        </div>
    </div>

    {{-- Tarjeta 2: Detalles del Servicio --}}
    <div class="col-lg-4 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title mb-3 text-muted uppercase small fw-bold">Detalles del Servicio</h6>
                <p class="mb-2">
                    <strong>Tipo:</strong><br>
                    <span class="badge bg-secondary-subtle text-dark border">{{ $maintenanceLog->getTipoLegible() }}</span>
                </p>
                <p class="mb-2">
                    <strong>Fecha Realizada:</strong><br>
                    <span class="text-dark">{{ $maintenanceLog->fecha->format('d/m/Y') }}</span>
                </p>
                <p class="mb-0">
                    <strong>Costo Total:</strong><br>
                    <span class="h4 fw-bold text-success">BOB{{ number_format($maintenanceLog->costo, 2) }}</span>
                </p>
            </div>
        </div>
    </div>

    {{-- Tarjeta 3: Estado y Próxima Cita --}}
    <div class="col-lg-4 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title mb-3 text-muted uppercase small fw-bold">Estado de Vigencia</h6>
                <div class="mb-3">
                    <strong>Estado Actual:</strong><br>
                    @switch($maintenanceLog->status)
                        @case('vencido')
                            <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Vencido</span>
                            @break
                        @case('proximo')
                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Próximo</span>
                            @break
                        @default
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Al Día / Completado</span>
                    @endswitch
                </div>
                <p class="mb-0">
                    <strong>Próximo Mantenimiento:</strong><br>
                    @if($maintenanceLog->proxima_fecha)
                        <span class="fw-bold {{ $maintenanceLog->isOverdue() ? 'text-danger' : 'text-primary' }}">
                            {{ $maintenanceLog->proxima_fecha->format('d/m/Y') }}
                        </span>
                        <small class="d-block text-muted">({{ now()->diffForHumans($maintenanceLog->proxima_fecha, true) }} restantes)</small>
                    @else
                        <span class="text-muted italic small">No programado</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-align-left me-2 text-muted"></i>Descripción del Trabajo
            </div>
            <div class="card-body">
                <p class="card-text text-dark">
                    {{ $maintenanceLog->descripcion ?: 'Sin descripción detallada.' }}
                </p>
                @if($maintenanceLog->observaciones)
                    <hr>
                    <h6 class="small fw-bold text-muted">Observaciones Adicionales:</h6>
                    <p class="small text-muted mb-0">{{ $maintenanceLog->observaciones }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-paperclip me-2 text-muted"></i>Comprobante
            </div>
            <div class="card-body text-center py-4">
                @if($maintenanceLog->comprobante)
                    <i class="fas fa-file-invoice-dollar fa-3x text-primary mb-3"></i>
                    <p class="small">Existe un comprobante registrado.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary">Ver Documento</a>
                @else
                    <i class="fas fa-file-excel fa-3x text-light mb-3"></i>
                    <p class="text-muted small">No se adjuntó comprobante digital.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection