<?php

namespace App\Http\Controllers;

use App\Models\PengumumanSekolah;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PengumumanSekolahController extends Controller
{
    public function index()
    {
        $items = PengumumanSekolah::orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('admin.pengumuman_sekolah.index', compact('items'));
    }

    public function create()
    {
        return redirect()->route('admin.pengumuman-sekolah.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.pengumuman-sekolah.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addPengumumanModal');
        }

        $data = $validator->validated();
        $files = $this->saveFiles($request->file('files', []), $data['judul']);

        PengumumanSekolah::create([
            'judul'     => $data['judul'],
            'tanggal'   => $data['tanggal'] ?? now()->toDateString(),
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null),
            'files'     => $files,
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.pengumuman-sekolah.index')->with('success', 'Pengumuman sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = PengumumanSekolah::findOrFail($id);
        $existing = $item->files_list;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_files', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('files', []));
            if ($total > PengumumanSekolah::MAX_FILES) {
                $v->errors()->add('files', 'Total file maksimal ' . PengumumanSekolah::MAX_FILES . ' file.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editPengumumanModal' . $item->id);
        }

        $data = $validator->validated();
        $new = $this->saveFiles($request->file('files', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $item->update([
            'judul'     => $data['judul'],
            'tanggal'   => $data['tanggal'] ?? $item->tanggal,
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null),
            'files'     => array_merge($keep, $new),
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.pengumuman-sekolah.index')->with('success', 'Pengumuman sekolah berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = PengumumanSekolah::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.pengumuman-sekolah.index')->with('success', 'Status pengumuman diperbarui.');
    }

    public function destroy($id)
    {
        $item = PengumumanSekolah::findOrFail($id);
        foreach ($item->files_list as $file) {
            $this->deleteFile($file);
        }
        $item->delete();

        return redirect()->route('admin.pengumuman-sekolah.index')->with('success', 'Pengumuman sekolah berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'     => 'required|string|max:200',
            'tanggal'   => 'nullable|date',
            'deskripsi' => 'nullable|string|max:50000',
            'files'     => 'nullable|array|max:' . PengumumanSekolah::MAX_FILES,
            'files.*'   => 'file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'status'    => 'required|in:publish,pending',
        ], [
            'judul.required'  => 'Judul pengumuman wajib diisi.',
            'files.array'     => 'Lampiran tidak valid.',
            'files.max'       => 'Maksimal ' . PengumumanSekolah::MAX_FILES . ' file lampiran.',
            'files.*.file'    => 'Lampiran harus berupa file.',
            'files.*.mimes'   => 'Lampiran harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'files.*.max'     => 'Ukuran tiap file maksimal 10 MB.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.pengumuman-sekolah.index')
            ->withErrors($validator)
            ->withInput($request->except('files'))
            ->with('open_modal', $modal);
    }

    private function saveFiles(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(PengumumanSekolah::DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'pengumuman';

        foreach ($files as $file) {
            $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $name = $prefix . '-' . date('Ymd-His') . '-' . Str::lower(Str::random(6)) . '.' . $ext;
            $file->move($dir, $name);
            $saved[] = $name;
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(PengumumanSekolah::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
