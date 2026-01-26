<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // UNTUK USER (Halaman Depan)
    public function index()
    {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    // --- UNTUK ADMIN ---

    // 1. Dashboard Admin
    public function indexAdmin()
    {
        $products = Product::all();
        // Pastikan kamu sudah punya file resources/views/admin/dashboard.blade.php
        // Jika belum punya dashboard, sementara arahkan ke create dulu atau buat file dashboardnya.
        // Untuk tahap ini, jika belum ada dashboard, kita arahkan ke create saja untuk tes:
        // return view('admin.create'); 
        return view('admin.dashboard', compact('products'));
    }

    // 2. Form Tambah Produk
    public function create()
    {
        return view('admin.create');
    }

    // 3. Simpan Produk
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        // Upload Gambar
        $imagePath = $request->file('image')->store('products', 'public');

        // Simpan ke Database
        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        // Redirect kembali
        return redirect()->route('home')->with('success', 'Produk berhasil ditambahkan!');
    }

    // --- TAMBAHAN UNTUK EDIT & DELETE ---

    // 1. Tampilkan Form Edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    // 2. Proses Update Data
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg', // Gambar boleh kosong kalau tidak mau diganti
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ];

        // Cek jika user mengupload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::exists('public/' . $product->image)) {
                Storage::delete('public/' . $product->image);
            }
            // Upload gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    // 3. Proses Hapus Data
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar dari penyimpanan
        if ($product->image && Storage::exists('public/' . $product->image)) {
            Storage::delete('public/' . $product->image);
        }

        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }

}