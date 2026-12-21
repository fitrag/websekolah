@extends('components.layouts.app')
@section('title', 'Galeri Video')
@section('content')

<section id="galeri-video-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Galeri Video</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)">Informasi</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('galeri_video') }}">Galeri Video</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            <div class="col-lg-8 mb-4">
                @php
                    $items = $videos ?? collect();
                    $categories = $items->pluck('kategori')->filter()->unique()->values();
                @endphp

                <div class="gv-header-card mb-4">
                    <div class="gv-header-icon"><i class="bx bx-video"></i></div>
                    <div>
                        <span class="gv-kicker">DOKUMENTASI VIDEO</span>
                        <h2 class="gv-title">Galeri Video {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="gv-sub mb-0">
                            Dokumentasi video dari berita sekolah dan galeri kegiatan lengkap dengan label topik terkait.
                            <span class="gv-count-pill">{{ $items->count() }} Video</span>
                        </p>
                    </div>
                </div>

                @if ($items->isEmpty())
                    <div class="info-box gv-empty-box text-center py-5">
                        <div class="gv-empty-icon mb-3"><i class="bx bx-movie-play"></i></div>
                        <h4 class="mb-2">Belum Ada Video Galeri</h4>
                        <p class="text-muted mb-0">Video yang dipublikasikan melalui berita atau galeri video akan tampil di halaman ini.</p>
                    </div>
                @else
                    @if ($categories->isNotEmpty())
                        <div class="gv-filters mb-4">
                            <button type="button" class="gv-filter-btn active" data-cat="all">Semua ({{ $items->count() }})</button>
                            @foreach ($categories as $cat)
                                <button type="button" class="gv-filter-btn" data-cat="{{ \Illuminate\Support\Str::slug($cat) }}">
                                    {{ $cat }} ({{ $items->where('kategori', $cat)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        @foreach ($items as $video)
                            @php $catSlug = \Illuminate\Support\Str::slug($video['kategori'] ?: 'umum'); @endphp
                            <div class="col-md-6 mb-4 gv-col" data-cat="{{ $catSlug }}">
                                <article class="gv-card h-100">
                                    <div class="ratio ratio-16x9 gv-player">
                                        <iframe src="{{ $video['player_url'] }}" title="{{ $video['judul'] }}" allowfullscreen loading="lazy"></iframe>
                                    </div>
                                    <div class="gv-card-body">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                            @if (!empty($video['kategori']))
                                                <span class="gv-cat-pill"><i class="bx bx-purchase-tag-alt"></i> {{ $video['kategori'] }}</span>
                                            @endif
                                            @if (!empty($video['tanggal']))
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($video['tanggal'])->translatedFormat('d M Y') }}</small>
                                            @endif
                                        </div>
                                        <h3 class="gv-card-title mb-0">{{ $video['judul'] }}</h3>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="info-box gv-side-box mb-4">
                    <div class="gv-side-head">
                        <span class="gv-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>
                    <div class="gv-news-list">
                        @foreach ($berita as $item)
                            <div class="gv-news-item">
                                <img class="gv-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="gv-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="gv-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="gv-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box gv-side-box">
                    <h3 class="font-weight-bold mb-3 gv-events-title">Events Sekolah</h3>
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
    .gv-empty-box, .gv-side-box { height: auto !important; text-align: left !important; }
    .gv-empty-box { text-align: center !important; }
    .gv-empty-icon { width: 68px; height: 68px; margin: 0 auto; border-radius: 50%; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 32px; }
    .gv-header-card { display: flex; align-items: center; gap: 18px; background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%); border: 1px solid var(--site-accent-tint-strong, #fde2d2); border-radius: 16px; padding: 20px 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
    .gv-header-icon { width: 68px; height: 68px; border-radius: 16px; background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12)); color: var(--site-accent-contrast, #fff); display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; box-shadow: 0 8px 18px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.24); }
    .gv-kicker { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.7px; color: var(--site-accent-ink, #e64d12); background: var(--site-accent-tint, #fff0e8); padding: 3px 10px; border-radius: 20px; margin-bottom: 5px; }
    .gv-title { font-size: 22px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
    .gv-sub { font-size: 14px; color: #4b5563; line-height: 1.5; }
    .gv-count-pill { display: inline-block; margin-left: 6px; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ffefe7; color: var(--site-accent-ink, #d9480f); }
    .gv-filters { display: flex; flex-wrap: wrap; gap: 8px; }
    .gv-filter-btn { border: 1px solid #e2e8f0; background: #fff; color: #475569; border-radius: 30px; padding: 6px 16px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.18s; }
    .gv-filter-btn:hover { border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-ink, #e64d12); }
    .gv-filter-btn.active { background: var(--site-accent-light, #ff6b2c); border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-contrast, #fff); box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25); }
    .gv-card { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--site-border-soft, #efe4dc); border-radius: 16px; overflow: hidden; box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05); }
    .gv-player { background: #0f172a; }
    .gv-player iframe { border: 0; }
    .gv-card-body { padding: 16px 18px; }
    .gv-cat-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; background: var(--site-accent-tint, #fff3ec); color: var(--site-accent-ink, #d9480f); font-size: 11.5px; font-weight: 700; }
    .gv-card-title { font-size: 16.5px; font-weight: 700; color: #1f2937; margin: 0 0 6px; line-height: 1.35; }
    .gv-side-box { padding: 22px !important; }
    .gv-side-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .gv-side-icon { width: 42px; height: 42px; border-radius: 12px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .gv-side-head h3, .gv-events-title { margin: 0 !important; font-size: 18px !important; font-weight: 700 !important; color: #2f2420 !important; }
    .gv-news-list { display: flex; flex-direction: column; gap: 14px; }
    .gv-news-item { display: flex; align-items: center; gap: 12px; }
    .gv-news-thumb { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .gv-news-body { min-width: 0; flex: 1; }
    .gv-news-link { display: block; font-size: 14px; font-weight: 600; color: var(--site-accent-ink, #e64d12); line-height: 1.35; text-decoration: none; margin-bottom: 2px; }
    .gv-news-date { font-size: 12.5px; color: #6b7280; }
    @media (max-width: 767.98px) { .gv-header-card { flex-direction: column; text-align: center; padding: 18px; } }
</style>
@endpush

@push('js')
<script>
    (function () {
        var btns = document.querySelectorAll('.gv-filter-btn[data-cat]');
        var cols = document.querySelectorAll('.gv-col[data-cat]');
        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-cat');
                btns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                cols.forEach(function (col) {
                    col.style.display = (target === 'all' || col.getAttribute('data-cat') === target) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
