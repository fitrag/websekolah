<?php

namespace App\Http\Controllers;

use App\Models\Akreditasi;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AkreditasiController extends Controller
{
    public function index()
    {
        $items = Akreditasi::orderBy('urutan')->orderByDesc('id')->get();
        $categories = Akreditasi::CATEGORIES;

        return view('admin.akreditasi.index', compact('items', 'categories'));
    }

    public function create()
    {
        return redirect()->route('admin.akreditasi.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.akreditasi.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addAkreditasiModal');
        }

        $data = $validator->validated();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->saveGambar($request, $data['judul']);
        } else {
            unset($data['gambar']);
        }

        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        Akreditasi::create($data);

        return redirect()->route('admin.akreditasi.index')->with('success', 'Data akreditasi & penghargaan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = Akreditasi::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editAkreditasiModal' . $item->id);
        }

        $data = $validator->validated();
        unset($data['gambar']);
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        if ($request->hasFile('gambar')) {
            $old = $item->gambar;
            $data['gambar'] = $this->saveGambar($request, $data['judul']);
            $this->deleteGambar($old, $item->id);
        } elseif ($request->boolean('hapus_gambar')) {
            $this->deleteGambar($item->gambar, $item->id);
            $data['gambar'] = null;
        }

        $item->update($data);

        return redirect()->route('admin.akreditasi.index')->with('success', 'Data akreditasi & penghargaan berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = Akreditasi::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.akreditasi.index')->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Akreditasi::findOrFail($id);
        $gambar = $item->gambar;
        $item->delete();
        $this->deleteGambar($gambar, $item->id);

        return redirect()->route('admin.akreditasi.index')->with('success', 'Data akreditasi & penghargaan berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'kategori'     => ['required', Rule::in(array_keys(Akreditasi::CATEGORIES))],
            'judul'        => 'required|string|max:180',
            'peringkat'    => 'nullable|string|max:60',
            'nilai'        => 'nullable|string|max:30',
            'nomor_sk'     => 'nullable|string|max:120',
            'lembaga'      => 'nullable|string|max:150',
            'tahun'        => 'nullable|string|max:20',
            'masa_berlaku' => 'nullable|string|max:100',
            'deskripsi'    => 'nullable|string|max:5000',
            'urutan'       => 'nullable|integer|min:0|max:9999',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status'       => 'required|in:publish,pending',
        ], [
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in'       => 'Kategori tidak valid.',
            'judul.required'    => 'Judul akreditasi/penghargaan wajib diisi.',
            'gambar.image'      => 'File harus berupa gambar.',
            'gambar.mimes'      => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar.max'        => 'Ukuran gambar maksimal 5 MB.',
            'status.required'   => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.akreditasi.index')
            ->withErrors($validator)
            ->withInput($request->except('gambar'))
            ->with('open_modal', $modal);
    }

    private function saveGambar(Request $request, string $judul): string
    {
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'sertifikat';

        return ImageProcessor::fitJpeg(
            $request->file('gambar'),
            1200,
            1200,
            public_path(Akreditasi::FOTO_DIR),
            $prefix
        );
    }

    private function deleteGambar(?string $gambar, int $exceptId): void
    {
        $file = basename((string) $gambar);
        if ($file === '') {
            return;
        }

        $shared = Akreditasi::where('id', '!=', $exceptId)->where('gambar', $file)->exists();
        $path = public_path(Akreditasi::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }
}
