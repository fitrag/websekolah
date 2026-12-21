@extends('components.layouts.app')
@section('title', $cfg['label'])
@section('content')

@php
    $iconMap = [
        'kalender'       => 'bx bx-calendar',
        'kelas-industri' => 'bx bx-building',
        'lsp'            => 'bx bx-medal',
        'spektrum'       => 'bx bx-book',
        'tefa'           => 'bx bx-layer',
    ];
    $pageIcon = $iconMap[$kategori] ?? 'bx bx-collection';
@endphp

<section id="kurikulum-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>{{ $cfg['label'] }}</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                        Beranda
                    </a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)" class="hover:text-white-600 transition duration-300">
                        Kurikulum &amp; Sarpras
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ route($cfg['slug']) }}" class="hover:text-white-600 transition duration-300">
                        {{ $cfg['label'] }}
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="kr-header-card mb-4">
            <div class="kr-header-icon">
                <i class="{{ $pageIcon }}"></i>
            </div>
            <div>
                <span class="kr-kicker">KURIKULUM &amp; SARPRAS</span>
                <h2 class="kr-title">{{ $cfg['label'] }} {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                <p class="kr-sub mb-0">
                    {{ $cfg['intro'] }}
                    <span class="kr-count-pill">{{ $items->count() }} Data</span>
                </p>
            </div>
        </div>

        @if ($items->isEmpty())
            <div class="info-box kr-empty-box text-center py-5">
                <div class="kr-empty-icon mb-3"><i class="bx bx-file-blank"></i></div>
                <h4 class="mb-2">Belum Ada Data {{ $cfg['label'] }}</h4>
                <p class="text-muted mb-0">Data yang dipublikasikan melalui admin akan tampil di halaman ini.</p>
            </div>
        @else
            <div class="row">
                @foreach ($items as $item)
                    @php
                        $desc = (string) $item->deskripsi;
                        $descHasHtml = $desc !== strip_tags($desc);
                    @endphp
                    <div class="col-lg-6 mb-4">
                        <article class="kr-card h-100">
                            @if ($item->image_url)
                                <a href="{{ $item->image_url }}" rel="noopener" class="kr-cover-link kr-lightbox-open"
                                   data-image-url="{{ $item->image_url }}"
                                   data-image-title="{{ $item->judul }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->judul }}" class="kr-cover-img" loading="lazy">
                                </a>
                            @endif
                            <div class="kr-card-body">
                                <div class="kr-card-meta">
                                    <span class="kr-badge"><i class="{{ $pageIcon }}"></i> {{ $cfg['label'] }}</span>
                                    @if ($item->tanggal)
                                        <span class="kr-date"><i class="bx bx-calendar"></i> {{ $item->tanggal->format('d M Y') }}</span>
                                    @endif
                                </div>
                                <h3 class="kr-card-title">{{ $item->judul }}</h3>
                                @if ($item->subjudul)
                                    <div class="kr-card-subjudul">{{ $item->subjudul }}</div>
                                @endif
                                @if (filled($item->deskripsi))
                                    <div class="kr-desc">{!! $descHasHtml ? $desc : nl2br(e($desc)) !!}</div>
                                @endif
                                @if ($item->pdf_url)
                                    <a href="{{ $item->pdf_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-orange mt-auto align-self-start">
                                        <i class="bx bxs-file-pdf"></i> Buka / Unduh PDF
                                    </a>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Modal preview gambar --}}
<div id="krLightbox" class="kr-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Preview gambar">
    <div class="kr-lightbox-dialog">
        <div class="kr-lightbox-head">
            <span id="krLightboxTitle" class="kr-lightbox-title"></span>
            <button type="button" id="krLightboxClose" class="kr-lightbox-close" aria-label="Tutup">&times;</button>
        </div>
        <img id="krLightboxImg" src="" alt="" class="kr-lightbox-img">
    </div>
</div>

@endsection

@push('css')
<style>
    .kr-empty-box {
        height: auto !important;
        text-align: center !important;
    }

    .kr-empty-icon {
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

    .kr-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .kr-header-icon {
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

    .kr-kicker {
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

    .kr-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .kr-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .kr-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .kr-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kr-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(60, 35, 20, 0.1);
    }

    .kr-cover-link {
        display: block;
        height: 220px;
        background: #f8fafc;
        overflow: hidden;
    }

    .kr-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .kr-card:hover .kr-cover-img {
        transform: scale(1.04);
    }

    .kr-card-body {
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .kr-card-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .kr-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        background: var(--site-accent-tint, #fff3ec);
        color: var(--site-accent-ink, #d9480f);
        font-size: 11.5px;
        font-weight: 600;
    }

    .kr-date {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12.5px;
        color: #6b7280;
    }

    .kr-card-title {
        font-size: 19px;
        font-weight: 700;
        line-height: 1.35;
        color: #1f2937;
        margin: 0 0 6px;
    }

    .kr-card-subjudul {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        margin-bottom: 10px;
    }

    .kr-desc {
        font-size: 14.5px;
        line-height: 1.75;
        color: #4b5563;
        margin-bottom: 14px;
        word-break: break-word;
    }

    .kr-desc p { margin: 0 0 10px; }
    .kr-desc p:last-child { margin-bottom: 0; }
    .kr-desc ul,
    .kr-desc ol { padding-left: 22px; margin: 0 0 10px; }
    .kr-desc li { margin-bottom: 4px; }
    .kr-desc a { color: var(--site-accent-ink, #e64d12); text-decoration: underline; }
    .kr-desc img { max-width: 100%; height: auto; border-radius: 10px; margin: 6px 0; }
    .kr-desc h1,
    .kr-desc h2,
    .kr-desc h3,
    .kr-desc h4,
    .kr-desc h5,
    .kr-desc h6 { color: #1f2937; font-weight: 700; line-height: 1.4; margin: 12px 0 8px; }
    .kr-desc blockquote { margin: 10px 0; padding: 8px 14px; border-left: 4px solid var(--site-accent-lighter, #ffb08a); background: var(--site-accent-tint-2, #fff7f2); border-radius: 0 8px 8px 0; }
    .kr-desc table { width: 100%; border-collapse: collapse; margin: 8px 0 12px; }
    .kr-desc table th,
    .kr-desc table td { border: 1px solid #e5e7eb; padding: 6px 10px; text-align: left; }

    .kr-lightbox {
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

    .kr-lightbox.is-open { display: flex; }

    .kr-lightbox-dialog {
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

    .kr-lightbox-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid #eef1f6;
    }

    .kr-lightbox-title {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kr-lightbox-close {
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

    .kr-lightbox-close:hover { background: #ffe8ec; color: #c62828; }

    .kr-lightbox-img {
        display: block;
        width: 100%;
        max-height: calc(92vh - 60px);
        object-fit: contain;
        background: #0f172a;
    }

    @media (max-width: 767.98px) {
        .kr-header-card {
            flex-direction: column;
            text-align: center;
            padding: 18px;
        }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var box = document.getElementById('krLightbox');
        if (!box) return;
        var img = document.getElementById('krLightboxImg');
        var title = document.getElementById('krLightboxTitle');
        var closeBtn = document.getElementById('krLightboxClose');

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

        document.querySelectorAll('.kr-lightbox-open').forEach(function (link) {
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
