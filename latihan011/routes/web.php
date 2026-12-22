<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');    

// PRODUCTS
Route::get('/products', [LoginController::class, 'products'])
    ->name('products.index');

Route::get('/products/create', [LoginController::class, 'create'])
    ->name('products.create');

Route::post('/products', [LoginController::class, 'store'])
    ->name('products.store');

Route::get('/products/{id}', [LoginController::class, 'show'])
    ->name('products.show');

Route::get('/products/{id}/edit', [LoginController::class, 'edit'])
    ->name('products.edit');

Route::put('/products/{id}', [LoginController::class, 'update'])
    ->name('products.update');

Route::delete('/products/{id}', [LoginController::class, 'destroy'])
    ->name('products.destroy');    