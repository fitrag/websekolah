<?php

namespace App\Http\Middleware;

use App\Models\Page;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePageAccess
{
    /**
     * Penjagaan dinamis berdasarkan URL: setiap halaman yang terdaftar di tabel `pages`
     * otomatis dilindungi. User non-admin hanya boleh membuka URL halaman yang
     * izinnya ada pada levelnya.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isAdmin()) {
            foreach (Page::active() as $page) {
                if ($page->is_admin_only || !$page->isCurrent($request)) {
                    continue;
                }

                if (!$user->hasAccess($page->key)) {
                    abort(403, 'Akses ditolak. Level Anda tidak memiliki izin untuk halaman "' . $page->label . '".');
                }
            }
        }

        return $next($request);
    }
}
