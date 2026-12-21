<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Jurusan;
use App\Models\ProdukSiswa;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukSiswaController extends Controller
{
    private const MAX_IMAGES = 6;

    public function index()
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $query = ProdukSiswa::with('jurusan')->orderByDesc('id');
        if ($userJurusan) {
            $query->where('jurusan_id', $userJurusan->id);
        }

        $items = $query->get();
        $jurusans = $userJurusan
            ? collect([$userJurusan])
            : Jurusan::orderBy('name')->get();
        $categories = ProdukSiswa::CATEGORIES;

        return view('admin.produk_siswa.index', compact('items', 'jurusans', 'categories', 'userJurusan'));
    }

    public function create()
    {
        return redirect()->route('admin.produk-siswa.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.produk-siswa.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 foto produk.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addProdukModal');
        }

        $data = $validator->validated();
        $files = $this->saveImages($request->file('images', []), $data['nama_produk']);

        ProdukSiswa::create([
            'jurusan_id'  => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'user_id'     => $user->id,
            'nama_produk' => $data['nama_produk'],
            'kategori'    => $data['kategori'],
            'pembuat'     => $data['pembuat'],
            'kelas'       => $data['kelas'] ?? null,
            'tgl'         => !empty($data['tgl']) ? $data['tgl'] : now()->toDateString(),
            'harga'       => $data['harga'] ?? null,
            'deskripsi'   => $data['deskripsi'],
            'gambar'      => json_encode($files),
            'link'        => $data['link'] ?? null,
            'embeded'     => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'status'      => $data['status'],
        ]);

        return redirect()->route('admin.produk-siswa.index')->with('success', 'Produk siswa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $produk = ProdukSiswa::findOrFail($id);
        $userJurusan = $this->scopedJurusan(auth()->user());
        $this->authorizeItem($produk, $userJurusan);

        $existing = $produk->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 foto produk.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total foto maksimal ' . self::MAX_IMAGES . '.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editProdukModal' . $produk->id);
        }

        $data = $validator->validated();
        $new = $this->saveImages($request->file('images', []), $data['nama_produk']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $produk->update([
            'jurusan_id'  => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'nama_produk' => $data['nama_produk'],
            'kategori'    => $data['kategori'],
            'pembuat'     => $data['pembuat'],
            'kelas'       => $data['kelas'] ?? null,
            'tgl'         => !empty($data['tgl']) ? $data['tgl'] : $produk->tgl,
            'harga'       => $data['harga'] ?? null,
            'deskripsi'   => $data['deskripsi'],
            'gambar'      => json_encode(array_merge($keep, $new)),
            'link'        => $data['link'] ?? null,
            'embeded'     => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'status'      => $data['status'],
        ]);

        return redirect()->route('admin.produk-siswa.index')->with('success', 'Produk siswa berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $produk = ProdukSiswa::findOrFail($id);
        $this->authorizeItem($produk, $this->scopedJurusan(auth()->user()));

        $produk->update(['status' => $produk->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.produk-siswa.index')->with('success', 'Status produk siswa diperbarui.');
    }

    public function destroy($id)
    {
        $produk = ProdukSiswa::findOrFail($id);
        $this->authorizeItem($produk, $this->scopedJurusan(auth()->user()));

        foreach ($produk->images as $file) {
            $this->deleteFile($file);
        }
        $produk->delete();

        return redirect()->route('admin.produk-siswa.index')->with('success', 'Produk siswa berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function scopedJurusan($user): ?Jurusan
    {
        if (!$user || $user->isAdmin() || !$user->isUserJurusan()) {
            return null;
        }

        return Jurusan::where('slug', $user->department())->first();
    }

    private function authorizeItem(ProdukSiswa $produk, ?Jurusan $userJurusan): void
    {
        if ($userJurusan && (int) $produk->jurusan_id !== (int) $userJurusan->id) {
            abort(403, 'Anda hanya dapat mengelola produk siswa jurusan Anda sendiri.');
        }
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:100',
            'kategori'    => ['required', 'string', Rule::in(ProdukSiswa::CATEGORIES)],
            'jurusan_id'  => 'nullable|integer|exists:jurusans,id',
            'pembuat'     => 'required|string|max:255',
            'kelas'       => 'nullable|string|max:50',
            'tgl'         => 'nullable|date',
            'harga'       => 'nullable|string|max:60',
            'deskripsi'   => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Deskripsi produk wajib diisi.');
                }
            }],
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'embeded'     => ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed.');
                }
            }],
            'link'        => 'nullable|url|max:500',
            'status'      => 'required|in:publish,pending',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 100 karakter.',
            'kategori.required'    => 'Kategori produk wajib dipilih.',
            'kategori.in'          => 'Kategori produk tidak valid.',
            'pembuat.required'     => 'Nama pembuat / tim wajib diisi.',
            'deskripsi.required'   => 'Deskripsi produk wajib diisi.',
            'images.*.image'       => 'File harus berupa gambar.',
            'images.*.mimes'       => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'         => 'Ukuran tiap gambar maksimal 5 MB.',
            'link.url'             => 'Format tautan tidak valid (harus diawali http:// atau https://).',
            'status.required'      => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.produk-siswa.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function saveImages(array $files, string $namaProduk): array
    {
        $saved = [];
        $dir = public_path(ProdukSiswa::DIR);
        $prefix = Str::slug(Str::limit($namaProduk, 40, '')) ?: 'produk';

        foreach ($files as $file) {
            $saved[] = ImageProcessor::fitJpeg($file, 1200, 1200, $dir, $prefix);
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(ProdukSiswa::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
