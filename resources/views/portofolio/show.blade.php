@extends('components.layouts.app')

@section('title', $portofolio->judul)

@push('css')
<style>
    .pf-detail-card {
        background: #ffffff;
        border: 1px solid var(--site-border-soft, #f1e6df);
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(60, 35, 20, 0.06);
        margin-bottom: 24px;
    }
    .pf-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .pf-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 13px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
    }
    .pf-badge.jur {
        background: #eaf3ff;
        color: #1d4ed8;
    }
    .pf-title {
        font-size: clamp(1.45rem, 2.3vw, 2rem);
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 12px;
        line-height: 1.25;
    }
    .pf-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 13.5px;
    }
    .pf-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pf-meta i {
        color: var(--site-accent-ink, #ff5821);
        font-size: 16px;
    }
    .pf-cover {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 14px;
        overflow: hidden;
        text-align: center;
        margin-bottom: 22px;
    }
    .pf-cover img {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 480px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .pf-body {
        color: #334155;
        font-size: 15.5px;
        line-height: 1.8;
        word-break: break-word;
    }
    .pf-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }
    .pf-gallery-thumb {
        display: block;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eef2f7;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
    }
    .pf-gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
    }
    .pf-gallery-thumb:hover img {
        transform: scale(1.05);
    }
    .pf-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 18px;
    }
    .pf-section-title i {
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
    .pf-related {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
        text-decoration: none;
    }
    .pf-related:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }
    .pf-related img {
        width: 64px;
        height: 64px;
        flex: none;
        border-radius: 10px;
        object-fit: cover;
        background: #f1f5f9;
    }
    .pf-related h6 {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
    }
    .pf-related:hover h6 {
        color: var(--site-accent-ink, #ff5821);
    }
</style>
@endpush

@section('content')
<section id="deatilberita" class="pb-5">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Portofolio Sekolah</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}" class="hover:text-white-600 transition duration-300">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('portofolio') }}#portfolio" class="hover:text-white-600 transition duration-300">Portofolio</a>
                    <span class="mx-2">/</span>
                    <span>{{ \Illuminate\Support\Str::limit($portofolio->judul, 40) }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="pf-detail-card">
                    <div class="pf-badges">
                        <span class="pf-badge"><i class="bx bx-award"></i> {{ $portofolio->kategori }}</span>
                        @if($portofolio->jurusan)
                            <span class="pf-badge jur"><i class="bx bx-book-bookmark"></i> {{ $portofolio->jurusan->name }}</span>
                        @endif
                    </div>

                    <h2 class="pf-title">{{ $portofolio->judul }}</h2>

                    <div class="pf-meta">
                        @if($portofolio->pembuat)
                            <span><i class="bx bx-user"></i> {{ $portofolio->pembuat }}</span>
                        @endif
                        @if($portofolio->tahun)
                            <span><i class="bx bx-calendar"></i> Tahun {{ $portofolio->tahun }}</span>
                        @endif
                        <span><i class="bx bx-time-five"></i> {{ $portofolio->created_at?->translatedFormat('d F Y') }}</span>
                    </div>

                    @php $imgs = $portofolio->images; @endphp
                    @if(!empty($imgs[0]))
                        <div class="pf-cover">
                            <a href="{{ asset(\App\Models\Portofolio::DIR . '/' . $imgs[0]) }}" data-gall="pfGallery" class="venobox">
                                <img src="{{ asset(\App\Models\Portofolio::DIR . '/' . $imgs[0]) }}" alt="{{ $portofolio->judul }}">
                            </a>
                        </div>
                    @endif

                    <div class="pf-body">
                        {!! $portofolio->deskripsi !!}
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        @if($portofolio->link)
                            <a href="{{ $portofolio->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                <i class="bx bx-link-external"></i> Kunjungi Tautan Karya
                            </a>
                        @endif
                        <a href="{{ url('portofolio') }}#portfolio" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali ke Portofolio
                        </a>
                    </div>
                </article>

                @if(count($imgs) > 1)
                    <div class="pf-detail-card">
                        <h3 class="pf-section-title"><i class="bx bx-images"></i> Galeri Foto</h3>
                        <div class="row g-3">
                            @foreach($imgs as $img)
                                <div class="col-6 col-md-4">
                                    <a href="{{ asset(\App\Models\Portofolio::DIR . '/' . $img) }}" data-gall="pfGallery" class="venobox pf-gallery-thumb">
                                        <img src="{{ asset(\App\Models\Portofolio::DIR . '/' . $img) }}" alt="{{ $portofolio->judul }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($portofolio->embed_url)
                    <div class="pf-detail-card">
                        <h3 class="pf-section-title"><i class="bx bx-play-circle"></i> Video Dokumentasi</h3>
                        <div class="ratio ratio-16x9" style="overflow: hidden; border-radius: 14px; background: #0f172a;">
                            <iframe src="{{ $portofolio->embed_url }}" title="Video {{ $portofolio->judul }}" style="border: 0;" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="pf-detail-card">
                    <h3 class="pf-section-title"><i class="bx bx-grid-alt"></i> Portofolio Lainnya</h3>
                    @forelse($portofolioLain as $item)
                        <a href="{{ route('portofolio.show', $item->id) }}" class="pf-related">
                            <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}">
                            <div>
                                <h6>{{ \Illuminate\Support\Str::limit($item->judul, 40) }}</h6>
                                <small class="text-muted">
                                    {{ $item->kategori }}@if($item->jurusan) &bull; {{ strtoupper($item->jurusan->slug ?: $item->jurusan->name) }}@endif
                                </small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted mb-0" style="font-size:14px;">Belum ada portofolio lainnya.</p>
                    @endforelse
                </div>

                @if($events->count())
                    <div class="pf-detail-card">
                        <h3 class="pf-section-title"><i class="bx bx-calendar-event"></i> Events Sekolah</h3>
                        @foreach($events as $event)
                            <a href="{{ route('event.show', $event->slug) }}" class="text-decoration-none">
                                <div class="event-card">
                                    <div class="d-flex align-items-stretch">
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
