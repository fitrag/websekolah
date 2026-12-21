<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\GaleriVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GaleriVideoController extends Controller
{
    public function index()
    {
        $items = GaleriVideo::orderByDesc('tanggal')->orderByDesc('id')->get();
        $categories = GaleriVideo::CATEGORIES;

        return view('admin.galeri_video.index', compact('items', 'categories'));
    }

    public function create()
    {
        return redirect()->route('admin.galeri-video.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.galeri-video.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, 'addGaleriVideoModal');
        }

        $data = $validator->validated();
        GaleriVideo::create([
            'judul'     => $data['judul'],
            'kategori'  => $data['kategori'],
            'tanggal'   => $data['tanggal'] ?? now()->toDateString(),
            'embed_url' => Berita::normalizeEmbedUrl($data['embeded']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.galeri-video.index')->with('success', 'Video berhasil ditambahkan ke galeri.');
    }

    public function update(Request $request, $id)
    {
        $item = GaleriVideo::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, 'editGaleriVideoModal' . $item->id);
        }

        $data = $validator->validated();
        $item->update([
            'judul'     => $data['judul'],
            'kategori'  => $data['kategori'],
            'tanggal'   => $data['tanggal'] ?? $item->tanggal,
            'embed_url' => Berita::normalizeEmbedUrl($data['embeded']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.galeri-video.index')->with('success', 'Video galeri berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = GaleriVideo::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.galeri-video.index')->with('success', 'Status video galeri diperbarui.');
    }

    public function destroy($id)
    {
        GaleriVideo::findOrFail($id)->delete();

        return redirect()->route('admin.galeri-video.index')->with('success', 'Video galeri berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'     => 'required|string|max:180',
            'kategori'  => ['required', 'string', Rule::in(GaleriVideo::CATEGORIES)],
            'tanggal'   => 'nullable|date',
            'embeded'   => ['required', 'string', 'max:500', function ($attr, $value, $fail) {
                if (Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed <iframe>.');
                }
            }],
            'deskripsi' => 'nullable|string|max:5000',
            'status'    => 'required|in:publish,pending',
        ], [
            'judul.required'    => 'Judul video wajib diisi.',
            'kategori.required' => 'Kategori video wajib dipilih.',
            'embeded.required'  => 'Link atau kode embed video wajib diisi.',
            'status.required'   => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, string $modal)
    {
        return redirect()->route('admin.galeri-video.index')
            ->withErrors($validator)
            ->withInput()
            ->with('open_modal', $modal);
    }
}
