@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($producto->producto_imagen)
            <img src="{{ asset('images/productos/'.$producto->producto_imagen) }}" class="img-fluid rounded" style="border: 2px solid #1a237e;">
        @else
            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 400px; border: 2px solid #1a237e;">
                <i class="fas fa-image fa-5x text-muted"></i>
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <h1>{{ $producto->producto_marca }} {{ $producto->producto_modelo }}</h1>
        <p class="text-muted"><i class="fas fa-tag"></i> Categoría: {{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
        <h2 class="text-success">Bs {{ number_format($producto->producto_precio, 2) }}</h2>
        
        <div class="mt-3">
            <p><strong>Descripción:</strong></p>
            <p>{{ $producto->producto_descripcion ?? 'Sin descripción' }}</p>
        </div>
        
        <div class="mt-3">
            <p><strong>Especificaciones:</strong></p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success"></i> Marca: {{ $producto->producto_marca }}</li>
                <li><i class="fas fa-check-circle text-success"></i> Modelo: {{ $producto->producto_modelo }}</li>
                @if($producto->producto_anio)
                    <li><i class="fas fa-check-circle text-success"></i> Año: {{ $producto->producto_anio }}</li>
                @endif
                @if($producto->producto_color)
                    <li><i class="fas fa-check-circle text-success"></i> Color: {{ $producto->producto_color }}</li>
                @endif
                <li><i class="fas fa-check-circle text-success"></i> Stock: {{ $producto->producto_cantidad }}</li>
            </ul>
        </div>

        <div class="mt-4">
            @if($producto->producto_cantidad > 0)
                <form action="{{ route('carrito.agregar') }}" method="POST">
                    @csrf
                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                    <button type="submit" class="btn btn-primary-solid btn-lg">
                        <i class="fas fa-cart-plus"></i> Agregar al Carrito
                    </button>
                </form>
            @else
                <button class="btn btn-danger-solid btn-lg" disabled>
                    <i class="fas fa-times-circle"></i> Sin Stock
                </button>
            @endif
            <a href="{{ route('home') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>
@endsection