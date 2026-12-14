<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 'activo')->get();
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'producto_marca' => 'required|string|max:50',
                'producto_modelo' => 'required|string|max:100',
                'producto_descripcion' => 'nullable|string',
                'producto_precio' => 'required|numeric|min:0',
                'producto_cantidad' => 'required|integer|min:0',
                'categoria_id' => 'required|exists:categorias,id',
                'producto_imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = $request->all();
            
            if ($request->hasFile('producto_imagen')) {
                $imagen = $request->file('producto_imagen');
                $nombre = time() . '_' . $imagen->getClientOriginalName();
                $imagen->move(public_path('images/productos'), $nombre);
                $data['producto_imagen'] = $nombre;
            }

            Producto::create($data);

            return redirect()->route('admin.productos.index')
                ->with('success', 'Producto creado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al guardar los datos. Intente nuevamente.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $producto = Producto::findOrFail($id);
            $categorias = Categoria::where('estado', 'activo')->get();
            return view('admin.productos.edit', compact('producto', 'categorias'));
        } catch (\Exception $e) {
            return redirect()->route('admin.productos.index')
                ->with('error', 'Producto no encontrado.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $producto = Producto::findOrFail($id);
            
            $request->validate([
                'producto_marca' => 'required|string|max:50',
                'producto_modelo' => 'required|string|max:100',
                'producto_descripcion' => 'nullable|string',
                'producto_precio' => 'required|numeric|min:0',
                'producto_cantidad' => 'required|integer|min:0',
                'categoria_id' => 'required|exists:categorias,id',
                'producto_imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = $request->all();
            
            if ($request->hasFile('producto_imagen')) {
                if ($producto->producto_imagen) {
                    $ruta = public_path('images/productos/' . $producto->producto_imagen);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                
                $imagen = $request->file('producto_imagen');
                $nombre = time() . '_' . $imagen->getClientOriginalName();
                $imagen->move(public_path('images/productos'), $nombre);
                $data['producto_imagen'] = $nombre;
            }

            $producto->update($data);

            return redirect()->route('admin.productos.index')
                ->with('success', 'Producto actualizado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar los datos. Intente nuevamente.');
        }
    }

    public function destroy($id)
    {
        try {
            $producto = Producto::findOrFail($id);
            
            if ($producto->producto_imagen) {
                $ruta = public_path('images/productos/' . $producto->producto_imagen);
                if (file_exists($ruta)) {
                    unlink($ruta);
                }
            }
            
            $producto->delete();

            return redirect()->route('admin.productos.index')
                ->with('success', 'Producto eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el producto.');
        }
    }
}