<!DOCTYPE html>
<html lang="id">
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Tambah Kategori</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-2">Nama Kategori</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" class="w-full border p-2 rounded"></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded w-full">Simpan</button>
        </form>
    </div>
</body>
</html>