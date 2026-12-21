<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Jurusan;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortofolioController extends Controller
{
    private const MAX_IMAGES = 6;

    public function index()
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $query = Portofolio::with('jurusan')->orderByDesc('id');
        if ($userJurusan) {
            $query->where('jurusan_id', $userJurusan->id);
        }

        $portofolios = $query->get();
        $jurusans = $userJurusan
            ? collect([$userJurusan])
            : Jurusan::orderBy('name')->get();
        $categories = Portofolio::CATEGORIES;

        return view('admin.portofolio.index', compact('portofolios', 'jurusans', 'categories', 'userJurusan'));
    }

    public function create()
    {
        return redirect()->route('admin.portofolio.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.portofolio.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $validator = $this->validator($request, $userJurusan);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 foto.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addPortofolioModal');
        }

        $data = $validator->validated();
        $files = $this->saveImages($request->file('images', []), $data['judul']);

        Portofolio::create([
            'jurusan_id' => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'user_id'    => $user->id,
            'kategori'   => $data['kategori'],
            'judul'      => $data['judul'],
            'pembuat'    => $data['pembuat'] ?? null,
            'tahun'      => $data['tahun'] ?? null,
            'deskripsi'  => $data['deskripsi'],
            'gambar'     => json_encode($files),
            'embeded'    => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'link'       => $data['link'] ?? null,
            'status'     => $data['status'],
        ]);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $portofolio = Portofolio::findOrFail($id);
        $userJurusan = $this->scopedJurusan(auth()->user());
        $this->authorizeItem($portofolio, $userJurusan);

        $existing = $portofolio->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request, $userJurusan);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 foto.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total foto maksimal ' . self::MAX_IMAGES . '.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editPortofolioModal' . $portofolio->id);
        }

        $data = $validator->validated();
        $new = $this->saveImages($request->file('images', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $portofolio->update([
            'jurusan_id' => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'kategori'   => $data['kategori'],
            'judul'      => $data['judul'],
            'pembuat'    => $data['pembuat'] ?? null,
            'tahun'      => $data['tahun'] ?? null,
            'deskripsi'  => $data['deskripsi'],
            'gambar'     => json_encode(array_merge($keep, $new)),
            'embeded'    => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'link'       => $data['link'] ?? null,
            'status'     => $data['status'],
        ]);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $portofolio = Portofolio::findOrFail($id);
        $this->authorizeItem($portofolio, $this->scopedJurusan(auth()->user()));

        $portofolio->update(['status' => $portofolio->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.portofolio.index')->with('success', 'Status portofolio diperbarui.');
    }

    public function destroy($id)
    {
        $portofolio = Portofolio::findOrFail($id);
        $this->authorizeItem($portofolio, $this->scopedJurusan(auth()->user()));

        foreach ($portofolio->images as $file) {
            $this->deleteFile($file);
        }
        $portofolio->delete();

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function scopedJurusan($user): ?Jurusan
    {
        if (!$user || $user->isAdmin() || !$user->isUserJurusan()) {
            return null;
        }

        return Jurusan::where('slug', $user->department())->first();
    }

    private function authorizeItem(Portofolio $portofolio, ?Jurusan $userJurusan): void
    {
        if ($userJurusan && (int) $portofolio->jurusan_id !== (int) $userJurusan->id) {
            abort(403, 'Anda hanya dapat mengelola portofolio jurusan Anda sendiri.');
        }
    }

    private function validator(Request $request, ?Jurusan $userJurusan)
    {
        return Validator::make($request->all(), [
            'judul'      => 'required|string|max:200',
            'kategori'   => ['required', 'string', Rule::in(Portofolio::CATEGORIES)],
            'jurusan_id' => [$userJurusan ? 'nullable' : 'nullable', 'integer', 'exists:jurusans,id'],
            'pembuat'    => 'nullable|string|max:150',
            'tahun'      => 'nullable|string|max:10',
            'deskripsi'  => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Deskripsi portofolio wajib diisi.');
                }
            }],
            'images'     => 'nullable|array',
            'images.*'   => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'embeded'    => ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed.');
                }
            }],
            'link'       => 'nullable|url|max:500',
            'status'     => 'required|in:publish,pending',
        ], [
            'judul.required'     => 'Judul portofolio wajib diisi.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori tidak valid.',
            'deskripsi.required' => 'Deskripsi portofolio wajib diisi.',
            'images.*.image'     => 'File harus berupa gambar.',
            'images.*.mimes'     => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'       => 'Ukuran tiap gambar maksimal 5 MB.',
            'link.url'           => 'Format tautan tidak valid (harus diawali http:// atau https://).',
            'status.required'    => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.portofolio.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function saveImages(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(Portofolio::DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $prefix = Str::slug(Str::limit($judul, 50, '')) ?: 'portofolio';
        foreach ($files as $i => $file) {
            $name = $prefix . '-' . date('Ymd-His') . '-' . ($i + 1) . '-' . Str::random(4) . '.' . $file->extension();
            $file->move($dir, $name);
            $saved[] = $name;
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(Portofolio::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
