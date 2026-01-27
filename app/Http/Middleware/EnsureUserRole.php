<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah user login dan apakah role-nya sesuai
        if (Auth::check() && Auth::user()->role == $role) {
            return $next($request);
        }

        // Jika admin, boleh akses halaman kasir juga (Opsional, tapi aman)
        if (Auth::check() && Auth::user()->role == 'admin') {
            return $next($request);
        }

        // Kalau tidak lolos, tendang balik
        abort(403, 'Anda tidak punya akses ke halaman ini!');
    }
}