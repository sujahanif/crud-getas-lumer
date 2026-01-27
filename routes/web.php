<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController; // Pastikan import ini ada

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN UTAMA ---
Route::get('/', [ProductController::class, 'index'])->name('home');

// --- KERANJANG BELANJA (CART) ---
Route::get('/cart', [CartController::class, 'cart'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

// --- BELI LANGSUNG (DIRECT BUY) ---
Route::post('/buy-direct/{id}', [ProductController::class, 'buyDirect'])->name('buy.direct');

// --- AUTHENTICATION (Login/Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ADMIN GROUP (Wajib Login) ---
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // 1. Dashboard Admin
    Route::get('/dashboard', [ProductController::class, 'indexAdmin'])->name('admin.dashboard');
    
    // 2. Manajemen Produk
    Route::get('/create', [ProductController::class, 'create'])->name('admin.create');
    Route::post('/store', [ProductController::class, 'store'])->name('admin.store');
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin.edit');
    Route::put('/update/{id}', [ProductController::class, 'update'])->name('admin.update');
    Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('admin.destroy');

    // 3. Manajemen Kategori
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // 4. MANAJEMEN ORDER & TRANSAKSI (URUTAN DIPERBAIKI)
    
    // A. Route Daftar Pesanan (List)
    Route::get('/orders', [ProductController::class, 'orders'])->name('admin.orders');

    // B. Route Create/Store (WAJIB DI ATAS {id})
    // Ini perbaikan utamanya: route 'create' ditaruh sebelum route yang pakai '{id}'
    Route::get('/orders/create', [ProductController::class, 'createOrder'])->name('admin.orders.create');
    Route::post('/orders/store', [ProductController::class, 'storeOrder'])->name('admin.orders.store');

    // C. Route Detail, Status, & Delete (Menggunakan Parameter {id})
    Route::get('/orders/{id}', [ProductController::class, 'orderDetail'])->name('admin.orders.show');
    Route::patch('/orders/{id}/status', [ProductController::class, 'orderStatus'])->name('admin.orders.status');
    Route::delete('/orders/{id}', [ProductController::class, 'destroyOrder'])->name('admin.orders.destroy');

    // --- MANAJEMEN PENGELUARAN (EXPENSES) ---
    // --- MANAJEMEN PENGELUARAN (EXPENSES) ---
    Route::get('/expenses', [App\Http\Controllers\ExpenseController::class, 'index'])->name('admin.expenses.index');
    Route::get('/expenses/create', [App\Http\Controllers\ExpenseController::class, 'create'])->name('admin.expenses.create');
    Route::post('/expenses', [App\Http\Controllers\ExpenseController::class, 'store'])->name('admin.expenses.store');
    
    // --- ROUTE EDIT & UPDATE (BARU) ---
    Route::get('/expenses/{id}/edit', [App\Http\Controllers\ExpenseController::class, 'edit'])->name('admin.expenses.edit');
    Route::put('/expenses/{id}', [App\Http\Controllers\ExpenseController::class, 'update'])->name('admin.expenses.update');
    
    Route::delete('/expenses/{id}', [App\Http\Controllers\ExpenseController::class, 'destroy'])->name('admin.expenses.destroy');
});