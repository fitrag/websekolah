<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Jurusan;
use App\Models\Pengaturan;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AlumniController extends Controller
{
    public function index()
    {
        $alumni = Alumni::with('jurusan')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('angkatan')
            ->orderByDesc('id')
            ->get();
        $jurusans = Jurusan::orderBy('name')->get();
        $formToken = $this->ensureFormToken();
        $pendingCount = $alumni->where('status', 'pending')->count();

        return view('admin.alumni.index', compact('alumni', 'jurusans', 'formToken', 'pendingCount'));
    }

    // Form tambah/edit sekarang berupa modal di halaman index.
    public function create()
    {
        return redirect()->route('admin.alumni.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.alumni.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addAlumniModal');
        }

        $data = $validator->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = self::saveFoto($request);
        } else {
            unset($data['foto']);
        }
        $data['sumber'] = 'admin';

        Alumni::create($data);

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editAlumniModal' . $alumni->id);
        }

        $data = $validator->validated();
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $old = $alumni->foto;
            $data['foto'] = self::saveFoto($request);
            $this->deleteFoto($old, $alumni->id);
        }

        $alumni->update($data);

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil diubah');
    }

    public function toggleStatus($id)
    {
        $alumni = Alumni::findOrFail($id);
        $alumni->update(['status' => $alumni->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.alumni.index')->with('status', 'Status data alumni berhasil diperbarui');
    }

    public function resetLink()
    {
        $pengaturan = Pengaturan::first();
        if ($pengaturan) {
            $pengaturan->alumni_form_token = Str::random(16);
            $pengaturan->save();
        }

        return redirect()->route('admin.alumni.index')->with('status', 'Link pengisian alumni baru berhasil dibuat');
    }

    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);
        $foto = $alumni->foto;
        $alumni->delete();
        $this->deleteFoto($foto, $alumni->id);

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil dihapus');
    }

    /** Validasi bersama untuk form admin & form publik siswa. */
    public static function validateSubmission(Request $request, bool $includeStatus = true)
    {
        $rules = [
            'foto'         => [
                'nullable',
                'image', 'mimes:jpeg,png,jpg,webp', 'max:5120',
                'dimensions:min_width=200,min_height=200',
            ],
            'nama'         => 'required|string|max:100',
            'jurusan_id'   => 'nullable|integer|exists:jurusans,id',
            'angkatan'     => 'required|string|max:8',
            'status_kerja' => 'required|string|max:255',
            'instansi'     => 'nullable|string|max:150',
            'no_hp'        => 'nullable|string|max:30',
            'pesan'        => 'required|string|max:255',
        ];
        if ($includeStatus) {
            $rules['status'] = 'required|in:publish,pending';
        }

        return Validator::make($request->all(), $rules, [
            'foto.image'            => 'File harus berupa gambar.',
            'foto.mimes'            => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'              => 'Ukuran foto maksimal 5 MB.',
            'foto.dimensions'       => 'Foto terlalu kecil. Minimal 200 x 200 px.',
            'nama.required'         => 'Nama wajib diisi.',
            'nama.max'              => 'Nama maksimal 100 karakter.',
            'jurusan_id.exists'     => 'Jurusan tidak valid.',
            'angkatan.required'     => 'Angkatan wajib diisi.',
            'angkatan.max'          => 'Angkatan maksimal 8 karakter.',
            'status_kerja.required' => 'Status kerja wajib diisi.',
            'pesan.required'        => 'Pesan wajib diisi.',
            'pesan.max'             => 'Pesan maksimal 255 karakter.',
            'status.required'       => 'Status wajib dipilih.',
        ]);
    }

    /** Foto dipotong persegi dari tengah & di-resize; yang disimpan hanya nama file. */
    public static function saveFoto(Request $request): string
    {
        return ImageProcessor::coverJpeg(
            $request->file('foto'),
            Alumni::FOTO_SIZE,
            Alumni::FOTO_SIZE,
            public_path(Alumni::FOTO_DIR),
            'alumni'
        );
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return self::validateSubmission($request, true);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.alumni.index')
            ->withErrors($validator)
            ->withInput($request->except('foto'))
            ->with('open_modal', $modal);
    }

    private function ensureFormToken(): string
    {
        $pengaturan = Pengaturan::first();
        if (!$pengaturan) {
            return '';
        }
        if (empty($pengaturan->alumni_form_token)) {
            $pengaturan->alumni_form_token = Str::random(16);
            $pengaturan->save();
        }

        return (string) $pengaturan->alumni_form_token;
    }

    /** Hapus file foto, kecuali dipakai alumni lain (mis. default.png). */
    private function deleteFoto(?string $foto, int $exceptId): void
    {
        $file = basename((string) $foto);
        if ($file === '') {
            return;
        }

        $shared = Alumni::where('id', '!=', $exceptId)
            ->where(fn ($q) => $q->where('foto', $file)->orWhere('foto', Alumni::FOTO_DIR . '/' . $file))
            ->exists();

        $path = public_path(Alumni::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }
}
