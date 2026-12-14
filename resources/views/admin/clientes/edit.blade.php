@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Editar Cliente</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.clientes.update', $cliente->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>CI *</label>
                            <input type="text" name="ci" class="form-control" value="{{ $cliente->ci }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Departamento *</label>
                            <select name="dpto" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="LP" {{ $cliente->dpto == 'LP' ? 'selected' : '' }}>La Paz</option>
                                <option value="CB" {{ $cliente->dpto == 'CB' ? 'selected' : '' }}>Cochabamba</option>
                                <option value="SC" {{ $cliente->dpto == 'SC' ? 'selected' : '' }}>Santa Cruz</option>
                                <option value="OR" {{ $cliente->dpto == 'OR' ? 'selected' : '' }}>Oruro</option>
                                <option value="PT" {{ $cliente->dpto == 'PT' ? 'selected' : '' }}>Potosí</option>
                                <option value="TJ" {{ $cliente->dpto == 'TJ' ? 'selected' : '' }}>Tarija</option>
                                <option value="BN" {{ $cliente->dpto == 'BN' ? 'selected' : '' }}>Beni</option>
                                <option value="PD" {{ $cliente->dpto == 'PD' ? 'selected' : '' }}>Pando</option>
                                <option value="CH" {{ $cliente->dpto == 'CH' ? 'selected' : '' }}>Chuquisaca</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Nombre *</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $cliente->nombre }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Apellido Paterno *</label>
                            <input type="text" name="paterno" class="form-control" value="{{ $cliente->paterno }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Apellido Materno *</label>
                            <input type="text" name="materno" class="form-control" value="{{ $cliente->materno }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Fecha de Nacimiento *</label>
                            <input type="date" name="fecha_nac" class="form-control" value="{{ $cliente->fecha_nac }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Celular *</label>
                            <input type="text" name="celular" class="form-control" value="{{ $cliente->celular }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control" value="{{ $cliente->correo }}">
                    </div>
                    <div class="mb-3">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                            <option value="ACTIVO" {{ $cliente->estado == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                            <option value="INACTIVO" {{ $cliente->estado == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-solid">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection