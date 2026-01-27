@extends('layouts.admin')

@section('content')

    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 z-10 shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Kelola Pengguna (User)</h2>
        
        <a href="{{ route('admin.users.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition font-bold text-sm shadow flex items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> Tambah User Baru
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-8">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                            <th class="p-4 border-b">Nama Lengkap</th>
                            <th class="p-4 border-b">Email</th>
                            <th class="p-4 border-b text-center">Role / Jabatan</th>
                            <th class="p-4 border-b text-center">Terdaftar Sejak</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            
                            <td class="p-4 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="font-bold text-gray-800">{{ $user->name }}</span>
                                @if(Auth::id() == $user->id)
                                    <span class="bg-gray-200 text-gray-600 text-[10px] px-2 py-0.5 rounded-full ml-1">Saya</span>
                                @endif
                            </td>

                            <td class="p-4 text-gray-600">{{ $user->email }}</td>

                            <td class="p-4 text-center">
                                @if($user->role == 'admin')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                        <i class="fa-solid fa-shield-halved mr-1"></i> ADMIN
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-cash-register mr-1"></i> KASIR
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 text-center text-gray-500 text-xs">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="p-4 text-center">
                                @if(Auth::id() != $user->id)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}? Akses login mereka akan hilang.')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Hapus User">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-300 cursor-not-allowed"><i class="fa-solid fa-ban"></i></span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection