<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Pesanan Utama (Header)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // Invoice ID
            $table->string('customer_name')->nullable(); // Bisa null kalau tamu
            $table->decimal('total_price', 15, 2); // Pakai decimal untuk uang, jangan integer/float
            $table->enum('status', ['pending', 'process', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });

        // 2. Tabel Detail Pesanan (Items)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel orders (Wajib ada)
            // onDelete('cascade') artinya: kalau Order dihapus, Item-nya ikut terhapus otomatis.
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); 
            
            // Relasi ke tabel products (Wajib ada)
            $table->foreignId('product_id')->constrained(); 
            
            $table->string('product_name'); // Kita simpan namanya text juga, buat sejarah
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items'); // Hapus anak dulu
        Schema::dropIfExists('orders');      // Baru hapus induk
    }
};