<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Menu Makanan</h2>
    <div class="flex gap-4 items-center">
        <span class="text-gray-600 font-semibold">Halo, {{ Auth::user()->name }}</span>
        
        <a href="{{ route('home') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-sm">
            <i class="fa-solid fa-eye"></i> Web
        </a>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>

        <a href="{{ route('admin.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 text-sm">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>
    </div>
</div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="p-3 border-b">Gambar</th>
                    <th class="p-3 border-b">Nama Produk</th>
                    <th class="p-3 border-b">Harga</th>
                    <th class="p-3 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="p-3">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 object-cover rounded">
                    </td>
                    <td class="p-3 font-semibold">{{ $product->name }}</td>
                    <td class="p-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.edit', $product->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        
                        <form action="{{ route('admin.delete', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>