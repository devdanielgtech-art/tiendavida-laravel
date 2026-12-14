@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-boxes" style="color: #1a237e;"></i> Gestion de Productos</h1>
    <a href="{{ route('admin.productos.create') }}" class="btn btn-primary-solid">
        <i class="fas fa-plus"></i> Nuevo Producto
    </a>
</div>

<div class="buscador-productos">
    <form action="{{ route('buscar') }}" method="GET" class="d-flex">
        <input type="text" name="q" class="form-control" placeholder="Buscar productos por marca, modelo o descripcion..." value="{{ request('q') }}" style="border: 2px solid #1a237e;">
        <button type="submit" class="btn-buscar ms-2">
            <i class="fas fa-search"></i> Buscar
        </button>
        @if(request('q'))
            <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary ms-2">
                <i class="fas fa-times"></i> Limpiar
            </a>
        @endif
    </form>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead style="background-color: #1a237e; color: white;">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoria</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>
                    @if($producto->producto_imagen)
                        <img src="{{ asset('images/productos/'.$producto->producto_imagen) }}" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                    @else
                        <i class="fas fa-image fa-2x text-muted"></i>
                    @endif
                </td>
                <td>{{ $producto->producto_marca }}</td>
                <td>{{ $producto->producto_modelo }}</td>
                <td>Bs {{ number_format($producto->producto_precio, 2) }}</td>
                <td>
                    @if($producto->producto_cantidad <= 5)
                        <span class="badge bg-danger">{{ $producto->producto_cantidad }}</span>
                    @else
                        <span class="badge bg-success">{{ $producto->producto_cantidad }}</span>
                    @endif
                </td>
                <td>{{ $producto->categoria->nombre ?? 'Sin categoria' }}</td>
                <td>
                    <span class="badge {{ $producto->producto_estado == 'ACTIVO' ? 'bg-success' : 'bg-danger' }}">
                        {{ $producto->producto_estado }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.productos.edit', $producto->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Esta seguro de eliminar este producto? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No hay productos registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection