<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Eskul;
use App\Models\eks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EskulController extends Controller
{
    private const MAX_IMAGES = 6;
    private const DIR = 'images/eskul';

    public function index()
    {
        $eskul = Eskul::with('eks')->orderByDesc('id')->get();
        $eksList = eks::orderBy('name')->get();

        return view('admin.eskul.index', compact('eskul', 'eksList'));
    }

    // Form tambah/edit sekarang berupa modal di halaman index.
    public function create()
    {
        return redirect()->route('admin.eskul.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.eskul.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request) {
            $count = count($request->file('images', []));
            if ($count < 1) {
                $v->errors()->add('images', 'Minimal unggah 1 gambar.');
            } elseif ($count > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' gambar.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addEskulModal');
        }

        $eksId = $this->resolveEksId($request);
        $label = Str::limit(trim(strip_tags($request->kegiatan)), 60, '') ?: 'eskul';
        $files = $this->saveImages($request->file('images', []), $label);

        Eskul::create([
            'eks_id'         => $eksId,
            'kegiatan'       => $request->kegiatan,
            'slug'           => Str::slug($label) ?: 'eskul-' . time(),
            'embeded'        => $this->normalizeEmbed($request->embeded),
            'thumbnail'      => json_encode($files),
            'status'         => $request->status,
            'show_in_berita' => $request->boolean('show_in_berita'),
        ]);

        return redirect()->route('admin.eskul.index')->with('status', 'Data berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $eskul = Eskul::findOrFail($id);
        $existing = $eskul->images;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_images', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('images', []));
            if ($total < 1) {
                $v->errors()->add('images', 'Minimal harus ada 1 gambar.');
            } elseif ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total gambar maksimal ' . self::MAX_IMAGES . '.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editEskulModal' . $eskul->id);
        }

        $eksId = $this->resolveEksId($request);
        $label = Str::limit(trim(strip_tags($request->kegiatan)), 60, '') ?: 'eskul';
        $new = $this->saveImages($request->file('images', []), $label);

        // Hapus file gambar yang dibuang user.
        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $eskul->update([
            'eks_id'         => $eksId,
            'kegiatan'       => $request->kegiatan,
            'slug'           => Str::slug($label) ?: 'eskul-' . $eskul->id,
            'embeded'        => $this->normalizeEmbed($request->embeded),
            'thumbnail'      => json_encode(array_merge($keep, $new)),
            'status'         => $request->status,
            'show_in_berita' => $request->boolean('show_in_berita'),
        ]);

        return redirect()->route('admin.eskul.index')->with('status', 'Data berhasil diubah');
    }

    public function destroy(Eskul $eskul)
    {
        foreach ($eskul->images as $file) {
            $this->deleteFile($file);
        }
        $eskul->delete();

        return redirect()->route('admin.eskul.index')->with('status', 'Data berhasil dihapus');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'eks_id'     => 'required',
            'eks_baru'       => 'required_if:eks_id,new|nullable|string|max:100',
            'kegiatan'       => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Isi kegiatan wajib diisi.');
                }
            }],
            'images'         => 'nullable|array',
            'images.*'   => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'embeded'    => ['nullable', 'string', 'max:2000', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed (iframe).');
                }
            }],
            'status'         => 'required|in:publish,pending',
            'show_in_berita' => 'nullable|boolean',
        ], [
            'eks_id.required'      => 'Ekstrakurikuler wajib dipilih.',
            'eks_baru.required_if' => 'Nama ekstrakurikuler baru wajib diisi.',
            'kegiatan.required'    => 'Kegiatan wajib diisi.',
            'images.*.image'       => 'File harus berupa gambar.',
            'images.*.mimes'       => 'Format gambar harus JPG, PNG, atau WEBP.',
            'images.*.max'         => 'Ukuran tiap gambar maksimal 5 MB.',
            'status.required'      => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.eskul.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    /** Ambil id ekstrakurikuler dari pilihan, atau buat baru bila dipilih "Ekstrakurikuler baru". */
    private function resolveEksId(Request $request): int
    {
        if ($request->eks_id === 'new') {
            return eks::firstOrCreate(['name' => trim($request->eks_baru)])->id;
        }

        return (int) eks::findOrFail($request->eks_id)->id;
    }

    private function saveImages(array $files, string $label): array
    {
        $saved = [];
        $dir = public_path(self::DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        foreach ($files as $i => $file) {
            $name = (Str::slug($label) ?: 'eskul') . '-' . date('Ymd-His') . '-' . ($i + 1) . '-' . Str::random(4) . '.' . $file->extension();
            $file->move($dir, $name);
            $saved[] = $name;
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(self::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }

    private function normalizeEmbed(?string $value): ?string
    {
        return Berita::normalizeEmbedUrl($value);
    }
}
