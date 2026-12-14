@extends('layouts.login')

@section('content')
<div class="login-box">
    <div class="logo">
        <h2><i class="fas fa-store"></i> Tienda <span>Vida</span></h2>
        <p>Iniciar Sesión</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo Electrónico</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="ejemplo@correo.com">
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Código de Seguridad</label>
            <div class="captcha-box" id="captcha-box">
                {{ session('captcha_code') ?? '123456' }}
            </div>
            <div class="mt-2 d-flex justify-content-between align-items-center">
                <input type="text" class="form-control" name="captcha" placeholder="Ingresa el código" required style="width: 70%;">
                <span class="captcha-refresh" onclick="recargarCaptcha()">
                    <i class="fas fa-sync-alt"></i> Recargar
                </span>
            </div>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Ingresar
        </button>
    </form>
</div>

<div class="login-footer">
    <p>© {{ date('Y') }} <a href="{{ route('home') }}">Tienda Vida</a> - Desarrollado por IngDev DQG</p>
</div>

<script>
function recargarCaptcha() {
    fetch('{{ route("refresh-captcha") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('captcha-box').innerHTML = data.captcha_code;
        })
        .catch(error => console.log('Error:', error));
}
</script>
@endsection