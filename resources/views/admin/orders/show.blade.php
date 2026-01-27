<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg border-t-4 border-emerald-500">
        
        <div class="flex justify-between items-start mb-8 border-b pb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Invoice #{{ $order->order_number }}</h1>
                <p class="text-gray-500 text-sm mt-1">Tanggal: {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                <p class="text-gray-500 text-sm">Pemesan: <span class="font-bold text-gray-700">{{ $order->customer_name }}</span></p>
            </div>
            <div class="text-right">
                <span class="block text-sm text-gray-500 mb-1">Status Pesanan:</span>
                
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="border-gray-300 border rounded text-sm p-1 cursor-pointer font-bold 
                        {{ $order->status == 'pending' ? 'text-yellow-600' : ($order->status == 'completed' ? 'text-green-600' : 'text-red-600') }}">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="process" {{ $order->status == 'process' ? 'selected' : '' }}>Diproses</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </form>
            </div>
        </div>

        <h3 class="font-bold text-gray-700 mb-4">Barang yang dibeli:</h3>
        <div class="border rounded-lg overflow-hidden mb-6">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-sm font-semibold text-gray-600">Produk</th>
                        <th class="p-3 text-sm font-semibold text-gray-600 text-center">Qty</th>
                        <th class="p-3 text-sm font-semibold text-gray-600 text-right">Harga</th>
                        <th class="p-3 text-sm font-semibold text-gray-600 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-t">
                        <td class="p-3">
                            <p class="font-bold text-gray-800">{{ $item->product_name }}</p>
                            <span class="text-xs text-gray-400">ID Produk: {{ $item->product_id }}</span>
                        </td>
                        <td class="p-3 text-center">{{ $item->quantity }}x</td>
                        <td class="p-3 text-right text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="p-3 text-right font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-emerald-50">
                    <tr>
                        <td colspan="3" class="p-4 text-right font-bold text-emerald-800">Total Pembayaran</td>
                        <td class="p-4 text-right font-bold text-emerald-800 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('admin.orders') }}" class="text-gray-500 hover:underline text-sm">&larr; Kembali ke Daftar</a>
            <a href="https://wa.me/{{ '6287851417121' }}?text=Halo Kak {{ $order->customer_name }}, pesanan {{ $order->order_number }} sedang kami proses ya!" target="_blank" class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-600 transition flex items-center gap-2">
                <i class="fa-brands fa-whatsapp"></i> Hubungi Pembeli
            </a>
        </div>
    </div>
</body>
</html>