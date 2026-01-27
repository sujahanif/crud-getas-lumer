<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // 1. Daftar Pesanan
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Form Tambah Pesanan Manual (POS)
    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('products'));
    }

    // 3. Proses Simpan Pesanan Manual (MULTI PRODUK)
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'products'      => 'required|array',
            'products.*'    => 'exists:products,id',
            'quantities'    => 'required|array',
            'quantities.*'  => 'integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                $totalPrice = 0;
                $orderItemsData = []; 

                foreach ($request->products as $index => $productId) {
                    $qty = $request->quantities[$index];
                    $product = Product::findOrFail($productId);

                    if ($product->stock < $qty) {
                        throw new \Exception("Stok produk '{$product->name}' tidak cukup! Sisa: {$product->stock}");
                    }

                    $subtotal = $product->price * $qty;
                    $totalPrice += $subtotal;

                    $orderItemsData[] = [
                        'product' => $product,
                        'qty' => $qty,
                        'price' => $product->price
                    ];
                }

                $order = Order::create([
                    'order_number' => 'POS-' . strtoupper(Str::random(6)),
                    'customer_name' => $request->customer_name,
                    'total_price' => $totalPrice,
                    'status' => 'completed', 
                ]);

                foreach ($orderItemsData as $item) {
                    $order->items()->create([
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'quantity' => $item['qty'],
                        'price' => $item['price'],
                    ]);

                    $item['product']->decrement('stock', $item['qty']);
                }
            });

            return redirect()->route('admin.orders')->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    // 4. Detail Pesanan
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // 5. Update Status Pesanan
    public function updateStatus($id, Request $request)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        
        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }

    // 6. Hapus Pesanan
    public function destroy($id)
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

    // 7. Beli Langsung (WA)
    public function buyDirect(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        $order = Order::create([
            'order_number' => 'WA-' . strtoupper(Str::random(6)),
            'customer_name' => 'Pelanggan WA', 
            'total_price' => $product->price * $request->quantity,
            'status' => 'pending', 
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        $product->decrement('stock', $request->quantity);

        $nomorAdmin = '6287851417121'; 
        $totalRupiah = number_format($order->total_price, 0, ',', '.');
        
        $message = "Halo Admin, saya baru saja checkout via Web:%0A%0A" .
                   "🧾 *No Invoice:* {$order->order_number}%0A" .
                   "📦 *Produk:* {$product->name}%0A" .
                   "🔢 *Jumlah:* {$request->quantity} pcs%0A" .
                   "💰 *Total:* Rp {$totalRupiah}%0A%0A" .
                   "Mohon diproses ya!";

        $waUrl = "https://wa.me/{$nomorAdmin}?text={$message}";

        return redirect()->away($waUrl);
    }
}