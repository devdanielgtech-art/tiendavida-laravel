<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $totalClientes = Cliente::count();
        $totalVentas = Venta::count();
        $totalPedidos = Pedido::count();
        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();
        
        $ventasMes = Venta::whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('ve_precio_venta');
        
        $ultimosPedidos = Pedido::orderBy('created_at', 'desc')->limit(5)->get();
        
        $bajoStock = Producto::where('producto_cantidad', '<=', 5)
            ->where('producto_estado', 'ACTIVO')
            ->limit(5)
            ->get();
        
        $totalUsuarios = 0;
        if (auth()->user()->rol == 'admin') {
            $totalUsuarios = User::count();
        }

        if ($pedidosPendientes > 0) {
            session()->flash('warning', 'Tiene ' . $pedidosPendientes . ' pedido(s) pendiente(s) de revision.');
        }

        return view('admin.dashboard', compact(
            'totalProductos',
            'totalClientes',
            'totalVentas',
            'totalPedidos',
            'pedidosPendientes',
            'totalUsuarios',
            'ventasMes',
            'ultimosPedidos',
            'bajoStock'
        ));
    }
}