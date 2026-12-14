@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Editar Producto</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Marca *</label>
                            <input type="text" name="producto_marca" class="form-control" value="{{ $producto->producto_marca }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Modelo *</label>
                            <input type="text" name="producto_modelo" class="form-control" value="{{ $producto->producto_modelo }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Descripción</label>
                        <textarea name="producto_descripcion" class="form-control" rows="3">{{ $producto->producto_descripcion }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Precio (Bs) *</label>
                            <input type="number" step="0.01" name="producto_precio" class="form-control" value="{{ $producto->producto_precio }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Stock *</label>
                            <input type="number" name="producto_cantidad" class="form-control" value="{{ $producto->producto_cantidad }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Categoría *</label>
                            <select name="categoria_id" class="form-control" required>
                                <option value="">Seleccionar</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Año</label>
                            <input type="number" name="producto_anio" class="form-control" value="{{ $producto->producto_anio }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Color</label>
                            <input type="text" name="producto_color" class="form-control" value="{{ $producto->producto_color }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Imagen Actual</label>
                        @if($producto->producto_imagen)
                            <div class="mb-2">
                                <img src="{{ asset('images/productos/'.$producto->producto_imagen) }}" width="100" style="border-radius: 5px;">
                            </div>
                        @endif
                        <input type="file" name="producto_imagen" class="form-control" accept="image/*">
                        <small class="text-muted">Dejar vacío para mantener la imagen actual</small>
                    </div>
                    
                    <div class="mb-3">
                        <label>Estado</label>
                        <select name="producto_estado" class="form-control">
                            <option value="ACTIVO" {{ $producto->producto_estado == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                            <option value="INACTIVO" {{ $producto->producto_estado == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-solid">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection