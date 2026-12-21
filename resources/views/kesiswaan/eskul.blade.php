@extends('components.layouts.app')
@section('title', 'Ekstrakurikuler')
@section('content')

<section id="eskul-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Ekstrakurikuler</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                        Beranda
                    </a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)" class="hover:text-white-600 transition duration-300">
                        Kesiswaan
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('/eskul') }}" class="hover:text-white-600 transition duration-300">
                        Ekstrakurikuler
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Daftar Ekstrakurikuler --}}
            <div class="col-lg-8 mb-4">
                <div class="accordion info-box esk-main-box" id="accordionBerita">
                    @foreach($eskuliList as $index => $eks)
                        @php $publishedEskul = $eks->eskul->where('status', 'publish'); @endphp
                        <div class="accordion-item category-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                    📘 {{ $eks->name }} ({{ $publishedEskul->count() }})
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionBerita">
                                <div class="accordion-body">
                                    @if($publishedEskul->count())
                                        <div class="row">
                                            @foreach($publishedEskul as $item)
                                                @php $thumbs = $item->images; @endphp
                                                <div class="col-md-6 col-xl-4 mb-4">
                                                    <div class="card h-100 shadow-sm esk-item-card">
                                                        <div class="image-wrapper">
                                                            <img src="{{ !empty($thumbs[0]) ? asset('images/eskul/' . $thumbs[0]) : asset('images/avtr.jpg') }}" class="card-img-top" alt="{{ $eks->name }}">
                                                            <span class="tanggal-overlay">
                                                                <i class="bx bx-calendar"></i> {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                                                                &bull; {{ (int) $item->views }}x
                                                            </span>
                                                        </div>

                                                        <div class="card-body d-flex flex-column">
                                                            <h5 class="card-title">{{ $eks->name }}</h5>
                                                            <p class="card-text flex-grow-1">
                                                                {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->kegiatan), ENT_QUOTES, 'UTF-8')), 90) }}
                                                            </p>
                                                            <a href="{{ url('show-eskul/' . $item->id) }}" class="btn btn-sm btn-orange w-100 mt-2">Baca Selengkapnya</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Belum ada kegiatan pada eskul ini.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="info-box esk-side-box mb-4">
                    <div class="esk-side-head">
                        <span class="esk-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>

                    <div class="esk-news-list">
                        @foreach($berita as $item)
                            <div class="esk-news-item">
                                <img class="esk-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="esk-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="esk-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="esk-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box esk-side-box">
                    <h3 class="font-weight-bold mb-3 esk-events-title">Events Sekolah</h3>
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

@endsection

@push('css')
<style>
    .esk-main-box,
    .esk-side-box {
        height: auto !important;
        text-align: left !important;
    }

    .esk-side-box {
        padding: 22px !important;
    }

    .esk-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .esk-side-icon {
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

    .esk-side-head h3,
    .esk-events-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #2f2420 !important;
    }

    .esk-news-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .esk-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .esk-news-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        object-position: center;
        flex-shrink: 0;
    }

    .esk-news-body {
        min-width: 0;
        flex: 1;
    }

    .esk-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .esk-news-link:hover {
        color: var(--site-accent-ink, #ff5821);
        text-decoration: underline;
    }

    .esk-news-date {
        font-size: 12.5px;
        color: #6b7280;
    }

    .esk-item-card {
        border: 1px solid var(--site-border-soft, #f0e4dc);
        border-radius: 12px;
        overflow: hidden;
    }

    .esk-item-card .card-body p {
        margin: 0 0 12px !important;
        font-size: 13.5px;
        color: #4b5563;
        line-height: 1.5;
    }

    .category-item {
        position: relative;
        padding: 4px 12px;
        border: 1px solid #ece3dd !important;
        margin-bottom: 8px;
        background-color: #fff;
        border-radius: 10px !important;
        overflow: hidden;
        transition: all 0.25s ease;
    }

    .category-item:hover {
        background-color: var(--site-accent-tint-2, #fffaf7);
        box-shadow: 0 4px 14px rgba(var(--site-accent-rgb, 255, 88, 33), 0.08);
    }

    .category-item .accordion-button {
        font-weight: 600;
        color: #2f2420;
        background: transparent !important;
        box-shadow: none !important;
    }

    .category-item .accordion-button:not(.collapsed) {
        color: var(--site-accent-ink, #e64d12);
    }

    @media (max-width: 767.98px) {
        .esk-side-box {
            padding: 18px !important;
        }
    }
</style>
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
