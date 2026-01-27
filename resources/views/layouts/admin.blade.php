<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style> body { overflow: hidden; } </style>
</head>
<body class="bg-gray-100 font-sans flex h-screen">

    <aside class="w-64 bg-emerald-900 text-white flex flex-col shadow-xl z-20 shrink-0">
        <div class="h-16 flex items-center justify-center border-b border-emerald-800 shadow-sm">
            <h1 class="text-xl font-bold tracking-wider uppercase">
                <i class="fa-solid fa-cookie-bite mr-2"></i> Admin Panel
            </h1>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1">
                
                <li>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center px-6 py-3 transition border-l-4 
                       {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 border-white' : 'hover:bg-emerald-800 border-transparent hover:border-emerald-500' }}">
                        <i class="fa-solid fa-gauge w-6"></i> <span class="font-semibold ml-2">Dashboard</span>
                    </a>
                </li>
                    <a href="{{ route('admin.orders') }}" 
                       class="flex items-center px-6 py-3 transition border-l-4 justify-between 
                       {{ request()->routeIs('admin.orders*') ? 'bg-emerald-800 border-white' : 'hover:bg-emerald-800 border-transparent hover:border-emerald-500' }}">
                        
                        <div class="flex items-center">
                            <i class="fa-solid fa-receipt w-6"></i> 
                            <span class="ml-2">Data Pesanan</span>
                        </div>

                        @if(isset($pendingOrders) && $pendingOrders > 0)
                            <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse">
                                {{ $pendingOrders }}
                            </span>
                        @endif

                    </a>
                </li>

                @if(Auth::user()->role == 'admin')
                    
                    <div class="px-6 py-2 text-xs font-bold text-emerald-400 uppercase mt-4 mb-1">Manajemen Toko</div>

                    <li>
                        <a href="{{ route('admin.categories.index') }}" 
                           class="flex items-center px-6 py-3 transition border-l-4 
                           {{ request()->routeIs('admin.categories*') ? 'bg-emerald-800 border-white' : 'hover:bg-emerald-800 border-transparent hover:border-emerald-500' }}">
                            <i class="fa-solid fa-tags w-6"></i> <span class="ml-2">Kategori Menu</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.expenses.index') }}" 
                           class="flex items-center px-6 py-3 transition border-l-4 
                           {{ request()->routeIs('admin.expenses*') ? 'bg-emerald-800 border-white' : 'hover:bg-emerald-800 border-transparent hover:border-emerald-500' }}">
                            <i class="fa-solid fa-money-bill-wave w-6"></i> <span class="ml-2">Pengeluaran</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center px-6 py-3 transition border-l-4 
                           {{ request()->routeIs('admin.users*') ? 'bg-emerald-800 border-white' : 'hover:bg-emerald-800 border-transparent hover:border-emerald-500' }}">
                            <i class="fa-solid fa-users w-6"></i> <span class="ml-2">Kelola User</span>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>

        <div class="p-4 border-t border-emerald-800 bg-emerald-950">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-white text-emerald-900 flex items-center justify-center font-bold text-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-emerald-400 uppercase">{{ Auth::user()->role }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('home') }}" class="bg-emerald-700 text-center py-2 rounded text-xs hover:bg-emerald-600 transition text-white">
                    <i class="fa-solid fa-eye"></i> Web
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 w-full py-2 rounded text-xs hover:bg-red-700 transition text-white">Logout</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden relative bg-gray-100">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
            Toast.fire({ icon: 'success', title: '{{ session('success') }}' });
        @endif
        
        @if(session('error'))
             Swal.fire({ icon: 'error', title: 'Akses Ditolak!', text: '{{ session('error') }}' });
        @endif
    </script>
</body>
</html>