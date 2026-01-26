
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Getas Lumer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-bold text-center text-emerald-700 mb-6">Login Admin</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-600">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" required>
            </div>
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-600">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded focus:ring-2 focus:ring-emerald-500" required>
            </div>
            <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded font-bold hover:bg-emerald-700 transition">
                Masuk
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-emerald-600">Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>