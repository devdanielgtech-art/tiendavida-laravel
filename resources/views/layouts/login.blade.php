<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tienda Vida - Iniciar Sesión</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        
        .login-box {
            background: white;
            border: 2px solid #1a237e;
            border-radius: 12px;
            padding: 40px 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .login-box .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-box .logo h2 {
            color: #1a237e;
            font-weight: bold;
            margin: 0;
        }
        
        .login-box .logo h2 span {
            color: #ffd600;
        }
        
        .login-box .logo p {
            color: #666;
            font-size: 14px;
            margin: 5px 0 0;
        }
        
        .login-box .form-label {
            font-weight: 600;
            color: #333;
        }
        
        .login-box .btn-login {
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
        }
        
        .login-box .btn-login:hover {
            background-color: #0d47a1;
            color: white;
        }
        
        .login-box .captcha-box {
            background: #e8eaf6;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #1a237e;
            font-family: monospace;
        }
        
        .login-box .captcha-refresh {
            cursor: pointer;
            color: #1a237e;
            font-size: 14px;
        }
        
        .login-box .captcha-refresh:hover {
            color: #ffd600;
        }
        
        .login-box .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 14px;
        }
        
        .login-box .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
        
        .login-footer a {
            color: #1a237e;
            text-decoration: none;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }
        
        .input-group-text {
            background-color: #1a237e;
            color: white;
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        @yield('content')
    </div>
</body>
</html>