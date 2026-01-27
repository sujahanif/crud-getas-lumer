<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Pesanan Manual</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Catat Pesanan Offline</h2>
        
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block mb-2 font-bold text-gray-700">Nama Pembeli</label>
                <input type="text" name="customer_name" class="w-full border p-2 rounded focus:ring-emerald-500 focus:border-emerald-500" placeholder="Contoh: Pak Budi (Tetangga)" required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-bold text-gray-700">Pilih Produk</label>
                <select name="product_id" class="w-full border p-2 rounded bg-white" required>
                    <option value="">-- Pilih Menu --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Sisa Stok: {{ $product->stock }}) - Rp {{ number_format($product->price) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-bold text-gray-700">Jumlah (Qty)</label>
                <input type="number" name="quantity" class="w-full border p-2 rounded" min="1" value="1" required>
            </div>

            <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded font-bold hover:bg-emerald-700 transition">
                Simpan Transaksi
            </button>
        </form>
    </div>
</body>
</html>