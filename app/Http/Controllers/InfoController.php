<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $info = Info::orderBy('id','DESC')->get();
        return view('admin.info.index_info',compact('info'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'status' => 'required|in:publish,pending',
        ]);

        // Upload gambar
        $fileName = time() . '.' . $request->gambar->extension();
        $request->gambar->move('images/info/', $fileName);

        // Simpan ke database
        Info::create([
            'judul'  => $request->judul,
            'gambar' => $fileName,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('status', 'Data berhasil ditambahkan!');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Info::findOrFail($id);

        $request->validate([
            'judul'  => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'status' => 'required|in:publish,pending',
        ]);

        // Jika ada gambar baru
        if ($request->hasFile('gambar')) {
            // Path gambar
            $path = public_path('images/info/' . $data->gambar);

            // Hapus file jika ada
            if (file_exists($path) && is_file($path)) {
                unlink($path);
            }
            $fileName = time() . '.' . $request->gambar->extension();
            $request->gambar->move('images/info/', $fileName);
            $data->gambar = $fileName;

        }

        $data->judul = $request->judul;
        $data->status = $request->status;
        $data->save();

        return redirect()->back()->with('status', 'Data berhasil diupdate!');
    }

    public function updateStatus($id)
    {
        $data = Info::findOrFail($id);

        // Toggle status
        $data->status = $data->status === 'publish' ? 'pending' : 'publish';
        $data->save();

        return redirect()->back()->with('status', 'Status berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Info::findOrFail($id);

        // Path gambar
        $path = public_path('images/info/' . $data->gambar);

        // Hapus file jika ada
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }

        // Hapus data dari database
        $data->delete();

        return redirect()->back()->with('status', 'Data dan gambar berhasil dihapus!');
    }
}
