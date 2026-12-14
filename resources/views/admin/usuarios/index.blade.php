@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-users" style="color: #1a237e;"></i> Gestion de Usuarios</h1>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary-solid">
        <i class="fas fa-user-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead style="background-color: #1a237e; color: white;">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>
                    <span class="badge {{ $usuario->rol == 'admin' ? 'bg-danger' : 'bg-primary' }}">
                        {{ strtoupper($usuario->rol) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $usuario->estado == 'activo' ? 'bg-success' : 'bg-danger' }}">
                        {{ strtoupper($usuario->estado) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    @if(auth()->id() != $usuario->id)
                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Esta seguro de eliminar este usuario? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No hay usuarios registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection