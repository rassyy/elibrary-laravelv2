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
     * Verifikasi role pengguna dan blokir member yang diblokir.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika user tidak login atau role tidak sesuai
        if (!$request->user() || $request->user()->role !== $role) {
            if ($request->user()?->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('member.dashboard');
        }

        // Blokir member yang statusnya 'blocked'
        if ($role === 'member' && $request->user()->status === 'blocked') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah diblokir. Hubungi pustakawan.');
        }

        return $next($request);
    }
}
