<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Produk</h2>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm">
                &larr; Kembali
            </a>
        </div>
        
        <form action="{{ route('admin.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') 
            
            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">Nama Makanan</label>
                <input type="text" name="name" value="{{ $product->name }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-emerald-500" required>{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">Kategori</label>
                <select name="category_id" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block mb-2 font-semibold text-gray-700">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold text-gray-700">Stok (Pcs)</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-emerald-500" required min="0">
                </div>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">Ganti Foto</label>
                
                <div class="mb-2">
                    <span class="text-xs text-gray-500 block mb-1">Foto saat ini:</span>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Foto Lama" class="w-24 h-24 object-cover rounded border">
                </div>

                <input type="file" name="image" class="w-full border border-gray-300 p-2 rounded bg-gray-50 text-sm">
                <p class="text-xs text-gray-500 mt-1">*Kosongkan jika tidak ingin mengubah foto.</p>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700 transition font-semibold w-full">
                    Update Produk
                </button>
            </div>
        </form>
    </div>

</body>
</html>