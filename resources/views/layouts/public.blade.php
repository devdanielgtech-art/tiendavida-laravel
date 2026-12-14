<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tienda Vida') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #1a237e;
            --secondary: #0d47a1;
            --success: #2e7d32;
            --danger: #c62828;
            --warning: #e65100;
            --background: #f5f5f5;
            --gold: #ffd600;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background);
            color: #1a1a1a;
        }
        
        .header-top {
            background-color: var(--primary);
            color: white;
            padding: 8px 0;
            font-size: 12px;
        }
        .header-top a {
            color: white;
            text-decoration: none;
            margin: 0 8px;
        }
        .header-top a:hover { color: var(--gold); }
        
        .header-main {
            background-color: var(--secondary);
            padding: 12px 0;
        }
        .header-main .logo {
            font-size: 22px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        .header-main .logo span { color: var(--gold); }
        
        .search-mobile {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }
        .search-mobile input {
            flex: 1;
            border-radius: 5px;
            border: none;
            padding: 8px 12px;
            font-size: 14px;
        }
        .search-mobile .btn-gold {
            background-color: var(--gold);
            color: var(--primary);
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
            white-space: nowrap;
        }
        
        .navbar-custom {
            background-color: var(--primary);
            padding: 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-custom .navbar-nav {
            margin: 0 auto;
        }
        .navbar-custom .navbar-nav .nav-link {
            color: white;
            padding: 12px 16px;
            font-weight: 500;
            transition: background 0.3s;
            font-size: 14px;
        }
        .navbar-custom .navbar-nav .nav-link:hover {
            background-color: var(--secondary);
            color: white;
        }
        .navbar-custom .navbar-nav .nav-link i {
            margin-right: 6px;
        }
        .navbar-custom .navbar-toggler {
            border-color: rgba(255,255,255,0.5);
            padding: 6px 10px;
        }
        .navbar-custom .navbar-toggler-icon {
            filter: invert(1);
        }
        
        .navbar-custom .dropdown-menu {
            background-color: white;
            border: 2px solid var(--primary);
            border-radius: 0 0 8px 8px;
            padding: 0;
            min-width: 180px;
        }
        .navbar-custom .dropdown-item {
            padding: 10px 18px;
            border-bottom: 1px solid #eee;
            transition: background 0.3s;
            font-size: 14px;
        }
        .navbar-custom .dropdown-item:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .banner-principal {
            background-color: var(--primary);
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .banner-principal h1 {
            font-size: 28px;
            font-weight: bold;
        }
        .banner-principal h1 span {
            color: var(--gold);
        }
        .banner-principal p {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 10px;
        }
        .banner-principal .btn-gold {
            background-color: var(--gold);
            color: var(--primary);
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            transition: background 0.3s;
            display: inline-block;
            margin-top: 15px;
        }
        .banner-principal .btn-gold:hover {
            background-color: #ffc400;
            color: var(--primary);
        }
        
        .producto-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            position: relative;
        }
        .producto-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .producto-card .imagen {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            background: #e0e0e0;
        }
        .producto-card .nombre {
            font-size: 15px;
            font-weight: bold;
            margin: 8px 0 3px;
            color: var(--primary);
        }
        .producto-card .modelo {
            font-size: 12px;
            color: #666;
            margin-bottom: 3px;
        }
        .producto-card .precio {
            font-size: 18px;
            font-weight: bold;
            color: var(--success);
        }
        .producto-card .btn-agregar {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            width: 100%;
            font-size: 13px;
            transition: background 0.3s;
        }
        .producto-card .btn-agregar:hover {
            background-color: var(--secondary);
        }
        .producto-card .btn-ver {
            background-color: #e0e0e0;
            color: #333;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            width: 100%;
            margin-top: 4px;
            font-size: 13px;
            transition: background 0.3s;
        }
        .producto-card .btn-ver:hover {
            background-color: #ccc;
        }
        .producto-card .stock-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--success);
            color: white;
            padding: 2px 8px;
            border-radius: 15px;
            font-size: 10px;
        }
        .producto-card .sin-stock {
            background: var(--danger);
        }
        
        .categoria-card {
            background: white;
            border: 2px solid var(--primary);
            border-radius: 10px;
            padding: 15px 10px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 15px;
        }
        .categoria-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .categoria-card i {
            font-size: 32px;
            color: var(--primary);
        }
        .categoria-card h5 {
            margin-top: 8px;
            color: #1a1a1a;
            font-weight: 600;
            font-size: 14px;
        }
        
        .btn-primary-solid {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
            display: inline-block;
            text-align: center;
        }
        .btn-primary-solid:hover {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-gold {
            background-color: var(--gold);
            color: var(--primary);
            border: none;
            padding: 8px 18px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
            display: inline-block;
            text-align: center;
        }
        .btn-gold:hover {
            background-color: #ffc400;
            color: var(--primary);
        }
        
        .btn-success-solid {
            background-color: var(--success);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
            display: inline-block;
            text-align: center;
        }
        .btn-success-solid:hover {
            background-color: #1b5e20;
            color: white;
        }
        
        .cart-badge {
            background-color: var(--gold);
            color: var(--primary);
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: bold;
            margin-left: 4px;
        }
        
        .cart-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
        }
        .cart-float .btn-cart {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 50px;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: transform 0.3s;
        }
        .cart-float .btn-cart:hover {
            transform: scale(1.05);
        }
        .cart-float .badge-float {
            background-color: var(--gold);
            color: var(--primary);
            border-radius: 50%;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }
        
        .footer-principal {
            background-color: #0d0d0d;
            color: #ccc;
            padding: 30px 0 15px;
            margin-top: 40px;
        }
        .footer-principal h5 {
            color: white;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .footer-principal .text-gold {
            color: var(--gold);
        }
        .footer-principal a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
        }
        .footer-principal a:hover {
            color: var(--gold);
        }
        .footer-principal .social-icon {
            display: inline-block;
            margin-right: 12px;
            font-size: 20px;
            color: #ccc;
            transition: color 0.3s;
        }
        .footer-principal .social-icon:hover {
            color: var(--gold);
        }
        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 12px;
            margin-top: 15px;
            text-align: center;
            font-size: 12px;
        }
        
        /* ===== ALERTAS PERSONALIZADAS (SIN BOOTSTRAP) ===== */
        .alert-custom {
            border-radius: 8px;
            padding: 14px 20px;
            margin-bottom: 16px;
            border: none !important;
            color: #ffffff !important;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            position: relative;
        }
        .alert-custom i {
            margin-right: 10px;
            font-size: 18px;
            color: #ffffff !important;
        }
        .alert-custom .btn-close-custom {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #ffffff;
            font-size: 20px;
            cursor: pointer;
            opacity: 0.8;
        }
        .alert-custom .btn-close-custom:hover {
            opacity: 1;
        }
        .alert-custom ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        .alert-custom ul li {
            list-style: disc;
            color: #ffffff !important;
        }

        .alert-exito {
            background-color: #2e7d32 !important;
            border-left: 6px solid #1b5e20 !important;
        }

        .alert-error {
            background-color: #c62828 !important;
            border-left: 6px solid #b71c1c !important;
        }

        .alert-advertencia {
            background-color: #e65100 !important;
            border-left: 6px solid #bf360c !important;
        }

        .alert-info-custom {
            background-color: #1a237e !important;
            border-left: 6px solid #0d47a1 !important;
        }
        
        @media (max-width: 991px) {
            .header-top .text-end { text-align: left !important; margin-top: 5px; }
            .navbar-custom .navbar-nav { margin: 0; }
            .navbar-custom .navbar-nav .nav-link { padding: 10px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
            .navbar-custom .dropdown-menu { border: none; background-color: var(--primary); border-radius: 0; padding-left: 20px; }
            .navbar-custom .dropdown-item { color: white; border-bottom: 1px solid rgba(255,255,255,0.1); }
            .navbar-custom .dropdown-item:hover { background-color: var(--secondary); color: white; }
            .banner-principal { padding: 30px 15px; }
            .banner-principal h1 { font-size: 24px; }
            .producto-card .imagen { height: 130px; }
        }
        
        @media (max-width: 576px) {
            .header-main .logo { font-size: 18px; }
            .banner-principal h1 { font-size: 20px; }
            .banner-principal p { font-size: 13px; }
            .producto-card .imagen { height: 100px; }
            .producto-card .nombre { font-size: 13px; }
            .producto-card .precio { font-size: 15px; }
            .producto-card .btn-agregar, .producto-card .btn-ver { font-size: 11px; padding: 5px 8px; }
            .categoria-card i { font-size: 24px; }
            .categoria-card h5 { font-size: 12px; }
            .footer-principal { padding: 20px 0 10px; }
            .cart-float .btn-cart { padding: 10px 14px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- HEADER TOP -->
        <div class="header-top">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-6 text-center text-md-start">
                        <i class="fas fa-phone"></i> <a href="tel:59173286213">+591 73286213</a>
                        <i class="fas fa-envelope ms-2 ms-md-3"></i> <a href="mailto:info@tiendavida.com">info@tiendavida.com</a>
                    </div>
                    <div class="col-12 col-md-6 text-center text-md-end">
                        @auth
                            <i class="fas fa-user"></i> <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                            @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'vendedor')
                                <a href="{{ route('dashboard') }}" style="color: var(--gold);">
                                    <i class="fas fa-tachometer-alt"></i> <span class="d-none d-sm-inline">Panel</span>
                                </a>
                            @endif
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> <span class="d-none d-sm-inline">Salir</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Iniciar Sesion</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- HEADER MAIN -->
        <div class="header-main">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-6 col-md-4">
                        <a href="{{ route('home') }}" class="logo">
                            <i class="fas fa-store"></i> Tienda <span>Vida</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 text-end text-md-center">
                        <div class="d-none d-md-block">
                            <form action="{{ route('buscar') }}" method="GET" class="d-flex">
                                <input type="text" name="q" class="form-control" placeholder="Buscar..." value="{{ request('q') }}" style="border-radius: 5px 0 0 5px; border: none;">
                                <button type="submit" class="btn btn-gold" style="border-radius: 0 5px 5px 0;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 text-end">
                        <a href="{{ route('carrito') }}" class="btn btn-gold" style="font-size: 13px; padding: 6px 12px;">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="d-none d-sm-inline">Carrito</span>
                            <span class="cart-badge">
                                {{ session()->get('carrito') ? count(session()->get('carrito')) : 0 }}
                            </span>
                        </a>
                    </div>
                </div>
                <div class="row d-md-none mt-2">
                    <div class="col-12">
                        <form action="{{ route('buscar') }}" method="GET" class="search-mobile">
                            <input type="text" name="q" class="form-control" placeholder="Buscar productos..." value="{{ request('q') }}">
                            <button type="submit" class="btn-gold">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublica">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navPublica">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="fas fa-home"></i> Inicio
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-list"></i> Categorias
                            </a>
                            <ul class="dropdown-menu">
                                @php
                                    $categorias = App\Models\Categoria::where('estado', 'activo')->get();
                                @endphp
                                @foreach($categorias as $cat)
                                    <li>
                                        <a class="dropdown-item" href="{{ route('categoria', $cat->id) }}">
                                            <i class="fas {{ $cat->icono ?? 'fa-box' }}"></i> {{ $cat->nombre }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('nosotros') }}">
                                <i class="fas fa-info-circle"></i> Nosotros
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contacto') }}">
                                <i class="fas fa-envelope"></i> Contacto
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- CONTENIDO -->
        <main>
            <div class="container mt-3">
                <!-- ============================================= -->
                <!-- MENSAJES DE ALERTA PERSONALIZADOS             -->
                <!-- ============================================= -->

                <!-- Mensaje de éxito - Verde -->
                @if(session('success'))
                    <div class="alert-custom alert-exito">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close-custom" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                @endif

                <!-- Mensaje de error - Rojo -->
                @if(session('error'))
                    <div class="alert-custom alert-error">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close-custom" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                @endif

                <!-- Mensaje de información - Azul -->
                @if(session('info'))
                    <div class="alert-custom alert-info-custom">
                        <i class="fas fa-info-circle"></i> {{ session('info') }}
                        <button type="button" class="btn-close-custom" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                @endif

                <!-- Mensaje de advertencia - Naranja -->
                @if(session('warning'))
                    <div class="alert-custom alert-advertencia">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                        <button type="button" class="btn-close-custom" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                @endif

                <!-- Errores de validación - Rojo -->
                @if($errors->any())
                    <div class="alert-custom alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close-custom" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                @endif
            </div>
            
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="footer-principal">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <h5><i class="fas fa-store text-gold"></i> Tienda Vida</h5>
                        <p style="font-size: 13px;">Somos una tienda de electrodomesticos comprometida con ofrecer los mejores productos al mejor precio.</p>
                        <div class="mt-2">
                            <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-3 mb-md-0">
                        <h5 style="font-size: 15px;">Enlaces</h5>
                        <a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Inicio</a>
                        <a href="{{ route('nosotros') }}"><i class="fas fa-chevron-right"></i> Nosotros</a>
                        <a href="{{ route('contacto') }}"><i class="fas fa-chevron-right"></i> Contacto</a>
                        <a href="{{ route('carrito') }}"><i class="fas fa-chevron-right"></i> Carrito</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <h5 style="font-size: 15px;">Contacto</h5>
                        <p style="font-size: 12px; margin-bottom: 3px;"><i class="fas fa-map-marker-alt text-gold"></i> Av. Juan Pablo II, El Alto</p>
                        <p style="font-size: 12px; margin-bottom: 3px;"><i class="fas fa-phone text-gold"></i> +591 73286213</p>
                        <p style="font-size: 12px; margin-bottom: 3px;"><i class="fas fa-envelope text-gold"></i> info@tiendavida.com</p>
                        <p style="font-size: 12px; margin-bottom: 0;"><i class="fas fa-clock text-gold"></i> Lun-Sab: 9:00 - 20:00</p>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} <span class="text-gold">Tienda Vida</span> - 
                        Desarrollado por <span class="text-gold">IngDev DQG</span>
                    </p>
                </div>
            </div>
        </footer>

        <!-- CARRITO FLOTANTE -->
        <div class="cart-float">
            <a href="{{ route('carrito') }}" class="btn-cart">
                <i class="fas fa-shopping-cart"></i>
                <span class="badge-float">
                    {{ session()->get('carrito') ? count(session()->get('carrito')) : 0 }}
                </span>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>