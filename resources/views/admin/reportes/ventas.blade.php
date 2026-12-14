@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-file-alt" style="color: #1a237e;"></i> Reporte de Ventas</h1>
    <a href="{{ route('reportes.ventas.pdf') }}" class="btn btn-danger-solid">
        <i class="fas fa-file-pdf"></i> Descargar PDF
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead style="background-color: #1a237e; color: white;">
                    <tr>
                        <th>Factura</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Metodo Pago</th>
                        <th>Vendedor</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                    <tr>
                        <td>{{ $venta->ve_nro_factura }}</td>
                        <td>{{ $venta->cliente->nombre_completo ?? 'N/A' }}</td>
                        <td>{{ $venta->producto->producto_marca ?? 'N/A' }} {{ $venta->producto->producto_modelo ?? '' }}</td>
                        <td><strong>Bs {{ number_format($venta->ve_precio_venta, 2) }}</strong></td>
                        <td>{{ $venta->ve_metodo_pago }}</td>
                        <td>{{ $venta->user->name ?? 'N/A' }}</td>
                        <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay ventas registradas</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($ventas->count() > 0)
                <tfoot>
                    <tr style="background-color: #f5f5f5;">
                        <th colspan="3" class="text-end">TOTAL</th>
                        <th colspan="4">
                            <strong style="color: #1a237e; font-size: 20px;">
                                Bs {{ number_format($ventas->sum('ve_precio_venta'), 2) }}
                            </strong>
                        </th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection