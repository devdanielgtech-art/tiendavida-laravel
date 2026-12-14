<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas - Tienda Vida</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1a237e;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1a237e;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .header .gold {
            color: #ffd600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #1a237e;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 12px;
        }
        table td {
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        .total {
            text-align: right;
            font-size: 16px;
            margin-top: 20px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
        .total strong {
            color: #1a237e;
            font-size: 20px;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            margin-top: 30px;
            color: #666;
            font-size: 11px;
        }
        .footer .gold {
            color: #ffd600;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏪 Tienda Vida</h1>
        <p>Reporte de Ventas - {{ date('d/m/Y') }}</p>
        <p>Generado por: {{ Auth::user()->name ?? 'Sistema' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Factura</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Método Pago</th>
                <th>Vendedor</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>{{ $venta->ve_nro_factura }}</td>
                <td>{{ $venta->cliente->nombre_completo ?? 'N/A' }}</td>
                <td>{{ $venta->producto->producto_marca ?? 'N/A' }}</td>
                <td>Bs {{ number_format($venta->ve_precio_venta, 2) }}</td>
                <td>{{ $venta->ve_metodo_pago }}</td>
                <td>{{ $venta->user->name ?? 'N/A' }}</td>
                <td>{{ $venta->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p>Total Ventas: <strong>Bs {{ number_format($ventas->sum('ve_precio_venta'), 2) }}</strong></p>
        <p style="font-size: 12px; color: #666;">Total de ventas: {{ $ventas->count() }}</p>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} <span class="gold">Tienda Vida</span> - Desarrollado por <span class="gold">IngDev DQG</span></p>
        <p>Este reporte es generado automáticamente por el sistema</p>
    </div>
</body>
</html>