<?php

namespace App\Http\Controllers;

use App\Models\KurikulumItem;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class KurikulumItemController extends Controller
{
    public function index(Request $request)
    {
        [$kategori, $cfg] = $this->context($request);

        $items = KurikulumItem::where('kategori', $kategori)
            ->orderBy('urutan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('admin.kurikulum.index', compact('items', 'kategori', 'cfg'));
    }

    public function create(Request $request)
    {
        [$kategori, $cfg] = $this->context($request);

        return redirect()->route($this->routeName($cfg, 'index'), ['tambah' => 1]);
    }

    public function edit(Request $request, $id)
    {
        [$kategori, $cfg] = $this->context($request);
        $item = KurikulumItem::where('kategori', $kategori)->findOrFail($id);

        return redirect()->route($this->routeName($cfg, 'index'), ['edit' => $item->id]);
    }

    public function store(Request $request)
    {
        [$kategori, $cfg] = $this->context($request);
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return $this->fail($validator, $request, $cfg, 'addKurikulumModal');
        }

        $data = $validator->validated();
        $judul = $data['judul'];

        KurikulumItem::create([
            'kategori'  => $kategori,
            'judul'     => $judul,
            'subjudul'  => $data['subjudul'] ?? null,
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null),
            'tanggal'   => $data['tanggal'] ?? null,
            'urutan'    => (int) ($data['urutan'] ?? 0),
            'gambar'    => $this->storeImage($request, $judul),
            'file_pdf'  => $this->storePdf($request, $judul),
            'status'    => $data['status'],
        ]);

        return redirect()->route($this->routeName($cfg, 'index'))
            ->with('success', $cfg['label'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        [$kategori, $cfg] = $this->context($request);
        $item = KurikulumItem::where('kategori', $kategori)->findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, $cfg, 'editKurikulumModal' . $item->id);
        }

        $data = $validator->validated();
        $judul = $data['judul'];

        $gambar = $this->storeImage($request, $judul, $item->gambar, $request->boolean('hapus_gambar'));
        $filePdf = $this->storePdf($request, $judul, $item->file_pdf, $request->boolean('hapus_pdf'));

        $item->update([
            'judul'     => $judul,
            'subjudul'  => $data['subjudul'] ?? null,
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null),
            'tanggal'   => $data['tanggal'] ?? null,
            'urutan'    => (int) ($data['urutan'] ?? 0),
            'gambar'    => $gambar,
            'file_pdf'  => $filePdf,
            'status'    => $data['status'],
        ]);

        return redirect()->route($this->routeName($cfg, 'index'))
            ->with('success', $cfg['label'] . ' berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, $id)
    {
        [$kategori, $cfg] = $this->context($request);
        $item = KurikulumItem::where('kategori', $kategori)->findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route($this->routeName($cfg, 'index'))
            ->with('success', 'Status ' . $cfg['label'] . ' diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        [$kategori, $cfg] = $this->context($request);
        $item = KurikulumItem::where('kategori', $kategori)->findOrFail($id);

        $this->deleteStoredFile(KurikulumItem::IMAGE_DIR, $item->gambar);
        $this->deleteStoredFile(KurikulumItem::FILE_DIR, $item->file_pdf);
        $item->delete();

        return redirect()->route($this->routeName($cfg, 'index'))
            ->with('success', $cfg['label'] . ' berhasil dihapus.');
    }

    private function context(Request $request): array
    {
        $kategori = (string) $request->route('kategori');
        $cfg = KurikulumItem::config($kategori);

        return [$kategori, $cfg];
    }

    private function routeName(array $cfg, string $action): string
    {
        return 'admin.' . $cfg['slug'] . '.' . $action;
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'       => 'required|string|max:200',
            'subjudul'    => 'nullable|string|max:200',
            'deskripsi'   => 'nullable|string|max:50000',
            'tanggal'     => 'nullable|date',
            'urutan'      => 'nullable|integer|min:0|max:9999',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'file_pdf'    => 'nullable|file|mimes:pdf|max:15360',
            'status'      => 'required|in:publish,pending',
        ], [
            'judul.required'   => 'Judul wajib diisi.',
            'gambar.image'     => 'Gambar harus berupa file gambar.',
            'gambar.mimes'     => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar.max'       => 'Ukuran gambar maksimal 4 MB.',
            'file_pdf.file'    => 'Lampiran PDF tidak valid.',
            'file_pdf.mimes'   => 'Lampiran harus berupa file PDF.',
            'file_pdf.max'     => 'Ukuran file PDF maksimal 15 MB.',
            'status.required'  => 'Status wajib dipilih.',
            'urutan.integer'   => 'Urutan harus berupa angka.',
        ]);
    }

    private function fail($validator, Request $request, array $cfg, string $modal)
    {
        return redirect()->route($this->routeName($cfg, 'index'))
            ->withErrors($validator)
            ->withInput($request->except(['gambar', 'file_pdf']))
            ->with('open_modal', $modal);
    }

    private function storeImage(Request $request, string $judul, ?string $existing = null, bool $remove = false): ?string
    {
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $name = $this->fileName($judul, $ext);
            $dir = public_path(KurikulumItem::IMAGE_DIR);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $this->deleteStoredFile(KurikulumItem::IMAGE_DIR, $existing);

            return $name;
        }

        if ($remove) {
            $this->deleteStoredFile(KurikulumItem::IMAGE_DIR, $existing);

            return null;
        }

        return $existing;
    }

    private function storePdf(Request $request, string $judul, ?string $existing = null, bool $remove = false): ?string
    {
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $name = $this->fileName($judul, 'pdf');
            $dir = public_path(KurikulumItem::FILE_DIR);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $this->deleteStoredFile(KurikulumItem::FILE_DIR, $existing);

            return $name;
        }

        if ($remove) {
            $this->deleteStoredFile(KurikulumItem::FILE_DIR, $existing);

            return null;
        }

        return $existing;
    }

    private function fileName(string $judul, string $ext): string
    {
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'item';

        return $prefix . '-' . date('Ymd-His') . '-' . Str::lower(Str::random(6)) . '.' . $ext;
    }

    private function deleteStoredFile(string $dir, ?string $name): void
    {
        $file = basename((string) $name);
        if ($file === '') {
            return;
        }

        $path = public_path($dir . '/' . $file);
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
