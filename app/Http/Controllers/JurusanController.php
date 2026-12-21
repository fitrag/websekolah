<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class JurusanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $jurusans = Jurusan::orderBy('id')->get();
            return view('admin.jurusan.index', compact('jurusans'));
        }

        if ($user->isUserJurusan()) {
            $jurusans = Jurusan::where('slug', $user->department())->get();
            return view('admin.jurusan.index', compact('jurusans'));
        }

        abort(403, 'Akses ditolak.');
    }

    public function create()
    {
        $user = auth()->user();

        if (!$user->isAdmin()) {
            if (!$user->isUserJurusan()) {
                abort(403, 'Akses ditolak.');
            }

            if (Jurusan::where('slug', $user->department())->exists()) {
                return redirect()->route('admin.jurusan.index')
                    ->with('error', 'Data program keahlian ' . strtoupper($user->department()) . ' sudah ada. Gunakan tombol Edit.');
            }
        }

        return redirect()->route('admin.jurusan.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $this->authorizeJurusan($jurusan);

        return redirect()->route('admin.jurusan.index', ['edit' => $jurusan->id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->isAdmin()) {
            if (!$user->isUserJurusan()) {
                abort(403, 'Akses ditolak.');
            }

            if (Jurusan::where('slug', $user->department())->exists()) {
                return redirect()->route('admin.jurusan.index')
                    ->with('error', 'Data program keahlian ' . strtoupper($user->department()) . ' sudah ada. Gunakan tombol Edit.');
            }
        }

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addJurusanModal');
        }

        $data = $validator->validated();
        // User jurusan hanya boleh membuat data untuk jurusannya sendiri,
        // jadi slug dikunci ke kode jurusan agar hak akses tetap stabil.
        $data['slug'] = $user->isAdmin() ? $this->uniqueSlug($data['name']) : $user->department();
        $data['kode'] = !empty($data['kode']) ? strtoupper($data['kode']) : strtoupper($data['slug']);
        $data['show_in_berita'] = $request->boolean('show_in_berita');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->saveGambar($request, $data['name']);
        } else {
            unset($data['gambar']);
        }

        Jurusan::create($data);

        return redirect()->route('admin.jurusan.index')->with('success', 'Program keahlian berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $this->authorizeJurusan($jurusan);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editJurusanModal' . $jurusan->id);
        }

        $data = $validator->validated();
        unset($data['gambar']);
        $data['kode'] = !empty($data['kode']) ? strtoupper($data['kode']) : $jurusan->kode;
        $data['show_in_berita'] = $request->boolean('show_in_berita');

        if ($request->hasFile('gambar')) {
            $old = $jurusan->gambar;
            $data['gambar'] = $this->saveGambar($request, $data['name']);
            $this->deleteGambar($old, $jurusan->id);
        } elseif ($request->boolean('hapus_gambar')) {
            $this->deleteGambar($jurusan->gambar, $jurusan->id);
            $data['gambar'] = null;
        }

        // Slug tidak diubah agar mapping hak akses userjurusan tetap stabil.
        $jurusan->update($data);

        return redirect()->route('admin.jurusan.index')->with('success', 'Data program keahlian berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $this->authorizeJurusan($jurusan);

        $jurusan->update(['status' => ($jurusan->status ?? 'publish') === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.jurusan.index')->with('success', 'Status program keahlian diperbarui.');
    }

    public function destroy($slug)
    {
        $user = auth()->user();
        $jurusan = Jurusan::where('slug', $slug)->firstOrFail();

        if (!$user->isAdmin()) {
            if (!$user->isUserJurusan() || $jurusan->slug !== $user->department()) {
                abort(403, 'Anda hanya dapat menghapus data jurusan Anda sendiri.');
            }

            // Jangan tinggalkan data yatim: minta data terkait dihapus lebih dulu.
            $relations = [
                'kegiatan/berita' => DB::table('jurusan_kegiatans')->where('jurusan_id', $jurusan->id)->count(),
                'MoU'             => DB::table('mous')->where('jurusan_id', $jurusan->id)->count(),
                'portofolio'      => DB::table('portofolios')->where('jurusan_id', $jurusan->id)->count(),
                'alumni'          => DB::table('alumnis')->where('jurusan_id', $jurusan->id)->count(),
                'produk siswa'    => DB::table('produk_siswas')->where('jurusan_id', $jurusan->id)->count(),
            ];
            $blockers = [];
            foreach ($relations as $label => $count) {
                if ($count > 0) {
                    $blockers[] = $count . ' ' . $label;
                }
            }

            if ($blockers) {
                return redirect()->route('admin.jurusan.index')
                    ->with('error', 'Data jurusan belum bisa dihapus karena masih terhubung dengan: ' . implode(', ', $blockers) . '. Hapus data tersebut terlebih dahulu.');
            }
        }

        $gambar = $jurusan->gambar;
        $jurusan->delete();
        $this->deleteGambar($gambar, $jurusan->id);

        return redirect()->route('admin.jurusan.index')->with('success', 'Program keahlian berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'kode'          => 'nullable|string|max:20',
            'kaprog'        => 'nullable|string|max:150',
            'description'   => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Deskripsi program keahlian wajib diisi.');
                }
            }],
            'kompetensi'    => 'nullable|string|max:5000',
            'prospek_kerja' => 'nullable|string|max:5000',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status'        => 'required|in:publish,pending',
        ], [
            'name.required'        => 'Nama program keahlian wajib diisi.',
            'description.required' => 'Deskripsi program keahlian wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar.max'           => 'Ukuran gambar maksimal 5 MB.',
            'status.required'      => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.jurusan.index')
            ->withErrors($validator)
            ->withInput($request->except('gambar'))
            ->with('open_modal', $modal);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'jurusan';
        $slug = $base;
        $i = 2;
        while (Jurusan::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function saveGambar(Request $request, string $name): string
    {
        $prefix = Str::slug(Str::limit($name, 40, '')) ?: 'jurusan';

        return ImageProcessor::fitJpeg(
            $request->file('gambar'),
            1200,
            800,
            public_path(Jurusan::FOTO_DIR),
            $prefix
        );
    }

    private function deleteGambar(?string $gambar, int $exceptId): void
    {
        $file = basename((string) $gambar);
        if ($file === '') {
            return;
        }

        $shared = Jurusan::where('id', '!=', $exceptId)->where('gambar', $file)->exists();
        $path = public_path(Jurusan::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }

    /**
     * Admin boleh mengelola semua jurusan; userjurusan hanya jurusannya sendiri.
     */
    private function authorizeJurusan(Jurusan $jurusan): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isUserJurusan() && $jurusan->slug === $user->department()) {
            return;
        }

        abort(403, 'Anda hanya dapat mengakses data jurusan Anda sendiri.');
    }
}
