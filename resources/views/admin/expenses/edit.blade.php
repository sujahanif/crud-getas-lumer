@extends('layouts.admin')

@section('content')

    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Edit Pengeluaran</h2>
        <a href="{{ route('admin.expenses.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            &larr; Batal
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow border-t-4 border-yellow-500">
            
            <form action="{{ route('admin.expenses.update', $expense->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Nama Keperluan</label>
                    <input type="text" name="name" value="{{ $expense->name }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-yellow-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Jumlah (Rp)</label>
                    <input type="number" name="amount" value="{{ $expense->amount }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-yellow-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Tanggal</label>
                    <input type="date" name="date" value="{{ $expense->date->format('Y-m-d') }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-yellow-400" required>
                </div>

                <div class="mb-6">
                    <label class="block mb-2 font-bold text-gray-700">Keterangan (Opsional)</label>
                    <textarea name="description" class="w-full border p-2 rounded focus:ring-2 focus:ring-yellow-400" rows="3">{{ $expense->description }}</textarea>
                </div>

                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded w-full font-bold hover:bg-yellow-600 transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

@endsection