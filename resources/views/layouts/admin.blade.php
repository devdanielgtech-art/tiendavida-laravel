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
            font-size: 13px;
        }
        .header-top a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }
        .header-top a:hover { color: var(--gold); }
        
        .header-main {
            background-color: var(--secondary);
            padding: 10px 0;
        }
        .header-main .titulo-dashboard {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin: 0;
        }
        .header-main .titulo-dashboard span {
            color: var(--gold);
        }
        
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
        
        .content {
            flex: 1;
            padding: 20px;
        }
        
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
        
        .buscador-productos {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .buscador-productos .btn-buscar {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .buscador-productos .btn-buscar:hover {
            background-color: var(--secondary);
            color: white;
        }
        
        .footer-principal {
            background-color: #0d0d0d;
            color: #ccc;
            padding: 15px 0;
            text-align: center;
        }
        .footer-principal .text-gold {
            color: var(--gold);
        }
        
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
    </style>
</head>
<body>
    <div id="app">
        <!-- HEADER TOP -->
        <div class="header-top">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fas fa-phone"></i> <a href="tel:59173286213">+591 73286213</a>
                        <i class="fas fa-envelope ms-3"></i> <a href="mailto:info@tiendavida.com">info@tiendavida.com</a>
                    </div>
                    <div class="col-md-6 text-end">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Salir
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- HEADER MAIN -->
        <div class="header-main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <h4 class="titulo-dashboard">
                            <i class="fas fa-store"></i> Tienda <span>Vida</span> - Panel de Control
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- WRAPPER -->
        <div class="wrapper">
            <!-- SIDEBAR -->
            <nav class="sidebar">
                <div class="logo-sidebar">
                    <h4><i class="fas fa-store"></i> Tienda <span>Vida</span></h4>
                    <small style="color: rgba(255,255,255,0.6);">Sistema de Ventas</small>
                </div>

                <div class="nav-sidebar">
                    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>

                    @auth
                        @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'vendedor')
                            <div class="nav-divider"></div>
                            <div class="nav-label">GESTION</div>

                            <a href="{{ route('admin.productos.index') }}" class="nav-item {{ request()->routeIs('admin.productos.*') ? 'active' : '' }}">
                                <i class="fas fa-boxes"></i> Productos
                            </a>

                            <a href="{{ route('admin.clientes.index') }}" class="nav-item {{ request()->routeIs('admin.clientes.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i> Clientes
                            </a>

                            <a href="{{ route('admin.ventas.index') }}" class="nav-item {{ request()->routeIs('admin.ventas.*') ? 'active' : '' }}">
                                <i class="fas fa-dollar-sign"></i> Ventas
                            </a>

                            <a href="{{ route('admin.pedidos.index') }}" class="nav-item {{ request()->routeIs('admin.pedidos.*') ? 'active' : '' }}">
                                <i class="fas fa-shopping-cart"></i> Pedidos
                            </a>

                            <div class="nav-divider"></div>
                            <div class="nav-label">REPORTES</div>

                            <a href="{{ route('reportes.ventas') }}" class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt"></i> Reportes
                            </a>
                        @endif

                        @if(Auth::user()->rol == 'admin')
                            <div class="nav-divider"></div>
                            <div class="nav-label">ADMINISTRACION</div>

                            <a href="{{ route('admin.usuarios.index') }}" class="nav-item {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                                <i class="fas fa-user-cog"></i> Usuarios
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>

            <!-- CONTENIDO -->
            <main class="content">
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

                @yield('content')
            </main>
        </div>

        <!-- FOOTER -->
        <footer class="footer-principal">
            <div class="container">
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