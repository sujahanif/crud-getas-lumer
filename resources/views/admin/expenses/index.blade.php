@extends('layouts.admin')

@section('content')

    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Riwayat Pengeluaran</h2>
        
        <a href="{{ route('admin.expenses.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-bold text-sm shadow flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Catat Pengeluaran
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-red-50 text-red-800 uppercase text-xs tracking-wider">
                            <th class="p-4 border-b">Tanggal</th>
                            <th class="p-4 border-b">Keperluan</th>
                            <th class="p-4 border-b">Jumlah</th>
                            <th class="p-4 border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($expenses as $expense)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 text-gray-600">{{ $expense->date->format('d M Y') }}</td>
                            <td class="p-4 font-semibold text-gray-800">
                                {{ $expense->name }} 
                                @if($expense->description)
                                    <br> <span class="text-xs text-gray-400 font-normal">{{ $expense->description }}</span>
                                @endif
                            </td>
                            <td class="p-4 font-bold text-red-600">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                           <td class="p-4">
    <div class="flex gap-2">
        <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="bg-yellow-50 text-yellow-600 hover:bg-yellow-100 p-2 rounded-lg transition" title="Edit">
            <i class="fa-solid fa-pen"></i>
        </a>

        <form action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?')">
            @csrf 
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Hapus">
                <i class="fa-solid fa-trash"></i>
            </button>
        </form>
    </div>
</td>
                        </tr>
                        @endforeach

                        <tr class="bg-gray-50 border-t-2 border-gray-200">
                            <td colspan="2" class="p-4 text-right font-bold text-gray-600">Total Pengeluaran:</td>
                            <td class="p-4 font-bold text-red-700 text-lg">Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>

                        @if($expenses->isEmpty())
                        <tr>
                            <td colspan="4" class="p-8 text-center text-gray-400">
                                <div class="flex flex-col items-center">
                                    <i class="fa-solid fa-money-bill-wave text-4xl mb-2"></i>
                                    <p>Belum ada data pengeluaran.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection