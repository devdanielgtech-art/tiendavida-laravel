@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-plus"></i> Registrar Venta</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ventas.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Producto *</label>
                            <select name="producto_id" class="form-control" required>
                                <option value="">Seleccionar</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}">
                                        {{ $producto->producto_marca }} {{ $producto->producto_modelo }} 
                                        (Stock: {{ $producto->producto_cantidad }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Cliente *</label>
                            <select name="cliente_id" class="form-control" required>
                                <option value="">Seleccionar</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">
                                        {{ $cliente->nombre_completo }} ({{ $cliente->ci }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Precio de Venta *</label>
                            <input type="number" step="0.01" name="ve_precio_venta" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Método de Pago *</label>
                            <select name="ve_metodo_pago" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Crédito">Crédito</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Número de Factura</label>
                            <input type="text" name="ve_nro_factura" class="form-control" placeholder="Opcional">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Observación</label>
                        <textarea name="ve_obs" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-solid">
                        <i class="fas fa-save"></i> Registrar Venta
                    </button>
                    <a href="{{ route('admin.ventas.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection