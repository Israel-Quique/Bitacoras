@extends('layouts.app')

@section('title', 'Vale de Combustible #' . $fuelLog->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-receipt me-2 text-primary"></i>Vale de Combustible #{{ $fuelLog->id }}
    </h1>
    <div class="d-flex gap-2">
        <a href="{{ route('fuel-logs.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
        @can('update', $fuelLog)
        <a href="{{ route('fuel-logs.edit', $fuelLog) }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        @endcan
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title text-muted mb-3">Cabecera de Factura</h6>
                <p class="mb-2"><strong>Número:</strong> {{ $fuelLog->numero_factura }}</p>
                <p class="mb-2"><strong>Fecha emisión:</strong> {{ $fuelLog->fecha_emision->format('d/m/Y H:i') }}</p>
                <p class="mb-2"><strong>Estación:</strong> {{ $fuelLog->gasStation->razon_social ?? $fuelLog->gasStation->nombre ?? '-' }}</p>
                <p class="mb-2"><strong>Cliente:</strong> {{ $fuelLog->nombre_cliente }}</p>
                <p class="mb-0"><strong>Monto total:</strong> BOB{{ number_format($fuelLog->monto_total ?? 0, 2) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Detalle de la Factura</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Cantidad</th>
                            <th>Precio unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fuelLog->details as $item)
                        <tr>
                            <td>{{ $item->cantidad }}</td>
                            <td>BOB{{ number_format($item->precio_unitario,2) }}</td>
                            <td>BOB{{ number_format($item->subtotal,2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Auditoría</h6>
                <div class="small">
                    <p class="mb-1 text-muted">Creado el:</p>
                    <p class="fw-bold">{{ $fuelLog->created_at->format('d/m/Y H:i') }}</p>
                    
                    <p class="mb-1 text-muted">Última modificación:</p>
                    <p class="fw-bold mb-0">{{ $fuelLog->updated_at->format('d/m/Y H:i') }}</p>
                </div>
                <hr>
                <div class="d-grid">
                    <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>Anular Registro
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="delete-form" action="{{ route('fuel-logs.destroy', $fuelLog) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    function confirmDelete() {
        if (confirm('¿Está seguro de que desea eliminar este registro de combustible? Esta acción no se puede deshacer.')) {
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endsection