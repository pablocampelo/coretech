<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\AdminProductoController;
use App\Http\Controllers\AdminCategoriaController;

Route::get('/', [MainController::class, 'inicio'])
    ->name('inicio');

Route::get('/nosotros', [MainController::class, 'nosotros'])
    ->name('nosotros');

Route::get('/contacto', [MainController::class, 'contacto'])
    ->name('contacto');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::resource('admin/productos', AdminProductoController::class)
        ->names('admin.productos')
        ->parameters(['productos' => 'producto'])
        ->except(['show']);

    Route::resource('admin/categorias', AdminCategoriaController::class)
        ->names('admin.categorias')
        ->parameters(['categorias' => 'categoria'])
        ->except(['show']);

    Route::get('/admin/pedidos', [AdminController::class, 'pedidos'])
        ->name('admin.pedidos');

    Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])
        ->name('admin.usuarios');
});

Route::middleware(['auth'])->group(function () {

    // Tienda
    Route::get('/tienda', [ProductoController::class, 'index'])
        ->name('tienda');

    Route::get('/tienda/{producto}', [ProductoController::class, 'show'])
        ->name('tienda.show');

    // Carrito de compra
    Route::prefix('carrito')->name('carrito.')->group(function () {

        Route::get('/', [CarritoController::class, 'index'])
            ->name('index');

        Route::post('/{producto}', [CarritoController::class, 'agregar'])
            ->name('agregar');

        Route::patch('/{producto}', [CarritoController::class, 'actualizar'])
            ->name('actualizar');

        Route::delete('/{producto}', [CarritoController::class, 'eliminar'])
            ->name('eliminar');

        Route::delete('/', [CarritoController::class, 'vaciar'])
            ->name('vaciar');
    });

    Route::post('/pedidos', [PedidoController::class, 'comprar'])
        ->name('pedidos.comprar')
        ->block(10, 10);

    Route::get('/pedidos', [PedidoController::class, 'index'])
        ->name('pedidos.index');
});
