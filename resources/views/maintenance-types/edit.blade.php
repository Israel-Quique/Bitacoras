@extends('layouts.app')

@section('title', isset($maintenanceType) ? 'Editar Tipo' : 'Nuevo Tipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-tools me-2"></i>{{ isset($maintenanceType) ? 'Modificar Tipo' : 'Configurar Nuevo Tipo' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($maintenanceType) ? route('maintenance-types.update', $maintenanceType) : route('maintenance-types.store') }}" method="POST">
                    @csrf
                    @if(isset($maintenanceType)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Servicio <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                               placeholder="Ej: Cambio de Aceite Motor" 
                               value="{{ old('nombre', $maintenanceType->nombre ?? '') }}" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Intervalo de Kilometraje (km) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="intervalo_km" class="form-control @error('intervalo_km') is-invalid @enderror" 
                                   value="{{ old('intervalo_km', $maintenanceType->intervalo_km ?? '') }}" required>
                            <span class="input-group-text">KM</span>
                        </div>
                        <div class="form-text">¿Cada cuántos kilómetros se debe realizar este servicio?</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Descripción / Notas</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $maintenanceType->descripcion ?? '') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('maintenance-types.index') }}" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>{{ isset($maintenanceType) ? 'Actualizar' : 'Guardar Tipo' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="alert alert-warning shadow-sm">
            <h6 class="fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Dato Importante</h6>
            <p class="small mb-0">Definir correctamente el <strong>Intervalo de Kilometraje</strong> ayudará a que el sistema calcule automáticamente cuándo le toca el próximo servicio al vehículo basándose en su uso real.</p>
        </div>
    </div>
</div>
@endsection