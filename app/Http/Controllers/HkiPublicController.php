<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\HkiKegiatan;
use App\Models\Ivent;
use App\Models\Mou;
use App\Models\Pengaturan;

class HkiPublicController extends Controller
{
    public function mou()
    {
        $mous = Mou::with('jurusan')
            ->where('status', 'publish')
            ->orderByDesc('tgl')
            ->orderBy('id')
            ->get();

        $jurusans = $mous->pluck('jurusan')->filter()->unique('id')->sortBy('name')->values();
        $hasUmum = $mous->contains(fn ($m) => is_null($m->jurusan_id));

        return view('hki.mou', array_merge($this->sidebarData(), compact('mous', 'jurusans', 'hasUmum')));
    }

    public function showMou($id)
    {
        $mou = Mou::with('jurusan')->where('status', 'publish')->findOrFail($id);
        $mouLain = Mou::with('jurusan')
            ->where('status', 'publish')
            ->where('id', '!=', $id)
            ->orderBy('id')
            ->limit(5)
            ->get();

        return view('hki.mou_show', array_merge($this->sidebarData(), compact('mou', 'mouLain')));
    }

    public function prakerin()
    {
        return $this->renderKegiatan(
            'prakerin',
            'Praktik Kerja Industri',
            'Program pembelajaran praktik langsung di Dunia Usaha dan Dunia Industri (DUDI) untuk membekali kompetensi kerja siswa.',
            'bx-briefcase-alt-2'
        );
    }

    public function kunjungan()
    {
        return $this->renderKegiatan(
            'kunjungan-industri',
            'Kunjungan Industri',
            'Kegiatan pengenalan langsung lingkungan, budaya kerja, dan teknologi industri bagi peserta didik.',
            'bx-buildings'
        );
    }

    public function magang()
    {
        return $this->renderKegiatan(
            'magang',
            'Magang',
            'Program pemagangan siswa dan guru produktif untuk memperdalam keahlian terapan bersama mitra industri.',
            'bx-certification'
        );
    }

    public function showKegiatan($id)
    {
        $item = HkiKegiatan::with('jurusan')->where('status', 'publish')->findOrFail($id);
        $item->increment('views');

        $terkait = HkiKegiatan::with('jurusan')
            ->where('status', 'publish')
            ->where('jenis', $item->jenis)
            ->where('id', '!=', $id)
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $routeMap = [
            'prakerin'           => 'hki.prakerin',
            'kunjungan-industri' => 'hki.kunjungan',
            'magang'             => 'hki.magang',
        ];
        $backRoute = $routeMap[$item->jenis] ?? 'hki.prakerin';

        return view('hki.kegiatan_show', array_merge($this->sidebarData(), compact('item', 'terkait', 'backRoute')));
    }

    // ------------------------------------------------------------------

    private function renderKegiatan(string $jenis, string $title, string $subtitle, string $icon)
    {
        $items = HkiKegiatan::with('jurusan')
            ->where('status', 'publish')
            ->where('jenis', $jenis)
            ->orderByDesc('tgl_mulai')
            ->orderByDesc('id')
            ->get();

        $jurusans = $items->pluck('jurusan')->filter()->unique('id')->sortBy('name')->values();
        $hasUmum = $items->contains(fn ($i) => is_null($i->jurusan_id));

        return view('hki.kegiatan', array_merge(
            $this->sidebarData(),
            compact('items', 'jurusans', 'hasUmum', 'jenis', 'title', 'subtitle', 'icon')
        ));
    }

    private function sidebarData(): array
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        return compact('pengaturan', 'berita', 'events');
    }
}
