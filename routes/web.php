<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Tampilan Katalog Utama (Terbuka untuk Umum)
Route::get('/', [ProductController::class, 'index'])->name('welcome');

// Rute Autentikasi Manual (Guest / Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute yang Harus Login Terlebih Dahulu
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Fitur Beli untuk Customer
    Route::post('/buy/{product}', [ProductController::class, 'buy'])->name('products.buy');

    // POV ADMIN (Diproteksi Middleware 'admin' yang kita buat)
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/products', [AdminController::class, 'store'])->name('products.store');
        Route::put('/products/{product}/update-stock', [AdminController::class, 'updateStock'])->name('products.updateStock');
    });
});