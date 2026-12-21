@extends('components.layouts.app')
@section('title', 'Akreditasi dan Penghargaan')
@section('content')

<section id="akreditasi-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Akreditasi dan Penghargaan</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                        Beranda
                    </a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)" class="hover:text-white-600 transition duration-300">
                        Profil
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('akreditasi') }}" class="hover:text-white-600 transition duration-300">
                        Akreditasi dan Penghargaan
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Konten Utama --}}
            <div class="col-lg-8 mb-4">
                @php
                    $items = $akreditasiItems ?? collect();
                    $akredCount = $items->where('kategori', 'akreditasi')->count();
                    $awardCount = $items->where('kategori', 'penghargaan')->count();
                    $utama = $items->where('kategori', 'akreditasi')->first();
                @endphp

                {{-- Ringkasan Status Akreditasi --}}
                <div class="akr-summary mb-4">
                    <div class="akr-summary-badge">
                        <span class="akr-grade">{{ $utama?->peringkat ?: ($pengaturan->akreditasi ?: 'A') }}</span>
                        <small>Peringkat</small>
                    </div>
                    <div class="akr-summary-body">
                        <span class="akr-kicker">PENJAMINAN MUTU SEKOLAH</span>
                        <h2 class="akr-heading">Akreditasi &amp; Penghargaan</h2>
                        <p class="akr-lead mb-2">
                            Rekam jejak mutu akademik, sertifikasi akreditasi resmi, serta penghargaan yang diraih {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}.
                        </p>
                        <div class="akr-stats">
                            <span><strong>{{ $akredCount }}</strong> Akreditasi</span>
                            <span><strong>{{ $awardCount }}</strong> Penghargaan</span>
                        </div>
                    </div>
                </div>

                @if ($items->isEmpty())
                    <div class="info-box text-center py-5">
                        <p class="text-muted mb-0">Data akreditasi dan penghargaan belum tersedia.</p>
                    </div>
                @else
                    {{-- Filter Kategori --}}
                    @if ($akredCount > 0 && $awardCount > 0)
                        <div class="akr-filters mb-4" role="tablist">
                            <button type="button" class="akr-filter-btn active" data-filter="all">
                                Semua ({{ $items->count() }})
                            </button>
                            <button type="button" class="akr-filter-btn" data-filter="akreditasi">
                                Akreditasi ({{ $akredCount }})
                            </button>
                            <button type="button" class="akr-filter-btn" data-filter="penghargaan">
                                Penghargaan ({{ $awardCount }})
                            </button>
                        </div>
                    @endif

                    {{-- Daftar Kartu Akreditasi & Penghargaan --}}
                    <div class="akr-list">
                        @foreach ($items as $item)
                            <article class="akr-card akr-card-{{ $item->kategori }}" data-category="{{ $item->kategori }}">
                                <div class="akr-card-top">
                                    <div class="akr-badges">
                                        <span class="akr-cat akr-cat-{{ $item->kategori }}">
                                            {{ $item->kategori_label }}
                                        </span>
                                        @if ($item->peringkat)
                                            <span class="akr-peringkat">Peringkat: {{ $item->peringkat }}</span>
                                        @endif
                                        @if ($item->nilai)
                                            <span class="akr-nilai">Nilai {{ $item->nilai }}</span>
                                        @endif
                                    </div>
                                    @if ($item->tahun)
                                        <span class="akr-year">{{ $item->tahun }}</span>
                                    @endif
                                </div>

                                <div class="akr-card-content {{ $item->gambar_url ? 'has-media' : '' }}">
                                    <div class="akr-card-text">
                                        <h3 class="akr-card-title">{{ $item->judul }}</h3>

                                        @if ($item->lembaga || $item->nomor_sk || $item->masa_berlaku)
                                            <ul class="akr-meta">
                                                @if ($item->lembaga)
                                                    <li><strong>Lembaga:</strong> {{ $item->lembaga }}</li>
                                                @endif
                                                @if ($item->nomor_sk)
                                                    <li><strong>No. SK / Sertifikat:</strong> {{ $item->nomor_sk }}</li>
                                                @endif
                                                @if ($item->masa_berlaku)
                                                    <li><strong>Masa Berlaku:</strong> {{ $item->masa_berlaku }}</li>
                                                @endif
                                            </ul>
                                        @endif

                                        @if ($item->deskripsi)
                                            <p class="akr-desc">{!! nl2br(e($item->deskripsi)) !!}</p>
                                        @endif
                                    </div>

                                    @if ($item->gambar_url)
                                        <button type="button" class="akr-cert-btn"
                                                data-akr-preview="{{ $item->gambar_url }}"
                                                data-akr-title="{{ $item->judul }}"
                                                title="Klik untuk memperbesar sertifikat">
                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}">
                                            <span>Perbesar Sertifikat</span>
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="mb-4">
                    <div class="info-box akr-sidebar-box">
                        <div class="akr-side-head">
                            <span class="akr-side-icon"><i class="bx bx-link"></i></span>
                            <h3 class="mb-0">Update Berita</h3>
                        </div>

                        <div class="akr-news-list">
                            @foreach($berita as $item)
                                <div class="akr-news-item">
                                    <img class="akr-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                    <div class="akr-news-body">
                                        <a href="{{ url('show/' . $item->id) }}" class="akr-news-link">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 42) }}
                                        </a>
                                        <span class="akr-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="info-box akr-sidebar-box mt-2">
                    <h3 class="font-weight-bold mb-3">Events Sekolah</h3>
                    @foreach($events as $event)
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

{{-- Lightbox Preview Sertifikat --}}
<div id="akrLightbox" class="akr-lightbox" hidden>
    <div class="akr-lightbox-backdrop" data-akr-close></div>
    <div class="akr-lightbox-dialog" role="dialog" aria-modal="true" aria-labelledby="akrLightboxTitle">
        <div class="akr-lightbox-head">
            <h5 id="akrLightboxTitle" class="mb-0">Sertifikat</h5>
            <button type="button" class="akr-lightbox-close" data-akr-close aria-label="Tutup">&times;</button>
        </div>
        <div class="akr-lightbox-body">
            <img id="akrLightboxImg" src="" alt="">
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .akr-summary {
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 70%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .akr-summary-badge {
        flex-shrink: 0;
        width: 96px;
        height: 96px;
        border-radius: 18px;
        background: linear-gradient(145deg, var(--site-accent-light, #ff6b2c), var(--site-accent-dark, #e64d12));
        color: var(--site-accent-contrast, #fff);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 8px;
        box-shadow: 0 8px 20px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.25);
    }

    .akr-summary-badge .akr-grade {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.05;
        word-break: break-word;
    }

    .akr-summary-badge small {
        font-size: 11px;
        opacity: 0.9;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .akr-kicker {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        color: var(--site-accent-ink, #e64d12);
        background: var(--site-accent-tint, #fff0e8);
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 6px;
    }

    .akr-heading {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 6px;
    }

    .akr-lead {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.55;
    }

    .akr-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 13px;
        color: #374151;
    }

    .akr-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .akr-filter-btn {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        border-radius: 30px;
        padding: 7px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.18s;
    }

    .akr-filter-btn:hover {
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-ink, #e64d12);
    }

    .akr-filter-btn.active {
        background: var(--site-accent-light, #ff6b2c);
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-contrast, #fff);
        box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25);
    }

    .akr-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .akr-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-left: 5px solid #0d9488;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .akr-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }

    .akr-card-penghargaan {
        border-left-color: #f59e0b;
    }

    .akr-card-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .akr-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .akr-cat {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .akr-cat-akreditasi { background: #e6f7f5; color: #0f766e; }
    .akr-cat-penghargaan { background: #fef3c7; color: #b45309; }

    .akr-peringkat {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .akr-nilai {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
    }

    .akr-year {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 2px 10px;
    }

    .akr-card-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .akr-card-content.has-media {
        flex-direction: row;
        align-items: flex-start;
        justify-content: space-between;
    }

    .akr-card-text {
        flex: 1;
        min-width: 0;
    }

    .akr-card-title {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 10px;
        line-height: 1.35;
    }

    .akr-meta {
        list-style: none;
        padding: 0;
        margin: 0 0 10px;
        font-size: 13.5px;
        color: #4b5563;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .akr-desc {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.6;
        margin: 0;
    }

    .akr-cert-btn {
        flex-shrink: 0;
        width: 175px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 6px;
        background: #f8fafc;
        cursor: pointer;
        text-align: center;
        transition: 0.18s;
    }

    .akr-cert-btn:hover {
        border-color: var(--site-accent-light, #ff6b2c);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    }

    .akr-cert-btn img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 6px;
        display: block;
    }

    .akr-cert-btn span {
        display: block;
        margin-top: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
    }

    /* Sidebar rapi */
    .akr-sidebar-box {
        text-align: left !important;
        padding: 20px !important;
    }

    .akr-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .akr-side-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff6b2c);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .akr-side-head h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .akr-news-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .akr-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .akr-news-thumb {
        width: 58px;
        height: 58px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .akr-news-body {
        min-width: 0;
        flex: 1;
    }

    .akr-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        margin-bottom: 2px;
    }

    .akr-news-date {
        font-size: 12px;
        color: #6b7280;
    }

    /* Lightbox */
    .akr-lightbox[hidden] { display: none; }
    .akr-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .akr-lightbox-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
    }

    .akr-lightbox-dialog {
        position: relative;
        z-index: 2;
        background: #fff;
        border-radius: 14px;
        max-width: 860px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
    }

    .akr-lightbox-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .akr-lightbox-close {
        border: 0;
        background: transparent;
        font-size: 26px;
        line-height: 1;
        color: #4b5563;
        cursor: pointer;
    }

    .akr-lightbox-body {
        padding: 16px;
        overflow: auto;
        text-align: center;
        background: #f8fafc;
    }

    .akr-lightbox-body img {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 8px;
    }

    @media (max-width: 767.98px) {
        .akr-summary {
            flex-direction: column;
            text-align: center;
            padding: 18px;
        }

        .akr-stats {
            justify-content: center;
        }

        .akr-card-content.has-media {
            flex-direction: column;
        }

        .akr-cert-btn {
            width: 100%;
        }

        .akr-cert-btn img {
            height: 180px;
            object-fit: contain;
            background: #fff;
        }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var buttons = document.querySelectorAll('.akr-filter-btn');
        var cards = document.querySelectorAll('.akr-card[data-category]');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-filter');
                buttons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                cards.forEach(function (card) {
                    card.style.display = (target === 'all' || card.getAttribute('data-category') === target) ? '' : 'none';
                });
            });
        });

        var box = document.getElementById('akrLightbox');
        var img = document.getElementById('akrLightboxImg');
        var title = document.getElementById('akrLightboxTitle');
        if (!box) return;

        document.querySelectorAll('[data-akr-preview]').forEach(function (el) {
            el.addEventListener('click', function () {
                img.src = el.getAttribute('data-akr-preview');
                img.alt = el.getAttribute('data-akr-title') || 'Sertifikat';
                title.textContent = img.alt;
                box.hidden = false;
            });
        });

        box.querySelectorAll('[data-akr-close]').forEach(function (el) {
            el.addEventListener('click', function () { box.hidden = true; });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !box.hidden) box.hidden = true;
        });
    })();
</script>
@endpush
