@extends('layouts.app')

@section('title', 'Nuevo Mantenimiento')

@section('content')
<div class="page-title mb-4">
    <h1 class="h3"><i class="fas fa-clipboard-check me-2 text-primary"></i>Registrar Mantenimiento</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('maintenance-logs.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="vehicle_id" class="form-label fw-bold">Vehículo <span class="text-danger">*</span></label>
                            <select id="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" name="vehicle_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                            data-km-actual="{{ $vehicle->kilometraje_actual ?? $vehicle->kilometraje_inicial ?? $vehicle->kilometraje ?? '' }}">
                                        {{ $vehicle->placa }} - {{ $vehicle->marca }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label fw-bold">Tipo de Mantenimiento <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" required>
                                <option value="cambio_aceite">Cambio de Aceite</option>
                                <option value="revision_frenos">Revisión de Frenos</option>
                                <option value="alineacion">Alineación / Balanceo</option>
                                <option value="revision_motor">Revisión de Motor</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label fw-bold">Fecha Realizada <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control" 
                                   name="fecha" 
                                   value="{{ old('fecha', date('Y-m-d')) }}" 
                                   required>
                            @error('fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="proxima_fecha" class="form-label fw-bold">Próxima Manteniemiento</label>
                            <input type="date" class="form-control" name="proxima_fecha">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="costo" class="form-label fw-bold">Costo Total <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">BOB</span>
                                <input type="number" step="0.01" class="form-control" name="costo" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="kilometraje" class="form-label fw-bold">Kilometraje <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="kilometraje" name="kilometraje" value="{{ old('kilometraje') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="taller" class="form-label fw-bold">Taller / Proveedor</label>
                            <input type="text" class="form-control" name="taller" placeholder="Ej: Taller Central">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-bold">Descripción del Trabajo</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Detalle qué se le hizo al vehículo..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Guardar Registro</button>
                        <a href="{{ route('maintenance-logs.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        
        <div class="alert alert-info shadow-sm">
            <h6 class="alert-heading fw-bold"><i class="fas fa-lightbulb me-2"></i>Recordatorio</h6>
            <p class="small mb-0">Registrar la <strong>Próxima Fecha</strong> permite que el sistema te avise automáticamente 7 días antes del vencimiento mediante los indicadores de color en la tabla principal.</p>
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
