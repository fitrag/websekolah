<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Jurusan;
use App\Models\JurusanKegiatan;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class JurusanKegiatanController extends Controller
{
    private const MAX_IMAGES = 6;

    public function index(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $query = JurusanKegiatan::with('jurusan')->orderByDesc('id');
        if ($userJurusan) {
            $query->where('jurusan_id', $userJurusan->id);
        } elseif ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', (int) $request->query('jurusan_id'));
        }

        $items = $query->get();
        $jurusans = $userJurusan ? collect([$userJurusan]) : Jurusan::orderBy('name')->get();

        return view('admin.jurusan_kegiatan.index', compact('items', 'jurusans', 'userJurusan'));
    }

    public function create()
    {
        return redirect()->route('admin.jurusan-kegiatan.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.jurusan-kegiatan.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $validator = $this->validator($request, $userJurusan);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 foto kegiatan.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addJurusanKegiatanModal');
        }

        $data = $validator->validated();
        $jurusanId = $userJurusan ? $userJurusan->id : (int) $data['jurusan_id'];
        $files = $this->saveImages($request->file('images', []), $data['judul']);

        JurusanKegiatan::create([
            'jurusan_id'     => $jurusanId,
            'user_id'        => $user->id,
            'judul'          => $data['judul'],
            'kegiatan'       => $data['kegiatan'],
            'gambar'         => json_encode($files),
            'embeded'        => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'show_in_berita' => $request->boolean('show_in_berita'),
            'status'         => $data['status'],
        ]);

        return redirect()->route('admin.jurusan-kegiatan.index')->with('success', 'Kegiatan Program Keahlian berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = JurusanKegiatan::findOrFail($id);
        $userJurusan = $this->scopedJurusan(auth()->user());
        $this->authorizeItem($item, $userJurusan);

        $existing = $item->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request, $userJurusan);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 foto kegiatan.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total foto maksimal ' . self::MAX_IMAGES . '.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editJurusanKegiatanModal' . $item->id);
        }

        $data = $validator->validated();
        $new = $this->saveImages($request->file('images', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $item->update([
            'jurusan_id'     => $userJurusan ? $userJurusan->id : (int) $data['jurusan_id'],
            'judul'          => $data['judul'],
            'kegiatan'       => $data['kegiatan'],
            'gambar'         => json_encode(array_merge($keep, $new)),
            'embeded'        => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'show_in_berita' => $request->boolean('show_in_berita'),
            'status'         => $data['status'],
        ]);

        return redirect()->route('admin.jurusan-kegiatan.index')->with('success', 'Kegiatan Program Keahlian berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = JurusanKegiatan::findOrFail($id);
        $this->authorizeItem($item, $this->scopedJurusan(auth()->user()));

        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.jurusan-kegiatan.index')->with('success', 'Status kegiatan diperbarui.');
    }

    public function destroy($id)
    {
        $item = JurusanKegiatan::findOrFail($id);
        $this->authorizeItem($item, $this->scopedJurusan(auth()->user()));

        foreach ($item->images as $file) {
            $this->deleteFile($file);
        }
        $item->delete();

        return redirect()->route('admin.jurusan-kegiatan.index')->with('success', 'Kegiatan Program Keahlian berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function scopedJurusan($user): ?Jurusan
    {
        if (!$user || $user->isAdmin() || !$user->isUserJurusan()) {
            return null;
        }

        return Jurusan::where('slug', $user->department())->first();
    }

    private function authorizeItem(JurusanKegiatan $item, ?Jurusan $userJurusan): void
    {
        if ($userJurusan && (int) $item->jurusan_id !== (int) $userJurusan->id) {
            abort(403, 'Anda hanya dapat mengelola kegiatan jurusan Anda sendiri.');
        }
    }

    private function validator(Request $request, ?Jurusan $userJurusan)
    {
        return Validator::make($request->all(), [
            'jurusan_id' => [$userJurusan ? 'nullable' : 'required', 'integer', 'exists:jurusans,id'],
            'judul'      => 'required|string|max:180',
            'kegiatan'   => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Isi kegiatan wajib diisi.');
                }
            }],
            'images'     => 'nullable|array',
            'images.*'   => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'embeded'    => ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed.');
                }
            }],
            'status'     => 'required|in:publish,pending',
        ], [
            'jurusan_id.required' => 'Program keahlian wajib dipilih.',
            'judul.required'      => 'Judul kegiatan wajib diisi.',
            'kegiatan.required'   => 'Isi kegiatan wajib diisi.',
            'images.*.image'      => 'File harus berupa gambar.',
            'images.*.mimes'      => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'        => 'Ukuran tiap gambar maksimal 5 MB.',
            'status.required'     => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.jurusan-kegiatan.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function saveImages(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(JurusanKegiatan::DIR);
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'jurusan-keg';

        foreach ($files as $file) {
            $saved[] = ImageProcessor::fitJpeg($file, 1200, 1200, $dir, $prefix);
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(JurusanKegiatan::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
