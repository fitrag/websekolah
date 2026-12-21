@extends('components.layouts.app')

@section('title', $mou->nama . ' - MoU Kerjasama')

@push('css')
<style>
    .mou-detail-card { background: #fff; border: 1px solid var(--site-border-soft, #f1e6df); border-radius: 18px; padding: 28px; box-shadow: 0 12px 32px rgba(60, 35, 20, 0.06); margin-bottom: 24px; }
    .mou-detail-logo { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 14px; padding: 26px; text-align: center; margin-bottom: 22px; }
    .mou-detail-logo img { max-width: 100%; max-height: 220px; object-fit: contain; }
    .mou-meta { display: flex; flex-wrap: wrap; gap: 14px; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 13.5px; }
    .mou-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .mou-meta i { color: var(--site-accent-ink, #ff5821); font-size: 16px; }
    .mou-related { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 12px; text-decoration: none; color: inherit; transition: background 0.15s ease; margin-bottom: 8px; }
    .mou-related:hover { background: var(--site-accent-tint-2, #fff7f2); }
    .mou-related img { width: 64px; height: 48px; object-fit: contain; background: #f8fafc; border-radius: 8px; padding: 4px; flex-shrink: 0; border: 1px solid #eef2f7; }
</style>
@endpush

@section('content')
<section class="contact py-0">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>MoU Kerjasama Industri</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('hki.mou') }}">MoU Kerjasama</a>
                    <span class="mx-2">/</span>
                    <span>{{ $mou->nama }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <article class="mou-detail-card">
                    <span class="badge bg-light text-dark border mb-2">{{ $mou->jurusan?->name ?? 'Semua Jurusan' }}</span>
                    <h2 class="mb-3" style="font-weight: 800; color: #1e293b;">{{ $mou->nama }}</h2>

                    <div class="mou-meta">
                        @if ($mou->bidang_usaha)
                            <span><i class="bx bx-briefcase"></i> {{ $mou->bidang_usaha }}</span>
                        @endif
                        @if ($mou->lokasi)
                            <span><i class="bx bx-map"></i> {{ $mou->lokasi }}</span>
                        @endif
                        @if ($mou->tgl)
                            <span><i class="bx bx-calendar"></i> MoU: {{ $mou->tgl->translatedFormat('d F Y') }}</span>
                        @endif
                    </div>

                    @if ($mou->logo_url)
                        <div class="mou-detail-logo">
                            <img src="{{ $mou->logo_url }}" alt="{{ $mou->nama }}">
                        </div>
                    @endif

                    <div style="color: #334155; font-size: 15.5px; line-height: 1.8;">
                        {!! nl2br(e($mou->deskripsi ?: 'Mitra industri resmi SMKN 1 Seputih Agung.')) !!}
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                        @if ($mou->link)
                            <a href="{{ $mou->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-orange btn-sm">
                                <i class="bx bx-link-external"></i> Kunjungi Website Mitra
                            </a>
                        @endif
                        <a href="{{ route('hki.mou') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Semua Mitra MoU
                        </a>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="mou-detail-card">
                    <h3 class="mb-3" style="font-size: 17px; font-weight: 700;"><i class="bx bx-buildings text-warning"></i> Mitra MoU Lainnya</h3>
                    @forelse ($mouLain as $item)
                        <a href="{{ route('hki.mou.show', $item->id) }}" class="mou-related">
                            <img src="{{ $item->logo_url ?? asset('images/avtr.jpg') }}" alt="{{ $item->nama }}">
                            <div>
                                <div style="font-weight: 700; font-size: 14px; color: #1e293b;">{{ $item->nama }}</div>
                                <small class="text-muted">{{ $item->bidang_usaha ?: ($item->jurusan?->name ?? 'Mitra Industri') }}</small>
                            </div>
                        </a>
                    @empty
                        <p class="text-muted mb-0" style="font-size: 14px;">Belum ada mitra MoU lainnya.</p>
                    @endforelse
                </div>

                @if ($events->count())
                    <div class="mou-detail-card">
                        <h3 class="mb-3" style="font-size: 17px; font-weight: 700;"><i class="bx bx-calendar-event text-warning"></i> Events Sekolah</h3>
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
