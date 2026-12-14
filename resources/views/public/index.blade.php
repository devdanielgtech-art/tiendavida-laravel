@extends('layouts.public')

@section('content')
<!-- ===== BANNER ===== -->
<div class="banner-principal">
    <div class="container">
        <h1>Bienvenido a <span>Tienda Vida</span></h1>
        <p>Los mejores electrodomésticos al mejor precio.</p>
        <a href="#productos" class="btn-gold mt-2 d-inline-block">
            <i class="fas fa-shopping-bag"></i> Ver Productos
        </a>
    </div>
</div>

<!-- ===== PRODUCTOS ===== -->
<div class="container">
    <div class="row" id="productos">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="fas fa-boxes" style="color: #1a237e;"></i> 
                @if(isset($categoria))
                    {{ $categoria->nombre }}
                @else
                    Nuestros Productos
                @endif
            </h4>
        </div>
        @if($productos->count() > 0)
            @foreach($productos as $producto)
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <div class="producto-card">
                    @if($producto->producto_imagen)
                        <img src="{{ asset('images/productos/'.$producto->producto_imagen) }}" class="imagen" alt="{{ $producto->producto_modelo }}">
                    @else
                        <div class="imagen d-flex align-items-center justify-content-center bg-light">
                            <i class="fas fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                    <span class="stock-badge {{ $producto->producto_cantidad <= 0 ? 'sin-stock' : '' }}">
                        {{ $producto->producto_cantidad > 0 ? $producto->producto_cantidad : '0' }}
                    </span>
                    <h5 class="nombre">{{ $producto->producto_marca }}</h5>
                    <p class="modelo">{{ $producto->producto_modelo }}</p>
                    <p class="precio">Bs {{ number_format($producto->producto_precio, 2) }}</p>
                    <div class="d-flex gap-1">
                        <a href="{{ route('producto.detalle', $producto->id) }}" class="btn btn-ver" style="font-size: 11px; padding: 4px 6px;">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($producto->producto_cantidad > 0)
                        <form action="{{ route('carrito.agregar') }}" method="POST" style="flex:1;">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                            <button type="submit" class="btn btn-agregar" style="font-size: 11px; padding: 4px 6px;">
                                <i class="fas fa-cart-plus"></i> <span class="d-none d-sm-inline">Agregar</span>
                            </button>
                        </form>
                        @else
                        <button class="btn btn-agregar" style="background: #999; font-size: 11px; padding: 4px 6px;" disabled>
                            <i class="fas fa-times-circle"></i>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> No hay productos disponibles.
                </div>
            </div>
        @endif
    </div>
</div>
@endsection