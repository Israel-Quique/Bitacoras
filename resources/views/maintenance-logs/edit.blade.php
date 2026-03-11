@extends('layouts.app')

@section('title', 'Editar Mantenimiento')

@section('content')
<div class="page-title mb-4">
    <h1 class="h3"><i class="fas fa-edit me-2 text-primary"></i>Editar Mantenimiento #{{ $maintenanceLog->id }}</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('maintenance-logs.update', $maintenanceLog) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="vehicle_id" class="form-label fw-bold">Vehiculo <span class="text-danger">*</span></label>
                            <select id="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" name="vehicle_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                            data-km-actual="{{ $vehicle->kilometraje_actual ?? $vehicle->kilometraje_inicial ?? $vehicle->kilometraje ?? '' }}"
                                            {{ (string) old('vehicle_id', $maintenanceLog->vehicle_id) === (string) $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->placa }} - {{ $vehicle->marca }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label fw-bold">Tipo de Mantenimiento <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" required>
                                @foreach($tipos as $key => $label)
                                    <option value="{{ $key }}" {{ old('tipo', $maintenanceLog->tipo) === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label fw-bold">Fecha Realizada <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control @error('fecha') is-invalid @enderror"
                                   name="fecha"
                                   value="{{ old('fecha', optional($maintenanceLog->fecha)->format('Y-m-d')) }}"
                                   required>
                            @error('fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="proxima_fecha" class="form-label fw-bold">Proximo Mantenimiento</label>
                            <input type="date"
                                   class="form-control @error('proxima_fecha') is-invalid @enderror"
                                   name="proxima_fecha"
                                   value="{{ old('proxima_fecha', optional($maintenanceLog->proxima_fecha)->format('Y-m-d')) }}">
                            @error('proxima_fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="costo" class="form-label fw-bold">Costo Total <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">BOB</span>
                                <input type="number"
                                       step="0.01"
                                       class="form-control @error('costo') is-invalid @enderror"
                                       name="costo"
                                       value="{{ old('costo', $maintenanceLog->costo) }}"
                                       required>
                                @error('costo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="kilometraje" class="form-label fw-bold">Kilometraje <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('kilometraje') is-invalid @enderror"
                                   id="kilometraje"
                                   name="kilometraje"
                                   value="{{ old('kilometraje', $maintenanceLog->kilometraje) }}"
                                   required>
                            @error('kilometraje')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="taller" class="form-label fw-bold">Taller / Proveedor</label>
                            <input type="text"
                                   class="form-control @error('taller') is-invalid @enderror"
                                   name="taller"
                                   value="{{ old('taller', $maintenanceLog->taller) }}"
                                   placeholder="Ej: Taller Central">
                            @error('taller')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-bold">Descripcion del Trabajo</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                  name="descripcion"
                                  rows="3"
                                  placeholder="Detalle que se le hizo al vehiculo...">{{ old('descripcion', $maintenanceLog->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Actualizar Registro</button>
                        <a href="{{ route('maintenance-logs.show', $maintenanceLog) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="alert alert-info shadow-sm">
            <h6 class="alert-heading fw-bold"><i class="fas fa-lightbulb me-2"></i>Edicion de registro</h6>
            <p class="small mb-0">Actualiza costo, kilometraje, proxima fecha y detalle del trabajo. Los cambios se reflejan en el historial y dashboard.</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const vehicleInput = document.getElementById('vehicle_id');
        const kilometrajeInput = document.getElementById('kilometraje');

        function syncKilometrajeFromVehicle(force = false) {
            if (!vehicleInput || !kilometrajeInput) return;
            const selected = vehicleInput.options[vehicleInput.selectedIndex];
            if (!selected) return;

            const km = selected.getAttribute('data-km-actual');
            if (km === null || km === '') return;

            if (force || kilometrajeInput.value === '') {
                kilometrajeInput.value = km;
            }
        }

        if (vehicleInput) {
            vehicleInput.addEventListener('change', function () {
                syncKilometrajeFromVehicle(true);
            });
        }

        syncKilometrajeFromVehicle(false);
    });
</script>
@endsection
