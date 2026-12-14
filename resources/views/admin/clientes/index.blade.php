@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-address-book" style="color: #1a237e;"></i> Gestion de Clientes</h1>
    <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary-solid">
        <i class="fas fa-user-plus"></i> Nuevo Cliente
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead style="background-color: #1a237e; color: white;">
            <tr>
                <th>CI</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Celular</th>
                <th>Departamento</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $cliente)
            <tr>
                <td>{{ $cliente->ci }}</td>
                <td>{{ $cliente->nombre }}</td>
                <td>{{ $cliente->paterno }} {{ $cliente->materno }}</td>
                <td>{{ $cliente->celular }}</td>
                <td>{{ $cliente->dpto }}</td>
                <td>
                    <span class="badge {{ $cliente->estado == 'ACTIVO' ? 'bg-success' : 'bg-danger' }}">
                        {{ $cliente->estado }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Esta seguro de eliminar este cliente? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No hay clientes registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection