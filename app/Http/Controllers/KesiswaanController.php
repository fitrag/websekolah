<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Berita;
use App\Models\eks;
use App\Models\Eskul;
use App\Models\Ivent;
use App\Models\Jurusan;
use App\Models\Pengaturan;
use App\Models\Portofolio;
use App\Models\ProdukSiswa;
use Illuminate\Http\Request;

class KesiswaanController extends Controller
{
    public function eskul()
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first(); // ambil 1 berita utama
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get(); // berita lainnya
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $eskul = Eskul::orderBy('nama_eskul');
        $eskuliList = eks::with('Eskul')->get(); // relasi: eskul()
        return view('kesiswaan.eskul', compact('pengaturan','headline','berita','events','eskul','eskuliList'));
    }
    public function show_eskul($id)
    {
        $pengaturan = Pengaturan::first();
        $eskul = Eskul::with('eks')->findOrFail($id);
        $eskul->increment('views');
        $eskulTerkait = Eskul::with('eks')
                ->where('id', '!=', $id)
                ->where('status', 'publish')
                ->orderBy('id', 'DESC')
                ->limit(4)
                ->get();
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        return view('kesiswaan.show_eskul', compact('eskul','pengaturan','events','eskulTerkait'));
    }

    public function prestasi()
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        $prestasis = Portofolio::with('jurusan')
            ->where('status', 'publish')
            ->where('kategori', 'Prestasi')
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->get();

        $jurusans = $prestasis->pluck('jurusan')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        $hasUmum = $prestasis->contains(fn ($p) => is_null($p->jurusan_id));

        return view('kesiswaan.prestasi', compact('pengaturan', 'berita', 'events', 'prestasis', 'jurusans', 'hasUmum'));
    }

    public function produk()
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        $produks = ProdukSiswa::with('jurusan')
            ->where('status', 'publish')
            ->orderByDesc('tgl')
            ->orderByDesc('id')
            ->get();

        $jurusans = $produks->pluck('jurusan')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        $hasUmum = $produks->contains(fn ($p) => is_null($p->jurusan_id));

        return view('kesiswaan.produk', compact('pengaturan', 'berita', 'events', 'produks', 'jurusans', 'hasUmum'));
    }

    public function show_produk($id)
    {
        $pengaturan = Pengaturan::first();
        $produk = ProdukSiswa::with('jurusan')->where('status', 'publish')->findOrFail($id);
        $produk->increment('views');

        $produkLain = ProdukSiswa::with('jurusan')
            ->where('status', 'publish')
            ->where('id', '!=', $id)
            ->orderByDesc('id')
            ->limit(4)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        return view('kesiswaan.show_produk', compact('pengaturan', 'produk', 'produkLain', 'events'));
    }

    public function alumni()
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        $alumnis = Alumni::with('jurusan')
            ->where('status', 'publish')
            ->orderByDesc('angkatan')
            ->orderByDesc('id')
            ->get();

        $jurusans = $alumnis->pluck('jurusan')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        $hasUmum = $alumnis->contains(fn ($a) => is_null($a->jurusan_id));

        return view('kesiswaan.alumni', compact('pengaturan', 'berita', 'events', 'alumnis', 'jurusans', 'hasUmum'));
    }

    public function alumniForm(string $token)
    {
        $pengaturan = $this->resolveAlumniToken($token);
        $jurusans = Jurusan::orderBy('name')->get();

        return view('kesiswaan.alumni_form', compact('pengaturan', 'jurusans', 'token'));
    }

    public function alumniStorePublic(Request $request, string $token)
    {
        $this->resolveAlumniToken($token);

        $validator = AlumniController::validateSubmission($request, false);
        if ($validator->fails()) {
            return redirect()->route('alumni.form', ['token' => $token])
                ->withErrors($validator)
                ->withInput($request->except('foto'));
        }

        $data = $validator->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = AlumniController::saveFoto($request);
        } else {
            unset($data['foto']);
        }

        $data['sumber'] = 'siswa';
        $data['status'] = 'pending';

        Alumni::create($data);

        return redirect()->route('alumni.form', ['token' => $token])
            ->with('success', 'Terima kasih! Data alumni Anda berhasil dikirim dan menunggu persetujuan admin sebelum tampil di website.');
    }

    private function resolveAlumniToken(string $token): Pengaturan
    {
        $pengaturan = Pengaturan::first();
        if (!$pengaturan || empty($pengaturan->alumni_form_token) || !hash_equals((string) $pengaturan->alumni_form_token, $token)) {
            abort(404, 'Link pengisian data alumni tidak valid atau sudah diperbarui oleh admin.');
        }

        return $pengaturan;
    }
}
