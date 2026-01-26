<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-sm py-4 mb-8">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <h1 class="font-bold text-xl text-emerald-800">Keranjang Belanja</h1>
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-emerald-600">
                <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            
            @if(session('cart'))
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-3 w-1/5">Produk</th>
                            <th class="py-3 w-2/5">Nama</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Jumlah</th>
                            <th class="py-3">Subtotal</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-4">
                                    <img src="{{ asset('storage/' . $details['image']) }}" class="w-16 h-16 object-cover rounded">
                                </td>
                                <td class="py-4 font-semibold">{{ $details['name'] }}</td>
                                <td class="py-4">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                <td class="py-4">{{ $details['quantity'] }}</td>
                                <td class="py-4 font-bold text-emerald-600">
                                    Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                </td>
                                <td class="py-4">
                                    <a href="{{ route('cart.remove', $id) }}" class="text-red-500 hover:text-red-700">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6 flex justify-between items-center border-t pt-4">
                    <h3 class="text-xl font-bold">Total: <span class="text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span></h3>

                    <a href="{{ route('cart.checkout') }}" target="_blank" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-emerald-700 flex items-center gap-2 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fa-brands fa-whatsapp text-xl"></i> Pesan via WhatsApp
                    </a>
                </div>

            @else
                <div class="text-center py-10">
                    <p class="text-gray-500 text-lg mb-4">Keranjangmu masih kosong.</p>
                    <a href="{{ route('home') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-lg">Mulai Belanja</a>
                </div>
            @endif

        </div>

    </div>

</body>
</html>