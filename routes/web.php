<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController; // Import Baru untuk OrderController

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN UTAMA (PUBLIC) ---
Route::get('/', [ProductController::class, 'index'])->name('home');

// --- KERANJANG BELANJA (CART) ---
Route::get('/cart', [CartController::class, 'cart'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

// --- BELI LANGSUNG (DIRECT BUY) ---
// Perbaikan: Menggunakan OrderController
Route::post('/buy-direct/{id}', [OrderController::class, 'buyDirect'])->name('buy.direct');

// --- AUTHENTICATION (Login/Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ====================================================
//    GROUP ADMIN PANEL (Wajib Login)
// ====================================================
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // --------------------------------------------------
    // 1. AREA BEBAS (Admin & Kasir Boleh Masuk)
    // --------------------------------------------------
    
    // Dashboard 
    Route::get('/dashboard', [ProductController::class, 'indexAdmin'])->name('admin.dashboard');
    
    // Fitur Kasir (POS) & Manajemen Order
    // Perbaikan: Semua route order diarahkan ke OrderController
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('admin.orders.create'); 
    Route::post('/orders/store', [OrderController::class, 'store'])->name('admin.orders.store');   
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');     
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status'); 
    

    // --------------------------------------------------
    // 2. AREA KHUSUS ADMIN (Kasir DILARANG Masuk)
    // --------------------------------------------------
    Route::middleware(['role:admin'])->group(function () {
        
        // A. Manajemen Produk
        Route::get('/create', [ProductController::class, 'create'])->name('admin.create');
        Route::post('/store', [ProductController::class, 'store'])->name('admin.store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin.edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('admin.update');
        Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('admin.destroy');

        // B. Manajemen Kategori
        Route::resource('categories', CategoryController::class, ['as' => 'admin']);

        // C. Manajemen Pengeluaran
        Route::resource('expenses', ExpenseController::class, ['as' => 'admin']);
        
        // D. Manajemen User (CRUD Admin/Kasir)
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        
        // E. Hapus Order (Hanya admin yang boleh hapus bukti transaksi)
        // Perbaikan: Menggunakan OrderController
        Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');
    });

});