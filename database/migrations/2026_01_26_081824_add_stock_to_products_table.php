<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // 1. Tambah kolom stock (angka), default 0
            $table->integer('stock')->default(0)->after('price');
            
            // 2. Hapus kolom is_available yang lama
            $table->dropColumn('is_available');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Kembalikan seperti semula jika dibatalkan
            $table->boolean('is_available')->default(true);
            $table->dropColumn('stock');
        });
    }
};