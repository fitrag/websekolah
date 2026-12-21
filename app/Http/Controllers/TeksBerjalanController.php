<?php

namespace App\Http\Controllers;

use App\Models\TeksBerjalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeksBerjalanController extends Controller
{
    public function index()
    {
        $items = TeksBerjalan::orderBy('id')->get();

        return view('admin.teks_berjalan.index', compact('items'));
    }

    public function create()
    {
        return redirect()->route('admin.teks-berjalan.index', ['tambah' => 1]);
    }

    public function edit($id)
    {
        return redirect()->route('admin.teks-berjalan.index', ['edit' => $id]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, 'addTeksModal');
        }

        TeksBerjalan::create($validator->validated());

        return redirect()->route('admin.teks-berjalan.index')->with('success', 'Teks berjalan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = TeksBerjalan::findOrFail($id);

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return $this->fail($validator, 'editTeksModal' . $item->id);
        }

        $item->update($validator->validated());

        return redirect()->route('admin.teks-berjalan.index')->with('success', 'Teks berjalan berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $item = TeksBerjalan::findOrFail($id);
        $item->update(['status' => $item->status === 'publish' ? 'pending' : 'publish']);

        return redirect()->route('admin.teks-berjalan.index')->with('success', 'Status teks berjalan diperbarui.');
    }

    public function destroy($id)
    {
        TeksBerjalan::findOrFail($id)->delete();

        return redirect()->route('admin.teks-berjalan.index')->with('success', 'Teks berjalan berhasil dihapus.');
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'teks'   => 'required|string|max:500',
            'status' => 'required|in:publish,pending',
        ], [
            'teks.required' => 'Teks berjalan wajib diisi.',
            'teks.max'      => 'Teks berjalan maksimal 500 karakter.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function fail($validator, string $modal)
    {
        return redirect()->route('admin.teks-berjalan.index')
            ->withErrors($validator)
            ->withInput()
            ->with('open_modal', $modal);
    }
}
