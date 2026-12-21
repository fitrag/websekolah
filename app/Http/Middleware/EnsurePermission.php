<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * Izinkan akses jika level user memiliki salah satu izin yang diminta.
     * Contoh pemakaian: ->middleware('permission:berita') atau 'permission:berita,event'
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if ($user) {
            foreach ($permissions as $permission) {
                if ($user->hasAccess($permission)) {
                    return $next($request);
                }
            }
        }

        abort(403, 'Akses ditolak. Level Anda tidak memiliki izin untuk membuka halaman ini.');
    }
}
