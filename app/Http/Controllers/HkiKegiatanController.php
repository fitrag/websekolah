<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\HkiKegiatan;
use App\Models\Jurusan;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HkiKegiatanController extends Controller
{
    private const MAX_IMAGES = 6;

    public function index(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);
        $jenisFilter = $request->query('jenis');
        if ($jenisFilter && !array_key_exists($jenisFilter, HkiKegiatan::TYPES)) {
            $jenisFilter = null;
        }

        $query = HkiKegiatan::with('jurusan')->orderByDesc('tgl_mulai')->orderByDesc('id');
        if ($userJurusan) {
            $query->where('jurusan_id', $userJurusan->id);
        }
        if ($jenisFilter) {
            $query->where('jenis', $jenisFilter);
        }

        $items = $query->get();
        $jurusans = $userJurusan ? collect([$userJurusan]) : Jurusan::orderBy('name')->get();
        $types = HkiKegiatan::TYPES;

        return view('admin.hki.kegiatan.index', compact('items', 'jurusans', 'types', 'userJurusan', 'jenisFilter'));
    }

    public function create()
    {
        return redirect()->route('admin.hki-kegiatan.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.hki-kegiatan.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userJurusan = $this->scopedJurusan($user);

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 foto dokumentasi.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addHkiModal');
        }

        $data = $validator->validated();
        $files = $this->saveImages($request->file('images', []), $data['judul']);

        HkiKegiatan::create([
            'jenis'          => $data['jenis'],
            'jurusan_id'     => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'user_id'        => $user->id,
            'judul'          => $data['judul'],
            'mitra_industri' => $data['mitra_industri'] ?? null,
            'lokasi'         => $data['lokasi'] ?? null,
            'tp'             => $data['tp'] ?? null,
            'tgl_mulai'      => $data['tgl_mulai'] ?? null,
            'tgl_selesai'    => $data['tgl_selesai'] ?? null,
            'peserta'        => $data['peserta'] ?? null,
            'deskripsi'      => $data['deskripsi'],
            'gambar'         => json_encode($files),
            'embeded'        => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'status'         => $data['status'],
        ]);

        return redirect()->route('admin.hki-kegiatan.index')->with('success', 'Data kegiatan HKI berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = HkiKegiatan::findOrFail($id);
        $userJurusan = $this->scopedJurusan(auth()->user());
        $this->authorizeItem($item, $userJurusan);

        $existing = $item->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 foto dokumentasi.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total foto maksimal ' . self::MAX_IMAGES . '.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editHkiModal' . $item->id);
        }

        $data = $validator->validated();
        $new = $this->saveImages($request->file('images', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $item->update([
            'jenis'          => $data['jenis'],
            'jurusan_id'     => $userJurusan ? $userJurusan->id : (!empty($data['jurusan_id']) ? $data['jurusan_id'] : null),
            'judul'          => $data['judul'],
            'mitra_industri' => $data['mitra_industri'] ?? null,
            'lokasi'         => $data['lokasi'] ?? null,
            'tp'             => $data['tp'] ?? null,
            'tgl_mulai'      => $data['tgl_mulai'] ?? null,
            'tgl_selesai'    => $data['tgl_selesai'] ?? null,
            'peserta'        => $data['peserta'] ?? null,
            'deskripsi'      => $data['deskripsi'],
            'gambar'         => json_encode(array_merge($keep, $new)),
            'embeded'        => Berita::normalizeEmbedUrl($data['embeded'] ?? null),
            'status'         => $data['status'],
        ]);

        return redirect()->route('admin.hki-kegiatan.index')->with('success', 'Data kegiatan HKI berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = HkiKegiatan::findOrFail($id);
        $this->authorizeItem($item, $this->scopedJurusan(auth()->user()));

        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.hki-kegiatan.index')->with('success', 'Status kegiatan HKI diperbarui.');
    }

    public function destroy($id)
    {
        $item = HkiKegiatan::findOrFail($id);
        $this->authorizeItem($item, $this->scopedJurusan(auth()->user()));

        foreach ($item->images as $file) {
            $this->deleteFile($file);
        }
        $item->delete();

        return redirect()->route('admin.hki-kegiatan.index')->with('success', 'Data kegiatan HKI berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function scopedJurusan($user): ?Jurusan
    {
        if (!$user || $user->isAdmin() || !$user->isUserJurusan()) {
            return null;
        }

        return Jurusan::where('slug', $user->department())->first();
    }

    private function authorizeItem(HkiKegiatan $item, ?Jurusan $userJurusan): void
    {
        if ($userJurusan && (int) $item->jurusan_id !== (int) $userJurusan->id) {
            abort(403, 'Anda hanya dapat mengelola kegiatan HKI jurusan Anda sendiri.');
        }
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'jenis'          => ['required', Rule::in(array_keys(HkiKegiatan::TYPES))],
            'jurusan_id'     => 'nullable|integer|exists:jurusans,id',
            'judul'          => 'required|string|max:180',
            'mitra_industri' => 'nullable|string|max:160',
            'lokasi'         => 'nullable|string|max:180',
            'tp'             => 'nullable|string|max:30',
            'tgl_mulai'      => 'nullable|date',
            'tgl_selesai'    => 'nullable|date|after_or_equal:tgl_mulai',
            'peserta'        => 'nullable|string|max:100',
            'deskripsi'      => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Deskripsi kegiatan wajib diisi.');
                }
            }],
            'images'         => 'nullable|array',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'embeded'        => ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed.');
                }
            }],
            'status'         => 'required|in:publish,pending',
        ], [
            'jenis.required'             => 'Jenis kegiatan HKI wajib dipilih.',
            'jenis.in'                   => 'Jenis kegiatan HKI tidak valid.',
            'judul.required'             => 'Judul kegiatan wajib diisi.',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'deskripsi.required'         => 'Deskripsi kegiatan wajib diisi.',
            'images.*.image'             => 'File harus berupa gambar.',
            'images.*.mimes'             => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'               => 'Ukuran tiap gambar maksimal 5 MB.',
            'status.required'            => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.hki-kegiatan.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function saveImages(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(HkiKegiatan::DIR);
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'hki';

        foreach ($files as $file) {
            $saved[] = ImageProcessor::fitJpeg($file, 1200, 1200, $dir, $prefix);
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(HkiKegiatan::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
