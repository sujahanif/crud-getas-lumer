<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Tambah Produk Baru</h2>
        
        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block mb-2">Nama Makanan</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>
            
            <div class="mb-4">
                <label class="block mb-2">Deskripsi</label>
                <textarea name="description" class="w-full border p-2 rounded"></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block mb-2">Harga (Rp)</label>
                    <input type="number" name="price" class="w-full border p-2 rounded" required>
                </div>
                
                <div class="mb-4">
                    <label class="block mb-2">Stok Awal</label>
                    <input type="number" name="stock" class="w-full border p-2 rounded" required min="0" placeholder="0">
                </div>
            </div>

            <div class="mb-4">
                <label class="block mb-2">Foto Makanan</label>
                <input type="file" name="image" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                 <label class="block mb-2 font-semibold">Kategori</label>
                    <select name="category_id" class="w-full border p-2 rounded bg-white">
                      <option value="">-- Pilih Kategori --</option>
                         @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                             {{ (isset($product) && $product->category_id == $category->id) ? 'selected' : '' }}>
                          {{ $category->name }}
                     </option>
                    @endforeach
                 </select>
            </div>
            
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full font-bold hover:bg-blue-700 transition">Simpan Produk</button>
        </form>
    </div>
</body>
</html>