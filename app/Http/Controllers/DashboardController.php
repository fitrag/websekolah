<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Agenda, Akreditasi, Alumni, Berita, Carousel, Category, Eskul, GaleriFoto, GaleriVideo, Info, Ivent, Jurusan, JurusanKegiatan, KurikulumItem, Mou, Pengaturan, PengumumanSekolah, PeraturanAkademik, Portofolio, Sambutan, StrukturOrganisasi};
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $headline = Berita::with('categori')->withCount('comments')->latest()->first(); // ambil 1 berita utama
        $berita = Berita::with('categori')
            ->withCount('comments')
            ->when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(6)
            ->get(); // berita lainnya

        $coursel = Carousel::orderby('id','ASC')
                ->where('status','publish')
                ->limit(5)
                ->get();

        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $jurusans = Jurusan::where('status', 'publish')->orderby('id', 'ASC')->get();
        $pengaturan = Pengaturan::first();
        $mou = Mou::where('status', 'publish')->orderBy('id')->get();
        $alumni = Alumni::where('status', 'publish')->orderBy('nama')->limit(10)->get();
        $info = Info::where('status','publish')->first();
        $eskulBerita = Eskul::with('eks')->where('status', 'publish')->where('show_in_berita', true)->latest()->take(6)->get();
        $jurusanBerita = JurusanKegiatan::with('jurusan')->where('status', 'publish')->where('show_in_berita', true)->latest()->take(6)->get();
        $jurusanProfilBerita = Jurusan::where('status', 'publish')->where('show_in_berita', true)->latest('updated_at')->take(6)->get();
        $sambutan = Sambutan::where('status', 'publish')->latest('id')->first();
        $portofolios = Portofolio::with('jurusan')->where('status', 'publish')->latest('id')->take(9)->get();
        return view('index',compact(
            'coursel',
            'events',
            'jurusans',
            'pengaturan',
            'headline',
            'berita',
            'mou',
            'alumni',
            'info',
            'eskulBerita',
            'jurusanBerita',
            'jurusanProfilBerita',
            'sambutan',
            'portofolios'
        ));
    }

    public function struktur_organisasi()
    {
        $pengaturan = pengaturan::first();
        $strukturGroups = StrukturOrganisasi::where('status', 'publish')
            ->orderBy('tingkat')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->groupBy('tingkat');
        $levels = StrukturOrganisasi::LEVELS;

        return view('organisasi.index_organisasi', compact('pengaturan', 'strukturGroups', 'levels'));
    }

    public function logo()
    {
        $headline = Berita::latest()->first(); // ambil 1 berita utama
        $berita = Berita::where('id', '!=', $headline->id)->latest()->take(5)->get(); // berita lainnya
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();
        return view('organisasi.index_logo', compact('pengaturan','events','berita'));
    }
    public function akreditasi()
    {
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();
        $akreditasiItems = Akreditasi::where('status', 'publish')
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get();

        return view('organisasi.akreditasi', compact('pengaturan', 'events', 'berita', 'akreditasiItems'));
    }
    public function pengumuman()
    {
        $headline = Berita::latest()->first(); // ambil 1 berita utama
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))->latest()->take(5)->get(); // berita lainnya
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();
        $pengumumans = PengumumanSekolah::where('status', 'publish')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        return view('informasi.pengumuman', compact('pengaturan','events','berita','pengumumans'));
    }
    public function peraturan_akademik()
    {
        $pengaturan = Pengaturan::first();
        $items = PeraturanAkademik::published()
            ->orderBy('id')
            ->get();

        return view('kesiswaan.peraturan_akademik', compact('pengaturan', 'items'));
    }

    public function kurikulum(Request $request)
    {
        $kategori = (string) $request->route('kategori');
        $cfg = KurikulumItem::config($kategori);
        $pengaturan = Pengaturan::first();
        $items = KurikulumItem::where('kategori', $kategori)
            ->published()
            ->orderBy('urutan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('kurikulum.show', compact('pengaturan', 'items', 'kategori', 'cfg'));
    }

    public function agenda()
    {
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))->latest()->take(5)->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();
        $agendas = Agenda::where('status', 'publish')
            ->orderByDesc('tgl_mulai')
            ->orderByDesc('id')
            ->get();

        return view('informasi.agenda', compact('pengaturan', 'events', 'berita', 'agendas'));
    }
    public function galeri_foto()
    {
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))->latest()->take(5)->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();

        $photos = collect();

        $beritas = Berita::with('kategori')
            ->where('status', 'publish')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        foreach ($beritas as $b) {
            $katName = $b->kategori?->name ?: 'Berita Sekolah';
            foreach ($b->gallery_images as $file) {
                $photos->push([
                    'url'       => asset('images/berita/' . $file),
                    'judul'     => $b->title,
                    'kategori'  => $katName,
                    'sumber'    => 'Berita',
                    'tanggal'   => $b->created_at,
                    'link'      => url('show/' . $b->id),
                    'keterangan'=> $b->body ? \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($b->body), ENT_QUOTES, 'UTF-8')), 85) : null,
                ]);
            }
        }

        $albums = GaleriFoto::where('status', 'publish')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        foreach ($albums as $album) {
            $katName = $album->kategori ?: 'Galeri Sekolah';
            foreach ($album->images as $file) {
                $base = basename($file);
                if (!is_file(public_path(GaleriFoto::DIR . '/' . $base))) {
                    continue;
                }
                $photos->push([
                    'url'        => asset(GaleriFoto::DIR . '/' . $base),
                    'judul'      => $album->judul,
                    'kategori'   => $katName,
                    'sumber'     => 'Album',
                    'tanggal'    => $album->tanggal ?? $album->created_at,
                    'link'       => null,
                    'keterangan' => $album->keterangan,
                ]);
            }
        }

        $photos = $photos->sortByDesc(fn ($p) => $p['tanggal'] ? $p['tanggal']->timestamp : 0)->values();

        return view('informasi.galeri_foto', compact('pengaturan', 'events', 'berita', 'photos'));
    }
    public function galeri_video()
    {
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))->latest()->take(5)->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();
        $pengaturan = pengaturan::first();

        $videos = collect();
        $seenUrls = [];

        $beritas = Berita::with('kategori')
            ->where('status', 'publish')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        foreach ($beritas as $b) {
            $katName = $b->kategori?->name ?: 'Berita Sekolah';
            foreach ($b->gallery_videos as $embedUrl) {
                if (in_array($embedUrl, $seenUrls, true)) {
                    continue;
                }
                $seenUrls[] = $embedUrl;
                $videos->push([
                    'player_url' => $embedUrl,
                    'judul'      => $b->title,
                    'kategori'   => $katName,
                    'tanggal'    => $b->created_at,
                ]);
            }
        }

        $manualVideos = GaleriVideo::where('status', 'publish')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        foreach ($manualVideos as $v) {
            $embedUrl = $v->player_url ?? $v->embed_url;
            if (!$embedUrl || in_array($embedUrl, $seenUrls, true)) {
                continue;
            }
            $seenUrls[] = $embedUrl;
            $videos->push([
                'player_url' => $embedUrl,
                'judul'      => $v->judul,
                'kategori'   => $v->kategori ?: 'Galeri Video',
                'tanggal'    => $v->tanggal ?? $v->created_at,
            ]);
        }

        $videos = $videos->sortByDesc(fn ($v) => $v['tanggal'] ? $v['tanggal']->timestamp : 0)->values();

        return view('informasi.galeri_video', compact('pengaturan', 'events', 'berita', 'videos'));
    }

    public function cari_berita(Request $request)
    {
        $coursel = Carousel::orderby('id','ASC')->paginate(5);
        $batas = 6;
        $cari = $request->kata;
        $data_berita = Berita::where('title','like',"%".$cari."%")->paginate($batas);
        $no = $batas * ($data_berita->currentPage() - 1);
        return view('berita.cari_berita', compact(
            'data_berita',
            'no',
            'cari',
            'coursel'
        ));
    }
    public function all_berita(Request $request)
    {
        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first(); // ambil 1 berita utama
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))->latest()->take(5)->get(); // berita lainnya
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $kategoriList = Category::with('Berita')->get(); // relasi: berita()
        $eskulBerita = Eskul::with('eks')->where('status', 'publish')->where('show_in_berita', true)->latest()->get();
        $jurusanBerita = JurusanKegiatan::with('jurusan')->where('status', 'publish')->where('show_in_berita', true)->latest()->get();
        $jurusanProfilBerita = Jurusan::where('status', 'publish')->where('show_in_berita', true)->latest('updated_at')->get();
        return view('berita.all_berita', compact('pengaturan','headline','berita','kategoriList','events','eskulBerita','jurusanBerita','jurusanProfilBerita'));
    }
    
    public function show($id)
    {
        $pengaturan = Pengaturan::first();
        $coursel = Carousel::orderby('id','ASC')->paginate(5);
        $berita = Berita::findOrFail($id);
        $berita->increment('views');
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        return view('berita.show_berita', compact('berita','coursel','pengaturan','events'));
    }
    public function showsejarah($id)
    {
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $pengaturan = Pengaturan::find($id);
        return view('pengaturan.show_sejarah', compact('pengaturan','events'));
    }

    public function jurusan(Jurusan $jurusan)
    {
        if (($jurusan->status ?? 'publish') !== 'publish') {
            abort(404);
        }

        $pengaturan = Pengaturan::first();
        $headline = Berita::latest()->first();
        $berita = Berita::when($headline, fn ($q) => $q->where('id', '!=', $headline->id))
            ->latest()
            ->take(5)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        $kegiatans = JurusanKegiatan::where('jurusan_id', $jurusan->id)
            ->where('status', 'publish')
            ->orderByDesc('id')
            ->get();
        $portofolios = Portofolio::where('jurusan_id', $jurusan->id)
            ->where('status', 'publish')
            ->orderByDesc('id')
            ->limit(6)
            ->get();
        $mous = Mou::where('jurusan_id', $jurusan->id)
            ->where('status', 'publish')
            ->orderByDesc('tgl')
            ->get();
        $otherJurusans = Jurusan::where('status', 'publish')
            ->where('id', '!=', $jurusan->id)
            ->orderBy('id')
            ->get();

        return view('jurusan', compact(
            'pengaturan',
            'jurusan',
            'berita',
            'events',
            'kegiatans',
            'portofolios',
            'mous',
            'otherJurusans'
        ));
    }

    public function show_jurusan_kegiatan($id)
    {
        $item = JurusanKegiatan::with('jurusan')->where('status', 'publish')->findOrFail($id);
        $item->increment('views');

        $pengaturan = Pengaturan::first();
        $terkait = JurusanKegiatan::with('jurusan')
            ->where('status', 'publish')
            ->where('jurusan_id', $item->jurusan_id)
            ->where('id', '!=', $id)
            ->orderByDesc('id')
            ->limit(4)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();

        return view('jurusan_kegiatan_show', compact('item', 'terkait', 'events', 'pengaturan'));
    }

    //event
    public function event()
    {
        $coursel = Carousel::orderby('id','ASC')->paginate(5);
        $no = 0;
        $events = Ivent::where('status','publish')->orderby('id','DESC')->paginate(6);
        $ber = Berita::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $pengaturan = Pengaturan::first();
        return view('event.index', compact('no', 'coursel', 'events', 'ber', 'pengaturan'));
    }
    public function show_event(Ivent $event)
    {
        $coursel = Carousel::orderby('id','ASC')->paginate(5);
        //events all but no same with in view
        $events = Ivent::where('status','publish')->orderby('id','DESC')->limit(3)->get();
        $pengaturan = Pengaturan::first();
        return view('event.show_event', compact('event', 'coursel', 'events','pengaturan'));
    }

    public function show_portofolio($id)
    {
        $portofolio = Portofolio::with('jurusan')->where('status', 'publish')->findOrFail($id);
        $portofolioLain = Portofolio::with('jurusan')
            ->where('status', 'publish')
            ->where('id', '!=', $id)
            ->latest('id')
            ->take(4)
            ->get();
        $events = Ivent::where('status', 'publish')->orderby('id', 'DESC')->limit(3)->get();
        $pengaturan = Pengaturan::first();

        return view('portofolio.show', compact('portofolio', 'portofolioLain', 'events', 'pengaturan'));
    }
}
