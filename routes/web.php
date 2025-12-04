<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

// Rotas de autenticação padrão
Auth::routes();

// Redireciona para login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rotas protegidas
Route::middleware(['auth'])->group(function () {
    Route::resources([
        'roles' => RoleController::class,
        'users' => UserController::class,
        'products' => ProductController::class,
    ]);
});
