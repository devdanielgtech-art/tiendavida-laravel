<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'ci' => 'required|unique:clientes',
                'nombre' => 'required',
                'paterno' => 'required',
                'materno' => 'required',
                'fecha_nac' => 'required|date',
                'celular' => 'required',
                'dpto' => 'required'
            ]);

            $data = $request->all();
            $data['fecha_reg'] = date('Y-m-d');
            
            Cliente::create($data);

            return redirect()->route('admin.clientes.index')
                ->with('success', 'Cliente registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al guardar los datos. Intente nuevamente.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $cliente = Cliente::findOrFail($id);
            return view('admin.clientes.edit', compact('cliente'));
        } catch (\Exception $e) {
            return redirect()->route('admin.clientes.index')
                ->with('error', 'Cliente no encontrado.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $cliente = Cliente::findOrFail($id);
            
            $request->validate([
                'ci' => 'required|unique:clientes,ci,' . $id,
                'nombre' => 'required',
                'paterno' => 'required',
                'materno' => 'required',
                'fecha_nac' => 'required|date',
                'celular' => 'required',
                'dpto' => 'required'
            ]);

            $cliente->update($request->all());

            return redirect()->route('admin.clientes.index')
                ->with('success', 'Cliente actualizado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar los datos. Intente nuevamente.');
        }
    }

    public function destroy($id)
    {
        try {
            $cliente = Cliente::findOrFail($id);
            $cliente->delete();

            return redirect()->route('admin.clientes.index')
                ->with('success', 'Cliente eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el cliente.');
        }
    }
}