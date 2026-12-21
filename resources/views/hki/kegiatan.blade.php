@extends('components.layouts.app')
@section('title', $title)
@section('content')

<section id="hki-kegiatan-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>{{ $title }}</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)">HKI</a>
                    <span class="mx-2">/</span>
                    <span>{{ $title }}</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="hki-header-card mb-4">
                    <div class="hki-header-icon"><i class="bx {{ $icon }}"></i></div>
                    <div>
                        <span class="hki-kicker">PROGRAM HKI SEKOLAH</span>
                        <h2 class="hki-title">{{ $title }}</h2>
                        <p class="hki-sub mb-0">
                            {{ $subtitle }}
                            <span class="hki-count-pill">{{ $items->count() }} Kegiatan</span>
                        </p>
                    </div>
                </div>

                @if ($items->isEmpty())
                    <div class="info-box hki-empty-box text-center py-5">
                        <div class="hki-empty-icon mb-3"><i class="bx {{ $icon }}"></i></div>
                        <h4 class="mb-2">Belum Ada Data {{ $title }}</h4>
                        <p class="text-muted mb-0">Informasi kegiatan {{ strtolower($title) }} yang dipublikasikan melalui admin HKI akan tampil di halaman ini.</p>
                    </div>
                @else
                    @if ($jurusans->isNotEmpty())
                        <div class="hki-filters mb-4">
                            <button type="button" class="hki-filter-btn active" data-jurusan="all">
                                Semua ({{ $items->count() }})
                            </button>
                            @if ($hasUmum)
                                <button type="button" class="hki-filter-btn" data-jurusan="umum">
                                    Umum ({{ $items->whereNull('jurusan_id')->count() }})
                                </button>
                            @endif
                            @foreach ($jurusans as $jur)
                                <button type="button" class="hki-filter-btn" data-jurusan="j{{ $jur->id }}">
                                    {{ $jur->name }} ({{ $items->where('jurusan_id', $jur->id)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        @foreach ($items as $item)
                            @php
                                $jurKey = $item->jurusan_id ? 'j' . $item->jurusan_id : 'umum';
                                $excerpt = \Illuminate\Support\Str::limit(
                                    trim(html_entity_decode(strip_tags($item->deskripsi), ENT_QUOTES, 'UTF-8')),
                                    105
                                );
                            @endphp
                            <div class="col-md-6 mb-4 hki-col" data-jurusan="{{ $jurKey }}">
                                <article class="hki-card h-100">
                                    <a href="{{ route('hki.kegiatan.show', $item->id) }}" class="hki-cover-link">
                                        <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="hki-cover-img">
                                        <span class="hki-badge-cat">{{ $title }}</span>
                                        @if ($item->tp)
                                            <span class="hki-badge-tp">{{ $item->tp }}</span>
                                        @endif
                                    </a>

                                    <div class="hki-card-body">
                                        <div class="d-flex flex-wrap gap-1 mb-2">
                                            <span class="hki-jurusan-tag">{{ $item->jurusan?->name ?? 'Semua Jurusan' }}</span>
                                            @if ($item->tgl_mulai)
                                                <span class="hki-date-tag">{{ $item->tgl_mulai->format('d M Y') }}</span>
                                            @endif
                                        </div>

                                        <h3 class="hki-card-title">
                                            <a href="{{ route('hki.kegiatan.show', $item->id) }}">{{ $item->judul }}</a>
                                        </h3>

                                        @if ($item->mitra_industri || $item->lokasi)
                                            <div class="hki-meta-line">
                                                <i class="bx bx-buildings"></i>
                                                {{ collect([$item->mitra_industri, $item->lokasi])->filter()->implode(' • ') }}
                                            </div>
                                        @endif

                                        @if ($item->peserta)
                                            <div class="hki-meta-line">
                                                <i class="bx bx-group"></i> {{ $item->peserta }}
                                            </div>
                                        @endif

                                        @if ($excerpt !== '')
                                            <p class="hki-excerpt">{{ $excerpt }}</p>
                                        @endif

                                        <div class="mt-auto pt-2">
                                            <a href="{{ route('hki.kegiatan.show', $item->id) }}" class="btn btn-sm btn-orange w-100">
                                                Lihat Detail <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="info-box hki-side-box mb-4">
                    <div class="hki-side-head">
                        <span class="hki-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>
                    <div class="hki-news-list">
                        @foreach ($berita as $item)
                            <div class="hki-news-item">
                                <img class="hki-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="hki-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="hki-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="hki-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box hki-side-box">
                    <h3 class="font-weight-bold mb-3 hki-events-title">Events Sekolah</h3>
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
    .hki-empty-box, .hki-side-box { height: auto !important; text-align: left !important; }
    .hki-empty-box { text-align: center !important; }
    .hki-empty-icon { width: 68px; height: 68px; margin: 0 auto; border-radius: 50%; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 32px; }
    .hki-header-card { display: flex; align-items: center; gap: 18px; background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%); border: 1px solid var(--site-accent-tint-strong, #fde2d2); border-radius: 16px; padding: 20px 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
    .hki-header-icon { width: 68px; height: 68px; border-radius: 16px; background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12)); color: var(--site-accent-contrast, #fff); display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; box-shadow: 0 8px 18px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.24); }
    .hki-kicker { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.7px; color: var(--site-accent-ink, #e64d12); background: var(--site-accent-tint, #fff0e8); padding: 3px 10px; border-radius: 20px; margin-bottom: 5px; }
    .hki-title { font-size: 22px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
    .hki-sub { font-size: 14px; color: #4b5563; line-height: 1.5; }
    .hki-count-pill { display: inline-block; margin-left: 6px; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ffefe7; color: var(--site-accent-ink, #d9480f); }
    .hki-filters { display: flex; flex-wrap: wrap; gap: 8px; }
    .hki-filter-btn { border: 1px solid #e2e8f0; background: #fff; color: #475569; border-radius: 30px; padding: 6px 16px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.18s; }
    .hki-filter-btn:hover { border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-ink, #e64d12); }
    .hki-filter-btn.active { background: var(--site-accent-light, #ff6b2c); border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-contrast, #fff); box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25); }
    .hki-card { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--site-border-soft, #efe4dc); border-radius: 16px; overflow: hidden; box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05); transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hki-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(60, 35, 20, 0.1); }
    .hki-cover-link { position: relative; display: block; height: 200px; background: #f8fafc; overflow: hidden; }
    .hki-cover-img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.3s ease; }
    .hki-card:hover .hki-cover-img { transform: scale(1.04); }
    .hki-badge-cat { position: absolute; top: 12px; left: 12px; padding: 4px 11px; border-radius: 20px; background: rgba(var(--site-accent-rgb, 255, 88, 33), 0.92); color: #fff; font-size: 11px; font-weight: 700; }
    .hki-badge-tp { position: absolute; top: 12px; right: 12px; padding: 4px 10px; border-radius: 20px; background: rgba(15, 23, 42, 0.78); color: #fff; font-size: 11px; font-weight: 700; }
    .hki-card-body { padding: 18px 20px; display: flex; flex-direction: column; flex: 1; }
    .hki-jurusan-tag { display: inline-block; padding: 3px 10px; border-radius: 20px; background: var(--site-accent-tint, #fff3ec); color: var(--site-accent-ink, #d9480f); font-size: 11.5px; font-weight: 600; }
    .hki-date-tag { display: inline-block; padding: 3px 10px; border-radius: 20px; background: #f1f5f9; color: #475569; font-size: 11.5px; font-weight: 600; }
    .hki-card-title { font-size: 17px; font-weight: 700; line-height: 1.35; margin: 0 0 8px; }
    .hki-card-title a { color: #1f2937; text-decoration: none; }
    .hki-card-title a:hover { color: var(--site-accent-ink, #e64d12); }
    .hki-meta-line { font-size: 12.5px; color: #64748b; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
    .hki-excerpt { font-size: 13.5px; color: #4b5563; line-height: 1.55; margin: 8px 0 12px; }
    .hki-side-box { padding: 22px !important; }
    .hki-side-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .hki-side-icon { width: 42px; height: 42px; border-radius: 12px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .hki-side-head h3, .hki-events-title { margin: 0 !important; font-size: 18px !important; font-weight: 700 !important; color: #2f2420 !important; }
    .hki-news-list { display: flex; flex-direction: column; gap: 14px; }
    .hki-news-item { display: flex; align-items: center; gap: 12px; }
    .hki-news-thumb { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .hki-news-body { min-width: 0; flex: 1; }
    .hki-news-link { display: block; font-size: 14px; font-weight: 600; color: var(--site-accent-ink, #e64d12); line-height: 1.35; text-decoration: none; margin-bottom: 2px; }
    .hki-news-date { font-size: 12.5px; color: #6b7280; }
    @media (max-width: 767.98px) { .hki-header-card { flex-direction: column; text-align: center; padding: 18px; } }
</style>
@endpush

@push('js')
<script>
    (function () {
        var btns = document.querySelectorAll('.hki-filter-btn');
        var cols = document.querySelectorAll('.hki-col[data-jurusan]');
        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-jurusan');
                btns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                cols.forEach(function (col) {
                    col.style.display = (target === 'all' || col.getAttribute('data-jurusan') === target) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
