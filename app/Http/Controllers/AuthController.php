<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Proses Login
   public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // --- LOGIKA PESAN DINAMIS (BARU) ---
            // Cek role user saat ini
            $role = Auth::user()->role; 
            
            // Ubah text role jadi huruf besar awal (admin -> Admin, cashier -> Kasir)
            $sapaan = ($role == 'admin') ? 'Admin' : 'Kasir';

            return redirect()->intended(route('admin.dashboard'))
                             ->with('success', "Selamat datang, $sapaan!");
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }
    
    // 3. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}