<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Semua yang sudah login (admin dan user)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Transaksi: admin dan user
    Route::get('/transaksi/detail', [TransactionController::class, 'rekapDetail'])->name('transaksi.detail');
    Route::resource('transaksi', TransactionController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['transaksi' => 'transaction']);

    // Produk dan karyawan: admin saja
    Route::middleware('role:admin')->group(function () {
        Route::resource('produk', ProductController::class)
            ->except('show')
            ->parameters(['produk' => 'product']);
        Route::resource('karyawan', EmployeeController::class)
            ->except('show')
            ->parameters(['karyawan' => 'employee']);
    });
});



