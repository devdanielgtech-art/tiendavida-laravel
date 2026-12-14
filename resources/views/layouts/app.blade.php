<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tienda Vida') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Estilos personalizados -->
    <style>
        /* ===== COLORES SÓLIDOS ===== */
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
        
        /* ===== SIDEBAR ===== */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: var(--primary);
            color: white;
            min-height: 100vh;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar .logo-sidebar {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .logo-sidebar h4 {
            color: white;
            margin: 0;
        }
        
        .sidebar .logo-sidebar h4 span {
            color: var(--gold);
        }
        
        .sidebar .nav-sidebar {
            padding: 10px 0;
        }
        
        .sidebar .nav-sidebar .nav-item {
            padding: 10px 20px;
            color: #ccc;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar .nav-sidebar .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--gold);
        }
        
        .sidebar .nav-sidebar .nav-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: var(--gold);
        }
        
        .sidebar .nav-sidebar .nav-item i {
            width: 25px;
            margin-right: 10px;
        }
        
        .sidebar .nav-sidebar .nav-divider {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin: 10px 20px;
        }
        
        .sidebar .nav-sidebar .nav-label {
            padding: 10px 20px;
            color: rgba(255,255,255,0.5);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* ===== CONTENIDO ===== */
        .content {
            flex: 1;
            padding: 20px;
        }
        
        /* ===== HEADER TOP ===== */
        .header-top {
            background-color: var(--primary);
            color: white;
            padding: 10px 0;
        }
        .header-top a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }
        .header-top a:hover { color: var(--gold); }
        
        /* ===== HEADER MAIN ===== */
        .header-main {
            background-color: var(--secondary);
            padding: 15px 0;
        }
        .header-main .logo {
            font-size: 28px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        .header-main .logo span { color: var(--gold); }
        
        /* ===== BOTONES ===== */
        .btn-primary-solid {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-primary-solid:hover {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-success-solid {
            background-color: var(--success);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-success-solid:hover {
            background-color: #1b5e20;
            color: white;
        }
        
        .btn-danger-solid {
            background-color: var(--danger);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-danger-solid:hover {
            background-color: #b71c1c;
            color: white;
        }
        
        .btn-gold {
            background-color: var(--gold);
            color: var(--primary);
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-gold:hover {
            background-color: #ffc400;
            color: var(--primary);
        }
        
        /* ===== CART BADGE ===== */
        .cart-badge {
            background-color: var(--gold);
            color: var(--primary);
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }
        
        /* ===== CATEGORÍAS ===== */
        .categoria-card {
            background: white;
            border: 2px solid var(--primary);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
        }
        .categoria-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        .categoria-card i {
            font-size: 48px;
            color: var(--primary);
        }
        .categoria-card h5 {
            margin-top: 10px;
            color: #1a1a1a;
        }
        
        /* ===== PRODUCTOS ===== */
        .producto-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .producto-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .producto-card .imagen {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            background: #e0e0e0;
        }
        .producto-card .nombre {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0 5px;
            color: var(--primary);
        }
        .producto-card .precio {
            font-size: 22px;
            font-weight: bold;
            color: var(--success);
        }
        .producto-card .btn-agregar {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            width: 100%;
            transition: background 0.3s;
        }
        .producto-card .btn-agregar:hover {
            background-color: var(--secondary);
        }
        
        /* ===== DASHBOARD ===== */
        .dashboard-card {
            background: white;
            border-left: 5px solid var(--primary);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .dashboard-card .numero {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary);
        }
        
        /* ===== LOGIN ===== */
        .login-box {
            background: white;
            border: 2px solid var(--primary);
            border-radius: 10px;
            padding: 30px;
            max-width: 400px;
            margin: 50px auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .login-box h2 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 25px;
        }
        .captcha-box {
            background: #e8eaf6;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 5px;
            color: var(--primary);
        }
        
        /* ===== FOOTER ===== */
        .footer-principal {
            background-color: #0d0d0d;
            color: #ccc;
            padding: 20px 0;
            margin-top: 50px;
        }
        .footer-principal .text-gold {
            color: var(--gold);
        }
        
        /* ===== TABLAS ===== */
        .table-principal {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .table-principal thead {
            background-color: var(--primary);
            color: white;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }
            .wrapper {
                flex-direction: column;
            }
            .producto-card .imagen { height: 150px; }
            .login-box { margin: 20px 15px; padding: 20px; }
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- ===== HEADER TOP ===== -->
        <div class="header-top">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fas fa-phone"></i> <a href="tel:59173286213">+591 73286213</a>
                        <i class="fas fa-envelope ms-3"></i> <a href="mailto:info@tiendavida.com">info@tiendavida.com</a>
                    </div>
                    <div class="col-md-6 text-end">
                        @auth
                            <i class="fas fa-user"></i> {{ Auth::user()->name }}
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Salir
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Login</a>
                            <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Registrarse</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== HEADER MAIN ===== -->
        <div class="header-main">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <a href="{{ route('home') }}" class="logo">
                            <i class="fas fa-store"></i> Tienda <span>Vida</span>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <form action="{{ route('buscar') }}" method="GET" class="d-flex">
                            <input type="text" name="q" class="form-control" placeholder="Buscar productos...">
                            <button type="submit" class="btn btn-gold ms-2">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('carrito') }}" class="btn btn-gold">
                            <i class="fas fa-shopping-cart"></i> Carrito
                            <span class="cart-badge" id="cart-count">
                                {{ session()->get('carrito') ? count(session()->get('carrito')) : 0 }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== WRAPPER (SIDEBAR + CONTENIDO) ===== -->
        <div class="wrapper">
            <!-- ===== SIDEBAR ===== -->
            <nav class="sidebar">
                <div class="logo-sidebar">
                    <h4><i class="fas fa-store"></i> Tienda <span>Vida</span></h4>
                    <small style="color: rgba(255,255,255,0.6);">Sistema de Ventas</small>
                </div>

                <div class="nav-sidebar">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>

                    @auth
                        @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'vendedor')
                            <div class="nav-divider"></div>
                            <div class="nav-label">GESTIÓN</div>

                            <!-- Productos -->
                            <a href="{{ route('admin.productos.index') }}" class="nav-item {{ request()->routeIs('admin.productos.*') ? 'active' : '' }}">
                                <i class="fas fa-boxes"></i> Productos
                            </a>

                            <!-- Clientes -->
                            <a href="{{ route('admin.clientes.index') }}" class="nav-item {{ request()->routeIs('admin.clientes.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i> Clientes
                            </a>

                            <!-- Ventas -->
                            <a href="{{ route('admin.ventas.index') }}" class="nav-item {{ request()->routeIs('admin.ventas.*') ? 'active' : '' }}">
                                <i class="fas fa-dollar-sign"></i> Ventas
                            </a>

                            <!-- Pedidos -->
                            <a href="{{ route('admin.pedidos.index') }}" class="nav-item {{ request()->routeIs('admin.pedidos.*') ? 'active' : '' }}">
                                <i class="fas fa-shopping-cart"></i> Pedidos
                            </a>

                            <div class="nav-divider"></div>
                            <div class="nav-label">REPORTES</div>

                            <!-- Reportes -->
                            <a href="{{ route('reportes.ventas') }}" class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt"></i> Reportes
                            </a>
                        @endif

                        <!-- ===== MENÚ SOLO PARA ADMIN ===== -->
                        @if(Auth::user()->rol == 'admin')
                            <div class="nav-divider"></div>
                            <div class="nav-label">ADMINISTRACIÓN</div>

                            <!-- Usuarios (SOLO ADMIN) -->
                            <a href="{{ route('admin.usuarios.index') }}" class="nav-item {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                                <i class="fas fa-user-cog"></i> Usuarios
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>

            <!-- ===== CONTENIDO ===== -->
            <main class="content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>

        <!-- ===== FOOTER ===== -->
        <footer class="footer-principal">
            <div class="container text-center">
                <p class="mb-0">
                    &copy; {{ date('Y') }} <span class="text-gold">Tienda Vida</span> - 
                    Desarrollado por <span class="text-gold">IngDev DQG</span> | 
                    Todos los derechos reservados
                </p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>