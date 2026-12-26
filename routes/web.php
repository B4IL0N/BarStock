<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CoctelController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('productos.index'));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('categorias', CategoriaController::class)
        ->except('show')
        ->parameters(['categorias' => 'categoria']);

    Route::resource('productos', ProductoController::class)
        ->except('show')
        ->parameters(['productos' => 'producto']);

    Route::resource('cocteles', CoctelController::class)
        ->except('show')
        ->parameters(['cocteles' => 'coctel']);
});
