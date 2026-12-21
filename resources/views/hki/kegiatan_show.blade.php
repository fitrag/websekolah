@extends('components.layouts.app')

@section('title', $item->judul)

@push('css')
<style>
    .hki-detail-card { background: #ffffff; border: 1px solid var(--site-border-soft, #f1e6df); border-radius: 18px; padding: 28px; box-shadow: 0 12px 32px rgba(60, 35, 20, 0.06); margin-bottom: 24px; }
    .hki-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 999px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); font-size: 12.5px; font-weight: 700; margin-bottom: 12px; }
    .hki-detail-title { font-size: clamp(1.45rem, 2.4vw, 1.95rem); font-weight: 800; color: #1e293b; margin: 0 0 12px; line-height: 1.25; }
    .hki-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; padding-bottom: 16px; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 13.5px; }
    .hki-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .hki-meta i { color: var(--site-accent-ink, #ff5821); font-size: 16px; }
    .hki-cover { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 14px; overflow: hidden; text-align: center; margin-bottom: 22px; }
    .hki-cover img { display: block; margin: 0 auto; max-width: 100%; max-height: 460px; width: auto; height: auto; object-fit: contain; }
    .hki-body { color: #334155; font-size: 15.5px; line-height: 1.8; word-break: break-word; }
    .hki-body img { max-width: 100%; height: auto; border-radius: 10px; }
    .hki-gallery-thumb { display: block; border-radius: 12px; overflow: hidden; border: 1px solid #eef2f7; }
    .hki-gallery-thumb img { width: 100%; height: 140px; object-fit: cover; transition: transform 0.25s ease; }
    .hki-gallery-thumb:hover img { transform: scale(1.04); }
    .hki-section-title { font-size: 17px; font-weight: 700; color: #1e293b; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
    .hki-section-title i { color: var(--site-accent-ink, #ff5821); font-size: 20px; }
    .hki-related { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 12px; text-decoration: none; color: inherit; transition: background 0.15s ease; margin-bottom: 8px; }
    .hki-related:hover { background: var(--site-accent-tint-2, #fff7f2); }
    .hki-related img { width: 64px; height: 64px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .hki-related h6 { margin: 0 0 3px; font-size: 14px; font-weight: 700; color: #1e293b; }
</style>
@endpush

@section('content')
<section class="contact py-0">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>{{ $item->jenis_label }}</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route($backRoute) }}">{{ $item->jenis_label }}</a>
                    <span class="mx-2">/</span>
                    <span>{{ \Illuminate\Support\Str::limit($item->judul, 40) }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <article class="hki-detail-card">
                    <span class="hki-badge"><i class="bx bx-briefcase-alt-2"></i> {{ $item->jenis_label }}</span>
                    <h2 class="hki-detail-title">{{ $item->judul }}</h2>

                    <div class="hki-meta">
                        @if ($item->mitra_industri)
                            <span><i class="bx bx-buildings"></i> {{ $item->mitra_industri }}</span>
                        @endif
                        @if ($item->lokasi)
                            <span><i class="bx bx-map"></i> {{ $item->lokasi }}</span>
                        @endif
                        @if ($item->jurusan)
                            <span><i class="bx bx-book-bookmark"></i> {{ $item->jurusan->name }}</span>
                        @endif
                        @if ($item->tgl_mulai)
                            <span><i class="bx bx-calendar"></i> {{ $item->tgl_mulai->translatedFormat('d F Y') }}@if($item->tgl_selesai) – {{ $item->tgl_selesai->translatedFormat('d F Y') }}@endif</span>
                        @endif
                        @if ($item->peserta)
                            <span><i class="bx bx-group"></i> {{ $item->peserta }}</span>
                        @endif
                        <span><i class="bx bx-show"></i> {{ (int) $item->views }} x dilihat</span>
                    </div>

                    @php $imgs = $item->images; @endphp
                    @if (!empty($imgs[0]))
                        <div class="hki-cover">
                            <a href="{{ asset(\App\Models\HkiKegiatan::DIR . '/' . basename($imgs[0])) }}" data-gall="hkiGallery" class="venobox">
                                <img src="{{ asset(\App\Models\HkiKegiatan::DIR . '/' . basename($imgs[0])) }}" alt="{{ $item->judul }}">
                            </a>
                        </div>
                    @endif

                    <div class="hki-body">
                        {!! $item->deskripsi !!}
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route($backRoute) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali ke {{ $item->jenis_label }}
                        </a>
                    </div>
                </article>

                @if (count($imgs) > 1)
                    <div class="hki-detail-card">
                        <h3 class="hki-section-title"><i class="bx bx-images"></i> Galeri Dokumentasi</h3>
                        <div class="row g-3">
                            @foreach ($imgs as $img)
                                <div class="col-6 col-md-4">
                                    <a href="{{ asset(\App\Models\HkiKegiatan::DIR . '/' . basename($img)) }}" data-gall="hkiGallery" class="venobox hki-gallery-thumb">
                                        <img src="{{ asset(\App\Models\HkiKegiatan::DIR . '/' . basename($img)) }}" alt="{{ $item->judul }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($item->embed_url)
                    <div class="hki-detail-card">
                        <h3 class="hki-section-title"><i class="bx bx-play-circle"></i> Video Dokumentasi</h3>
                        <div class="ratio ratio-16x9" style="overflow: hidden; border-radius: 14px; background: #0f172a;">
                            <iframe src="{{ $item->embed_url }}" title="Video {{ $item->judul }}" style="border: 0;" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="hki-detail-card">
                    <h3 class="hki-section-title"><i class="bx bx-list-ul"></i> {{ $item->jenis_label }} Lainnya</h3>
                    @forelse ($terkait as $rel)
                        <a href="{{ route('hki.kegiatan.show', $rel->id) }}" class="hki-related">
                            <img src="{{ $rel->cover_url }}" alt="{{ $rel->judul }}">
                            <div>
                                <h6>{{ \Illuminate\Support\Str::limit($rel->judul, 40) }}</h6>
                                <small class="text-muted">{{ $rel->mitra_industri ?: ($rel->jurusan?->name ?? 'SMKN 1 Seputih Agung') }}</small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted mb-0" style="font-size: 14px;">Belum ada kegiatan sejenis lainnya.</p>
                    @endforelse
                </div>

                @if ($events->count())
                    <div class="hki-detail-card">
                        <h3 class="hki-section-title"><i class="bx bx-calendar-event"></i> Events Sekolah</h3>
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
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
