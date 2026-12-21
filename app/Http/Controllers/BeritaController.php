<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\{Berita, Category};
use Carbon\Carbon;

class BeritaController extends Controller
{
    private const MAX_IMAGES = 4;
    private const IMAGE_DIRECTORY = 'images/berita';

    public function index()
    {
        $berita = Berita::with('categori')->orderby('id', 'DESC')->get();
        $categori = Category::orderby('name', 'ASC')->get();
        return view('admin.berita.index_berita', compact('berita', 'categori'));
    }

    // Form tambah/edit sekarang berupa modal di halaman index.
    public function create()
    {
        return redirect()->route('admin.berita.index', ['tambah' => 1]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addBeritaModal');
        }

        $embedUrl = Berita::normalizeEmbedUrl($request->input('embeded'));

        $files = $this->normalizeFiles($request->file('images', []));

        // Dukungan kompatibilitas untuk input lama (thumbnail, foto1, foto2, foto3)
        if (empty($files)) {
            $legacyFiles = [];
            foreach (['thumbnail', 'foto1', 'foto2', 'foto3'] as $field) {
                if ($request->hasFile($field)) {
                    $legacyFiles[] = $request->file($field);
                }
            }
            $files = $legacyFiles;
        }

        if (count($files) > self::MAX_IMAGES) {
            return $this->fail(new \Illuminate\Support\MessageBag([
                'images' => 'Maksimal ' . self::MAX_IMAGES . ' gambar dapat diunggah.',
            ]), $request, 'addBeritaModal');
        }

        $uploadedImages = $this->uploadImages($files, $request->category_id);
        $imageAttributes = $this->buildImageAttributes($uploadedImages);

        Berita::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'body' => $request->body,
            'emebed' => $embedUrl,
            'thumbnail' => $imageAttributes['thumbnail'],
            'foto1' => $imageAttributes['foto1'],
            'foto2' => $imageAttributes['foto2'],
            'foto3' => $imageAttributes['foto3'],
            'status' => $request->status ?: 'publish',
            'edit_at' => $request->edit_at ?: Carbon::now()->toDateString(),
            'user_id' => auth()->id(),
        ]);

        return redirect('admin/berita')->with('status', 'Data berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return redirect()->route('admin.berita.index', ['edit' => $id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);
        $currentImages = $this->extractImages($berita);

        $keepImages = $request->input('keep_images', []);
        if (!is_array($keepImages)) {
            $keepImages = [$keepImages];
        }
        $keepImages = array_map(fn ($image) => trim((string) $image), $keepImages);
        $keptImages = array_values(array_intersect($currentImages, $keepImages));

        $newFiles = $this->normalizeFiles($request->file('images', []));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($keptImages, $newFiles) {
            if (count($keptImages) + count($newFiles) > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Total gambar maksimal ' . self::MAX_IMAGES . '. Hapus beberapa gambar terlebih dahulu.');
            }
        });
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editBeritaModal' . $berita->id);
        }

        $embedUrl = Berita::normalizeEmbedUrl($request->input('embeded'));

        // Hapus file lama yang tidak dipertahankan
        foreach (array_diff($currentImages, $keptImages) as $removedImage) {
            $this->deleteImageFile($removedImage);
        }

        $uploadedImages = $this->uploadImages($newFiles, $request->category_id);
        $allImages = array_merge($keptImages, $uploadedImages);
        $imageAttributes = $this->buildImageAttributes($allImages);

        $berita->category_id = $request->category_id;
        $berita->title = $request->title;
        $berita->slug = Str::slug($request->title);
        $berita->body = $request->body;
        $berita->emebed = $embedUrl;
        $berita->thumbnail = $imageAttributes['thumbnail'];
        $berita->foto1 = $imageAttributes['foto1'];
        $berita->foto2 = $imageAttributes['foto2'];
        $berita->foto3 = $imageAttributes['foto3'];
        if ($request->filled('edit_at')) {
            $berita->edit_at = $request->edit_at;
        }
        if ($request->filled('status')) {
            $berita->status = $request->status;
        }
        $berita->save();

        return redirect('admin/berita')->with('status', 'Data berhasil diubah');
    }

    /**
     * Tambah like pada berita (1 like per sesi browser).
     */
    public function like(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);
        $sessionKey = 'liked_berita_' . $berita->id;

        if (!$request->session()->has($sessionKey)) {
            $berita->increment('likes');
            $request->session()->put($sessionKey, true);
        }

        return response()->json([
            'liked' => true,
            'likes' => (int) $berita->fresh()->likes,
        ]);
    }

    public function update_publish($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->status = 'publish';
        $berita->save();

        return redirect('admin/berita')->with('status', 'Status berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        foreach ($this->extractImages($berita) as $image) {
            $this->deleteImageFile($image);
        }

        $berita->delete();

        return redirect('admin/berita')->with('status', 'Data berhasil dihapus');
    }

    private function validator(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'embeded' => 'nullable|string|max:2000',
            'status' => 'nullable|in:publish,pending',
            'edit_at' => 'nullable|date',
            'keep_images' => 'nullable|array',
            'keep_images.*' => 'string',
            'images' => 'nullable|array|max:' . self::MAX_IMAGES,
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->validationMessages());

        $validator->after(function ($v) use ($request) {
            if ($request->filled('embeded') && !Berita::normalizeEmbedUrl($request->input('embeded'))) {
                $v->errors()->add('embeded', 'Link video tidak valid. Gunakan link YouTube, Vimeo, Google Drive, atau kode embed iframe.');
            }
        });

        return $validator;
    }

    private function validationMessages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'title.required' => 'Judul wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'embeded.max' => 'Link video maksimal 2000 karakter.',
            'status.in' => 'Status tidak valid.',
            'edit_at.date' => 'Format tanggal tidak valid.',
            'images.array' => 'Format unggahan gambar tidak valid.',
            'images.max' => 'Maksimal ' . self::MAX_IMAGES . ' gambar dapat diunggah sekaligus.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2MB.',
        ];
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.berita.index')
            ->withErrors($validator)
            ->withInput($request->except('images'))
            ->with('open_modal', $modal);
    }

    private function normalizeFiles($files): array
    {
        if (empty($files)) {
            return [];
        }

        if (!is_array($files)) {
            $files = [$files];
        }

        return array_values(array_filter($files));
    }

    private function uploadImages(array $files, $categoryId): array
    {
        $directory = public_path(self::IMAGE_DIRECTORY);
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $uploaded = [];
        foreach (array_values($files) as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
            $fileName = $categoryId . '-' . Carbon::now()->format('Y-m-d-H-i-s')
                . '-' . ($index + 1) . '-' . Str::lower(Str::random(8)) . '.' . $extension;

            $file->move($directory, $fileName);
            $uploaded[] = $fileName;
        }

        return $uploaded;
    }

    private function buildImageAttributes(array $images): array
    {
        $images = array_values($images);
        $thumbnail = $images[0] ?? null;
        // Jika hanya 1 gambar, pakai juga untuk foto1 agar kartu/berita terkait tetap tampil
        $foto1 = $images[1] ?? $images[0] ?? null;
        $foto2 = $images[2] ?? null;
        $foto3 = $images[3] ?? null;

        return [
            'thumbnail' => implode(',', [
                $thumbnail ?? '',
                $foto1 ?? '',
                $foto2 ?? '',
                $foto3 ?? '',
            ]),
            'foto1' => $foto1,
            'foto2' => $foto2,
            'foto3' => $foto3,
        ];
    }

    private function extractImages(Berita $berita): array
    {
        return $berita->image_files;
    }

    private function deleteImageFile(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $path = public_path(self::IMAGE_DIRECTORY . '/' . $fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
