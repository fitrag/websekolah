<?php

namespace App\Http\Controllers;

use App\Models\Ivent as Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderByDesc('tgl')->orderByDesc('id')->get();

        return view('admin.event.index', compact('events'));
    }

    // Form tambah/edit sekarang berupa modal di halaman index.
    public function create()
    {
        return redirect()->route('admin.event.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.event.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addEventModal');
        }

        $data = $validator->validated();
        $files = $this->saveFiles((array) $request->file('files', []), $data['judul']);

        Event::create([
            'judul'  => $data['judul'],
            'isi'    => $data['isi'],
            'lokasi' => $data['lokasi'],
            'tgl'    => $data['tgl'],
            'status' => $data['status'],
            'files'  => $files,
        ]);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $existing = $event->files_list;
        $keep = array_values(array_intersect($existing, array_map('strval', (array) $request->input('keep_files', []))));

        $validator = $this->validator($request);
        $validator->after(function ($v) use ($request, $keep) {
            $total = count($keep) + count((array) $request->file('files', []));
            if ($total > Event::MAX_FILES) {
                $v->errors()->add('files', 'Total file maksimal ' . Event::MAX_FILES . ' file.');
            }
        });
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editEventModal' . $event->id);
        }

        $data = $validator->validated();
        $new = $this->saveFiles((array) $request->file('files', []), $data['judul']);

        foreach (array_diff($existing, $keep) as $removed) {
            $this->deleteFile($removed);
        }

        $event->update([
            'judul'  => $data['judul'],
            'isi'    => $data['isi'],
            'lokasi' => $data['lokasi'],
            'tgl'    => $data['tgl'],
            'status' => $data['status'],
            'files'  => array_merge($keep, $new),
        ]);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => $event->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.event.index')->with('success', 'Status event diperbarui.');
    }

    public function destroy($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        foreach ($event->files_list as $file) {
            $this->deleteFile($file);
        }
        $event->delete();

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'      => 'required|string|max:255',
            'isi'        => 'required|string',
            'lokasi'     => 'required|string|max:255',
            'tgl'        => 'required|date',
            'files'      => 'nullable|array|max:' . Event::MAX_FILES,
            'files.*'    => 'file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'status'     => 'required|in:publish,pending',
        ], [
            'judul.required'  => 'Judul event wajib diisi.',
            'judul.max'       => 'Judul maksimal 255 karakter.',
            'isi.required'    => 'Deskripsi event wajib diisi.',
            'lokasi.required' => 'Lokasi event wajib diisi.',
            'tgl.required'    => 'Tanggal & waktu event wajib diisi.',
            'tgl.date'        => 'Format tanggal tidak valid.',
            'files.array'     => 'Lampiran tidak valid.',
            'files.max'       => 'Maksimal ' . Event::MAX_FILES . ' file lampiran.',
            'files.*.file'    => 'Lampiran harus berupa file.',
            'files.*.mimes'   => 'Lampiran harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'files.*.max'     => 'Ukuran tiap file maksimal 10 MB.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.event.index')
            ->withErrors($validator)
            ->withInput($request->except('files'))
            ->with('open_modal', $modal);
    }

    private function saveFiles(array $files, string $judul): array
    {
        $saved = [];
        $dir = public_path(Event::DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $prefix = Str::slug(Str::limit($judul, 40, '')) ?: 'event';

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
        $path = public_path(Event::DIR . '/' . basename($name));
        if (File::isFile($path)) {
            File::delete($path);
        }
    }
}
