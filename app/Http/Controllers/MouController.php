<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mou;
use App\Support\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MouController extends Controller
{
    public function index()
    {
        $items = Mou::with('jurusan')->orderByDesc('tgl')->orderByDesc('id')->get();
        $jurusans = Jurusan::orderBy('name')->get();

        return view('admin.hki.mou.index', compact('items', 'jurusans'));
    }

    public function create()
    {
        return redirect()->route('admin.mou-kerjasama.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.mou-kerjasama.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request, true);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addMouModal');
        }

        $data = $validator->validated();
        if ($request->hasFile('logo')) {
            $data['logo'] = $this->saveLogo($request, $data['nama']);
        } else {
            unset($data['logo']);
        }

        Mou::create($data);

        return redirect()->route('admin.mou-kerjasama.index')->with('success', 'Data MoU Kerjasama berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $mou = Mou::findOrFail($id);

        $validator = $this->validator($request, false);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editMouModal' . $mou->id);
        }

        $data = $validator->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $old = $mou->logo;
            $data['logo'] = $this->saveLogo($request, $data['nama']);
            $this->deleteLogo($old, $mou->id);
        }

        $mou->update($data);

        return redirect()->route('admin.mou-kerjasama.index')->with('success', 'Data MoU Kerjasama berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $mou = Mou::findOrFail($id);
        $mou->update(['status' => $mou->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.mou-kerjasama.index')->with('success', 'Status MoU Kerjasama diperbarui.');
    }

    public function destroy($id)
    {
        $mou = Mou::findOrFail($id);
        $logo = $mou->logo;
        $mou->delete();
        $this->deleteLogo($logo, $mou->id);

        return redirect()->route('admin.mou-kerjasama.index')->with('success', 'Data MoU Kerjasama berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request, bool $creating)
    {
        return Validator::make($request->all(), [
            'nama'         => 'required|string|max:150',
            'jurusan_id'   => 'nullable|integer|exists:jurusans,id',
            'bidang_usaha' => 'nullable|string|max:120',
            'lokasi'       => 'nullable|string|max:180',
            'tgl'          => 'nullable|date',
            'deskripsi'    => 'nullable|string|max:5000',
            'link'         => 'nullable|url|max:500',
            'logo'         => [
                $creating ? 'nullable' : 'nullable',
                'image', 'mimes:jpeg,png,jpg,webp', 'max:5120',
            ],
            'status'       => 'required|in:publish,pending',
        ], [
            'nama.required'     => 'Nama mitra industri wajib diisi.',
            'jurusan_id.exists' => 'Jurusan tidak valid.',
            'link.url'          => 'Format tautan website mitra tidak valid.',
            'logo.image'        => 'File logo harus berupa gambar.',
            'logo.mimes'        => 'Format logo harus JPG, PNG, atau WEBP.',
            'logo.max'          => 'Ukuran logo maksimal 5 MB.',
            'status.required'   => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.mou-kerjasama.index')
            ->withErrors($validator)
            ->withInput($request->except('logo'))
            ->with('open_modal', $modal);
    }

    private function saveLogo(Request $request, string $nama): string
    {
        $prefix = Str::slug(Str::limit($nama, 40, '')) ?: 'mou';

        return ImageProcessor::fitJpeg(
            $request->file('logo'),
            600,
            400,
            public_path(Mou::FOTO_DIR),
            $prefix
        );
    }

    private function deleteLogo(?string $logo, int $exceptId): void
    {
        $file = basename((string) $logo);
        if ($file === '') {
            return;
        }

        $shared = Mou::where('id', '!=', $exceptId)->where('logo', $file)->exists();
        $path = public_path(Mou::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }
}
