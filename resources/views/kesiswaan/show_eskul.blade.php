@extends('components.layouts.app')

@section('title', ($eskul->eks->name ?? 'Kegiatan Ekstrakurikuler'))

@push('css')
<style>
    .eskul-card {
        background: #ffffff;
        border: 1px solid var(--site-border-soft, #f1e6df);
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(60, 35, 20, 0.06);
        margin-bottom: 24px;
    }
    .eskul-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 999px;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.02em;
        margin-bottom: 12px;
    }
    .eskul-title {
        font-size: clamp(1.5rem, 2.4vw, 2rem);
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 12px;
        line-height: 1.25;
    }
    .eskul-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 13.5px;
    }
    .eskul-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .eskul-meta i {
        color: var(--site-accent-ink, #ff5821);
        font-size: 16px;
    }
    .eskul-cover {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 14px;
        overflow: hidden;
        text-align: center;
        margin-bottom: 24px;
    }
    .eskul-cover img {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 460px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .eskul-body {
        color: #334155;
        font-size: 15.5px;
        line-height: 1.8;
        word-break: break-word;
    }
    .eskul-body p {
        margin-bottom: 1rem;
    }
    .eskul-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }
    .eskul-author {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 26px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }
    .eskul-author-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .eskul-author-info img {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--site-accent-tint-strong, #ffe4d6);
    }
    .eskul-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 18px;
    }
    .eskul-section-title i {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .eskul-gallery-thumb {
        display: block;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eef2f7;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
    }
    .eskul-gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
    }
    .eskul-gallery-thumb:hover img {
        transform: scale(1.05);
    }
    .eskul-related-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
        text-decoration: none;
    }
    .eskul-related-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }
    .eskul-related-item img {
        width: 62px;
        height: 62px;
        flex: none;
        border-radius: 10px;
        object-fit: cover;
        background: #f1f5f9;
    }
    .eskul-related-item h6 {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.35;
    }
    .eskul-related-item:hover h6 {
        color: var(--site-accent-ink, #ff5821);
    }
    .eskul-related-item small {
        color: #64748b;
        font-size: 12px;
    }
    .event-card {
        border-left: 4px solid var(--site-accent, #ff5821);
        padding: 10px 12px;
        margin-bottom: 10px;
        background-color: #f8fafc;
        border-radius: 8px;
        transition: background-color 0.2s;
    }
    .event-card:hover {
        background-color: var(--site-accent-tint-2, #fff6f1);
    }
    @media (max-width: 575.98px) {
        .eskul-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<section id="deatilberita" class="pb-5">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Kegiatan Ekstrakurikuler</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}" class="hover:text-white-600 transition duration-300">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('/eskul') }}" class="hover:text-white-600 transition duration-300">Ekstrakurikuler</a>
                    <span class="mx-2">/</span>
                    <span>{{ $eskul->eks->name ?? 'Detail' }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row g-4">
            <!-- Artikel Utama -->
            <div class="col-lg-8">
                <article class="eskul-card">
                    <span class="eskul-badge">
                        <i class="bx bx-trophy"></i> Ekstrakurikuler
                    </span>
                    <h2 class="eskul-title">{{ $eskul->eks->name ?? 'Kegiatan Ekstrakurikuler' }}</h2>

                    <div class="eskul-meta">
                        <span><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($eskul->created_at) }}</span>
                        <span><i class="bx bx-time-five"></i> {{ $eskul->created_at?->diffForHumans() }}</span>
                        <span><i class="bx bx-show"></i> {{ (int) $eskul->views }} x dilihat</span>
                    </div>

                    @php $thumbs = $eskul->images; @endphp
                    @if(!empty($thumbs[0]))
                        <div class="eskul-cover">
                            <a href="{{ asset('images/eskul/' . $thumbs[0]) }}" data-gall="eskulGallery" class="venobox">
                                <img src="{{ asset('images/eskul/' . $thumbs[0]) }}" alt="{{ $eskul->eks->name ?? 'Ekstrakurikuler' }}">
                            </a>
                        </div>
                    @endif

                    <div class="eskul-body">
                        {!! $eskul->kegiatan !!}
                    </div>

                    <div class="eskul-author">
                        <div class="eskul-author-info">
                            <img src="{{ asset('images/avtr.jpg') }}" alt="SMKN 1 Seputih Agung">
                            <div>
                                <div class="fw-bold text-dark" style="font-size:14px;">{{ $eskul->eks->name ?? 'Ekstrakurikuler' }}</div>
                                <small class="text-muted">@smkn1Sepa</small>
                            </div>
                        </div>
                        <a href="{{ url('/eskul') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Semua Ekstrakurikuler
                        </a>
                    </div>
                </article>

                @if(count($thumbs) > 1)
                    <div class="eskul-card">
                        <h3 class="eskul-section-title">
                            <i class="bx bx-images"></i> Galeri Foto Kegiatan
                        </h3>
                        <div class="row g-3">
                            @foreach($thumbs as $thumb)
                                <div class="col-6 col-md-4">
                                    <a href="{{ asset('images/eskul/' . $thumb) }}" data-gall="eskulGallery" class="venobox eskul-gallery-thumb">
                                        <img src="{{ asset('images/eskul/' . $thumb) }}" alt="Foto {{ $eskul->eks->name ?? 'Ekstrakurikuler' }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($eskul->embed_url)
                    <div class="eskul-card">
                        <h3 class="eskul-section-title">
                            <i class="bx bx-play-circle"></i> Video Kegiatan
                        </h3>
                        <div class="ratio ratio-16x9" style="overflow: hidden; border-radius: 14px; background: #0f172a;">
                            <iframe src="{{ $eskul->embed_url }}" title="Video {{ $eskul->eks->name ?? 'Ekstrakurikuler' }}" style="border: 0;" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="eskul-card">
                    <h3 class="eskul-section-title">
                        <i class="bx bx-news"></i> Eskul Lainnya
                    </h3>
                    @forelse($eskulTerkait as $item)
                        @php $itemThumbs = $item->images; @endphp
                        <a href="{{ url('show-eskul/' . $item->id) }}" class="eskul-related-item">
                            <img src="{{ !empty($itemThumbs[0]) ? asset('images/eskul/' . $itemThumbs[0]) : asset('images/avtr.jpg') }}" alt="{{ $item->eks->name ?? 'Eskul' }}">
                            <div>
                                <h6>{{ $item->eks->name ?? 'Ekstrakurikuler' }}</h6>
                                <div class="text-muted" style="font-size:12.5px;">
                                    {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->kegiatan), ENT_QUOTES, 'UTF-8')), 48) }}
                                </div>
                                <small>{{ $item->created_at?->translatedFormat('d M Y') }}</small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted mb-0" style="font-size:14px;">Belum ada kegiatan ekstrakurikuler lainnya.</p>
                    @endforelse
                </div>

                @if($events->count())
                    <div class="eskul-card">
                        <h3 class="eskul-section-title">
                            <i class="bx bx-calendar-event"></i> Events Sekolah
                        </h3>
                        @foreach($events as $event)
                            <a href="{{ route('event.show', $event->slug) }}" class="text-decoration-none">
                                <div class="event-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="event-date">
                                            <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                                            <div class="event-month">{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="event-title">{{ $event->judul }}</div>
                                            <div class="event-details">📅 {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i') }}</div>
                                            <div class="event-details">📍 {{ $event->lokasi }}</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                        <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold mt-2">Lihat Semua Event</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
