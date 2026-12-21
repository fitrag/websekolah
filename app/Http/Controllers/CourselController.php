<?php

namespace App\Http\Controllers;

use App\Models\{Berita, Carousel, Category};
use App\Support\SliderImage;
use Illuminate\Http\Request;

class CourselController extends Controller
{
    public function index()
    {
        $coursels = Carousel::all();
        return view('admin.coursel.coursel', compact('coursels'));
    }

    public function create()
    {
        return view('admin.coursel.tambah', [
            'coursel' => new Carousel(),
            'categories' => Category::get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        $thumbnail = $this->storeImage($request);
        if ($thumbnail instanceof \Illuminate\Http\RedirectResponse) {
            return $thumbnail;
        }

        Carousel::create([
            'categorie_id' => $data['category'],
            'user_id'      => auth()->id(),
            'title'        => $data['title'],
            'slug'         => $this->uniqueSlug($data['title']),
            'body'         => $data['body'],
            'thumbnail'    => $thumbnail,
            'embeded'      => $this->normalizeEmbed($data['embeded'] ?? null),
            'link'         => $data['link'] ?? null,
            'status'       => $data['status'],
        ]);

        return redirect()->to('admin/coursels')->with('success', 'Berhasil menambahkan data Slider');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $categories = Category::all();
        $coursel = Carousel::findOrFail($id);
        return view('admin.coursel.edit_coursel', compact('coursel', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $coursel = Carousel::findOrFail($id);
        $data = $request->validate($this->rules(false), $this->messages());

        $attributes = [
            'categorie_id' => $data['category'],
            'title'        => $data['title'],
            'slug'         => $this->uniqueSlug($data['title'], $coursel->id),
            'body'         => $data['body'],
            'embeded'      => $this->normalizeEmbed($data['embeded'] ?? null),
            'link'         => $data['link'] ?? null,
            'status'       => $data['status'],
        ];

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $this->storeImage($request);
            if ($thumbnail instanceof \Illuminate\Http\RedirectResponse) {
                return $thumbnail;
            }

            SliderImage::delete($coursel->thumbnail);
            $attributes['thumbnail'] = $thumbnail;
        }

        $coursel->update($attributes);

        return redirect()->route('admin.coursels')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Carousel $coursel)
    {
        SliderImage::delete($coursel->thumbnail);

        if ($coursel->delete()) {
            return redirect()->route('admin.coursels')->with('success', 'Berhasil menghapus data');
        }

        return redirect()->back()->with('success', 'Gagal menghapus data');
    }

    private function rules(bool $creating): array
    {
        return [
            'title'     => 'required|string|max:255',
            'category'  => 'required|exists:categories,id',
            'body'      => 'required|string',
            'thumbnail' => [
                $creating ? 'required' : 'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:' . SliderImage::MAX_KB,
                'dimensions:min_width=' . SliderImage::MIN_WIDTH . ',min_height=' . SliderImage::MIN_HEIGHT,
            ],
            'embeded'   => ['nullable', 'string', 'max:1000', function ($attribute, $value, $fail) {
                $value = trim((string) $value);
                if ($value !== '' && $value !== '-' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube/Vimeo/Google Drive atau kode embed (iframe).');
                }
            }],
            'link'      => 'nullable|string|max:500',
            'status'    => 'required|in:publish,pending',
        ];
    }

    private function messages(): array
    {
        $w = SliderImage::MIN_WIDTH;
        $h = SliderImage::MIN_HEIGHT;

        return [
            'title.required'      => 'Judul wajib diisi.',
            'category.required'   => 'Kategori wajib dipilih.',
            'category.exists'     => 'Kategori tidak valid.',
            'body.required'       => 'Isi wajib diisi.',
            'thumbnail.required'  => 'Gambar slider wajib diunggah.',
            'thumbnail.image'     => 'File harus berupa gambar.',
            'thumbnail.mimes'     => 'Format gambar harus JPG, PNG, atau WEBP.',
            'thumbnail.max'       => 'Ukuran gambar maksimal 5 MB.',
            'thumbnail.dimensions' => "Ukuran gambar terlalu kecil. Minimal {$w} x {$h} px (disarankan " . SliderImage::WIDTH . ' x ' . SliderImage::HEIGHT . ' px).',
        ];
    }

    /** Simpan gambar slider (otomatis dipotong & di-resize ke ukuran standar). */
    private function storeImage(Request $request)
    {
        try {
            return SliderImage::store($request->file('thumbnail'));
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['thumbnail' => 'Gambar gagal diproses: ' . $e->getMessage()]);
        }
    }

    /** Slug unik agar tautan admin tidak tertukar antar slider berjudul sama. */
    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = \Str::slug($title) ?: 'slider';
        $slug = $base;
        $i = 2;

        while (Carousel::where('slug', $slug)
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    /** Kolom `embeded` tidak boleh null; "-" berarti tanpa video. */
    private function normalizeEmbed(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '' || $value === '-') {
            return '-';
        }

        return Berita::normalizeEmbedUrl($value) ?? '-';
    }
}
