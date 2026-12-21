@extends('components.layouts.app')

@section('title', $produk->nama_produk)

@push('css')
<style>
    .prd-detail-card {
        background: #ffffff;
        border: 1px solid var(--site-border-soft, #f1e6df);
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(60, 35, 20, 0.06);
        margin-bottom: 24px;
    }
    .prd-badge-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .prd-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 999px;
        background: var(--site-accent-tint, #fff2eb);
        color: var(--site-accent-ink, #ff5821);
        font-size: 12.5px;
        font-weight: 700;
    }
    .prd-price-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 999px;
        background: #e6f7f5;
        color: #0f766e;
        font-size: 13px;
        font-weight: 700;
    }
    .prd-detail-title {
        font-size: clamp(1.45rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 12px;
        line-height: 1.25;
    }
    .prd-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 13.5px;
    }
    .prd-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .prd-meta i {
        color: var(--site-accent-ink, #ff5821);
        font-size: 16px;
    }
    .prd-cover {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 14px;
        overflow: hidden;
        text-align: center;
        margin-bottom: 22px;
    }
    .prd-cover img {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 460px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .prd-body {
        color: #334155;
        font-size: 15.5px;
        line-height: 1.8;
        word-break: break-word;
    }
    .prd-body p {
        margin-bottom: 1rem;
    }
    .prd-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }
    .prd-gallery-thumb {
        display: block;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eef2f7;
    }
    .prd-gallery-thumb img {
        width: 100%;
        height: 140px;
        object-fit: cover;
        transition: transform 0.25s ease;
    }
    .prd-gallery-thumb:hover img {
        transform: scale(1.04);
    }
    .prd-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .prd-section-title i {
        color: var(--site-accent-ink, #ff5821);
        font-size: 20px;
    }
    .prd-related {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        transition: background 0.15s ease;
        margin-bottom: 8px;
    }
    .prd-related:hover {
        background: var(--site-accent-tint-2, #fff7f2);
    }
    .prd-related img {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .prd-related h6 {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }
</style>
@endpush

@section('content')
<section class="contact py-0">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Produk Siswa</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('produk.siswa') }}">Produk Siswa</a>
                    <span class="mx-2">/</span>
                    <span>{{ \Illuminate\Support\Str::limit($produk->nama_produk, 40) }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <article class="prd-detail-card">
                    <div class="prd-badge-row">
                        @if ($produk->kategori)
                            <span class="prd-badge"><i class="bx bx-package"></i> {{ $produk->kategori }}</span>
                        @endif
                        @if ($produk->harga)
                            <span class="prd-price-pill"><i class="bx bx-purchase-tag-alt"></i> {{ $produk->harga }}</span>
                        @endif
                    </div>

                    <h2 class="prd-detail-title">{{ $produk->nama_produk }}</h2>

                    <div class="prd-meta">
                        <span><i class="bx bx-user"></i> {{ $produk->pembuat }}</span>
                        @if ($produk->kelas)
                            <span><i class="bx bx-id-card"></i> {{ $produk->kelas }}</span>
                        @endif
                        @if ($produk->jurusan)
                            <span><i class="bx bx-buildings"></i> {{ $produk->jurusan->name }}</span>
                        @endif
                        @if ($produk->tgl)
                            <span><i class="bx bx-calendar"></i> {{ $produk->tgl->translatedFormat('d F Y') }}</span>
                        @endif
                        <span><i class="bx bx-show"></i> {{ (int) $produk->views }} x dilihat</span>
                    </div>

                    @php $imgs = $produk->images; @endphp
                    @if (!empty($imgs[0]))
                        <div class="prd-cover">
                            <a href="{{ asset(\App\Models\ProdukSiswa::DIR . '/' . basename($imgs[0])) }}" data-gall="prdGallery" class="venobox">
                                <img src="{{ asset(\App\Models\ProdukSiswa::DIR . '/' . basename($imgs[0])) }}" alt="{{ $produk->nama_produk }}">
                            </a>
                        </div>
                    @endif

                    <div class="prd-body">
                        {!! $produk->deskripsi !!}
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        @if ($produk->link)
                            <a href="{{ $produk->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-orange btn-sm">
                                <i class="bx bx-link-external"></i> Pesan / Lihat Demo Produk
                            </a>
                        @endif
                        <a href="{{ route('produk.siswa') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali ke Produk Siswa
                        </a>
                    </div>
                </article>

                @if (count($imgs) > 1)
                    <div class="prd-detail-card">
                        <h3 class="prd-section-title"><i class="bx bx-images"></i> Galeri Foto Produk</h3>
                        <div class="row g-3">
                            @foreach ($imgs as $img)
                                <div class="col-6 col-md-4">
                                    <a href="{{ asset(\App\Models\ProdukSiswa::DIR . '/' . basename($img)) }}" data-gall="prdGallery" class="venobox prd-gallery-thumb">
                                        <img src="{{ asset(\App\Models\ProdukSiswa::DIR . '/' . basename($img)) }}" alt="{{ $produk->nama_produk }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($produk->embed_url)
                    <div class="prd-detail-card">
                        <h3 class="prd-section-title"><i class="bx bx-play-circle"></i> Video Produk</h3>
                        <div class="ratio ratio-16x9" style="overflow: hidden; border-radius: 14px; background: #0f172a;">
                            <iframe src="{{ $produk->embed_url }}" title="Video {{ $produk->nama_produk }}" style="border: 0;" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="prd-detail-card">
                    <h3 class="prd-section-title"><i class="bx bx-package"></i> Produk Siswa Lainnya</h3>
                    @forelse ($produkLain as $item)
                        <a href="{{ route('produk.siswa.show', $item->id) }}" class="prd-related">
                            <img src="{{ $item->cover_url }}" alt="{{ $item->nama_produk }}">
                            <div>
                                <h6>{{ \Illuminate\Support\Str::limit($item->nama_produk, 40) }}</h6>
                                <small class="text-muted">
                                    {{ $item->pembuat }}@if ($item->harga) &bull; {{ $item->harga }}@endif
                                </small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted mb-0" style="font-size: 14px;">Belum ada produk siswa lainnya.</p>
                    @endforelse
                </div>

                @if ($events->count())
                    <div class="prd-detail-card">
                        <h3 class="prd-section-title"><i class="bx bx-calendar-event"></i> Events Sekolah</h3>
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
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
