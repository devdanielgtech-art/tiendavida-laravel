@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4"><i class="fas fa-tachometer-alt" style="color: #1a237e;"></i> Dashboard</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-3 col-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #1a237e;">
            <h5><i class="fas fa-boxes"></i> Productos</h5>
            <span class="numero">{{ $totalProductos ?? 0 }}</span>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #2e7d32;">
            <h5><i class="fas fa-users"></i> Clientes</h5>
            <span class="numero">{{ $totalClientes ?? 0 }}</span>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #e65100;">
            <h5><i class="fas fa-dollar-sign"></i> Ventas</h5>
            <span class="numero">{{ $totalVentas ?? 0 }}</span>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #c62828;">
            <h5><i class="fas fa-shopping-cart"></i> Pedidos Pendientes</h5>
            <span class="numero">{{ $pedidosPendientes ?? 0 }}</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #ffd600;">
            <h5><i class="fas fa-calendar-alt"></i> Ventas del Mes</h5>
            <span class="numero" style="color: #ffd600;">Bs {{ number_format($ventasMes ?? 0, 2) }}</span>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="dashboard-card" style="border-left-color: #0d47a1;">
            <h5><i class="fas fa-user-cog"></i> Usuarios</h5>
            <span class="numero">{{ $totalUsuarios ?? 0 }}</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="dashboard-card">
            <h5><i class="fas fa-clock"></i> Ultimos Pedidos</h5>
            @if(isset($ultimosPedidos) && $ultimosPedidos->count() > 0)
                <ul class="list-unstyled">
                    @foreach($ultimosPedidos as $pedido)
                        <li class="border-bottom py-2">
                            <strong>#{{ $pedido->id }}</strong> - 
                            {{ $pedido->cliente_nombre }} - 
                            Bs {{ number_format($pedido->total, 2) }}
                            <span class="badge bg-{{ $pedido->estado == 'pendiente' ? 'warning' : ($pedido->estado == 'confirmado' ? 'info' : 'success') }}">
                                {{ strtoupper($pedido->estado) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No hay pedidos recientes</p>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="dashboard-card">
            <h5><i class="fas fa-exclamation-triangle" style="color: #c62828;"></i> Productos con Bajo Stock</h5>
            @if(isset($bajoStock) && $bajoStock->count() > 0)
                <ul class="list-unstyled">
                    @foreach($bajoStock as $producto)
                        <li class="border-bottom py-2">
                            {{ $producto->producto_marca }} {{ $producto->producto_modelo }}
                            <span class="badge bg-danger">Stock: {{ $producto->producto_cantidad }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-success">Todos los productos tienen stock suficiente</p>
            @endif
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h5 class="mb-0"><i class="fas fa-rocket"></i> Accesos Rapidos</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6 mb-2">
                        <a href="{{ route('reportes.ventas') }}" class="btn btn-primary-solid w-100">
                            <i class="fas fa-file-alt"></i> Reporte de Ventas
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <a href="{{ route('reportes.ventas.pdf') }}" class="btn btn-danger-solid w-100">
                            <i class="fas fa-file-pdf"></i> PDF Ventas
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <a href="{{ route('admin.productos.index') }}" class="btn btn-success-solid w-100">
                            <i class="fas fa-boxes"></i> Productos
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <a href="{{ route('admin.ventas.index') }}" class="btn btn-gold w-100" style="color: #1a237e;">
                            <i class="fas fa-dollar-sign"></i> Ventas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection