<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Sambutan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SambutanController extends Controller
{
    public function index()
    {
        $sambutans = Sambutan::orderByRaw("CASE WHEN status = 'publish' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->get();

        return view('admin.sambutan.index', compact('sambutans'));
    }

    public function create()
    {
        return redirect()->route('admin.sambutan.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.sambutan.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addSambutanModal');
        }

        $data = $validator->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->saveFoto($request);
        } else {
            unset($data['foto']);
        }

        if ($data['status'] === 'publish') {
            Sambutan::where('status', 'publish')->update(['status' => 'pending']);
        }

        Sambutan::create($data);

        return redirect()->route('admin.sambutan.index')->with('success', 'Sambutan kepala sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $sambutan = Sambutan::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editSambutanModal' . $sambutan->id);
        }

        $data = $validator->validated();
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $old = $sambutan->foto;
            $data['foto'] = $this->saveFoto($request);
            $this->deleteFoto($old, $sambutan->id);
        }

        if ($data['status'] === 'publish') {
            Sambutan::where('id', '!=', $sambutan->id)
                ->where('status', 'publish')
                ->update(['status' => 'pending']);
        }

        $sambutan->update($data);

        return redirect()->route('admin.sambutan.index')->with('success', 'Sambutan kepala sekolah berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $sambutan = Sambutan::findOrFail($id);
        $next = $sambutan->status === 'publish' ? 'pending' : 'publish';

        if ($next === 'publish') {
            Sambutan::where('id', '!=', $sambutan->id)
                ->where('status', 'publish')
                ->update(['status' => 'pending']);
        }

        $sambutan->update(['status' => $next]);

        return redirect()->route('admin.sambutan.index')->with('success', 'Status sambutan diperbarui.');
    }

    public function destroy($id)
    {
        $sambutan = Sambutan::findOrFail($id);
        $foto = $sambutan->foto;
        $sambutan->delete();
        $this->deleteFoto($foto, $sambutan->id);

        return redirect()->route('admin.sambutan.index')->with('success', 'Sambutan kepala sekolah berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'nama_kepsek' => 'required|string|max:150',
            'jabatan'     => 'required|string|max:100',
            'nip'         => 'nullable|string|max:50',
            'judul'       => 'required|string|max:200',
            'isi'         => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Isi sambutan wajib diisi.');
                }
            }],
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status'      => 'required|in:publish,pending',
        ], [
            'nama_kepsek.required' => 'Nama kepala sekolah wajib diisi.',
            'nama_kepsek.max'      => 'Nama kepala sekolah maksimal 150 karakter.',
            'jabatan.required'     => 'Jabatan wajib diisi.',
            'judul.required'       => 'Judul sambutan wajib diisi.',
            'isi.required'         => 'Isi sambutan wajib diisi.',
            'foto.image'           => 'File harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'             => 'Ukuran foto maksimal 5 MB.',
            'status.required'      => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.sambutan.index')
            ->withErrors($validator)
            ->withInput($request->except('foto'))
            ->with('open_modal', $modal);
    }

    private function saveFoto(Request $request): string
    {
        $file = $request->file('foto');
        $dir = public_path(Sambutan::FOTO_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'kepsek-' . date('Ymd-His') . '-' . Str::random(4) . '.' . $file->extension();
        $file->move($dir, $filename);

        return $filename;
    }

    private function deleteFoto(?string $foto, int $exceptId): void
    {
        $file = basename((string) $foto);
        if ($file === '') {
            return;
        }

        $shared = Sambutan::where('id', '!=', $exceptId)->where('foto', $file)->exists()
            || Pengaturan::where('foto_kepsek', $file)->exists();

        $path = public_path(Sambutan::FOTO_DIR . '/' . $file);
        if (!$shared && File::isFile($path)) {
            File::delete($path);
        }
    }
}
