<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaServicioController;
use App\Http\Controllers\CategoriaProductoController;
use App\Http\Controllers\CategoriaEstiloController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SocialController;

// //Página pública de inicio
// Route::view('/','inicio');

// // Login con Google
// Route::get('auth/google', [SocialController::class, 'redirect'])->name('google.login');
// Route::get('auth/google/callback', [SocialController::class, 'callback']);


// // Login publico
// Route::view('/login', 'login.login')->name('login');
// Route::post('/login', [LoginController::class, 'login']);
// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// // Acceso restringido (solo admins autenticados)
// Route::middleware(['auth:admin'])->group(function () {
//    // Dashboard
//   Route::get('/dashboard', [AdministradorController::class, 'index'])->name('dashboard');
// //Route::view('/servicios','/servicios/inicio');
// //Route::view('/productos','/productos/inicio');
// //Route::view('/citas','/citas/inicio');
// //Route::view('/clientes','/clientes/inicio');
// //Route::view('/pedidos','/pedidos/inicio');
// //Route::view('/administradores','/administradores/inicio');

// // Servicios
Route::get('/servicios', [ServicioController::class, 'listado']);
Route::get('/servicios/formulario', [ServicioController::class, 'crear']);
Route::post('/servicios', [ServicioController::class, 'guardar'])->name('servicios.guardar');
Route::get('/servicios/editar/{id}', [ServicioController::class, 'editar'])->name('servicios.editar');
Route::post('/servicios/actualizar/{id}', [ServicioController::class, 'actualizar'])->name('servicios.actualizar');
Route::get('/servicios/mostrar/{id}', [ServicioController::class, 'mostrar'])->name('servicios.mostrar');
Route::post('/servicios/eliminar/{id}', [ServicioController::class, 'eliminar'])->name('servicios.eliminar');
Route::post('/servicios/eliminar-logico/{id}', [ServicioController::class, 'eliminarLogico'])->name('servicios.eliminar-logico');


// // Productos
Route::get('/productos', [ProductoController::class, 'listado']);
Route::get('/productos/formulario', [ProductoController::class, 'crear']);
Route::post('/productos', [ProductoController::class, 'guardar'])->name('productos.guardar');
Route::get('/productos/editar/{id}', [ProductoController::class, 'editar'])->name('productos.editar');
Route::post('/productos/actualizar/{id}', [ProductoController::class, 'actualizar'])->name('productos.actualizar');
Route::get('/productos/mostrar/{id}', [ProductoController::class, 'mostrar'])->name('productos.mostrar');
Route::post('/productos/eliminar/{id}', [ProductoController::class, 'eliminar'])->name('productos.eliminar');
Route::post('/productos/eliminar-logico/{id}', [ProductoController::class, 'eliminarLogico'])->name('productos.eliminar-logico');

// // Categoría Servicios
Route::get('/categoria_servicios', [CategoriaServicioController::class, 'listado']);
Route::get('/categoria_servicios/formulario', [CategoriaServicioController::class, 'crear']);
Route::post('/categoria_servicios', [CategoriaServicioController::class, 'guardar'])->name('categoria_servicios.guardar');
Route::get('/categoria_servicios/editar/{id}', [CategoriaServicioController::class, 'editar'])->name('categoria_servicios.editar');
Route::post('/categoria_servicios/actualizar/{id}', [CategoriaServicioController::class, 'actualizar'])->name('categoria_servicios.actualizar');
Route::get('/categoria_servicios/mostrar/{id}', [CategoriaServicioController::class, 'mostrar'])->name('categoria_servicios.mostrar');
Route::post('/categoria_servicios/eliminar/{id}', [CategoriaServicioController::class, 'eliminar'])->name('categoria_servicios.eliminar');
Route::post('/categoria_servicios/eliminar-logico/{id}', [CategoriaServicioController::class, 'eliminarLogico'])->name('categoria_servicios.eliminar-logico');

// // Categoría Productos
Route::get('/categoria_productos', [CategoriaProductoController::class, 'listado']);
Route::get('/categoria_productos/formulario', [CategoriaProductoController::class, 'crear']);
Route::post('/categoria_productos', [CategoriaProductoController::class, 'guardar'])->name('categoria_productos.guardar');
Route::get('/categoria_productos/editar/{id}', [CategoriaProductoController::class, 'editar'])->name('categoria_productos.editar');
Route::post('/categoria_productos/actualizar/{id}', [CategoriaProductoController::class, 'actualizar'])->name('categoria_productos.actualizar');
Route::get('/categoria_productos/mostrar/{id}', [CategoriaProductoController::class, 'mostrar'])->name('categoria_productos.mostrar');
Route::post('/categoria_productos/eliminar/{id}', [CategoriaProductoController::class, 'eliminar'])->name('categoria_productos.eliminar');
Route::post('/categoria_productos/eliminar-logico/{id}', [CategoriaProductoController::class, 'eliminarLogico'])->name('categoria_productos.eliminar-logico');

// // Categoría Estilos
Route::get('/categoria_estilos', [CategoriaEstiloController::class, 'listado']);
Route::get('/categoria_estilos/formulario', [CategoriaEstiloController::class, 'crear']);
Route::post('/categoria_estilos', [CategoriaEstiloController::class, 'guardar'])->name('categoria_estilos.guardar');
Route::get('/categoria_estilos/editar/{id}', [CategoriaEstiloController::class, 'editar'])->name('categoria_estilos.editar');
Route::post('/categoria_estilos/actualizar/{id}', [CategoriaEstiloController::class, 'actualizar'])->name('categoria_estilos.actualizar');
Route::get('/categoria_estilos/mostrar/{id}', [CategoriaEstiloController::class, 'mostrar'])->name('categoria_estilos.mostrar');
Route::post('/categoria_estilos/eliminar/{id}', [CategoriaEstiloController::class, 'eliminar'])->name('categoria_estilos.eliminar');
Route::post('/categoria_estilos/eliminar-logico/{id}', [CategoriaEstiloController::class, 'eliminarLogico'])->name('categoria_estilos.eliminar-logico');

// // Citas
Route::get('/citas', [CitaController::class, 'listado']);
Route::get('/citas/formulario', [CitaController::class, 'crear']);
Route::post('/citas', [CitaController::class, 'guardar'])->name('citas.guardar');
Route::get('/citas/editar/{id}', [CitaController::class, 'editar'])->name('citas.editar');
Route::post('/citas/actualizar/{id}', [CitaController::class, 'actualizar'])->name('citas.actualizar');
Route::get('/citas/mostrar/{id}', [CitaController::class, 'mostrar'])->name('citas.mostrar');
Route::post('/citas/eliminar/{id}', [CitaController::class, 'eliminar'])->name('citas.eliminar');
Route::post('/citas/eliminar-logico/{id}', [CitaController::class, 'eliminarLogico'])->name('citas.eliminar-logico');

// // Clientes
Route::get('/clientes', [ClienteController::class, 'listado']);
Route::get('/clientes/formulario', [ClienteController::class, 'crear']);
Route::post('/clientes', [ClienteController::class, 'guardar'])->name('clientes.guardar');
Route::get('/clientes/editar/{id}', [ClienteController::class, 'editar'])->name('clientes.editar');
Route::post('/clientes/actualizar/{id}', [ClienteController::class, 'actualizar'])->name('clientes.actualizar');
Route::get('/clientes/mostrar/{id}', [ClienteController::class, 'mostrar'])->name('clientes.mostrar');
Route::post('/clientes/eliminar/{id}', [ClienteController::class, 'eliminar'])->name('clientes.eliminar');
Route::post('/clientes/eliminar-logico/{id}', [ClienteController::class, 'eliminarLogico'])->name('clientes.eliminar-logico');

// // Pedidos
Route::get('/pedidos', [PedidoController::class, 'listado']);
Route::get('/pedidos/formulario', [PedidoController::class, 'crear']);
Route::post('/pedidos', [PedidoController::class, 'guardar'])->name('pedidos.guardar');
Route::get('/pedidos/editar/{id}', [PedidoController::class, 'editar'])->name('pedidos.editar');
Route::post('/pedidos/actualizar/{id}', [PedidoController::class, 'actualizar'])->name('pedidos.actualizar');
Route::get('/pedidos/mostrar/{id}', [PedidoController::class, 'mostrar'])->name('pedidos.mostrar');
Route::post('/pedidos/eliminar/{id}', [PedidoController::class, 'eliminar'])->name('pedidos.eliminar');
Route::post('/pedidos/eliminar-logico/{id}', [PedidoController::class, 'eliminarLogico'])->name('pedidos.eliminar-logico');

// Administradores
Route::get('/administradores', [AdministradorController::class, 'listado']);
Route::get('/administradores/formulario', [AdministradorController::class, 'crear']);
Route::post('/administradores', [AdministradorController::class, 'guardar'])->name('administradores.guardar');
Route::get('/administradores/editar/{id}', [AdministradorController::class, 'editar'])->name('administradores.editar');
Route::post('/administradores/actualizar/{id}', [AdministradorController::class, 'actualizar'])->name('administradores.actualizar');
// Route::get('/administradores/mostrar/{id}', [AdministradorController::class, 'mostrar'])->name('administradores.mostrar');
Route::post('/administradores/eliminar/{id}', [AdministradorController::class, 'eliminar'])->name('administradores.eliminar');
Route::post('/administradores/eliminar-logico/{id}', [AdministradorController::class, 'eliminarLogico'])->name('administradores.eliminar-logico');

