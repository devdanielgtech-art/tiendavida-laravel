@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Detalle del Pedido #{{ $pedido->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> Informacion del Cliente</h5>
                        <p><strong>Nombre:</strong> {{ $pedido->cliente_nombre }}</p>
                        <p><strong>Telefono:</strong> {{ $pedido->cliente_telefono }}</p>
                        <p><strong>Direccion:</strong> {{ $pedido->cliente_direccion }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle"></i> Informacion del Pedido</h5>
                        <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Estado:</strong> 
                            <span class="badge bg-{{ $pedido->estado == 'pendiente' ? 'warning' : ($pedido->estado == 'confirmado' ? 'info' : 'success') }}">
                                {{ strtoupper($pedido->estado) }}
                            </span>
                        </p>
                        <p><strong>Total:</strong> <strong class="text-success">Bs {{ number_format($pedido->total, 2) }}</strong></p>
                    </div>
                </div>

                <h5><i class="fas fa-boxes"></i> Productos</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead style="background-color: #f5f5f5;">
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $item)
                            <tr>
                                <td>{{ $item['nombre'] }}</td>
                                <td>{{ $item['cantidad'] }}</td>
                                <td>Bs {{ number_format($item['precio'], 2) }}</td>
                                <td>Bs {{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay productos</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th>Bs {{ number_format($pedido->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($pedido->observacion)
                <div class="alert alert-info">
                    <strong>Mensaje del Cliente:</strong> {{ $pedido->observacion }}
                </div>
                @endif

                <div class="d-flex gap-2 flex-wrap">
                    @php
                        $vendedorNombre = Auth::user()->name;
                        
                        $listaProductos = '';
                        foreach($productos as $item) {
                            $listaProductos .= $item['nombre'] . " x" . $item['cantidad'] . " = Bs " . number_format($item['precio'] * $item['cantidad'], 2) . "\n";
                        }
                        
                        $mensajeWhatsApp = "Hola " . $pedido->cliente_nombre . "\n\n";
                        $mensajeWhatsApp .= "Tu pedido #" . $pedido->id . " esta en proceso\n\n";
                        $mensajeWhatsApp .= "Detalle del pedido:\n";
                        $mensajeWhatsApp .= $listaProductos;
                        $mensajeWhatsApp .= "\nTotal: Bs " . number_format($pedido->total, 2) . "\n";
                        $mensajeWhatsApp .= "Direccion: " . $pedido->cliente_direccion . "\n";
                        
                        if($pedido->observacion) {
                            $mensajeWhatsApp .= "\nMensaje: " . $pedido->observacion . "\n";
                        }
                        
                        $mensajeWhatsApp .= "\nEstado: " . strtoupper($pedido->estado) . "\n";
                        $mensajeWhatsApp .= "\nAtendido por: " . $vendedorNombre . "\n";
                        $mensajeWhatsApp .= "\n--- Tienda Vida ---";
                        
                        $mensajeCodificado = urlencode($mensajeWhatsApp);

                        $mensajeConfirmacion = "Hola " . $pedido->cliente_nombre . "\n\n";
                        $mensajeConfirmacion .= "Tu pedido #" . $pedido->id . " ha sido CONFIRMADO\n\n";
                        $mensajeConfirmacion .= "Productos:\n";
                        $mensajeConfirmacion .= $listaProductos;
                        $mensajeConfirmacion .= "\nTotal: Bs " . number_format($pedido->total, 2) . "\n";
                        $mensajeConfirmacion .= "Direccion: " . $pedido->cliente_direccion . "\n";
                        $mensajeConfirmacion .= "\nTu pedido esta siendo preparado para entrega.\n";
                        $mensajeConfirmacion .= "Atendido por: " . $vendedorNombre . "\n";
                        $mensajeConfirmacion .= "\nGracias por comprar en Tienda Vida.";
                        
                        $mensajeConfirmacionCodificado = urlencode($mensajeConfirmacion);

                        $mensajeEntregado = "Hola " . $pedido->cliente_nombre . "\n\n";
                        $mensajeEntregado .= "Tu pedido #" . $pedido->id . " ha sido ENTREGADO\n\n";
                        $mensajeEntregado .= "Productos entregados:\n";
                        $mensajeEntregado .= $listaProductos;
                        $mensajeEntregado .= "\nTotal: Bs " . number_format($pedido->total, 2) . "\n";
                        $mensajeEntregado .= "\nEsperamos que disfrutes tus productos.\n";
                        $mensajeEntregado .= "Atendido por: " . $vendedorNombre . "\n";
                        $mensajeEntregado .= "\nGracias por confiar en Tienda Vida.";
                        
                        $mensajeEntregadoCodificado = urlencode($mensajeEntregado);
                    @endphp

                    <a href="https://wa.me/591{{ $pedido->cliente_telefono }}?text={{ $mensajeCodificado }}" 
                       target="_blank" class="btn btn-success-solid">
                        <i class="fab fa-whatsapp"></i> Contactar Cliente
                    </a>

                    <a href="https://wa.me/591{{ $pedido->cliente_telefono }}?text={{ $mensajeConfirmacionCodificado }}" 
                       target="_blank" class="btn btn-primary-solid">
                        <i class="fab fa-whatsapp"></i> Confirmar Pedido
                    </a>

                    <a href="https://wa.me/591{{ $pedido->cliente_telefono }}?text={{ $mensajeEntregadoCodificado }}" 
                       target="_blank" class="btn btn-success-solid" style="background-color: #2e7d32;">
                        <i class="fab fa-whatsapp"></i> Entregado
                    </a>

                    <a href="{{ route('admin.pedidos.index') }}" class="btn btn-secondary">Volver</a>

                    <form action="{{ route('admin.pedidos.destroy', $pedido->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger-solid" 
                            onclick="return confirm('¿Esta seguro de eliminar este pedido? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection