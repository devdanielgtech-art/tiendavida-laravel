@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4"><i class="fas fa-envelope" style="color: #1a237e;"></i> Contáctanos</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="p-4" style="background: white; border-radius: 10px; border: 2px solid #1a237e;">
                <h3><i class="fas fa-paper-plane" style="color: #1a237e;"></i> Envíanos un mensaje</h3>
                <form action="{{ route('contacto.enviar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mensaje</label>
                        <textarea name="mensaje" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-solid">
                        <i class="fas fa-paper-plane"></i> Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4" style="background: white; border-radius: 10px; border: 2px solid #1a237e;">
                <h3><i class="fas fa-map-marker-alt" style="color: #1a237e;"></i> Información de Contacto</h3>
                <p><i class="fas fa-map-marker-alt" style="color: #1a237e; width: 25px;"></i> Av. Juan Pablo II, Zona 16 de Julio, El Alto - Bolivia</p>
                <p><i class="fas fa-phone" style="color: #1a237e; width: 25px;"></i> +591 73286213</p>
                <p><i class="fas fa-envelope" style="color: #1a237e; width: 25px;"></i> info@tiendavida.com</p>
                <p><i class="fas fa-clock" style="color: #1a237e; width: 25px;"></i> Lunes a Sábado: 9:00 - 20:00</p>
                <hr>
                <h5><i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp</h5>
                <p>Escríbenos al <strong>+591 73286213</strong> para atención inmediata.</p>
                <a href="https://wa.me/59173286213" target="_blank" class="btn btn-success-solid">
                    <i class="fab fa-whatsapp"></i> Chatear por WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection