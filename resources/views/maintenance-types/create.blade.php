@extends('layouts.app')

@section('title', 'Nuevo Tipo de Mantenimiento')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('maintenance-types.index') }}" class="btn btn-outline-secondary me-3">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0">
        <i class="fas fa-plus-circle me-2"></i>Nuevo Tipo de Mantenimiento
    </h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 text-primary">Información del Servicio</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('maintenance-types.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre del Mantenimiento <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" placeholder="Ej: Cambio de Aceite 10W40" value="{{ old('nombre') }}" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="intervalo_km" class="form-label fw-bold">Intervalo de Recurrencia (KM) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-tachometer-alt"></i></span>
                            <input type="number" class="form-control @error('intervalo_km') is-invalid @enderror" id="intervalo_km" name="intervalo_km" placeholder="5000" value="{{ old('intervalo_km') }}" required>
                            <span class="input-group-text">KM</span>
                        </div>
                        @error('intervalo_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-bold">Descripción / Detalles</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Guardar Registro</button>
                        <a href="{{ route('maintenance-types.index') }}" class="btn btn-light border px-4">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection