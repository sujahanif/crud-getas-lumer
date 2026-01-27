<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Animasi halus untuk filter */
        #filterOptions {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        #filterOptions.open {
            max-height: 500px;
            opacity: 1;
        }
        /* Hilangkan panah default pada input number */
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .qty-input {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-white shadow-sm py-4 sticky top-0 z-50">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-box-open text-emerald-600 text-2xl"></i>
                <span class="font-bold text-lg text-emerald-800">Getas Lumer</span>
            </div>
            
            <div class="flex items-center gap-4 text-gray-600">
                <a href="{{ route('cart.index') }}" class="hover:text-emerald-600 flex items-center gap-2 relative group">
                    <div class="relative">
                        <i class="fa-solid fa-cart-shopping text-xl group-hover:scale-110 transition"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center animate-bounce">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </div>
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-emerald-600 font-semibold text-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-emerald-600 font-semibold text-sm">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8 flex-grow max-w-4xl">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-emerald-800">Mau makan apa hari ini?</h2>
        </div>

        <form action="{{ route('home') }}" method="GET" class="mb-8 relative z-10">
            
            <div class="flex gap-2 h-12">
                
                <div class="relative flex-grow shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="block w-full h-full pl-10 pr-3 py-2 border-none rounded-l-xl rounded-r-none focus:ring-0 text-gray-900 placeholder-gray-400 sm:text-sm bg-white shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-emerald-600" 
                        placeholder="Cari keripik, getas..." aria-label="Search">
                    
                    @if(request('search'))
                        <a href="{{ route('home') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 cursor-pointer">
                            <i class="fa-solid fa-times-circle"></i>
                        </a>
                    @endif
                </div>

                <button type="button" onclick="toggleFilter()" id="filterBtn" class="bg-white border border-gray-300 rounded-r-xl px-4 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 transition shadow-sm relative">
                    <i class="fa-solid fa-sliders"></i>
                    
                    @if(request('min_price') || request('max_price') || request('category_id'))
                        <span class="absolute top-2 right-2 flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                    @endif
                </button>

                <button type="submit" class="hidden"></button>
            </div>

            <div id="filterOptions" class="bg-white rounded-b-xl shadow-lg mt-1 border border-gray-100 absolute w-full z-20">
                <div class="p-4 bg-emerald-50/50 rounded-b-xl">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kategori</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-tags text-gray-400 text-xs"></i>
                                </div>
                                <select name="category_id" class="focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-9 sm:text-sm border-gray-300 rounded-md py-2 bg-white appearance-none">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Harga Minimum</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-xs">Rp</span>
                                </div>
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                    class="focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-9 sm:text-sm border-gray-300 rounded-md py-2" placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Harga Maksimum</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-xs">Rp</span>
                                </div>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                    class="focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-9 sm:text-sm border-gray-300 rounded-md py-2" placeholder="100.000">
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mt-4">
                        <button type="button" onclick="toggleFilter()" class="text-xs text-gray-500 hover:text-gray-700 underline">Tutup</button>
                        <button type="submit" class="bg-emerald-600 text-white px-4 py-1.5 rounded-lg text-sm font-semibold shadow hover:bg-emerald-700 transition">
                            <i class="fa-solid fa-filter text-xs mr-1"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>

        </form>

        @if($products->isEmpty())
            <div class="text-center py-20">
                <i class="fa-solid fa-cookie-bite text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-lg font-bold text-gray-500">Yah, kosong...</h3>
                <p class="text-gray-400 text-sm">Coba cari kata kunci lain.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block text-emerald-600 font-semibold text-sm">Reset Semua</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 flex flex-col h-full">
                    
                    <div class="relative h-48 bg-gray-200">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        
                        {{-- Logika Stempel Habis --}}
                        @if($product->stock <= 0)
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                <span class="text-white font-bold border-2 border-white px-4 py-1 rounded-lg transform -rotate-12">HABIS</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 flex flex-col flex-grow">
                        
                        <h3 class="font-bold text-gray-800 text-lg mb-1 leading-tight">{{ $product->name }}</h3>
                        
                        <p class="text-gray-500 text-xs mb-3 line-clamp-2">{{ $product->description }}</p>
                        
                        <div class="mt-auto">
                            <p class="text-emerald-600 font-extrabold text-xl mb-1">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            @if($product->stock > 0)
                                <p class="text-xs text-gray-500 mb-4 flex items-center gap-1">
                                    <i class="fa-solid fa-box text-gray-300"></i>
                                    Sisa Stok: 
                                    <span class="font-bold {{ $product->stock < 5 ? 'text-red-500' : 'text-gray-700' }}">
                                        {{ $product->stock }} pcs
                                    </span>
                                </p>

                                <form action="{{ route('cart.add', $product->id) }}" method="GET">
                                    @csrf 
                                    <div class="flex items-end justify-between gap-3">
                                        
                                        <div class="flex items-center border border-gray-200 rounded-lg bg-gray-50 h-10 w-24">
                                            <button type="button" onclick="updateQty(this, -1)" class="w-8 h-full text-gray-500 hover:text-emerald-600 hover:bg-gray-100 rounded-l-lg font-bold transition">-</button>
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full text-center bg-transparent border-none p-0 text-sm font-bold text-gray-700 focus:ring-0 qty-input" readonly>
                                            <button type="button" onclick="updateQty(this, 1, '{{ $product->stock }}')" class="w-8 h-full text-gray-500 hover:text-emerald-600 hover:bg-gray-100 rounded-r-lg font-bold transition">+</button>
                                        </div>

                                        <div class="flex gap-2 flex-grow">
                                            
                                            <button type="submit" class="flex-1 bg-emerald-100 text-emerald-700 h-10 rounded-lg flex items-center justify-center gap-2 hover:bg-emerald-200 transition" title="Masuk Keranjang">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </button>

                                            <button type="submit" 
                                                formaction="{{ route('buy.direct', $product->id) }}" 
                                                formmethod="POST"
                                                class="flex-1 bg-emerald-600 text-white h-10 rounded-lg flex items-center justify-center gap-2 hover:bg-emerald-700 transition font-bold text-sm shadow-md shadow-emerald-200">
                                                Beli
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            @else
                                <div class="bg-gray-100 rounded-lg p-3 text-center mt-2">
                                    <span class="text-sm font-bold text-gray-400">Stok Habis</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleFilter() {
            const filterOptions = document.getElementById('filterOptions');
            const btn = document.getElementById('filterBtn');
            
            filterOptions.classList.toggle('open');
            
            if(filterOptions.classList.contains('open')) {
                btn.classList.add('text-emerald-600', 'bg-emerald-50');
            } else {
                btn.classList.remove('text-emerald-600', 'bg-emerald-50');
            }
        }
        
        function updateQty(btn, change, maxStock = 1000) {
            const input = btn.parentElement.querySelector('input[name="quantity"]');
            let currentValue = parseInt(input.value);
            
            let newValue = currentValue + change;
            
            if (newValue >= 1 && newValue <= maxStock) {
                input.value = newValue;
            }
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
            });
        @endif
    </script>
</body>
</html>