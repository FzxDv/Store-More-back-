<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\VentaPresencialController;
use App\Http\Controllers\DireccionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
Route::get('/prueba-api', fn() => 'Hola desde api.php');


// ------------------- AUTENTICACIÓN -------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');


// ------------------- PRODUCTOS -------------------
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);

// Solo admin
// PRODUCTOS (admin desde frontend)
Route::post('/productos', [ProductoController::class, 'store']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);



// ------------------- CARRITO -------------------
Route::get('/carrito/{id_usuario}', [CarritoController::class, 'index']);
Route::post('/carrito/{id_usuario}/add', [CarritoController::class, 'add']);
Route::delete('/carrito/{id_usuario}/remove/{id_producto}', [CarritoController::class, 'remove']);
Route::delete('/carrito/{id_usuario}/clear', [CarritoController::class, 'clear']);


// ------------------- PEDIDOS -------------------
// Usuario
Route::get('/pedidos/{id_usuario}', [PedidoController::class, 'getPedidosByUser']);
Route::post('/pedidos/{id_usuario}', [PedidoController::class, 'store']); // confirmar pedido

// Admin
Route::put('/pedidos/{id_pedido}', [PedidoController::class, 'update']);
Route::get('/pedidos', [PedidoController::class, 'getAll']); // para admin
Route::delete('/pedidos/{id_pedido}', [PedidoController::class, 'destroy']); // si vas a permitir eliminar


// ------------------- REPORTES -------------------
Route::get('/reportes/ventas', [ReporteController::class, 'ventas']);       // JSON
Route::get('/reportes/ventas/pdf', [ReporteController::class, 'ventasPdf']); // PDF


// ------------------- VENTAS PRESENCIALES -------------------



Route::prefix('ventas-presenciales')->group(function () {
    Route::get('/', [VentaPresencialController::class, 'index']);         // Listar todas
    Route::get('/{id}', [VentaPresencialController::class, 'show']);      // Ver una
    Route::post('/', [VentaPresencialController::class, 'store']);        // Crear venta
    Route::put('/{id}', [VentaPresencialController::class, 'update']);    // Actualizar
    Route::delete('/{id}', [VentaPresencialController::class, 'destroy']); // Eliminar

    // 📌 Generar boleta en PDF
    Route::get('/{id}/boleta', [VentaPresencialController::class, 'boleta']);
});

// ------------------- DIRECCIONES -------------------
Route::get('/usuarios/{id_usuario}/direcciones', [DireccionController::class, 'index']);
Route::post('/usuarios/{id_usuario}/direcciones', [DireccionController::class, 'store']);
Route::put('/direcciones/{id_direccion}', [DireccionController::class, 'update']);
Route::delete('/direcciones/{id_direccion}', [DireccionController::class, 'destroy']);
