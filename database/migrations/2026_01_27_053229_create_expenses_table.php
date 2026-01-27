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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Pengeluaran (misal: Beli Tepung)
            $table->bigInteger('amount'); // Jumlah Uang (Rp)
            $table->date('date'); // Tanggal Pengeluaran
            $table->text('description')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }
};
