@extends('layouts.app')

@section('title', isset($gasStation) ? 'Editar Estación' : 'Nueva Estación')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ isset($gasStation) ? route('gas-stations.update',$gasStation) : route('gas-stations.store') }}">
                    @csrf
                    @if(isset($gasStation)) @method('PUT') @endif
                    <div class="mb-3">
                        <label class="form-label">NIT</label>
                        <input type="text" name="nit_emisor" value="{{ old('nit_emisor',$gasStation->nit_emisor ?? '') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Razón social</label>
                        <input type="text" name="razon_social" value="{{ old('razon_social',$gasStation->razon_social ?? '') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" value="{{ old('direccion',$gasStation->direccion ?? '') }}" class="form-control">
                    </div>
                    <button class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection