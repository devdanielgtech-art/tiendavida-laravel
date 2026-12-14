@extends('layouts.public')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4"><i class="fas fa-shopping-cart" style="color: #1a237e;"></i> Carrito de Compras</h1>
    </div>
</div>

@if(empty($carrito))
<div class="row">
    <div class="col-12 text-center py-5">
        <i class="fas fa-shopping-cart fa-5x text-muted"></i>
        <h3 class="mt-3">Tu carrito está vacío</h3>
        <p class="text-muted">Explora nuestros productos y agrega lo que necesites</p>
        <a href="{{ route('home') }}" class="btn btn-primary-solid">
            <i class="fas fa-store"></i> Ir a la Tienda
        </a>
    </div>
</div>
@else
<div class="row">
    <div class="col-md-8">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead style="background-color: #1a237e; color: white;">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carrito as $id => $item)
                    <tr>
                        <td>{{ $item['nombre'] }}</td>
                        <td>Bs {{ number_format($item['precio'], 2) }}</td>
                        <td>{{ $item['cantidad'] }}</td>
                        <td>Bs {{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                        <td>
                            <form action="{{ route('carrito.eliminar') }}" method="POST">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $id }}">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th>Bs {{ number_format($total, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h5 class="mb-0"><i class="fas fa-check"></i> Resumen</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Productos:</strong> {{ count($carrito) }}</p>
                <p><strong>Total a Pagar:</strong> <span class="text-success" style="font-size: 24px;">Bs {{ number_format($total, 2) }}</span></p>
                
                <!-- ===== BOTÓN DE CHECKOUT ===== -->
                <a href="{{ route('carrito.checkout') }}" class="btn btn-success-solid w-100">
                    <i class="fas fa-paper-plane"></i> Realizar Pedido
                </a>
                <a href="{{ route('home') }}" class="btn btn-secondary w-100 mt-2">
                    <i class="fas fa-store"></i> Seguir Comprando
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection