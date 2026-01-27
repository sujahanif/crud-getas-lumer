<!DOCTYPE html>
<html lang="id">
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-10">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow border-t-4 border-red-500">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Catat Pengeluaran Baru</h2>
        <form action="{{ route('admin.expenses.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-bold">Nama Keperluan</label>
                <input type="text" name="name" class="w-full border p-2 rounded" placeholder="Contoh: Beli Gas 3kg" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-bold">Jumlah (Rp)</label>
                <input type="number" name="amount" class="w-full border p-2 rounded" placeholder="20000" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-bold">Tanggal</label>
                <input type="date" name="date" class="w-full border p-2 rounded" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2">Keterangan (Opsional)</label>
                <textarea name="description" class="w-full border p-2 rounded"></textarea>
            </div>
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded w-full font-bold hover:bg-red-700">Simpan</button>
        </form>
    </div>
</body>
</html>