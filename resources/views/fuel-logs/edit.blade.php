@extends('layouts.app')

@section('title', isset($fuelLog) ? 'Editar Factura de Combustible' : 'Nueva Factura de Combustible')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-file-invoice-dollar me-2"></i>{{ isset($fuelLog) ? 'Editar Factura' : 'Nueva Factura de Combustible' }}
    </h1>
    <a href="{{ route('fuel-logs.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<!-- same form and JS as create.blade.php -->
@include('fuel-logs._form', ['fuelLog' => $fuelLog ?? null])
@endsection
