<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'order_number',   // Nomor unik (misal: INV-2023001)
        'customer_name',  // Nama pemesan
        'total_price',    // Total belanja
        'status',         // Status: pending, paid, shipped, dll
    ];

    // Relasi: Satu Order punya BANYAK Item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}