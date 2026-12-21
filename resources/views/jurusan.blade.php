@extends('components.layouts.app')
@section('title', $jurusan->name)
@section('content')

<section id="jurusan-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>{{ $jurusan->name }}</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)">Program Keahlian</a>
                    <span class="mx-2">/</span>
                    <span>{{ $jurusan->name }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Konten Utama Profil Jurusan --}}
            <div class="col-lg-8 mb-4">
                <article class="jur-card mb-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <span class="jur-badge"><i class="bx bxs-graduation"></i> Program Keahlian{{ $jurusan->kode ? ' • ' . $jurusan->kode : '' }}</span>
                            <h2 class="jur-title mt-2 mb-1">{{ $jurusan->name }}</h2>
                            @if ($jurusan->kaprog)
                                <div class="jur-kaprog"><i class="bx bx-user-check"></i> Kepala Program: <strong>{{ $jurusan->kaprog }}</strong></div>
                            @endif
                        </div>
                    </div>

                    @if ($jurusan->gambar_url)
                        <div class="jur-cover mb-4">
                            <img src="{{ $jurusan->gambar_url }}" alt="{{ $jurusan->name }}">
                        </div>
                    @endif

                    <div class="jur-body">
                        {!! $jurusan->description !!}
                    </div>

                    @if ($jurusan->kompetensi || $jurusan->prospek_kerja)
                        <div class="row mt-4 pt-3 border-top">
                            @if ($jurusan->kompetensi)
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="jur-sub-box">
                                        <h4><i class="bx bx-check-shield"></i> Kompetensi Keahlian</h4>
                                        <ul>
                                            @foreach (preg_split('/\r\n|\r|\n/', trim($jurusan->kompetensi)) as $line)
                                                @if (trim($line) !== '')
                                                    <li>{{ trim($line) }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            @if ($jurusan->prospek_kerja)
                                <div class="col-md-6">
                                    <div class="jur-sub-box">
                                        <h4><i class="bx bx-briefcase-alt-2"></i> Prospek Karir</h4>
                                        <ul>
                                            @foreach (preg_split('/\r\n|\r|\n/', trim($jurusan->prospek_kerja)) as $line)
                                                @if (trim($line) !== '')
                                                    <li>{{ trim($line) }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </article>

                {{-- Kegiatan Program Keahlian --}}
                <div class="jur-card mb-4">
                    <h3 class="jur-sec-title"><i class="bx bx-news"></i> Kegiatan &amp; Update {{ $jurusan->kode ?: $jurusan->name }}</h3>
                    @if ($kegiatans->isEmpty())
                        <p class="text-muted mb-0">Belum ada kegiatan terbaru pada program keahlian ini.</p>
                    @else
                        <div class="row">
                            @foreach ($kegiatans as $keg)
                                <div class="col-md-6 mb-4">
                                    <div class="jur-mini-card h-100">
                                        <a href="{{ route('jurusan.kegiatan.show', $keg->id) }}" class="jur-mini-img">
                                            <img src="{{ $keg->cover_url }}" alt="{{ $keg->judul }}">
                                        </a>
                                        <div class="jur-mini-body">
                                            <div class="small text-muted mb-1">
                                                <i class="bx bx-calendar"></i> {{ $keg->created_at?->translatedFormat('d M Y') }} &bull; {{ (int) $keg->views }}x
                                            </div>
                                            <h5><a href="{{ route('jurusan.kegiatan.show', $keg->id) }}">{{ $keg->judul }}</a></h5>
                                            <p>{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($keg->kegiatan), ENT_QUOTES, 'UTF-8')), 95) }}</p>
                                            <a href="{{ route('jurusan.kegiatan.show', $keg->id) }}" class="btn btn-sm btn-orange w-100 mt-auto">Baca Kegiatan</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Portofolio & Mitra Industri Jurusan (jika ada) --}}
                @if ($portofolios->isNotEmpty())
                    <div class="jur-card mb-4">
                        <h3 class="jur-sec-title"><i class="bx bx-grid-alt"></i> Karya &amp; Portofolio {{ $jurusan->kode ?: $jurusan->name }}</h3>
                        <div class="row">
                            @foreach ($portofolios as $pf)
                                <div class="col-md-4 mb-3">
                                    <a href="{{ route('portofolio.show', $pf->id) }}" class="jur-pf-item">
                                        <img src="{{ $pf->cover_url }}" alt="{{ $pf->judul }}">
                                        <div class="jur-pf-cap">
                                            <span class="badge bg-light text-dark mb-1">{{ $pf->kategori }}</span>
                                            <h6>{{ \Illuminate\Support\Str::limit($pf->judul, 42) }}</h6>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($mous->isNotEmpty())
                    <div class="jur-card">
                        <h3 class="jur-sec-title"><i class="bx bx-buildings"></i> Mitra Industri {{ $jurusan->kode ?: $jurusan->name }}</h3>
                        <div class="row">
                            @foreach ($mous as $mou)
                                <div class="col-sm-6 col-md-4 mb-3">
                                    <a href="{{ route('hki.mou.show', $mou->id) }}" class="jur-mou-item">
                                        @if ($mou->logo_url)
                                            <img src="{{ $mou->logo_url }}" alt="{{ $mou->nama }}">
                                        @endif
                                        <span>{{ $mou->nama }}</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="info-box jur-side-box mb-4">
                    <h3 class="jur-side-title mb-3"><i class="bx bx-book-open"></i> Program Keahlian Lainnya</h3>
                    <div class="jur-other-list">
                        @foreach ($otherJurusans as $oj)
                            <a href="{{ route('jurusan', $oj->slug) }}" class="jur-other-link">
                                <span class="jur-code-pill">{{ $oj->kode ?: strtoupper($oj->slug) }}</span>
                                <span>{{ $oj->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="info-box jur-side-box mb-4">
                    <div class="jur-side-head">
                        <span class="jur-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>
                    <div class="jur-news-list">
                        @foreach ($berita as $bItem)
                            <div class="jur-news-item">
                                <img class="jur-news-thumb" src="{{ asset('images/berita/' . $bItem->foto1) }}" alt="{{ $bItem->title }}">
                                <div class="jur-news-body">
                                    <a href="{{ url('show/' . $bItem->id) }}" class="jur-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($bItem->title), 44) }}
                                    </a>
                                    <span class="jur-news-date">{{ date('d-M-Y', strtotime($bItem->edit_at ?? $bItem->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box jur-side-box">
                    <h3 class="font-weight-bold mb-3 jur-events-title">Events Sekolah</h3>
                    @foreach ($events as $event)
                        <a href="{{ route('event.show', $event->slug) }}" class="d-block text-decoration-none">
                            <div class="event-card">
                                <div class="d-flex align-items-stretch">
                                    <div class="event-date">
                                        <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                                        <div class="event-month">{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                                    </div>
                                    <div class="flex-grow-1 p-2">
                                        <div class="event-title">{{ $event->judul }}</div>
                                        <div class="event-details">📅 {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i:s') }}</div>
                                        <div class="event-details">📍 {{ $event->lokasi }}</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                    <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold mt-2">Lihat Semua Event</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('css')
<style>
    .jur-card { background: #fff; border: 1px solid var(--site-border-soft, #f1e6df); border-radius: 18px; padding: 26px; box-shadow: 0 10px 28px rgba(60, 35, 20, 0.05); }
    .jur-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 999px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); font-size: 12.5px; font-weight: 700; }
    .jur-title { font-size: clamp(1.45rem, 2.4vw, 1.95rem); font-weight: 800; color: #1e293b; }
    .jur-kaprog { font-size: 14px; color: #475569; display: inline-flex; align-items: center; gap: 6px; }
    .jur-kaprog i { color: var(--site-accent-ink, #ff5821); font-size: 17px; }
    .jur-cover { border-radius: 14px; overflow: hidden; border: 1px solid #eef2f7; background: #f8fafc; text-align: center; }
    .jur-cover img { max-width: 100%; max-height: 420px; width: 100%; object-fit: cover; display: block; }
    .jur-body { color: #334155; font-size: 15.5px; line-height: 1.8; word-break: break-word; }
    .jur-sub-box { background: var(--site-accent-tint-2, #fffaf7); border: 1px solid var(--site-border-soft, #fae5d8); border-radius: 14px; padding: 16px 18px; height: 100%; }
    .jur-sub-box h4 { font-size: 15px; font-weight: 700; color: #1e293b; margin: 0 0 10px; display: flex; align-items: center; gap: 6px; }
    .jur-sub-box h4 i { color: var(--site-accent-ink, #ff5821); }
    .jur-sub-box ul { margin: 0; padding-left: 18px; font-size: 14px; color: #475569; }
    .jur-sub-box li { margin-bottom: 4px; }
    .jur-sec-title { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .jur-sec-title i { color: var(--site-accent-ink, #ff5821); font-size: 21px; }
    .jur-mini-card { border: 1px solid var(--site-border-soft, #efe4dc); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; background: #fff; }
    .jur-mini-img { display: block; height: 170px; overflow: hidden; background: #f8fafc; }
    .jur-mini-img img { width: 100%; height: 100%; object-fit: cover; }
    .jur-mini-body { padding: 14px 16px; display: flex; flex-direction: column; flex: 1; }
    .jur-mini-body h5 { font-size: 15.5px; font-weight: 700; margin: 0 0 6px; }
    .jur-mini-body h5 a { color: #1f2937; text-decoration: none; }
    .jur-mini-body h5 a:hover { color: var(--site-accent-ink, #e64d12); }
    .jur-mini-body p { font-size: 13px; color: #4b5563; margin-bottom: 12px; }
    .jur-pf-item { display: block; border: 1px solid var(--site-border-soft, #efe4dc); border-radius: 12px; overflow: hidden; text-decoration: none; color: inherit; height: 100%; }
    .jur-pf-item img { width: 100%; height: 125px; object-fit: cover; display: block; }
    .jur-pf-cap { padding: 10px 12px; }
    .jur-pf-cap h6 { margin: 0; font-size: 13.5px; font-weight: 700; color: #1f2937; }
    .jur-mou-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #eef2f7; border-radius: 12px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 13.5px; background: #fff; }
    .jur-mou-item img { width: 42px; height: 32px; object-fit: contain; flex-shrink: 0; }
    .jur-side-box { height: auto !important; text-align: left !important; padding: 22px !important; }
    .jur-side-title { font-size: 17px !important; font-weight: 700 !important; margin: 0 0 12px !important; color: #2f2420 !important; display: flex; align-items: center; gap: 8px; }
    .jur-side-title i { color: var(--site-accent-ink, #ff5821); font-size: 19px; float: none !important; border: 0 !important; background: transparent !important; width: auto !important; height: auto !important; padding: 0 !important; }
    .jur-other-list { display: flex; flex-direction: column; gap: 8px; }
    .jur-other-link { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 10px; background: var(--site-accent-tint-2, #fff9f5); border: 1px solid var(--site-border-soft, #f7e4d9); text-decoration: none; color: #1f2937; font-size: 13.5px; font-weight: 600; }
    .jur-other-link:hover { background: var(--site-accent-tint, #fff0e6); color: var(--site-accent-ink, #e64d12); }
    .jur-code-pill { padding: 2px 8px; border-radius: 6px; background: var(--site-accent, #ff5821); color: var(--site-accent-contrast, #fff); font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .jur-side-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .jur-side-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .jur-side-head h3, .jur-events-title { margin: 0 !important; font-size: 17px !important; font-weight: 700 !important; color: #2f2420 !important; }
    .jur-news-list { display: flex; flex-direction: column; gap: 12px; }
    .jur-news-item { display: flex; align-items: center; gap: 12px; }
    .jur-news-thumb { width: 58px; height: 58px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .jur-news-body { min-width: 0; flex: 1; }
    .jur-news-link { display: block; font-size: 13.5px; font-weight: 600; color: var(--site-accent-ink, #e64d12); text-decoration: none; line-height: 1.35; }
    .jur-news-date { font-size: 12px; color: #6b7280; }
</style>
@endpush
