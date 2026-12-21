<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureScreenUnlocked
{
    /**
     * Saat layar dikunci, semua halaman admin dialihkan ke halaman Lock Screen
     * sampai user memasukkan password.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()
            && $request->session()->get('screen_locked')
            && !$request->routeIs('admin.lock', 'admin.unlock')) {
            return redirect()->route('admin.lock');
        }

        return $next($request);
    }
}
