<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ✅ IMPORTACIÓN DE TODOS LOS CONTROLADORES
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\UsuarioController; // ✅ AGREGADO

// ------------------------------
// RUTAS CLIENTES
// ------------------------------
Route::get('clientes', [ClienteController::class, 'index']);
Route::post('clientes', [ClienteController::class, 'store']);
Route::get('clientes/{id}', [ClienteController::class, 'show']);
Route::put('clientes/{id}', [ClienteController::class, 'update']);
Route::patch('clientes/{id}', [ClienteController::class, 'update']);
Route::delete('clientes/{id}', [ClienteController::class, 'destroy']);

// ------------------------------
// RUTAS EMPLEADOS
// ------------------------------
Route::get('empleados', [EmpleadoController::class, 'index']);
Route::post('empleados', [EmpleadoController::class, 'store']);
Route::get('empleados/{id}', [EmpleadoController::class, 'show']);
Route::put('empleados/{id}', [EmpleadoController::class, 'update']);
Route::patch('empleados/{id}', [EmpleadoController::class, 'update']);
Route::delete('empleados/{id}', [EmpleadoController::class, 'destroy']);

// ------------------------------
// RUTAS PRODUCTOS
// ------------------------------
Route::get('productos', [ProductoController::class, 'index']);
Route::post('productos', [ProductoController::class, 'store']);
Route::get('productos/{id}', [ProductoController::class, 'show']);
Route::put('productos/{id}', [ProductoController::class, 'update']);
Route::patch('productos/{id}', [ProductoController::class, 'update']);
Route::delete('productos/{id}', [ProductoController::class, 'destroy']);

// ------------------------------
// RUTAS PERSONAS ✅ COMPLETAS
// ------------------------------
Route::get('personas', [PersonaController::class, 'index']);
Route::post('personas', [PersonaController::class, 'store']);
Route::get('personas/{id}', [PersonaController::class, 'show']);
Route::put('personas/{id}', [PersonaController::class, 'update']);
Route::patch('personas/{id}', [PersonaController::class, 'update']);
Route::delete('personas/{id}', [PersonaController::class, 'destroy']);

// ------------------------------
// ✅ RUTAS USUARIOS AGREGADAS
// ------------------------------
Route::get('usuarios', [UsuarioController::class, 'index']);
Route::post('usuarios', [UsuarioController::class, 'store']);
Route::get('usuarios/{id}', [UsuarioController::class, 'show']);
Route::put('usuarios/{id}', [UsuarioController::class, 'update']);
Route::patch('usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy']);

// ------------------------------
// RUTAS PEDIDOS
// ------------------------------
Route::get('pedidos', [PedidoController::class, 'index']);
Route::post('pedidos', [PedidoController::class, 'store']);
Route::get('pedidos/{id}', [PedidoController::class, 'show']);
Route::put('pedidos/{id}', [PedidoController::class, 'update']);
Route::patch('pedidos/{id}', [PedidoController::class, 'update']);
Route::delete('pedidos/{id}', [PedidoController::class, 'destroy']);

// ------------------------------
// RUTAS VENTAS
// ------------------------------
Route::get('ventas', [VentaController::class, 'index']);
Route::post('ventas', [VentaController::class, 'store']);
Route::get('ventas/{id}', [VentaController::class, 'show']);
Route::put('ventas/{id}', [VentaController::class, 'update']);
Route::patch('ventas/{id}', [VentaController::class, 'update']);
Route::delete('ventas/{id}', [VentaController::class, 'destroy']);

// ------------------------------
// RUTAS DETALLE PEDIDO
// ------------------------------
Route::get('detalles/pedido/{id_pedido}', [DetallePedidoController::class, 'porPedido']);
Route::get('detalles', [DetallePedidoController::class, 'index']);
Route::post('detalles', [DetallePedidoController::class, 'store']);
Route::get('detalles/{id}', [DetallePedidoController::class, 'show']);
Route::put('detalles/{id}', [DetallePedidoController::class, 'update']);
Route::patch('detalles/{id}', [DetallePedidoController::class, 'update']);
Route::delete('detalles/{id}', [DetallePedidoController::class, 'destroy']);