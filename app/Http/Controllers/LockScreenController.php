<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class LockScreenController extends Controller
{
    public function lock(Request $request)
    {
        if (!$request->session()->get('screen_locked')) {
            $previous = url()->previous();
            $request->session()->put('screen_locked', true);
            $request->session()->put('lock_return', $this->isSafeReturn($previous) ? $previous : null);
        }

        return view('admin.lock', ['user' => $request->user()]);
    }

    public function unlock(Request $request)
    {
        $user = $request->user();
        $key = 'unlock:' . $user->id . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors(['password' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."]);
        }

        $request->validate(['password' => 'required'], ['password.required' => 'Password wajib diisi.']);

        if (!Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['password' => 'Password salah.']);
        }

        RateLimiter::clear($key);
        $return = $request->session()->pull('lock_return');
        $request->session()->forget('screen_locked');

        return redirect()->to($return ?: route('admin.home'));
    }

    private function isSafeReturn(?string $url): bool
    {
        return $url
            && str_starts_with($url, url('/admin'))
            && !str_starts_with($url, route('admin.lock'));
    }
}
