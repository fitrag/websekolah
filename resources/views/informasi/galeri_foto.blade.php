@extends('components.layouts.app')
@section('title', 'Galeri Foto')
@section('content')

<section id="galeri-foto-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Galeri Foto</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)">Informasi</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('galeri_foto') }}">Galeri Foto</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            <div class="col-lg-8 mb-4">
                @php
                    $items = $photos ?? collect();
                    $categories = $items->pluck('kategori')->filter()->unique()->values();
                @endphp

                <div class="gf-header-card mb-4">
                    <div class="gf-header-icon"><i class="bx bx-images"></i></div>
                    <div>
                        <span class="gf-kicker">DOKUMENTASI KEGIATAN</span>
                        <h2 class="gf-title">Galeri Foto {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="gf-sub mb-0">
                            Kumpulan foto dokumentasi sekolah sesuai topik terkait. Klik foto untuk memperbesar.
                            <span class="gf-count-pill">{{ $items->count() }} Foto</span>
                        </p>
                    </div>
                </div>

                @if ($items->isEmpty())
                    <div class="info-box gf-empty-box text-center py-5">
                        <div class="gf-empty-icon mb-3"><i class="bx bx-image-alt"></i></div>
                        <h4 class="mb-2">Belum Ada Foto Dokumentasi</h4>
                        <p class="text-muted mb-0">Foto yang dipublikasikan akan tampil di galeri ini.</p>
                    </div>
                @else
                    @if ($categories->isNotEmpty())
                        <div class="gf-filters mb-4">
                            <button type="button" class="gf-filter-btn active" data-cat="all">Semua ({{ $items->count() }})</button>
                            @foreach ($categories as $cat)
                                <button type="button" class="gf-filter-btn" data-cat="{{ \Illuminate\Support\Str::slug($cat) }}">
                                    {{ $cat }} ({{ $items->where('kategori', $cat)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row g-3">
                        @foreach ($items as $photo)
                            @php
                                $catSlug = \Illuminate\Support\Str::slug($photo['kategori'] ?: 'umum');
                                $ext = pathinfo(parse_url($photo['url'], PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'jpg';
                                $dlName = (\Illuminate\Support\Str::slug(($photo['kategori'] ?: 'galeri') . '-' . ($photo['judul'] ?: 'foto')) ?: 'galeri-smkn1sepa') . '.' . $ext;
                            @endphp
                            <div class="col-6 col-md-4 gf-col" data-cat="{{ $catSlug }}">
                                <a href="{{ $photo['url'] }}" data-gall="galeriSekolah"
                                   data-filename="{{ $dlName }}"
                                   title="{{ $photo['kategori'] }} — {{ $photo['judul'] }}"
                                   class="gf-lightbox gf-tile">
                                    <img src="{{ $photo['url'] }}" alt="{{ $photo['kategori'] }}" class="gf-tile-img" loading="lazy">
                                    <span class="gf-tile-label">
                                        <i class="bx bx-purchase-tag-alt"></i> {{ $photo['kategori'] }}
                                    </span>
                                    <span class="gf-tile-zoom" aria-hidden="true"><i class="bx bx-zoom-in"></i></span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="info-box gf-side-box mb-4">
                    <div class="gf-side-head">
                        <span class="gf-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>
                    <div class="gf-news-list">
                        @foreach ($berita as $item)
                            <div class="gf-news-item">
                                <img class="gf-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="gf-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="gf-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="gf-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box gf-side-box">
                    <h3 class="font-weight-bold mb-3 gf-events-title">Events Sekolah</h3>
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
    .gf-empty-box, .gf-side-box { height: auto !important; text-align: left !important; }
    .gf-empty-box { text-align: center !important; }
    .gf-empty-icon { width: 68px; height: 68px; margin: 0 auto; border-radius: 50%; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 32px; }
    .gf-header-card { display: flex; align-items: center; gap: 18px; background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%); border: 1px solid var(--site-accent-tint-strong, #fde2d2); border-radius: 16px; padding: 20px 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
    .gf-header-icon { width: 68px; height: 68px; border-radius: 16px; background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12)); color: var(--site-accent-contrast, #fff); display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; box-shadow: 0 8px 18px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.24); }
    .gf-kicker { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.7px; color: var(--site-accent-ink, #e64d12); background: var(--site-accent-tint, #fff0e8); padding: 3px 10px; border-radius: 20px; margin-bottom: 5px; }
    .gf-title { font-size: 22px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
    .gf-sub { font-size: 14px; color: #4b5563; line-height: 1.5; }
    .gf-count-pill { display: inline-block; margin-left: 6px; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ffefe7; color: var(--site-accent-ink, #d9480f); }
    .gf-filters { display: flex; flex-wrap: wrap; gap: 8px; }
    .gf-filter-btn { border: 1px solid #e2e8f0; background: #fff; color: #475569; border-radius: 30px; padding: 6px 16px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.18s; }
    .gf-filter-btn:hover { border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-ink, #e64d12); }
    .gf-filter-btn.active { background: var(--site-accent-light, #ff6b2c); border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-contrast, #fff); box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25); }

    /* Kartu foto murni + label topik */
    .gf-tile {
        position: relative;
        display: block;
        aspect-ratio: 4 / 3;
        border-radius: 14px;
        overflow: hidden;
        background: #f1f5f9;
        border: 1px solid var(--site-border-soft, #efe4dc);
        box-shadow: 0 6px 18px rgba(60, 35, 20, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .gf-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 26px rgba(60, 35, 20, 0.12);
    }
    .gf-tile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease;
    }
    .gf-tile:hover .gf-tile-img {
        transform: scale(1.05);
    }
    .gf-tile-label {
        position: absolute;
        left: 10px;
        bottom: 10px;
        max-width: calc(100% - 54px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(4px);
        color: #fff;
        font-size: 11.5px;
        font-weight: 600;
    }
    .gf-tile-zoom {
        position: absolute;
        right: 10px;
        bottom: 10px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.92);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .gf-tile:hover .gf-tile-zoom {
        opacity: 1;
    }

    .gf-side-box { padding: 22px !important; }
    .gf-side-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .gf-side-icon { width: 42px; height: 42px; border-radius: 12px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .gf-side-head h3, .gf-events-title { margin: 0 !important; font-size: 18px !important; font-weight: 700 !important; color: #2f2420 !important; }
    .gf-news-list { display: flex; flex-direction: column; gap: 14px; }
    .gf-news-item { display: flex; align-items: center; gap: 12px; }
    .gf-news-thumb { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .gf-news-body { min-width: 0; flex: 1; }
    .gf-news-link { display: block; font-size: 14px; font-weight: 600; color: var(--site-accent-ink, #e64d12); line-height: 1.35; text-decoration: none; margin-bottom: 2px; }
    .gf-news-date { font-size: 12.5px; color: #6b7280; }
    @media (max-width: 767.98px) { .gf-header-card { flex-direction: column; text-align: center; padding: 18px; } }

    /* Lightbox stage + tombol download langsung di atas gambar */
    .gf-vbox-stage {
        position: relative;
        display: inline-block;
        max-width: 100%;
        line-height: 0;
    }
    .gf-vbox-stage img.vbox-figlio {
        display: block;
        max-width: 100%;
        max-height: calc(100vh - 110px);
        width: auto;
        height: auto;
        border-radius: 6px;
    }
    .gf-vbox-dl {
        position: absolute;
        right: 14px;
        bottom: 14px;
        z-index: 120;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12));
        color: var(--site-accent-contrast, #ffffff) !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45);
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .gf-vbox-dl:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.55);
        color: #ffffff !important;
    }
    .gf-vbox-dl i {
        font-size: 16px;
        line-height: 1;
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var btns = document.querySelectorAll('.gf-filter-btn[data-cat]');
        var cols = document.querySelectorAll('.gf-col[data-cat]');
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

        function attachLightboxDownload(activeObj) {
            if (!window.jQuery || !activeObj || !activeObj.length) return;
            var $ = window.jQuery;
            var $img = $('.vbox-content').find('img.vbox-figlio').first();
            if (!$img.length) return;

            var href = activeObj.data('href') || activeObj.attr('href') || $img.attr('src') || '';
            var filename = activeObj.attr('data-filename') || href.split('/').pop().split('?')[0] || 'galeri-foto.jpg';

            if (!$img.parent().hasClass('gf-vbox-stage')) {
                $img.wrap('<div class="gf-vbox-stage"></div>');
            }
            var $stage = $img.parent('.gf-vbox-stage');
            $stage.find('.gf-vbox-dl').remove();

            var $btn = $('<a class="gf-vbox-dl" title="Download Gambar"><i class="bx bx-download"></i><span>Download</span></a>');
            $btn.attr('href', href).attr('download', filename);
            $btn.on('mousedown touchstart click', function (e) {
                e.stopPropagation();
            });
            $stage.append($btn);
        }

        if (window.jQuery && jQuery.fn && jQuery.fn.venobox) {
            jQuery(function ($) {
                $('.gf-lightbox').venobox({
                    numeratio: true,
                    infinigall: true,
                    titleattr: 'title',
                    overlayColor: 'rgba(15, 23, 42, 0.90)',
                    cb_content_loaded: function (obj) {
                        attachLightboxDownload(obj);
                    },
                    cb_after_nav: function (obj) {
                        attachLightboxDownload(obj);
                    }
                });
            });
        }
    })();
</script>
@endpush
