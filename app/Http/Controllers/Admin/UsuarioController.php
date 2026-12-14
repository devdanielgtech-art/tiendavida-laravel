<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        
        if ($usuarios->isEmpty()) {
            session()->flash('info', 'No hay usuarios registrados.');
        }
        
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6',
                'rol' => 'required|in:admin,vendedor'
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => $request->rol,
                'estado' => 'activo'
            ]);

            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario creado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el usuario. Intente nuevamente.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $usuario = User::findOrFail($id);
            return view('admin.usuarios.edit', compact('usuario'));
        } catch (\Exception $e) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'Usuario no encontrado.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $usuario = User::findOrFail($id);
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'rol' => 'required|in:admin,vendedor'
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'rol' => $request->rol
            ];
            
            if ($request->filled('password')) {
                $request->validate(['password' => 'min:6']);
                $data['password'] = Hash::make($request->password);
            }

            $usuario->update($data);

            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario actualizado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el usuario.');
        }
    }

    public function destroy($id)
    {
        try {
            $usuario = User::findOrFail($id);
            
            if ($usuario->rol == 'admin' && User::where('rol', 'admin')->count() <= 1) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar al unico administrador.');
            }
            
            $usuario->delete();

            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el usuario.');
        }
    }
}