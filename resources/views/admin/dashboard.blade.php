@extends('layouts.admin')

@section('content')

    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Overview Toko</h2>
        
        @if(Auth::user()->role == 'admin')
            <a href="{{ route('admin.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition font-bold text-sm shadow flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i> Tambah Produk Baru
            </a>
        @endif
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        
        @if(Auth::user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-emerald-500 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Pemasukan</p>
                        <h3 class="text-xl font-bold text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                        <p class="text-xs text-emerald-600 mt-1">{{ $totalOrders }} Transaksi</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600"><i class="fa-solid fa-wallet"></i></div>
                </div>
                
                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-red-500 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Pengeluaran</p>
                        <h3 class="text-xl font-bold text-gray-800">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</h3>
                        <a href="{{ route('admin.expenses.index') }}" class="text-xs text-red-500 hover:underline mt-1 block">Lihat Detail &rarr;</a>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600"><i class="fa-solid fa-arrow-trend-down"></i></div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Laba Bersih</p>
                        <h3 class="text-xl font-bold {{ $profit < 0 ? 'text-red-600' : 'text-blue-700' }}">Rp {{ number_format($profit, 0, ',', '.') }}</h3>
                        <p class="text-xs text-gray-400 mt-1">Net Profit</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600"><i class="fa-solid fa-sack-dollar"></i></div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-yellow-500 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase mb-1">Perlu Restock</p>
                        <h3 class="text-xl font-bold text-yellow-700">{{ $products->where('stock', '<=', 5)->count() }} Item</h3>
                        <p class="text-xs text-yellow-600 mt-1">Stok < 5</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600"><i class="fa-solid fa-triangle-exclamation"></i></div>
                </div>
            </div>

        @else
            <div class="bg-white p-6 rounded-xl shadow mb-8 border-l-4 border-emerald-500 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-gray-600 mt-1">Selamat bertugas. Semangat melayani pelanggan hari ini!</p>
                </div>
                <div>
                     <a href="{{ route('admin.orders.create') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-bold shadow hover:bg-emerald-700 transition flex items-center gap-2">
                        <i class="fa-solid fa-cash-register"></i> Buka Mesin Kasir
                     </a>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <h3 class="font-bold text-gray-800 text-lg">Daftar Menu Makanan</h3>
                <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-72">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 text-sm">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                            <th class="p-4 border-b">Gambar</th>
                            <th class="p-4 border-b">Nama</th>
                            <th class="p-4 border-b">Harga</th>
                            <th class="p-4 border-b text-center">Stok</th>
                            
                            @if(Auth::user()->role == 'admin')
                                <th class="p-4 border-b text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4"><img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded-lg border border-gray-200"></td>
                            <td class="p-4 font-medium">{{ $product->name }}</td>
                            <td class="p-4 text-emerald-600 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock <= 5 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            @if(Auth::user()->role == 'admin')
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.edit', $product->id) }}" class="text-yellow-500 bg-yellow-50 p-2 rounded-lg transition hover:bg-yellow-100"><i class="fa-solid fa-pen"></i></a>
                                        
                                        <form action="{{ route('admin.destroy', $product->id) }}" method="POST" id="delete-form-{{ $product->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $product->id }}')" class="text-red-500 bg-red-50 p-2 rounded-lg transition hover:bg-red-100"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Produk?', text: "Data tidak bisa dikembalikan!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => { if (result.isConfirmed) document.getElementById('delete-form-' + id).submit(); })
        }
    </script>
@endsection