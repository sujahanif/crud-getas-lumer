<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Expense;

class ProductController extends Controller
{
    // --- UNTUK USER (Halaman Depan) ---
    public function index(Request $request)
    {
        $query = Product::query();

        // 1. Pencarian Nama
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
        }

        // 2. Filter Kategori (BARU)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Filter Harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->get();
        
        // Ambil semua kategori untuk isi dropdown filter
        $categories = Category::all(); 

        // Kirim $categories ke view
        return view('welcome', compact('products', 'categories'));
    }

    // --- UNTUK ADMIN ---

    // 1. Dashboard Admin
    public function indexAdmin(Request $request)
    {
        // 1. Ambil Data Produk (Seperti biasa)
        $query = Product::query();
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        $products = $query->get();

        // 2. HITUNG KEUANGAN (DASHBOARD STATISTIK)
        
        // A. Total Pemasukan (Dari order yang TIDAK dibatalkan)
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');

        // B. Total Pengeluaran (Dari tabel expenses)
        $totalExpenses = Expense::sum('amount');

        // C. Laba Bersih
        $profit = $totalRevenue - $totalExpenses;

        // D. Total Order Masuk
        $totalOrders = Order::count();

        return view('admin.dashboard', compact('products', 'totalRevenue', 'totalExpenses', 'profit', 'totalOrders'));
    }

    // 2. Form Tambah Produk
    public function create() {
        $categories = Category::all(); 
        return view('admin.create', compact('categories'));
    }

    // 3. Simpan Produk (PERBAIKAN UTAMA ADA DI SINI)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            // PERBAIKAN: Wajibkan deskripsi diisi agar tidak error SQL
            'description' => 'required|string', 
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg',
            'category_id' => 'nullable|exists:categories,id', 
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'category_id' => $request->category_id, 
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    // --- TAMBAHAN UNTUK EDIT & DELETE ---

    // 1. Tampilkan Form Edit
    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all(); 
        return view('admin.edit', compact('product', 'categories'));
    }

    // 2. Proses Update Data
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            // PERBAIKAN: Wajibkan deskripsi diisi saat edit juga
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id, 
        ];

        if ($request->hasFile('image')) {
            if ($product->image && Storage::exists('public/' . $product->image)) {
                Storage::delete('public/' . $product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Produk diperbarui!');
    }
    
    // 3. Proses Hapus Data
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::exists('public/' . $product->image)) {
            Storage::delete('public/' . $product->image);
        }

        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }

    // --- MANAJEMEN ORDER ---

    public function orders()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
    
    public function orderStatus($id, Request $request)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        
        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }

    // --- CRUD TRANSAKSI TAMBAHAN (Manual Order) ---

    // 4. Form Tambah Pesanan Manual
    public function createOrder()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('products'));
    }

    // 5. Proses Simpan Pesanan Manual
    public function storeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // Kurangi Stok
        $product->decrement('stock', $request->quantity);

        // Buat Order
        $order = Order::create([
            'order_number' => 'OFFLINE-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'customer_name' => $request->customer_name,
            'total_price' => $product->price * $request->quantity,
            'status' => 'completed', 
        ]);

        // Simpan Item
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        return redirect()->route('admin.orders')->with('success', 'Pesanan manual berhasil dibuat!');
    }

    // 6. Hapus Pesanan
    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->status !== 'cancelled') {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if($product) {
                    $product->increment('stock', $item->quantity);
                }
            }
        }

        $order->delete();

        return redirect()->route('admin.orders')->with('success', 'Data pesanan berhasil dihapus (Stok dikembalikan).');
    }

    // --- FUNGSI BELI LANGSUNG (WA + DATABASE) ---
    public function buyDirect(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);

        // 1. Cek Stok
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        // 2. Buat Data Order di Database
        // Kita pakai Str::random untuk invoice, pastikan import Str di atas jika belum
        // use Illuminate\Support\Str;
        
        $order = Order::create([
            'order_number' => 'WA-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'customer_name' => 'Pelanggan WA', // Default, karena belum login
            'total_price' => $product->price * $request->quantity,
            'status' => 'pending', // Status awal pending
        ]);

        // 3. Simpan Detail Item
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        // 4. KURANGI STOK (PENTING!)
        $product->decrement('stock', $request->quantity);

        // 5. SIAPKAN LINK WHATSAPP
        $nomorAdmin = '6287851417121'; // Ganti dengan nomor HP kamu
        $totalRupiah = number_format($order->total_price, 0, ',', '.');
        
        $message = "Halo Admin, saya baru saja checkout via Web:%0A%0A" .
                   "🧾 *No Invoice:* {$order->order_number}%0A" .
                   "📦 *Produk:* {$product->name}%0A" .
                   "🔢 *Jumlah:* {$request->quantity} pcs%0A" .
                   "💰 *Total:* Rp {$totalRupiah}%0A%0A" .
                   "Mohon diproses ya!";

        $waUrl = "https://wa.me/{$nomorAdmin}?text={$message}";

        // 6. Redirect User langsung ke WhatsApp
        return redirect()->away($waUrl);
    }
}