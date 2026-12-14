<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\CatalogoController;
use App\Http\Controllers\Public\CarritoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\VentaController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ReporteController;

// =============================================
// RUTAS PÚBLICAS
// =============================================
Route::get('/', [CatalogoController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/producto/{id}', [CatalogoController::class, 'show'])->name('producto.detalle');
Route::get('/categoria/{id}', [CatalogoController::class, 'categoria'])->name('categoria');
Route::get('/buscar', [CatalogoController::class, 'buscar'])->name('buscar');
Route::get('/nosotros', [CatalogoController::class, 'nosotros'])->name('nosotros');
Route::get('/contacto', [CatalogoController::class, 'contacto'])->name('contacto');
Route::post('/contacto/enviar', [CatalogoController::class, 'enviarContacto'])->name('contacto.enviar');

// =============================================
// RUTAS DEL CARRITO
// =============================================
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/carrito/checkout', [CarritoController::class, 'checkout'])->name('carrito.checkout');
Route::post('/carrito/checkout', [CarritoController::class, 'procesarCheckout'])->name('carrito.checkout.procesar');

// =============================================
// RUTAS DE AUTENTICACIÓN
// =============================================
Auth::routes();

// =============================================
// REFRESH CAPTCHA
// =============================================
Route::get('/refresh-captcha', [App\Http\Controllers\Auth\LoginController::class, 'refreshCaptcha'])->name('refresh-captcha');

// =============================================
// RUTAS PROTEGIDAS - DASHBOARD
// =============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// =============================================
// RUTAS ADMIN - SOLO ADMINISTRADORES Y VENDEDORES
// =============================================
Route::middleware(['auth', \App\Http\Middleware\VendedorMiddleware::class])->prefix('admin')->group(function () {
    
    // =============================================
    // PRODUCTOS
    // =============================================
    Route::get('/productos', [ProductoController::class, 'index'])->name('admin.productos.index');
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('admin.productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('admin.productos.store');
    Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('admin.productos.edit');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('admin.productos.update');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('admin.productos.destroy');
    
    // =============================================
    // CLIENTES
    // =============================================
    Route::get('/clientes', [ClienteController::class, 'index'])->name('admin.clientes.index');
    Route::get('/clientes/create', [ClienteController::class, 'create'])->name('admin.clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('admin.clientes.store');
    Route::get('/clientes/{id}/edit', [ClienteController::class, 'edit'])->name('admin.clientes.edit');
    Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('admin.clientes.update');
    Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('admin.clientes.destroy');
    
    // =============================================
    // VENTAS
    // =============================================
    Route::get('/ventas', [VentaController::class, 'index'])->name('admin.ventas.index');
    Route::get('/ventas/create', [VentaController::class, 'create'])->name('admin.ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('admin.ventas.store');
    Route::get('/ventas/{id}', [VentaController::class, 'show'])->name('admin.ventas.show');
    Route::delete('/ventas/{id}', [VentaController::class, 'destroy'])->name('admin.ventas.destroy');
    
    // =============================================
    // PEDIDOS
    // =============================================
    Route::get('/pedidos', [PedidoController::class, 'index'])->name('admin.pedidos.index');
    Route::get('/pedidos/{id}', [PedidoController::class, 'show'])->name('admin.pedidos.show');
    Route::put('/pedidos/{id}', [PedidoController::class, 'update'])->name('admin.pedidos.update');
    Route::delete('/pedidos/{id}', [PedidoController::class, 'destroy'])->name('admin.pedidos.destroy');  // ✅ NUEVA RUTA PARA ELIMINAR
    
    // =============================================
    // REPORTES
    // =============================================
    Route::get('/reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('/reportes/ventas-pdf', [ReporteController::class, 'ventasPdf'])->name('reportes.ventas.pdf');
});

// =============================================
// RUTAS EXCLUSIVAS PARA ADMINISTRADORES
// =============================================
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
    
    // =============================================
    // USUARIOS (SOLO ADMIN)
    // =============================================
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios.index');
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('admin.usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('admin.usuarios.store');
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('admin.usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('admin.usuarios.update');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
});

// =============================================
// RUTAS PARA PRUEBAS CON POSTMAN (DEVUELVEN JSON)
// =============================================
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin/test')->group(function () {
    
    Route::get('/productos', function () {
        return response()->json(App\Models\Producto::all());
    });

    Route::get('/productos/{id}', function ($id) {
        $producto = App\Models\Producto::find($id);
        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        return response()->json($producto);
    });

    Route::get('/categorias', function () {
        return response()->json(App\Models\Categoria::all());
    });

    Route::get('/clientes', function () {
        return response()->json(App\Models\Cliente::all());
    });

    Route::get('/contar-productos', function () {
        return response()->json([
            'total' => App\Models\Producto::count()
        ]);
    });
});