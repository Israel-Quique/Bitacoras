@extends('layouts.app')

@section('title', isset($vehicle) ? 'Editar Vehiculo' : 'Nuevo Vehiculo')

@section('content')
<div class="page-title mb-4">
    @if(isset($vehicle))
        <i class="fas fa-edit me-2"></i>Editar Vehiculo
    @else
        <i class="fas fa-plus me-2"></i>Nuevo Vehiculo
    @endif
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                @php
                    $selectedTipo = strtolower(str_replace([' ', '-'], '_', old('tipo_combustible', $vehicle->tipo_combustible ?? '')));
                    $selectedMarcaId = (int) old('marca_id', $vehicle->marca_id ?? 0);
                @endphp

                <form action="{{ isset($vehicle) ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" method="POST">
                    @csrf
                    @if(isset($vehicle))
                        @method('PUT')
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="placa" class="form-label">Placa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('placa') is-invalid @enderror"
                                   id="placa" name="placa" value="{{ old('placa', $vehicle->placa ?? '') }}" required>
                            @error('placa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tipo_combustible" class="form-label">Tipo de Combustible <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipo_combustible') is-invalid @enderror"
                                    id="tipo_combustible" name="tipo_combustible" required>
                                <option value="">Seleccionar...</option>
                                <option value="gasolina" {{ $selectedTipo === 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                                <option value="diesel" {{ $selectedTipo === 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="gas" {{ $selectedTipo === 'gas' ? 'selected' : '' }}>Gas</option>
                                <option value="hibrido" {{ $selectedTipo === 'hibrido' ? 'selected' : '' }}>Hibrido</option>
                                <option value="electrico" {{ $selectedTipo === 'electrico' ? 'selected' : '' }}>Electrico</option>
                            </select>
                            @error('tipo_combustible')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="marca_id" class="form-label">Marca <span class="text-danger">*</span></label>
                            <select class="form-select @error('marca_id') is-invalid @enderror"
                                    id="marca_id" name="marca_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach(($brands ?? collect()) as $brand)
                                    <option value="{{ $brand->id }}" {{ $selectedMarcaId === (int) $brand->id ? 'selected' : '' }}>
                                        {{ $brand->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('marca_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="modelo" class="form-label">Modelo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('modelo') is-invalid @enderror"
                                   id="modelo" name="modelo" value="{{ old('modelo', $vehicle->modelo ?? '') }}" required>
                            @error('modelo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="anio" class="form-label">Anio</label>
                            <input type="number" class="form-control @error('anio') is-invalid @enderror"
                                   id="anio" name="anio" value="{{ old('anio', $vehicle->anio ?? '') }}" min="1900" max="{{ date('Y') + 1 }}">
                            @error('anio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror"
                                   id="color" name="color" value="{{ old('color', $vehicle->color ?? '') }}">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="capacidad_tanque" class="form-label">Capacidad Tanque (Lit)</label>
                            <input type="number" class="form-control @error('capacidad_tanque') is-invalid @enderror"
                                   id="capacidad_tanque" name="capacidad_tanque" value="{{ old('capacidad_tanque', $vehicle->capacidad_tanque ?? '') }}"
                                   step="0.01" min="0">
                            @error('capacidad_tanque')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="kilometraje" class="form-label">Kilometraje Inicial</label>
                            <input type="number" class="form-control @error('kilometraje') is-invalid @enderror"
                                   id="kilometraje" name="kilometraje" value="{{ old('kilometraje', $vehicle->kilometraje ?? '') }}"
                                   step="0.01" min="0">
                            @error('kilometraje')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if(isset($vehicle))
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo"
                                   value="1" {{ old('activo', $vehicle->activo ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="activo">Vehiculo Activo</label>
                        </div>
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ isset($vehicle) ? 'Actualizar' : 'Crear' }}
                        </button>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informacion
                </h6>
                <p class="text-muted small mb-2">
                    <strong>Campos requeridos:</strong> Placa, Marca, Modelo, Tipo de Combustible
                </p>
                <p class="text-muted small mb-0">
                    <strong>Tip:</strong> Asegurate de ingresar correctamente la placa, ya que sera el identificador unico del vehiculo.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
