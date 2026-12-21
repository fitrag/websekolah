@extends('components.layouts.app')
@section('title', 'Alumni')
@section('content')

<section id="alumni-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Alumni</h1>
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
                    <a href="{{ route('alumni.public') }}" class="hover:text-white-600 transition duration-300">
                        Alumni
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Direktori & Testimoni Alumni --}}
            <div class="col-lg-8 mb-4">
                <div class="alm-header-card mb-4">
                    <div class="alm-header-icon">
                        <i class="bx bxs-graduation"></i>
                    </div>
                    <div class="alm-header-body">
                        <span class="alm-kicker">JEJAK LULUSAN</span>
                        <h2 class="alm-title">Alumni {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="alm-sub mb-0">
                            Profil lulusan yang berkarya di dunia industri, berwirausaha, maupun melanjutkan pendidikan tinggi.
                            <span class="alm-count-pill">{{ $alumnis->count() }} Alumni</span>
                        </p>
                    </div>
                </div>

                @if ($alumnis->isEmpty())
                    <div class="info-box alm-empty-box text-center py-5">
                        <div class="alm-empty-icon mb-3"><i class="bx bxs-user-detail"></i></div>
                        <h4 class="mb-2">Belum Ada Data Alumni</h4>
                        <p class="text-muted mb-0">Data alumni yang telah diverifikasi admin akan ditampilkan di halaman ini.</p>
                    </div>
                @else
                    @if ($jurusans->isNotEmpty())
                        <div class="alm-filters mb-4">
                            <button type="button" class="alm-filter-btn active" data-jurusan="all">
                                Semua ({{ $alumnis->count() }})
                            </button>
                            @if ($hasUmum)
                                <button type="button" class="alm-filter-btn" data-jurusan="umum">
                                    Umum ({{ $alumnis->whereNull('jurusan_id')->count() }})
                                </button>
                            @endif
                            @foreach ($jurusans as $jur)
                                <button type="button" class="alm-filter-btn" data-jurusan="j{{ $jur->id }}">
                                    {{ $jur->name }} ({{ $alumnis->where('jurusan_id', $jur->id)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        @foreach ($alumnis as $item)
                            @php $jurKey = $item->jurusan_id ? 'j' . $item->jurusan_id : 'umum'; @endphp
                            <div class="col-md-6 mb-4 alm-col" data-jurusan="{{ $jurKey }}">
                                <article class="alm-card h-100">
                                    <div class="alm-profile">
                                        <img src="{{ $item->foto_url ?? asset('images/avtr.jpg') }}" alt="{{ $item->nama }}" class="alm-avatar">
                                        <div class="alm-meta">
                                            <h3 class="alm-name">{{ $item->nama }}</h3>
                                            <div class="alm-tags">
                                                <span class="alm-angkatan">Angkatan {{ $item->angkatan }}</span>
                                                @if ($item->jurusan)
                                                    <span class="alm-jurusan">{{ $item->jurusan->name }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alm-career">
                                        <span class="alm-job"><i class="bx bx-briefcase-alt-2"></i> {{ $item->status_kerja }}</span>
                                        @if ($item->instansi)
                                            <span class="alm-instansi">{{ $item->instansi }}</span>
                                        @endif
                                    </div>

                                    <blockquote class="alm-quote mb-0">
                                        “{{ $item->pesan }}”
                                    </blockquote>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="info-box alm-side-box mb-4">
                    <div class="alm-side-head">
                        <span class="alm-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>

                    <div class="alm-news-list">
                        @foreach ($berita as $item)
                            <div class="alm-news-item">
                                <img class="alm-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="alm-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="alm-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="alm-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box alm-side-box">
                    <h3 class="font-weight-bold mb-3 alm-events-title">Events Sekolah</h3>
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
    .alm-empty-box,
    .alm-side-box {
        height: auto !important;
        text-align: left !important;
    }

    .alm-empty-box {
        text-align: center !important;
    }

    .alm-empty-icon {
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

    .alm-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .alm-header-icon {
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

    .alm-kicker {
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

    .alm-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .alm-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .alm-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .alm-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .alm-filter-btn {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        border-radius: 30px;
        padding: 6px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.18s;
    }

    .alm-filter-btn:hover {
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-ink, #e64d12);
    }

    .alm-filter-btn.active {
        background: var(--site-accent-light, #ff6b2c);
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-contrast, #fff);
        box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25);
    }

    .alm-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .alm-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(60, 35, 20, 0.09);
    }

    .alm-profile {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    .alm-avatar {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid var(--site-accent-tint-strong, #ffe4d6);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .alm-meta {
        min-width: 0;
        flex: 1;
    }

    .alm-name {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
        line-height: 1.3;
    }

    .alm-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .alm-angkatan {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 20px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .alm-jurusan {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 20px;
        background: var(--site-accent-tint, #fff3ec);
        color: var(--site-accent-ink, #d9480f);
        font-size: 11px;
        font-weight: 600;
    }

    .alm-career {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 10px;
        padding: 8px 12px;
        margin-bottom: 12px;
    }

    .alm-job {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        font-weight: 600;
        color: #0f766e;
    }

    .alm-instansi {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
    }

    .alm-quote {
        font-size: 13.5px;
        font-style: italic;
        color: #4b5563;
        line-height: 1.6;
        margin-top: auto;
    }

    .alm-side-box {
        padding: 22px !important;
    }

    .alm-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .alm-side-icon {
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

    .alm-side-head h3,
    .alm-events-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #2f2420 !important;
    }

    .alm-news-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .alm-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alm-news-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .alm-news-body {
        min-width: 0;
        flex: 1;
    }

    .alm-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .alm-news-link:hover {
        color: var(--site-accent-ink, #ff5821);
        text-decoration: underline;
    }

    .alm-news-date {
        font-size: 12.5px;
        color: #6b7280;
    }

    @media (max-width: 767.98px) {
        .alm-header-card {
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
        var btns = document.querySelectorAll('.alm-filter-btn');
        var cols = document.querySelectorAll('.alm-col[data-jurusan]');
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
