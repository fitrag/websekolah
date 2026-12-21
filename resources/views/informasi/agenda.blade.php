@extends('components.layouts.app')
@section('title', 'Agenda Sekolah')
@section('content')

<section id="agenda-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Agenda Sekolah</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="javascript:void(0)">Informasi</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('agenda') }}">Agenda Sekolah</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            <div class="col-lg-8 mb-4">
                @php
                    $today = now()->toDateString();
                    $upcomingCount = $agendas->filter(fn ($a) => ($a->tgl_selesai ?? $a->tgl_mulai)?->toDateString() >= $today)->count();
                    $pastCount = $agendas->count() - $upcomingCount;
                @endphp

                <div class="inf-header-card mb-4">
                    <div class="inf-header-icon"><i class="bx bx-calendar"></i></div>
                    <div>
                        <span class="inf-kicker">KALENDER KEGIATAN</span>
                        <h2 class="inf-title">Agenda {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="inf-sub mb-0">
                            Jadwal kegiatan akademik, kesiswaan, ujian, dan agenda resmi sekolah.
                            <span class="inf-count-pill">{{ $agendas->count() }} Agenda</span>
                        </p>
                    </div>
                </div>

                @if ($agendas->isEmpty())
                    <div class="info-box inf-empty-box text-center py-5">
                        <div class="inf-empty-icon mb-3"><i class="bx bx-calendar-x"></i></div>
                        <h4 class="mb-2">Belum Ada Agenda Sekolah</h4>
                        <p class="text-muted mb-0">Agenda sekolah yang dipublikasikan melalui admin akan tampil di halaman ini.</p>
                    </div>
                @else
                    <div class="inf-filters mb-4">
                        <button type="button" class="inf-filter-btn active" data-state="all">Semua ({{ $agendas->count() }})</button>
                        <button type="button" class="inf-filter-btn" data-state="upcoming">Akan Datang ({{ $upcomingCount }})</button>
                        <button type="button" class="inf-filter-btn" data-state="past">Selesai ({{ $pastCount }})</button>
                    </div>

                    <div class="ag-list">
                        @foreach ($agendas as $item)
                            @php
                                $endDate = ($item->tgl_selesai ?? $item->tgl_mulai)?->toDateString();
                                $isUpcoming = $endDate >= $today;
                            @endphp
                            <article class="ag-card" data-state="{{ $isUpcoming ? 'upcoming' : 'past' }}">
                                <div class="ag-date-box">
                                    <span class="ag-day">{{ $item->tgl_mulai?->format('d') }}</span>
                                    <span class="ag-month">{{ $item->tgl_mulai?->translatedFormat('M Y') }}</span>
                                </div>
                                <div class="ag-body">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                        <div class="d-flex flex-wrap gap-1">
                                            @if ($item->kategori)
                                                <span class="ag-cat">{{ $item->kategori }}</span>
                                            @endif
                                            <span class="ag-state {{ $isUpcoming ? 'is-up' : 'is-past' }}">
                                                {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                                            </span>
                                        </div>
                                        @if ($item->tgl_selesai && $item->tgl_selesai->ne($item->tgl_mulai))
                                            <small class="text-muted fw-semibold">
                                                {{ $item->tgl_mulai?->translatedFormat('d M') }} – {{ $item->tgl_selesai->translatedFormat('d M Y') }}
                                            </small>
                                        @endif
                                    </div>

                                    <h3 class="ag-title">{{ $item->judul }}</h3>

                                    <div class="ag-meta">
                                        @if ($item->waktu)
                                            <span><i class="bx bx-time-five"></i> {{ $item->waktu }}</span>
                                        @endif
                                        @if ($item->lokasi)
                                            <span><i class="bx bx-map"></i> {{ $item->lokasi }}</span>
                                        @endif
                                        @if ($item->penyelenggara)
                                            <span><i class="bx bx-user"></i> {{ $item->penyelenggara }}</span>
                                        @endif
                                    </div>

                                    @if ($item->deskripsi)
                                        <p class="ag-desc mb-0">{!! nl2br(e($item->deskripsi)) !!}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="info-box inf-side-box mb-4">
                    <div class="inf-side-head">
                        <span class="inf-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>
                    <div class="inf-news-list">
                        @foreach ($berita as $item)
                            <div class="inf-news-item">
                                <img class="inf-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="inf-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="inf-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="inf-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box inf-side-box">
                    <h3 class="font-weight-bold mb-3 inf-events-title">Events Sekolah</h3>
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
    .inf-empty-box, .inf-side-box { height: auto !important; text-align: left !important; }
    .inf-empty-box { text-align: center !important; }
    .inf-empty-icon { width: 68px; height: 68px; margin: 0 auto; border-radius: 50%; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 32px; }
    .inf-header-card { display: flex; align-items: center; gap: 18px; background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%); border: 1px solid var(--site-accent-tint-strong, #fde2d2); border-radius: 16px; padding: 20px 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
    .inf-header-icon { width: 68px; height: 68px; border-radius: 16px; background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12)); color: var(--site-accent-contrast, #fff); display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; box-shadow: 0 8px 18px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.24); }
    .inf-kicker { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.7px; color: var(--site-accent-ink, #e64d12); background: var(--site-accent-tint, #fff0e8); padding: 3px 10px; border-radius: 20px; margin-bottom: 5px; }
    .inf-title { font-size: 22px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
    .inf-sub { font-size: 14px; color: #4b5563; line-height: 1.5; }
    .inf-count-pill { display: inline-block; margin-left: 6px; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ffefe7; color: var(--site-accent-ink, #d9480f); }
    .inf-filters { display: flex; flex-wrap: wrap; gap: 8px; }
    .inf-filter-btn { border: 1px solid #e2e8f0; background: #fff; color: #475569; border-radius: 30px; padding: 6px 16px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.18s; }
    .inf-filter-btn:hover { border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-ink, #e64d12); }
    .inf-filter-btn.active { background: var(--site-accent-light, #ff6b2c); border-color: var(--site-accent-light, #ff6b2c); color: var(--site-accent-contrast, #fff); box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25); }
    .ag-list { display: flex; flex-direction: column; gap: 16px; }
    .ag-card { display: flex; align-items: stretch; background: #fff; border: 1px solid var(--site-border-soft, #efe4dc); border-radius: 16px; overflow: hidden; box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05); }
    .ag-date-box { width: 96px; flex-shrink: 0; background: linear-gradient(160deg, var(--site-accent-light, #ff8a00), var(--site-accent-dark, #e64d12)); color: var(--site-accent-contrast, #fff); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 14px 10px; text-align: center; }
    .ag-day { font-size: 28px; font-weight: 800; line-height: 1; }
    .ag-month { font-size: 12px; font-weight: 600; text-transform: uppercase; margin-top: 4px; opacity: 0.95; }
    .ag-body { padding: 18px 20px; flex: 1; min-width: 0; }
    .ag-cat { padding: 3px 10px; border-radius: 20px; background: var(--site-accent-tint, #fff3ec); color: var(--site-accent-ink, #d9480f); font-size: 11.5px; font-weight: 700; }
    .ag-state { padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
    .ag-state.is-up { background: #e3f9f1; color: #14916a; }
    .ag-state.is-past { background: #f1f5f9; color: #64748b; }
    .ag-title { font-size: 17.5px; font-weight: 700; color: #1f2937; margin: 4px 0 8px; }
    .ag-meta { display: flex; flex-wrap: wrap; gap: 12px; font-size: 13px; color: #64748b; margin-bottom: 8px; }
    .ag-meta span { display: inline-flex; align-items: center; gap: 5px; }
    .ag-meta i { color: var(--site-accent-ink, #ff5821); font-size: 15px; float: none !important; border: 0 !important; width: auto !important; height: auto !important; padding: 0 !important; background: transparent !important; }
    .ag-desc { font-size: 14px; color: #4b5563; line-height: 1.6; }
    .inf-side-box { padding: 22px !important; }
    .inf-side-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .inf-side-icon { width: 42px; height: 42px; border-radius: 12px; background: var(--site-accent-tint, #fff2eb); color: var(--site-accent-ink, #ff5821); display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .inf-side-head h3, .inf-events-title { margin: 0 !important; font-size: 18px !important; font-weight: 700 !important; color: #2f2420 !important; }
    .inf-news-list { display: flex; flex-direction: column; gap: 14px; }
    .inf-news-item { display: flex; align-items: center; gap: 12px; }
    .inf-news-thumb { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .inf-news-body { min-width: 0; flex: 1; }
    .inf-news-link { display: block; font-size: 14px; font-weight: 600; color: var(--site-accent-ink, #e64d12); line-height: 1.35; text-decoration: none; margin-bottom: 2px; }
    .inf-news-date { font-size: 12.5px; color: #6b7280; }
    @media (max-width: 767.98px) {
        .inf-header-card { flex-direction: column; text-align: center; padding: 18px; }
        .ag-card { flex-direction: column; }
        .ag-date-box { width: 100%; flex-direction: row; gap: 8px; padding: 10px; }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var btns = document.querySelectorAll('.inf-filter-btn[data-state]');
        var cards = document.querySelectorAll('.ag-card[data-state]');
        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-state');
                btns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                cards.forEach(function (card) {
                    card.style.display = (target === 'all' || card.getAttribute('data-state') === target) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
