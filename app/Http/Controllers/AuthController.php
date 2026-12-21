<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

// use Session;

class AuthController extends Controller
{
    public function index()
    {
      if (Auth::check()) 
      {
        return $this->redirectByLevel(Auth::user());
      }else{
        return view('login');
      }
    }

    public function proses_login(Request $request)
    {
        $data = [
          'username' => $request->input('username'),
          'password' => $request->input('password'),
      ];

      if (Auth::attempt($data, $request->boolean('remember'))) {
          $request->session()->regenerate();
          return $this->redirectByLevel(Auth::user());
      }else{
          Session::flash('error', 'Username atau password salah.');
          return redirect()->route('login')
              ->withInput($request->only('username'))
              ->with('failed','Username atau password salah.');
      }
    }

  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login'); 
  }

  private function redirectByLevel(User $user)
  {
    if ($user->isAdmin()) {
      return redirect()->route('admin.home');
    }

    if ($user->isUserJurusan()) {
      return redirect()->route('admin.jurusan.index');
    }

    Auth::logout();
    return redirect()->route('login')->with('failed', 'Akun Anda belum memiliki level akses yang valid.');
  }
}
