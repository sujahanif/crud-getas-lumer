<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product; // <--- Jangan lupa ini!
use Illuminate\Http\Request;

class CartController extends Controller
{
    // 1. Tambah ke Keranjang
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Jika produk sudah ada di keranjang, tambah jumlahnya
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum ada, masukkan baru
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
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

    // ... fungsi cart dan remove di atasnya ...

    // 4. Proses Checkout ke WhatsApp
    public function checkout()
    {
        $cart = session('cart');

        // Jika keranjang kosong, kembalikan
        if (!$cart) {
            return redirect()->route('home')->with('error', 'Keranjang masih kosong!');
        }

        // --- KONFIGURASI ---
        $nomorAdmin = '6287851417121'; // GANTI DENGAN NOMOR WA KAMU (Pakai kode negara 62, tanpa +)
        $namaToko = 'Getas Lumer';
        
        // --- SUSUN PESAN WA ---
        $message = "Halo Admin *$namaToko*, saya mau pesan:%0A%0A"; // %0A adalah enter/baris baru
        $total = 0;

        foreach ($cart as $details) {
            $subtotal = $details['price'] * $details['quantity'];
            $total += $subtotal;

            // Format: - Nasi Goreng (2x) : Rp 50.000
            $message .= "- *{$details['name']}* ({$details['quantity']}x) : Rp " . number_format($subtotal, 0, ',', '.') . "%0A";
        }

        $message .= "%0A*Total Pembayaran: Rp " . number_format($total, 0, ',', '.') . "*";
        $message .= "%0A%0AMohon diproses ya, terima kasih!";

        // --- BERSIHKAN KERANJANG & REDIRECT ---
        session()->forget('cart'); // Hapus keranjang setelah checkout
        
        return redirect("https://wa.me/{$nomorAdmin}?text={$message}");
    }
}