<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')
            ->where('producto_estado', 'ACTIVO')
            ->where('producto_cantidad', '>', 0)
            ->get();
        $categorias = Categoria::where('estado', 'activo')->get();
        
        if ($productos->isEmpty()) {
            session()->flash('info', 'No hay productos disponibles.');
        }
        
        return view('public.index', compact('productos', 'categorias'));
    }

    public function show($id)
    {
        try {
            $producto = Producto::with('categoria')->findOrFail($id);
            return view('public.producto-detalle', compact('producto'));
        } catch (\Exception $e) {
            return redirect()->route('home')
                ->with('error', 'Producto no encontrado.');
        }
    }

    public function categoria($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
            $productos = Producto::with('categoria')
                ->where('categoria_id', $id)
                ->where('producto_estado', 'ACTIVO')
                ->get();
            $categorias = Categoria::where('estado', 'activo')->get();
            
            if ($productos->isEmpty()) {
                session()->flash('info', 'No hay productos en esta categoria.');
            }
            
            return view('public.index', compact('productos', 'categorias', 'categoria'));
        } catch (\Exception $e) {
            return redirect()->route('home')
                ->with('error', 'Categoria no encontrada.');
        }
    }

    public function buscar(Request $request)
    {
        $q = $request->get('q');
        
        if (empty($q)) {
            return redirect()->route('home')
                ->with('info', 'Ingrese un termino de busqueda.');
        }
        
        $productos = Producto::with('categoria')
            ->where('producto_estado', 'ACTIVO')
            ->where(function($query) use ($q) {
                $query->where('producto_marca', 'LIKE', "%{$q}%")
                      ->orWhere('producto_modelo', 'LIKE', "%{$q}%")
                      ->orWhere('producto_descripcion', 'LIKE', "%{$q}%");
            })
            ->get();
            
        $categorias = Categoria::where('estado', 'activo')->get();
        
        if ($productos->isEmpty()) {
            session()->flash('info', 'No se encontraron resultados para su busqueda.');
        }
        
        return view('public.index', compact('productos', 'categorias'));
    }

    public function nosotros()
    {
        return view('public.nosotros');
    }

    public function contacto()
    {
        return view('public.contacto');
    }

    public function enviarContacto(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required',
                'email' => 'required|email',
                'mensaje' => 'required'
            ]);

            return redirect()->route('contacto')
                ->with('success', 'Mensaje enviado correctamente. Te contactaremos pronto.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al enviar el mensaje. Intente nuevamente.')
                ->withInput();
        }
    }
}