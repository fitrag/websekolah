<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('levelRef')->orderBy('id')->get();

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $levels = Level::orderBy('type')->orderBy('name')->get();

        return view('admin.user.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:25|alpha_dash|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'level' => 'required|exists:levels,slug',
            'password' => 'required|string|min:6|confirmed',
        ], $this->messages());

        User::create($data);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $levels = Level::orderBy('type')->orderBy('name')->get();

        return view('admin.user.edit', compact('user', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required', 'string', 'max:25', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'level' => 'required|exists:levels,slug',
            'password' => 'nullable|string|min:6|confirmed',
        ], $this->messages());

        if ($user->id === auth()->id() && $data['level'] !== $user->level) {
            return back()->withInput()->withErrors([
                'level' => 'Anda tidak dapat mengubah level akun sendiri.',
            ]);
        }

        // Pastikan selalu ada minimal satu admin.
        $newLevel = Level::where('slug', $data['level'])->first();
        if ($user->isAdmin() && (!$newLevel || $newLevel->type !== 'admin')) {
            $adminCount = User::whereIn('level', Level::where('type', 'admin')->pluck('slug'))->count();
            if ($adminCount <= 1) {
                return back()->withInput()->withErrors([
                    'level' => 'Minimal harus ada satu user dengan level Administrator.',
                ]);
            }
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin()) {
            $adminCount = User::whereIn('level', Level::where('type', 'admin')->pluck('slug'))->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Minimal harus ada satu user dengan level Administrator.');
            }
        }

        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.max' => 'Username maksimal 25 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'level.required' => 'Level akses wajib dipilih.',
            'level.exists' => 'Level akses yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
