<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-sm py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-box-open text-emerald-600 text-2xl"></i>
                <span class="font-bold text-lg text-emerald-800">Getas Lumer</span>
            </div>
            <div class="flex items-center gap-6 text-gray-600">
                <a href="#" class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-house"></i> Beranda
                </a>
            <a href="{{ route('cart.index') }}" class="hover:text-emerald-600 flex items-center gap-2">
    <i class="fa-solid fa-cart-shopping"></i> Keranjang
    <span class="bg-red-500 text-white text-xs rounded-full px-1.5">{{ count((array) session('cart')) }}</span>
</a>
                @auth
    <a href="{{ route('admin.dashboard') }}" class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
        <i class="fa-solid fa-user-shield"></i> Dashboard Admin
    </a>
@else
    <a href="{{ route('login') }}" class="hover:text-emerald-600 flex items-center gap-2">
        <i class="fa-solid fa-user"></i> Login Admin
    </a>
@endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-10">
        <h2 class="text-2xl font-bold text-emerald-800 mb-2">Menu Makanan</h2>
        <p class="text-gray-500 mb-8">Pilih makanan favoritmu dan pesan sekarang!</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="relative">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    <span class="absolute top-3 right-3 bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">
                        Tersedia
                    </span>
                </div>
                
                <div class="p-5">
                    <h3 class="font-bold text-lg text-gray-800">{{ $product->name }}</h3>
                    <p class="text-gray-500 text-sm mt-1 h-10 overflow-hidden">{{ Str::limit($product->description, 50) }}</p>
                    <p class="text-emerald-600 font-bold text-lg mt-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center border rounded-lg">
                            <button class="px-3 py-1 text-gray-600 hover:bg-gray-100">-</button>
                            <span class="px-2 text-sm font-semibold">1</span>
                            <button class="px-3 py-1 text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition">
                            <a href="{{ route('cart.add', $product->id) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition ml-auto">
                             <i class="fa-solid fa-cart-plus"></i> Tambah
                            </a>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>

</body>
</html>