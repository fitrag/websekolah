<?php

namespace App\Http\Controllers;

use App\Models\GaleriFoto;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GaleriFotoController extends Controller
{
    private const MAX_IMAGES = 12;

    public function index()
    {
        $items = GaleriFoto::orderByDesc('tanggal')->orderByDesc('id')->get();
        $categories = GaleriFoto::CATEGORIES;

        return view('admin.galeri_foto.index', compact('items', 'categories'));
    }

    public function create()
    {
        return redirect()->route('admin.galeri-foto.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.galeri-foto.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 foto.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto per album.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addGaleriFotoModal');
        }

        $data = $validator->validated();
        $files = $this->saveImages($request->file('images', []), $data['judul']);

        GaleriFoto::create([
            'judul'      => $data['judul'],
            'kategori'   => $data['kategori'],
            'tanggal'    => $data['tanggal'] ?? now()->toDateString(),
            'keterangan' => $data['keterangan'] ?? null,
            'gambar'     => json_encode($files),
            'status'     => $data['status'],
        ]);

        return redirect()->route('admin.galeri-foto.index')->with('success', 'Album galeri foto berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = GaleriFoto::findOrFail($id);
        $existing = $item->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 foto.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total foto maksimal ' . self::MAX_IMAGES . ' per album.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editGaleriFotoModal' . $item->id);
        }

        $data = $validator->validated();
        $new = $this->saveImages($request->file('images', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $item->update([
            'judul'      => $data['judul'],
            'kategori'   => $data['kategori'],
            'tanggal'    => $data['tanggal'] ?? $item->tanggal,
            'keterangan' => $data['keterangan'] ?? null,
            'gambar'     => json_encode(array_merge($keep, $new)),
            'status'     => $data['status'],
        ]);

        return redirect()->route('admin.galeri-foto.index')->with('success', 'Album galeri foto berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = GaleriFoto::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.galeri-foto.index')->with('success', 'Status album foto diperbarui.');
    }

    public function destroy($id)
    {
        $item = GaleriFoto::findOrFail($id);
        foreach ($item->images as $file) {
            $this->deleteFile($file);
        }
        $item->delete();

        return redirect()->route('admin.galeri-foto.index')->with('success', 'Album galeri foto berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'      => 'required|string|max:180',
            'kategori'   => ['required', 'string', Rule::in(GaleriFoto::CATEGORIES)],
            'tanggal'    => 'nullable|date',
            'keterangan' => 'nullable|string|max:5000',
            'images'     => 'nullable|array',
            'images.*'   => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'status'     => 'required|in:publish,pending',
        ], [
            'judul.required'    => 'Judul album / foto wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'images.*.image'    => 'File harus berupa gambar.',
            'images.*.mimes'    => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'      => 'Ukuran tiap gambar maksimal 5 MB.',
            'status.required'   => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.galeri-foto.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function saveImages(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(GaleriFoto::DIR);
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'galeri';

        foreach ($files as $file) {
            $saved[] = ImageProcessor::fitJpeg($file, 1200, 1200, $dir, $prefix);
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(GaleriFoto::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
