@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header" style="background-color: #1a237e; color: white;">
                <h4 class="mb-0"><i class="fas fa-user-plus"></i> Nuevo Cliente</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.clientes.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>CI *</label>
                            <input type="text" name="ci" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Departamento *</label>
                            <select name="dpto" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="LP">La Paz</option>
                                <option value="CB">Cochabamba</option>
                                <option value="SC">Santa Cruz</option>
                                <option value="OR">Oruro</option>
                                <option value="PT">Potosí</option>
                                <option value="TJ">Tarija</option>
                                <option value="BN">Beni</option>
                                <option value="PD">Pando</option>
                                <option value="CH">Chuquisaca</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Apellido Paterno *</label>
                            <input type="text" name="paterno" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Apellido Materno *</label>
                            <input type="text" name="materno" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Fecha de Nacimiento *</label>
                            <input type="date" name="fecha_nac" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Celular *</label>
                            <input type="text" name="celular" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary-solid">
                        <i class="fas fa-save"></i> Guardar Cliente
                    </button>
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection