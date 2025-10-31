<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        // Cek apakah sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu');
        }

        // Cek apakah role user ada di daftar role yang diizinkan
        if (!in_array(Auth::user()->role, $roles)) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak');
        }

        return $next($request);
    }
}
