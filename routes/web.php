<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('home')->middleware('auth');
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');
Route::get('/admin/config', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.config.index')->middleware('auth');
Route::post('/admin/config/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.config.store')->middleware('auth');

// Rutas para la gestión de roles
  Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth');
  Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth');
  Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth');
  Route::get('/admin/rol/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('admin.roles.show')->middleware('auth');
  Route::get('/admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth');
  Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth');
  Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth');

// Rutas para la gestión de usuarios
  Route::get('/admin/users', [App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index')->middleware('auth');
  Route::get('/admin/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('admin.users.create')->middleware('auth');
  Route::post('/admin/users/create', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store')->middleware('auth');
  Route::get('/admin/user/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('admin.users.show')->middleware('auth');
  Route::get('/admin/users/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('admin.users.edit')->middleware('auth');
  Route::put('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update')->middleware('auth');
  Route::delete('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy')->middleware('auth');
  Route::post('/admin/users/{id}/restore', [App\Http\Controllers\UserController::class, 'restore'])->name('admin.users.restore')->middleware('auth');

// Rutas para las categorías
  Route::get('/admin/categories', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categories.index')->middleware('auth');
  Route::get('/admin/categories/create', [App\Http\Controllers\CategoriaController::class, 'create'])->name('admin.categories.create')->middleware('auth');
  Route::post('/admin/categories/create', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categories.store')->middleware('auth');
  Route::get('/admin/categorie/{id}', [App\Http\Controllers\CategoriaController::class, 'show'])->name('admin.categories.show')->middleware('auth');
  Route::get('/admin/categorie/{id}/edit', [App\Http\Controllers\CategoriaController::class, 'edit'])->name('admin.categories.edit')->middleware('auth');
  Route::put('/admin/categorie/{id}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categories.update')->middleware('auth');
  Route::delete('/admin/categorie/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categories.destroy')->middleware('auth');
  Route::post('/admin/categorie/{id}/restore', [App\Http\Controllers\CategoriaController::class, 'restore'])->name('admin.categories.restore')->middleware('auth');

// Rutas para los productos
  Route::get('/admin/products', [App\Http\Controllers\ProductController::class, 'index'])->name('admin.products.index')->middleware('auth');
  Route::get('/admin/products/create', [App\Http\Controllers\ProductController::class, 'create'])->name('admin.products.create')->middleware('auth');
  Route::post('/admin/products/create', [App\Http\Controllers\ProductController::class, 'store'])->name('admin.products.store')->middleware('auth');
  Route::get('/admin/product/{id}', [App\Http\Controllers\ProductController::class, 'show'])->name('admin.products.show')->middleware('auth');
  Route::get('/admin/product/{id}/images', [App\Http\Controllers\ProductController::class, 'images'])->name('admin.products.images')->middleware('auth');
  Route::post('/admin/product/{id}/upload_imagen', [App\Http\Controllers\ProductController::class, 'upload_imagen'])->name('admin.products.upload_imagen')->middleware('auth');
  Route::delete('/admin/product/imagen/{id}/destroy_imagen', [App\Http\Controllers\ProductController::class, 'destroy_imagen'])->name('admin.products.destroy_imagen')->middleware('auth');
  Route::get('/admin/product/{id}/edit', [App\Http\Controllers\ProductController::class, 'edit'])->name('admin.products.edit')->middleware('auth');
  Route::put('/admin/products/{id}', [App\Http\Controllers\ProductController::class, 'update'])->name('admin.products.update')->middleware('auth');
  Route::delete('/admin/product/{id}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('admin.products.destroy')->middleware('auth');
  Route::post('/admin/product/{id}/restore', [App\Http\Controllers\ProductController::class, 'restore'])->name('admin.products.restore')->middleware('auth');

// Rutas para la parte web
  Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('web.index');
  Route::get('/producto/{id}', [App\Http\Controllers\ProductController::class, 'detalle_producto'])->name('web.detalle_producto');
  Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('web.dashboard');
  Route::get('/carrito', [App\Http\Controllers\DashboardController::class, 'carrito'])->name('web.carrito');
  Route::get('/web/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('web.login');
  Route::post('/web/login', [App\Http\Controllers\DashboardController::class, 'autenticacion'])->name('web.autenticacion');
  Route::get('/web/registro', [App\Http\Controllers\DashboardController::class, 'registro'])->name('web.registro');
  Route::post('/web/registro', [App\Http\Controllers\DashboardController::class, 'crear_cuenta'])->name('web.crear_cuenta');
  Route::get('/buscar', [App\Http\Controllers\WebController::class, 'buscar_producto'])->name('web.buscar_producto');
  Route::get('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'index'])->name('web.favoritos.index');
  Route::post('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'store'])->name('web.favoritos.store');
  Route::delete('/favoritos/{id}', [App\Http\Controllers\ProductoFavoritoController::class, 'destroy'])->name('web.favoritos.destroy');

// Rtutas para el carrito de compras
  Route::get('/carrito', [App\Http\Controllers\CarritoController::class, 'index'])->name('web.carrito.index');
  Route::post('/carrito/agregar', [App\Http\Controllers\CarritoController::class, 'store'])->name('web.carrito.store');
  Route::put('/carrito/actualizar/{id}', [App\Http\Controllers\CarritoController::class, 'update'])->name('web.carrito.update');
  Route::delete('/carrito/eliminar/{id}', [App\Http\Controllers\CarritoController::class, 'destroy'])->name('web.carrito.destroy');
  Route::post('/carrito/limpiar', [App\Http\Controllers\CarritoController::class, 'limpiar'])->name('web.carrito.limpiar');

  Route::fallback(function () {
    if (request()->is('admin*')) {
      return response()->view('errors.404_admin', [], 404);
    }
    return response()->view('errors.404', [], 404);
  });
