@extends('layouts.app')

@section('title','Estaciones de Servicio')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">Estaciones de Servicio</h1>
    <a href="{{ route('gas-stations.create') }}" class="btn btn-primary">Agregar</a>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>NIT</th>
            <th>Razón social</th>
            <th>Dirección</th>
            <th>Activa</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($stations as $station)
        <tr>
            <td>{{ $station->nit_emisor }}</td>
            <td>{{ $station->razon_social }}</td>
            <td>{{ $station->direccion }}</td>
            <td>{{ $station->activa ? 'Sí' : 'No' }}</td>
            <td>
                <a href="{{ route('gas-stations.edit',$station) }}" class="btn btn-sm btn-secondary">Editar</a>
                <form action="{{ route('gas-stations.destroy',$station) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $stations->links() }}
@endsection