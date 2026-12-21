<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    public function index()
    {
        $items = Agenda::orderByDesc('tgl_mulai')->orderByDesc('id')->get();
        $categories = Agenda::CATEGORIES;

        return view('admin.agenda.index', compact('items', 'categories'));
    }

    public function create()
    {
        return redirect()->route('admin.agenda-sekolah.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.agenda-sekolah.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'addAgendaModal');
        }

        Agenda::create($validator->validated());

        return redirect()->route('admin.agenda-sekolah.index')->with('success', 'Agenda sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = Agenda::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, $request, 'editAgendaModal' . $item->id);
        }

        $item->update($validator->validated());

        return redirect()->route('admin.agenda-sekolah.index')->with('success', 'Agenda sekolah berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = Agenda::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.agenda-sekolah.index')->with('success', 'Status agenda diperbarui.');
    }

    public function destroy($id)
    {
        Agenda::findOrFail($id)->delete();

        return redirect()->route('admin.agenda-sekolah.index')->with('success', 'Agenda sekolah berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'judul'         => 'required|string|max:180',
            'kategori'      => ['required', 'string', Rule::in(Agenda::CATEGORIES)],
            'tgl_mulai'     => 'required|date',
            'tgl_selesai'   => 'nullable|date|after_or_equal:tgl_mulai',
            'waktu'         => 'nullable|string|max:60',
            'lokasi'        => 'nullable|string|max:180',
            'penyelenggara' => 'nullable|string|max:150',
            'deskripsi'     => 'nullable|string|max:5000',
            'status'        => 'required|in:publish,pending',
        ], [
            'judul.required'             => 'Judul agenda wajib diisi.',
            'kategori.required'          => 'Kategori wajib dipilih.',
            'tgl_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required'            => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, Request $request, string $modal)
    {
        return redirect()->route('admin.agenda-sekolah.index')
            ->withErrors($validator)
            ->withInput()
            ->with('open_modal', $modal);
    }
}
