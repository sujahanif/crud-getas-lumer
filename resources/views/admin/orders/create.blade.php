@extends('layouts.admin')

@section('content')
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Catat Pesanan (Kasir)</h2>
        <a href="{{ route('admin.orders') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            &larr; Batal
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow border-t-4 border-emerald-500">
            
            <form action="{{ route('admin.orders.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block mb-2 font-bold text-gray-700">Nama Pembeli</label>
                    <input type="text" name="customer_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" placeholder="Contoh: Pelanggan Walk-in" required>
                </div>

                <div class="border-b border-gray-200 mb-4 pb-2">
                    <h3 class="font-bold text-gray-700">Daftar Item</h3>
                </div>

                <div id="items-container" class="space-y-4 mb-6">
                    <div class="product-row flex gap-4 items-end bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-gray-500 mb-1">Pilih Produk</label>
                            <select name="products[]" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500 text-sm" required>
                                <option value="" disabled selected>-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                        {{ $product->name }} (Stok: {{ $product->stock }}) - Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-24">
                            <label class="block text-xs font-bold text-gray-500 mb-1">Qty</label>
                            <input type="number" name="quantities[]" value="1" min="1" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500 text-sm text-center" required>
                        </div>
                        <div class="w-10">
                            <button type="button" class="remove-row hidden text-red-500 hover:text-red-700 p-2">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <button type="button" id="add-row-btn" class="text-emerald-600 font-bold text-sm hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-plus-circle"></i> Tambah Produk Lain
                    </button>
                </div>

                <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-lg w-full font-bold hover:bg-emerald-700 transition shadow-lg">
                    <i class="fa-solid fa-save mr-2"></i> Simpan Transaksi
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addBtn = document.getElementById('add-row-btn');

            // Ambil HTML dari baris pertama untuk dijadikan template
            const templateRow = container.querySelector('.product-row').cloneNode(true);
            
            // Aktifkan tombol hapus di template (karena di baris pertama dia hidden)
            templateRow.querySelector('.remove-row').classList.remove('hidden');
            templateRow.querySelector('input').value = 1; // Reset qty
            templateRow.querySelector('select').value = ""; // Reset select

            addBtn.addEventListener('click', function() {
                // Clone template
                const newRow = templateRow.cloneNode(true);
                
                // Tambahkan event listener untuk tombol hapus di baris baru
                newRow.querySelector('.remove-row').addEventListener('click', function() {
                    newRow.remove();
                });

                // Masukkan ke container
                container.appendChild(newRow);
            });
        });
    </script>

@endsection