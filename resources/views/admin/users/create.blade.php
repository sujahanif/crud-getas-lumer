@extends('layouts.admin')

@section('content')

    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Tambah User Baru</h2>
        <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            &larr; Kembali
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow border-t-4 border-emerald-500">
            
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" placeholder="Contoh: Budi Kasir" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Email Login</label>
                    <input type="email" name="email" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" placeholder="budi@toko.com" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Password</label>
                    <input type="password" name="password" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-6">
                    <label class="block mb-2 font-bold text-gray-700">Jabatan / Role</label>
                    <div class="flex gap-4">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-emerald-50 w-full transition">
                            <input type="radio" name="role" value="cashier" checked class="text-emerald-600 focus:ring-emerald-500">
                            <div class="ml-2">
                                <span class="block font-bold text-gray-800">Kasir</span>
                                <span class="text-xs text-gray-500">Akses Transaksi POS saja</span>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-emerald-50 w-full transition">
                            <input type="radio" name="role" value="admin" class="text-emerald-600 focus:ring-emerald-500">
                            <div class="ml-2">
                                <span class="block font-bold text-gray-800">Admin</span>
                                <span class="text-xs text-gray-500">Akses Penuh (Full Control)</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded w-full font-bold hover:bg-emerald-700 transition">
                    <i class="fa-solid fa-save mr-2"></i> Simpan User
                </button>
            </form>
        </div>
    </div>

@endsection