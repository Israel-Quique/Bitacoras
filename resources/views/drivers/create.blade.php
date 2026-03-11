@extends('layouts.app')

@section('title', isset($driver) ? 'Editar Conductor - ' . $driver->nombre : 'Registrar Nuevo Conductor')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="page-title mb-0">
                    {{ isset($driver) ? 'Editar Conductor' : 'Nuevo Conductor' }}
                </h1>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ isset($driver) ? route('drivers.update', $driver) : route('drivers.store') }}" method="POST">
                        @csrf
                        @if(isset($driver))
                            @method('PUT')
                        @endif

                        <input type="hidden" name="user_id" value="{{ old('user_id', $driver->user_id ?? request('user_id')) }}">

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="nombre" class="form-label fw-bold">Nombre Completo</label>
                                <input type="text" name="nombre" id="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre', $driver->nombre ?? request('nombre', '')) }}"
                                    required placeholder="Ej. Juan Perez">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Correo Electronico</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $driver->email ?? request('email', '')) }}"
                                    placeholder="juan@ejemplo.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-bold">Telefono / Celular</label>
                                <input type="text" name="telefono" id="telefono"
                                    class="form-control @error('telefono') is-invalid @enderror"
                                    value="{{ old('telefono', $driver->telefono ?? '') }}"
                                    placeholder="1234-5678">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <div class="col-md-6">
                                <label for="licencia" class="form-label fw-bold">Numero de Licencia</label>
                                <input type="text" name="licencia" id="licencia"
                                    class="form-control @error('licencia') is-invalid @enderror"
                                    value="{{ old('licencia', $driver->licencia ?? '') }}"
                                    required placeholder="Numero unico">
                                @error('licencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="tipo_licencia" class="form-label fw-bold">Tipo</label>
                                <select name="tipo_licencia" id="tipo_licencia" class="form-select @error('tipo_licencia') is-invalid @enderror">
                                    <option value="" selected disabled>Elegir...</option>
                                    @foreach(['A', 'B', 'C1', 'C', 'D1', 'D', 'E'] as $tipo)
                                        <option value="{{ $tipo }}"
                                            {{ old('tipo_licencia', $driver->tipo_licencia ?? '') == $tipo ? 'selected' : '' }}>
                                            {{ $tipo }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipo_licencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="fecha_vencimiento_licencia" class="form-label fw-bold">Vencimiento</label>
                                <input type="date" name="fecha_vencimiento_licencia" id="fecha_vencimiento_licencia"
                                    class="form-control @error('fecha_vencimiento_licencia') is-invalid @enderror"
                                    value="{{ old('fecha_vencimiento_licencia', isset($driver->fecha_vencimiento_licencia) ? $driver->fecha_vencimiento_licencia->format('Y-m-d') : '') }}">
                                @error('fecha_vencimiento_licencia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-grid gap-2 d-md-flex justify-content-md-end">
                            @if(!isset($driver))
                                <button type="reset" class="btn btn-light me-md-2">Limpiar</button>
                            @endif
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>
                                {{ isset($driver) ? 'Actualizar Conductor' : 'Guardar Conductor' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
