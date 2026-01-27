<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'order_id',      // Link ke tabel orders
        'product_id',    // Link ke tabel products
        'product_name',  // Simpan nama produk saat beli (jaga-jaga nama asli berubah)
        'quantity',      // Jumlah beli
        'price',         // Harga satuan saat beli
    ];

    // Relasi: Item ini milik SATU Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Item ini adalah SATU Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}