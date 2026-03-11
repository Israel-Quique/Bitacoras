@extends('layouts.app')

@section('title', 'Editar Vehículo - ' . $vehicle->placa)

@section('content')
@include('vehicles.create')
@endsection
