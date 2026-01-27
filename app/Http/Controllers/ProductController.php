<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // 1. Halaman Depan (User)
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->get();
        $categories = Category::all(); 

        return view('welcome', compact('products', 'categories'));
    }

    // 2. Dashboard Admin
    public function indexAdmin(Request $request)
    {
        $query = Product::query();
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        $products = $query->get();

        $totalRevenue = 0;
        $totalExpenses = 0;
        $profit = 0;

        if (Auth::user()->role == 'admin') {
            $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
            $totalExpenses = Expense::sum('amount');
            $profit = $totalRevenue - $totalExpenses;
        }

        $totalOrders = Order::count();

        return view('admin.dashboard', compact('products', 'totalRevenue', 'totalExpenses', 'profit', 'totalOrders'));
    }

    // 3. Form Tambah Produk
    public function create() {
        $categories = Category::all(); 
        return view('admin.create', compact('categories'));
    }

    // 4. Simpan Produk
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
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

    // 5. Form Edit
    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all(); 
        return view('admin.edit', compact('product', 'categories'));
    }

    // 6. Update Produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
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
    
    // 7. Hapus Produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::exists('public/' . $product->image)) {
            Storage::delete('public/' . $product->image);
        }

        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}