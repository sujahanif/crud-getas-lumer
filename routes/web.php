<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController; // <--- Jangan lupa import ini

Route::get('/', [ProductController::class, 'index'])->name('home');

// Route Keranjang
Route::get('/cart', [CartController::class, 'cart'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

// --- AUTHENTICATION (Login/Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Halaman Login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');   // Proses Login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');     // Proses Logout
// Route Checkout WhatsApp
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
// Halaman Depan (User)

// Group Admin
Route::prefix('admin')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [ProductController::class, 'indexAdmin'])->name('admin.dashboard');
    
    // Form Tambah Produk
    Route::get('/create', [ProductController::class, 'create'])->name('admin.create');
    
    // Proses Simpan ke Database
    Route::post('/store', [ProductController::class, 'store'])->name('admin.store');
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin.edit');
    // Route untuk proses update data
    Route::put('/update/{id}', [ProductController::class, 'update'])->name('admin.update');
    // Route untuk menghapus data
    Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('admin.delete');
    Route::get('/cart', [CartController::class, 'cart'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

});