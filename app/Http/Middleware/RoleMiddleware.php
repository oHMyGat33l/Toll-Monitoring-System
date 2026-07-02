<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  // Tambahkan parameter untuk role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login atau belum
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        // 2. Cek apakah role user sesuai dengan role yang diizinkan
        // Catatan: Sesuaikan 'role' dengan nama kolom role di tabel users Anda (misal: $user->role atau $user->role->name)
        if (Auth::user()->role !== $role) {
            // Jika tidak sesuai, lempar error 403 (Unauthorized) atau redirect ke halaman lain
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}