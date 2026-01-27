<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Import View
use App\Models\Order; // Import Model Order

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // --- LOGIKA NOTIFIKASI SIDEBAR ---
        // Setiap kali file 'layouts.admin' dibuka, jalankan fungsi ini:
        View::composer('layouts.admin', function ($view) {
            
            // Hitung order yang statusnya 'pending'
            $pendingOrders = Order::where('status', 'pending')->count();
            
            // Kirim variabel $pendingOrders ke view
            $view->with('pendingOrders', $pendingOrders);
        });
    }
}