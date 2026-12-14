@extends('layouts.public')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Completar Pedido</h4>
            </div>
            <div class="card-body">
                @if(empty($carrito))
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> No hay productos en el carrito
                    </div>
                    <a href="{{ route('home') }}" class="btn btn-primary-solid">
                        <i class="fas fa-store"></i> Ir a la Tienda
                    </a>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Importante:</strong> Tu pedido será enviado por WhatsApp para confirmación.
                        <br>Número de contacto: <strong>+591 73286213</strong>
                    </div>

                    <form action="{{ route('carrito.checkout.procesar') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="cliente_nombre" class="form-control" required placeholder="Ej: Juan Perez">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Teléfono (WhatsApp) *</label>
                            <input type="text" name="cliente_telefono" class="form-control" required placeholder="Ej: 73286213">
                            <small class="text-muted">Te contactaremos por WhatsApp para confirmar tu pedido</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Dirección *</label>
                            <input type="text" name="cliente_direccion" class="form-control" required placeholder="Ej: Av. Juan Pablo II, Zona 16 de Julio">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mensaje (opcional)</label>
                            <textarea name="observacion" class="form-control" rows="3" placeholder="Ej: Entregar en la noche, llamar antes de llegar..."></textarea>
                        </div>

                        <div class="alert alert-success">
                            <h5 class="mb-3"><i class="fas fa-shopping-cart"></i> Resumen del Pedido</h5>
                            @foreach($carrito as $item)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span>{{ $item['nombre'] }} x{{ $item['cantidad'] }}</span>
                                    <span>Bs {{ number_format($item['precio'] * $item['cantidad'], 2) }}</span>
                                </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total</strong>
                                <strong class="text-success" style="font-size: 20px;">Bs {{ number_format($total, 2) }}</strong>
                            </div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-success-solid btn-lg">
                                <i class="fab fa-whatsapp"></i> Enviar Pedido por WhatsApp
                            </button>
                            <a href="{{ route('carrito') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Volver al Carrito
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection