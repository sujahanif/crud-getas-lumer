@extends('layouts.admin')

@section('content')
    
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Pesanan Masuk</h2>
            <p class="text-sm text-gray-500">Riwayat transaksi online & offline</p>
        </div>

        <a href="{{ route('admin.orders.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition font-bold text-sm shadow flex items-center gap-2">
            <i class="fa-solid fa-cash-register"></i> Catat Pesanan
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                            <th class="p-4 border-b">No. Invoice</th>
                            <th class="p-4 border-b">Pemesan</th>
                            <th class="p-4 border-b">Tanggal</th>
                            <th class="p-4 border-b">Total</th>
                            <th class="p-4 border-b">Status</th>
                            <th class="p-4 border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-mono font-bold text-emerald-600">{{ $order->order_number }}</td>
                            <td class="p-4 font-medium">{{ $order->customer_name }}</td>
                            <td class="p-4 text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $order->status == 'process' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $order->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-bold transition" title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>

                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini? Stok akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if($orders->isEmpty())
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <i class="fa-solid fa-file-invoice text-4xl mb-2"></i>
                                    <p>Belum ada pesanan masuk.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection