<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product; // <--- Jangan lupa ini!
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB; // Kita butuh Transaction

class CartController extends Controller
{
    // 1. Tambah ke Keranjang
    // Jangan lupa import Request di bagian atas file:
    // use Illuminate\Http\Request;

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        
        // Ambil jumlah dari input, kalau tidak ada default-nya 1
        $qty = $request->input('quantity', 1);

        // Validasi: Jangan biarkan beli melebihi stok
        // (Opsional, tapi disarankan)
        $currentQtyInCart = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        if (($currentQtyInCart + $qty) > $product->stock) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk penambahan jumlah tersebut!');
        }

        // Jika produk sudah ada di keranjang, tambah jumlahnya sesuai input
        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty; // Ditambah sejumlah qty, bukan ++
        } else {
            // Jika belum ada, masukkan baru dengan jumlah qty
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $qty,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk masuk keranjang!');
    }

    // 2. Halaman Keranjang
    public function cart()
    {
        return view('cart');
    }

    // 3. Hapus Item dari Keranjang
    public function remove($id)
    {
        $cart = session()->get('cart');
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }

public function checkout()
{
    $cart = session('cart');
    if (!$cart) return redirect()->route('home');

    // Gunakan DB Transaction agar kalau ada error di tengah jalan, stok tidak terpotong sebagian
    return DB::transaction(function () use ($cart) {
        
        // 1. Cek Stok Dulu (Validasi Akhir)
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product->stock < $details['quantity']) {
                // Batalkan checkout jika stok tiba-tiba habis
                return redirect()->back()->with('error', "Stok produk {$product->name} tidak mencukupi!");
            }
        }

        // 2. Buat Order Header
        $total = 0;
        foreach ($cart as $details) { $total += $details['price'] * $details['quantity']; }
        
        $order = Order::create([
            'order_number' => 'INV-' . strtoupper(Str::random(6)),
            'customer_name' => 'Pelanggan Website',
            'total_price' => $total,
            'status' => 'pending'
        ]);

        // 3. Pesan WA
        $nomorAdmin = '6287851417121'; 
        $message = "Halo Admin, Order Baru *{$order->order_number}*:%0A";

        // 4. Loop Item: Simpan ke DB & KURANGI STOK
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            
            // --- INI LOGIKA PENGURANGAN STOKNYA ---
            $product->decrement('stock', $details['quantity']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'product_name' => $product->name,
                'quantity' => $details['quantity'],
                'price' => $product->price,
            ]);

            $subtotal = $details['price'] * $details['quantity'];
            $message .= "- {$product->name} ({$details['quantity']}x)%0A";
        }

        $message .= "%0ATotal: Rp " . number_format($total, 0, ',', '.');
        session()->forget('cart');

        return redirect("https://wa.me/{$nomorAdmin}?text={$message}");
    });
}
}