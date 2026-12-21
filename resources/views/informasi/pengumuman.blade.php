@extends('components.layouts.app')
@section('title', 'Pengumuman')
@section('content')

<section id="pengumuman-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Pengumuman</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                        Beranda
                    </a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)" class="hover:text-white-600 transition duration-300">
                        Informasi
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('pengumuman') }}" class="hover:text-white-600 transition duration-300">
                        Pengumuman
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Daftar Pengumuman --}}
            <div class="col-lg-8 mb-4">
                <div class="pnm-header-card mb-4">
                    <div class="pnm-header-icon">
                        <i class="bx bxs-megaphone"></i>
                    </div>
                    <div>
                        <span class="pnm-kicker">INFORMASI SEKOLAH</span>
                        <h2 class="pnm-title">Pengumuman {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="pnm-sub mb-0">
                            Informasi dan pengumuman resmi terbaru dari sekolah.
                            <span class="pnm-count-pill">{{ $pengumumans->count() }} Pengumuman</span>
                        </p>
                    </div>
                </div>

                @if ($pengumumans->isEmpty())
                    <div class="info-box pnm-empty-box text-center py-5">
                        <div class="pnm-empty-icon mb-3"><i class="bx bx-file-blank"></i></div>
                        <h4 class="mb-2">Belum Ada Pengumuman</h4>
                        <p class="text-muted mb-0">Pengumuman yang dipublikasikan melalui admin akan tampil di halaman ini.</p>
                    </div>
                @else
                    @foreach ($pengumumans as $item)
                        @php
                            $files = $item->files_list;
                            $images = array_values(array_filter($files, fn ($f) => \App\Models\PengumumanSekolah::isImage($f)));
                            $pdfs = array_values(array_filter($files, fn ($f) => strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf'));
                        @endphp
                        <article class="pnm-announce mb-4">
                            <div class="pnm-announce-head">
                                <span class="pnm-badge"><i class="bx bx-bullhorn"></i> Pengumuman</span>
                                <span class="pnm-announce-date">
                                    <i class="bx bx-calendar"></i>
                                    {{ $item->tanggal ? $item->tanggal->format('d M Y') : $item->created_at?->format('d M Y') }}
                                </span>
                            </div>

                            <h3 class="pnm-announce-title">{{ $item->judul }}</h3>

                            @if (filled($item->deskripsi))
                                @php
                                    $desc = (string) $item->deskripsi;
                                    $descHasHtml = $desc !== strip_tags($desc);
                                @endphp
                                <div class="pnm-announce-desc">{!! $descHasHtml ? $desc : nl2br(e($desc)) !!}</div>
                            @endif

                            @if (count($images))
                                <div class="pnm-gallery">
                                    @foreach ($images as $img)
                                        <a href="{{ $item->getFileUrl($img) }}" rel="noopener" class="pnm-gallery-item pnm-gallery-open"
                                           data-image-url="{{ $item->getFileUrl($img) }}"
                                           data-image-title="{{ $item->judul }}">
                                            <img src="{{ $item->getFileUrl($img) }}" alt="{{ $item->judul }} - Gambar {{ $loop->iteration }}" loading="lazy">
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            @if (count($pdfs))
                                <div class="pnm-pdf-list">
                                    @foreach ($pdfs as $pdf)
                                        @php $pdfUrl = $item->getFileUrl($pdf); @endphp
                                        <div class="pnm-pdf-item">
                                            <button type="button" class="pnm-pdf-open" title="Preview {{ $pdf }}" aria-label="Preview {{ $pdf }}"
                                                    data-pdf-preview data-pdf-url="{{ $pdfUrl }}" data-pdf-title="{{ $pdf }}">
                                                <span class="pnm-pdf-icon"><i class="bx bxs-file-pdf"></i></span>
                                                <span class="pnm-pdf-info">
                                                    <span class="pnm-pdf-name">Lampiran PDF {{ $loop->iteration }}</span>
                                                    <span class="pnm-pdf-file">{{ $pdf }}</span>
                                                </span>
                                            </button>
                                            <a href="{{ $pdfUrl }}" download="{{ $pdf }}" class="pnm-pdf-download" title="Download {{ $pdf }}" aria-label="Download {{ $pdf }}">
                                                <i class="bx bx-download"></i> <span>Unduh</span>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                @endif
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="info-box pnm-side-box mb-4">
                    <div class="pnm-side-head">
                        <span class="pnm-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>

                    <div class="pnm-news-list">
                        @foreach ($berita as $item)
                            <div class="pnm-news-item">
                                <img class="pnm-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="pnm-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="pnm-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="pnm-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box pnm-side-box">
                    <h3 class="font-weight-bold mb-3 pnm-events-title">Events Sekolah</h3>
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

{{-- Modal preview gambar pengumuman --}}
<div id="pnmLightbox" class="pnm-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Preview gambar">
    <div class="pnm-lightbox-dialog">
        <div class="pnm-lightbox-head">
            <span id="pnmLightboxTitle" class="pnm-lightbox-title"></span>
            <button type="button" id="pnmLightboxClose" class="pnm-lightbox-close" aria-label="Tutup">&times;</button>
        </div>
        <img id="pnmLightboxImg" src="" alt="" class="pnm-lightbox-img">
    </div>
</div>

<x-pdf-preview-modal />

@endsection

@push('css')
<style>
    .pnm-empty-box,
    .pnm-side-box {
        height: auto !important;
        text-align: left !important;
    }

    .pnm-empty-box {
        text-align: center !important;
    }

    .pnm-empty-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto;
        border-radius: 50%;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
    }

    .pnm-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .pnm-header-icon {
        width: 68px;
        height: 68px;
        border-radius: 16px;
        background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12));
        color: var(--site-accent-contrast, #fff);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        flex-shrink: 0;
        box-shadow: 0 8px 18px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.24);
    }

    .pnm-kicker {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.7px;
        color: var(--site-accent-ink, #e64d12);
        background: var(--site-accent-tint, #fff0e8);
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 5px;
    }

    .pnm-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .pnm-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .pnm-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .pnm-announce {
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: box-shadow 0.2s ease;
    }

    .pnm-announce:hover {
        box-shadow: 0 14px 28px rgba(60, 35, 20, 0.09);
    }

    .pnm-announce-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .pnm-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 11px;
        border-radius: 20px;
        background: var(--site-accent-tint, #fff3ec);
        color: var(--site-accent-ink, #d9480f);
        font-size: 11.5px;
        font-weight: 600;
    }

    .pnm-announce-date {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12.5px;
        color: #6b7280;
    }

    .pnm-announce-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.35;
        color: #1f2937;
        margin: 0 0 10px;
    }

    .pnm-announce-desc {
        font-size: 14.5px;
        line-height: 1.75;
        color: #4b5563;
        margin-bottom: 14px;
        word-break: break-word;
    }

    .pnm-announce-desc p {
        margin: 0 0 10px;
    }

    .pnm-announce-desc p:last-child {
        margin-bottom: 0;
    }

    .pnm-announce-desc h1,
    .pnm-announce-desc h2,
    .pnm-announce-desc h3,
    .pnm-announce-desc h4,
    .pnm-announce-desc h5,
    .pnm-announce-desc h6 {
        color: #1f2937;
        font-weight: 700;
        line-height: 1.4;
        margin: 12px 0 8px;
    }

    .pnm-announce-desc ul,
    .pnm-announce-desc ol {
        padding-left: 22px;
        margin: 0 0 10px;
    }

    .pnm-announce-desc li {
        margin-bottom: 4px;
    }

    .pnm-announce-desc a {
        color: var(--site-accent-ink, #e64d12);
        text-decoration: underline;
    }

    .pnm-announce-desc img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 6px 0;
    }

    .pnm-announce-desc blockquote {
        margin: 10px 0;
        padding: 8px 14px;
        border-left: 4px solid var(--site-accent-lighter, #ffb08a);
        background: var(--site-accent-tint-2, #fff7f2);
        border-radius: 0 8px 8px 0;
    }

    .pnm-announce-desc table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0 12px;
    }

    .pnm-announce-desc table th,
    .pnm-announce-desc table td {
        border: 1px solid #e5e7eb;
        padding: 6px 10px;
        text-align: left;
    }

    .pnm-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .pnm-gallery-item {
        display: block;
        height: 140px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--site-border-soft, #f0e6df);
        background: #f8fafc;
        box-shadow: 0 4px 12px rgba(60, 35, 20, 0.06);
    }

    .pnm-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .pnm-gallery-item:hover img {
        transform: scale(1.05);
    }

    .pnm-lightbox {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(2px);
    }

    .pnm-lightbox.is-open {
        display: flex;
    }

    .pnm-lightbox-dialog {
        width: 100%;
        max-width: 960px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    }

    .pnm-lightbox-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid #eef1f6;
    }

    .pnm-lightbox-title {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pnm-lightbox-close {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 50%;
        background: #f1f4f9;
        color: #4b5563;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .pnm-lightbox-close:hover {
        background: #ffe8ec;
        color: #c62828;
    }

    .pnm-lightbox-img {
        display: block;
        width: 100%;
        max-height: calc(92vh - 60px);
        object-fit: contain;
        background: #0f172a;
    }

    .pnm-pdf-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .pnm-pdf-item {
        display: flex;
        align-items: stretch;
        border: 1px solid #f6d7d7;
        border-radius: 12px;
        background: #fff8f8;
        overflow: hidden;
        transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pnm-pdf-item:hover {
        background: #fff0f0;
        border-color: #efb6b6;
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.08);
    }

    .pnm-pdf-open {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border: 0;
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .pnm-pdf-open:focus-visible,
    .pnm-pdf-download:focus-visible {
        outline: 2px solid #ef9a9a;
        outline-offset: -2px;
    }

    .pnm-pdf-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #ffe3e3;
        color: #d32f2f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .pnm-pdf-info {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        line-height: 1.35;
    }

    .pnm-pdf-name {
        font-size: 14px;
        font-weight: 600;
        color: #7f1d1d;
    }

    .pnm-pdf-file {
        font-size: 11.5px;
        color: #9ca3af;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pnm-pdf-download {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 16px;
        border-left: 1px solid #f6d7d7;
        background: #fff6f6;
        color: #d32f2f;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .pnm-pdf-download:hover {
        background: #d32f2f;
        border-left-color: #d32f2f;
        color: #fff;
        text-decoration: none;
    }

    .pnm-pdf-download i {
        font-size: 15px;
        line-height: 1;
    }

    .pnm-side-box {
        padding: 22px !important;
    }

    .pnm-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .pnm-side-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .pnm-side-head h3,
    .pnm-events-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #2f2420 !important;
    }

    .pnm-news-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pnm-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pnm-news-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .pnm-news-body {
        min-width: 0;
        flex: 1;
    }

    .pnm-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .pnm-news-link:hover {
        color: var(--site-accent-ink, #ff5821);
        text-decoration: underline;
    }

    .pnm-news-date {
        font-size: 12.5px;
        color: #6b7280;
    }

    @media (max-width: 767.98px) {
        .pnm-header-card {
            flex-direction: column;
            text-align: center;
            padding: 18px;
        }

        .pnm-announce {
            padding: 18px;
        }

        .pnm-pdf-download {
            padding: 0 12px;
        }

        .pnm-pdf-download span {
            display: none;
        }

        .pnm-pdf-download i {
            font-size: 18px;
        }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var box = document.getElementById('pnmLightbox');
        if (!box) return;
        var img = document.getElementById('pnmLightboxImg');
        var title = document.getElementById('pnmLightboxTitle');
        var closeBtn = document.getElementById('pnmLightboxClose');

        function open(src, text) {
            img.src = src;
            img.alt = text || 'Preview gambar';
            title.textContent = text || '';
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
            img.src = '';
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.pnm-gallery-open').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                open(link.getAttribute('data-image-url'), link.getAttribute('data-image-title'));
            });
        });

        closeBtn.addEventListener('click', close);
        box.addEventListener('click', function (e) {
            if (e.target === box) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && box.classList.contains('is-open')) close();
        });
    })();
</script>
@endpush
