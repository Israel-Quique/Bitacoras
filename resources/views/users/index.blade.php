@extends('layouts.app')

@section('title','Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-user me-2"></i>Usuarios
    </h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Crear Usuario
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($users->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role?->nombre ?? $user->role ?? 'Sin rol') }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('users.show',$user) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('users.destroy',$user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar usuario?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $users->links() }}</div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-user fa-3x mb-3 opacity-25"></i>
                <h5>No hay usuarios registrados</h5>
            </div>
        @endif
    </div>
</div>
@endsection
