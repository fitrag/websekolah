<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $items = StrukturOrganisasi::orderBy('tingkat')->orderBy('urutan')->orderBy('id')->get();
        $levels = StrukturOrganisasi::LEVELS;

        return view('admin.struktur_organisasi.index', compact('items', 'levels'));
    }

    public function create()
    {
        return redirect()->route('admin.struktur-organisasi.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.struktur-organisasi.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addStrukturModal');
        }

        $data = $validator->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->saveFoto($request, $data['nama'] ?? $data['jabatan']);
        } else {
            unset($data['foto']);
        }

        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        StrukturOrganisasi::create($data);

        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = StrukturOrganisasi::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editStrukturModal' . $item->id);
        }

        $data = $validator->validated();
        unset($data['foto']);
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        if ($request->hasFile('foto')) {
            $old = $item->foto;
            $data['foto'] = $this->saveFoto($request, $data['nama'] ?? $data['jabatan']);
            $this->deleteFoto($old, $item->id);
        }

        $item->update($data);

        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);
        $foto = $item->foto;
        $item->delete();
        $this->deleteFoto($foto, $item->id);

        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data struktur organisasi berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'nama'    => 'nullable|string|max:150',
            'jabatan' => 'required|string|max:150',
            'bidang'  => 'nullable|string|max:150',
            'tingkat' => ['required', 'integer', Rule::in(array_keys(StrukturOrganisasi::LEVELS))],
            'nip'     => 'nullable|string|max:50',
            'urutan'  => 'nullable|integer|min:0|max:9999',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status'  => 'required|in:publish,pending',
        ], [
            'jabatan.required' => 'Jabatan wajib diisi.',
            'tingkat.required' => 'Tingkatan struktur wajib dipilih.',
            'tingkat.in'       => 'Tingkatan struktur tidak valid.',
            'foto.image'       => 'File harus berupa gambar.',
            'foto.mimes'       => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'         => 'Ukuran foto maksimal 5 MB.',
            'status.required'  => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.struktur-organisasi.index')
            ->withErrors($validator)
            ->withInput($request->except('foto'))
            ->with('open_modal', $modal);
    }

    private function saveFoto(Request $request, string $nama): string
    {
        $prefix = Str::slug(Str::limit($nama, 40, '')) ?: 'pengurus';

        return ImageProcessor::coverJpeg(
            $request->file('foto'),
            300,
            300,
            public_path(StrukturOrganisasi::FOTO_DIR),
            $prefix
        );
    }

    private function deleteFoto(?string $foto, int $exceptId): void
    {
        $file = basename((string) $foto);
        if ($file === '' || in_array($file, ['default.png', 'default-w.png', 'default.jpg', 'teguh.png'], true)) {
            return;
        }

        $shared = StrukturOrganisasi::where('id', '!=', $exceptId)->where('foto', $file)->exists();
        $path = public_path(StrukturOrganisasi::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }
}
