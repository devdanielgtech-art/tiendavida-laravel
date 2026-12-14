@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-shopping-cart" style="color: #1a237e;"></i> Gestion de Pedidos</h1>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead style="background-color: #1a237e; color: white;">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Telefono</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
            <tr>
                <td>#{{ $pedido->id }}</td>
                <td>{{ $pedido->cliente_nombre }}</td>
                <td>{{ $pedido->cliente_telefono }}</td>
                <td>Bs {{ number_format($pedido->total, 2) }}</td>
                <td>
                    @php
                        $colors = ['pendiente' => 'warning', 'confirmado' => 'info', 'entregado' => 'success', 'cancelado' => 'danger'];
                        $color = $colors[$pedido->estado] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $color }}">
                        {{ strtoupper($pedido->estado) }}
                    </span>
                </td>
                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.pedidos.show', $pedido->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                    <form action="{{ route('admin.pedidos.update', $pedido->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <select name="estado" class="form-control form-control-sm d-inline" style="width:auto;">
                            <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="confirmado" {{ $pedido->estado == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                            <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.pedidos.destroy', $pedido->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Esta seguro de eliminar este pedido? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No hay pedidos registrados</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection