@extends('layouts.app')

@section('title','Ver Usuario')

@section('content')
<div class="page-title mb-4">
    <h1 class="h3"><i class="fas fa-user-circle me-2 text-info"></i>Usuario #{{ $user->id }}</h1>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9">{{ $user->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>

            <dt class="col-sm-3">Rol</dt>
            @php
                $roleNames = [
                    'admin' => 'Administrador',
                    'recepcion' => 'Recepción',
                    'user' => 'Usuario',
                    'driver' => 'Driver',
                    'conductor' => 'Conductor',
                ];
            @endphp
            <dd class="col-sm-9">{{ $roleNames[$user->role] ?? ucfirst($user->role) }}</dd>

            <dt class="col-sm-3">Creado</dt>
            <dd class="col-sm-9">{{ $user->created_at->format('d/m/Y H:i') }}</dd>

            <dt class="col-sm-3">Actualizado</dt>
            <dd class="col-sm-9">{{ $user->updated_at->format('d/m/Y H:i') }}</dd>
        </dl>

        <a href="{{ route('users.edit',$user) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>Editar
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary ms-1">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>
@endsection
