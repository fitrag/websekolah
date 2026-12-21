<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Halaman akun milik user yang sedang login: Profil & Pengaturan Akun.
 */
class ProfileController extends Controller
{
    public function profil()
    {
        $user = auth()->user()->load('levelRef');
        $labels = $user->levelRef ? $user->levelRef->permissionLabels() : [];

        return view('admin.profil.index', compact('user', 'labels'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:25', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'u' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);

            $this->deleteAvatar($user->avatar);
            $data['avatar'] = 'images/avatars/' . $filename;
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function hapusFoto()
    {
        $user = auth()->user();
        $this->deleteAvatar($user->avatar);
        $user->update(['avatar' => null]);

        return redirect()->route('admin.profil')->with('success', 'Foto profil dihapus.');
    }

    public function akun()
    {
        return view('admin.akun.index', ['user' => auth()->user()->load('levelRef')]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        auth()->user()->update(['password' => $request->password]); // di-hash otomatis oleh cast

        return redirect()->route('admin.akun')->with('success', 'Password berhasil diubah.');
    }

    private function deleteAvatar(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/avatars/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
