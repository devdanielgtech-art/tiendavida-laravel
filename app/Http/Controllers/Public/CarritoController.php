<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('public.carrito', compact('carrito', 'total'));
    }

    public function agregar(Request $request)
    {
        try {
            $producto = Producto::findOrFail($request->producto_id);
            
            if ($producto->producto_cantidad <= 0) {
                return redirect()->back()
                    ->with('error', 'Producto sin stock disponible.');
            }
            
            $carrito = session()->get('carrito', []);
            
            if (isset($carrito[$producto->id])) {
                if ($carrito[$producto->id]['cantidad'] >= $producto->producto_cantidad) {
                    return redirect()->back()
                        ->with('error', 'No hay suficiente stock disponible.');
                }
                $carrito[$producto->id]['cantidad']++;
            } else {
                $carrito[$producto->id] = [
                    'id' => $producto->id,
                    'nombre' => $producto->producto_marca . ' ' . $producto->producto_modelo,
                    'precio' => $producto->producto_precio,
                    'cantidad' => 1,
                    'imagen' => $producto->producto_imagen
                ];
            }
            
            session()->put('carrito', $carrito);
            
            return redirect()->back()
                ->with('success', 'Producto agregado al carrito.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al agregar el producto al carrito.');
        }
    }

    public function eliminar(Request $request)
    {
        try {
            $carrito = session()->get('carrito', []);
            unset($carrito[$request->producto_id]);
            session()->put('carrito', $carrito);
            
            if (empty($carrito)) {
                return redirect()->route('carrito')
                    ->with('info', 'El carrito esta vacio.');
            }
            
            return redirect()->back()
                ->with('success', 'Producto eliminado del carrito.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el producto del carrito.');
        }
    }

    public function checkout()
    {
        $carrito = session()->get('carrito', []);
        
        if (empty($carrito)) {
            return redirect()->route('carrito')
                ->with('error', 'El carrito esta vacio.');
        }
        
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        
        return view('public.checkout', compact('carrito', 'total'));
    }

    public function procesarCheckout(Request $request)
    {
        try {
            $request->validate([
                'cliente_nombre' => 'required|string|max:100',
                'cliente_telefono' => 'required|string|max:20',
                'cliente_direccion' => 'required|string|max:200',
                'observacion' => 'nullable|string'
            ]);

            $carrito = session()->get('carrito', []);
            
            if (empty($carrito)) {
                return redirect()->route('home')
                    ->with('error', 'El carrito esta vacio.');
            }

            $total = 0;
            foreach ($carrito as $item) {
                $total += $item['precio'] * $item['cantidad'];
            }

            $pedido = Pedido::create([
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_telefono' => $request->cliente_telefono,
                'cliente_direccion' => $request->cliente_direccion,
                'productos' => json_encode($carrito),
                'total' => $total,
                'estado' => 'pendiente',
                'observacion' => $request->observacion
            ]);

            $numeroTienda = env('WHATSAPP_NUMBER', '59173286213');
            
            $mensaje = "NUEVO PEDIDO - TIENDA VIDA%0A%0A";
            $mensaje .= "Cliente: " . $request->cliente_nombre . "%0A";
            $mensaje .= "Telefono: " . $request->cliente_telefono . "%0A";
            $mensaje .= "Direccion: " . $request->cliente_direccion . "%0A%0A";
            $mensaje .= "PRODUCTOS:%0A";
            
            foreach ($carrito as $item) {
                $mensaje .= $item['nombre'] . " x" . $item['cantidad'] . " = Bs " . number_format($item['precio'] * $item['cantidad'], 2) . "%0A";
            }
            
            $mensaje .= "%0ATotal: Bs " . number_format($total, 2) . "%0A";
            
            if ($request->observacion) {
                $mensaje .= "%0AMensaje: " . $request->observacion . "%0A";
            }
            
            $mensaje .= "%0AEstado: Pendiente de confirmacion";
            $mensaje .= "%0A%0A--- Enviado desde Tienda Vida ---";

            $urlWhatsApp = "https://api.whatsapp.com/send?phone=" . $numeroTienda . "&text=" . $mensaje;

            session()->forget('carrito');

            return redirect()->away($urlWhatsApp);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al enviar el pedido. Intente nuevamente.');
        }
    }
}