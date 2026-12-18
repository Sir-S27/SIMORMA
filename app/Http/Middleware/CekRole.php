<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi halaman sesuai role. Sementara membaca role dari session (data contoh);
 * saat database siap, ganti ke $request->user()->role.
 */
class CekRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->session()->has('pengguna')) {
            return redirect()->route('login');
        }

        abort_unless($request->session()->get('role') === $role, 403, 'Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
