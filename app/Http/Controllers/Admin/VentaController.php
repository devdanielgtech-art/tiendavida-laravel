<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['producto', 'cliente', 'user'])->orderBy('created_at', 'desc')->get();
        return view('admin.ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('producto_estado', 'ACTIVO')
            ->where('producto_cantidad', '>', 0)
            ->get();
        $clientes = Cliente::where('estado', 'ACTIVO')->get();
        return view('admin.ventas.create', compact('productos', 'clientes'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'producto_id' => 'required|exists:productos,id',
                'cliente_id' => 'required|exists:clientes,id',
                've_precio_venta' => 'required|numeric|min:0',
                've_metodo_pago' => 'required'
            ]);

            $producto = Producto::findOrFail($request->producto_id);
            
            if ($producto->producto_cantidad <= 0) {
                return redirect()->back()
                    ->with('error', 'No hay suficiente stock disponible.')
                    ->withInput();
            }

            $venta = Venta::create([
                've_fecha_venta' => date('Y-m-d'),
                've_precio_venta' => $request->ve_precio_venta,
                've_metodo_pago' => $request->ve_metodo_pago,
                've_nro_factura' => 'FAC-' . date('Ymd') . '-' . rand(1000, 9999),
                've_obs' => $request->ve_obs,
                'producto_id' => $request->producto_id,
                'cliente_id' => $request->cliente_id,
                'user_id' => auth()->id()
            ]);

            $producto->producto_cantidad -= 1;
            $producto->save();

            return redirect()->route('admin.ventas.index')
                ->with('success', 'Venta registrada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al registrar la venta. Intente nuevamente.')
                ->withInput();
        }
    }

    public function show($id)
    {
        try {
            $venta = Venta::with(['producto', 'cliente', 'user'])->findOrFail($id);
            return view('admin.ventas.show', compact('venta'));
        } catch (\Exception $e) {
            return redirect()->route('admin.ventas.index')
                ->with('error', 'Venta no encontrada.');
        }
    }

    public function destroy($id)
    {
        try {
            $venta = Venta::findOrFail($id);
            
            $producto = Producto::find($venta->producto_id);
            if ($producto) {
                $producto->producto_cantidad += 1;
                $producto->save();
            }
            
            $venta->delete();

            return redirect()->route('admin.ventas.index')
                ->with('success', 'Venta eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar la venta.');
        }
    }
}