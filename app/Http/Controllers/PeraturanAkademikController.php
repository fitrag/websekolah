<?php

namespace App\Http\Controllers;

use App\Models\PeraturanAkademik;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PeraturanAkademikController extends Controller
{
    public function index()
    {
        $items = PeraturanAkademik::orderBy('id')->get();

        return view('admin.peraturan_akademik.index', compact('items'));
    }

    public function create()
    {
        return redirect()->route('admin.peraturan-akademik.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        $item = PeraturanAkademik::findOrFail($id);

        return redirect()->route('admin.peraturan-akademik.index', ['edit' => $item->id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addPeraturanModal');
        }

        $data = $validator->validated();
        $files = $this->saveFiles($request->file('files', []), $data['nama']);

        PeraturanAkademik::create([
            'nama'      => $data['nama'],
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null) ?? '',
            'point'     => 0,
            'ket'       => '',
            'urutan'    => 0,
            'files'     => $files,
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.peraturan-akademik.index')
            ->with('success', 'Peraturan akademik berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = PeraturanAkademik::findOrFail($id);
        $existing = $item->files_list;
        $keep = array_values(array_intersect($existing, (array) $request->input('keep_files', [])));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count($request->file('files', []));
            if ($total > PeraturanAkademik::MAX_FILES) {
                $v->errors()->add('files', 'Total file maksimal ' . PeraturanAkademik::MAX_FILES . ' file.');
            }
        });

        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editPeraturanModal' . $item->id);
        }

        $data = $validator->validated();
        $new = $this->saveFiles($request->file('files', []), $data['nama']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $item->update([
            'nama'      => $data['nama'],
            'deskripsi' => RichText::clean($data['deskripsi'] ?? null) ?? '',
            'files'     => array_merge($keep, $new),
            'status'    => $data['status'],
        ]);

        return redirect()->route('admin.peraturan-akademik.index')
            ->with('success', 'Peraturan akademik berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = PeraturanAkademik::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.peraturan-akademik.index')
            ->with('success', 'Status peraturan akademik diperbarui.');
    }

    public function destroy($id)
    {
        $item = PeraturanAkademik::findOrFail($id);
        foreach ($item->files_list as $file) {
            $this->deleteFile($file);
        }
        $item->delete();

        return redirect()->route('admin.peraturan-akademik.index')
            ->with('success', 'Peraturan akademik berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:50000',
            'files'     => 'nullable|array|max:' . PeraturanAkademik::MAX_FILES,
            'files.*'   => 'file|mimes:pdf|max:15360',
            'status'    => 'required|in:publish,pending',
        ], [
            'nama.required'   => 'Nama peraturan wajib diisi.',
            'files.array'     => 'Lampiran tidak valid.',
            'files.max'       => 'Maksimal ' . PeraturanAkademik::MAX_FILES . ' file lampiran.',
            'files.*.file'    => 'Lampiran harus berupa file PDF.',
            'files.*.mimes'   => 'Lampiran harus berupa file PDF.',
            'files.*.max'     => 'Ukuran tiap file PDF maksimal 15 MB.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.peraturan-akademik.index')
            ->withErrors($validator)
            ->withInput($request->except('files'))
            ->with('open_modal', $modal);
    }

    private function saveFiles(array $files, string $nama): array
    {
        $saved = [];
        $dir = public_path(PeraturanAkademik::DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $prefix = Str::slug(Str::limit($nama, 40, '')) ?: 'peraturan';

        foreach ($files as $file) {
            $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'pdf');
            $name = $prefix . '-' . date('Ymd-His') . '-' . Str::lower(Str::random(6)) . '.' . $ext;
            $file->move($dir, $name);
            $saved[] = $name;
        }

        return $saved;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path(PeraturanAkademik::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
