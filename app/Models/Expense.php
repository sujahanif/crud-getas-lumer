<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['name', 'amount', 'date', 'description'];

    // Agar format tanggal otomatis dikenali Laravel
    protected $casts = [
        'date' => 'date',
    ];
}