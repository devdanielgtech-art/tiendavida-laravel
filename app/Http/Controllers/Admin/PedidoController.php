<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::orderBy('created_at', 'desc')->get();
        
        if ($pedidos->isEmpty()) {
            session()->flash('info', 'No hay pedidos registrados.');
        }
        
        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $productos = json_decode($pedido->productos, true);
            return view('admin.pedidos.show', compact('pedido', 'productos'));
        } catch (\Exception $e) {
            return redirect()->route('admin.pedidos.index')
                ->with('error', 'Pedido no encontrado.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->estado = $request->estado;
            $pedido->save();

            return redirect()->back()
                ->with('success', 'Pedido actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el pedido.');
        }
    }

    public function destroy($id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->delete();

            return redirect()->route('admin.pedidos.index')
                ->with('success', 'Pedido eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el pedido.');
        }
    }
}