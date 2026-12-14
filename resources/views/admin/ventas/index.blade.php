@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-dollar-sign" style="color: #1a237e;"></i> Gestion de Ventas</h1>
    <a href="{{ route('admin.ventas.create') }}" class="btn btn-primary-solid">
        <i class="fas fa-plus"></i> Nueva Venta
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead style="background-color: #1a237e; color: white;">
            <tr>
                <th>Factura</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Metodo</th>
                <th>Vendedor</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $venta)
            <tr>
                <td>{{ $venta->ve_nro_factura }}</td>
                <td>{{ $venta->cliente->nombre_completo ?? 'N/A' }}</td>
                <td>{{ $venta->producto->producto_marca ?? 'N/A' }} {{ $venta->producto->producto_modelo ?? '' }}</td>
                <td>Bs {{ number_format($venta->ve_precio_venta, 2) }}</td>
                <td>{{ $venta->ve_metodo_pago }}</td>
                <td>{{ $venta->user->name ?? 'N/A' }}</td>
                <td>{{ $venta->created_at->format('d/m/Y') }}</td>
                <td>
                    <form action="{{ route('admin.ventas.destroy', $venta->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('¿Esta seguro de eliminar esta venta? Esta accion no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No hay ventas registradas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection