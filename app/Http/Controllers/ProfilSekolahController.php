<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class ProfilSekolahController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        return view('admin.profil_sekolah.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'sejarah' => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Sejarah sekolah wajib diisi.');
                }
            }],
            'visi' => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Visi sekolah wajib diisi.');
                }
            }],
            'misi' => ['required', 'string', function ($attr, $value, $fail) {
                if (trim(strip_tags((string) $value)) === '') {
                    $fail('Misi sekolah wajib diisi.');
                }
            }],
            'moto'         => 'nullable|string|max:500',
            'video_profil' => ['nullable', 'string', 'max:500', function ($attr, $value, $fail) {
                if (trim((string) $value) !== '' && Berita::normalizeEmbedUrl($value) === null) {
                    $fail('Link video tidak valid. Gunakan link YouTube yang benar.');
                }
            }],
        ], [
            'sejarah.required' => 'Sejarah sekolah wajib diisi.',
            'visi.required'    => 'Visi sekolah wajib diisi.',
            'misi.required'    => 'Misi sekolah wajib diisi.',
            'moto.max'         => 'Moto maksimal 500 karakter.',
        ]);

        $pengaturan = Pengaturan::first();
        if (!$pengaturan) {
            return back()->with('error', 'Data pengaturan dasar sekolah belum ada. Lengkapi Pengaturan Website terlebih dahulu.');
        }

        $pengaturan->update([
            'sejarah'      => $data['sejarah'],
            'visi'         => $data['visi'],
            'misi'         => $data['misi'],
            'moto'         => $data['moto'] ? trim($data['moto']) : null,
            'video_profil' => $data['video_profil'] ? trim($data['video_profil']) : null,
        ]);

        return redirect()->route('admin.sejarah-visi-misi.index')
            ->with('success', 'Sejarah, Visi, Misi & Moto sekolah berhasil disimpan.');
    }
}
