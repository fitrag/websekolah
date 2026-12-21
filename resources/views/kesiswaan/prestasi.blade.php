@extends('components.layouts.app')
@section('title', 'Prestasi Siswa')
@section('content')

<section id="prestasi-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Prestasi Siswa</h1>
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
                    <a href="{{ route('prestasi.siswa') }}" class="hover:text-white-600 transition duration-300">
                        Prestasi Siswa
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Daftar Prestasi Siswa --}}
            <div class="col-lg-8 mb-4">
                <div class="prs-header-card mb-4">
                    <div class="prs-header-icon">
                        <i class="bx bx-trophy"></i>
                    </div>
                    <div class="prs-header-body">
                        <span class="prs-kicker">REKAM JEJAK KEJUARAAN</span>
                        <h2 class="prs-title">Prestasi Siswa {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="prs-sub mb-0">
                            Capaian prestasi akademik maupun non-akademik siswa dari seluruh program keahlian.
                            <span class="prs-count-pill">{{ $prestasis->count() }} Prestasi</span>
                        </p>
                    </div>
                </div>

                @if ($prestasis->isEmpty())
                    <div class="info-box prs-empty-box text-center py-5">
                        <div class="prs-empty-icon mb-3"><i class="bx bx-award"></i></div>
                        <h4 class="mb-2">Belum Ada Data Prestasi Siswa</h4>
                        <p class="text-muted mb-0">Data prestasi kategori <strong>Prestasi</strong> yang dipublikasikan melalui admin Portofolio akan otomatis tampil di halaman ini.</p>
                    </div>
                @else
                    @if ($jurusans->isNotEmpty())
                        <div class="prs-filters mb-4">
                            <button type="button" class="prs-filter-btn active" data-jurusan="all">
                                Semua ({{ $prestasis->count() }})
                            </button>
                            @if ($hasUmum)
                                <button type="button" class="prs-filter-btn" data-jurusan="umum">
                                    Umum ({{ $prestasis->whereNull('jurusan_id')->count() }})
                                </button>
                            @endif
                            @foreach ($jurusans as $jur)
                                <button type="button" class="prs-filter-btn" data-jurusan="j{{ $jur->id }}">
                                    {{ $jur->name }} ({{ $prestasis->where('jurusan_id', $jur->id)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        @foreach ($prestasis as $item)
                            @php
                                $jurKey = $item->jurusan_id ? 'j' . $item->jurusan_id : 'umum';
                                $excerpt = \Illuminate\Support\Str::limit(
                                    trim(html_entity_decode(strip_tags($item->deskripsi), ENT_QUOTES, 'UTF-8')),
                                    110
                                );
                            @endphp
                            <div class="col-md-6 mb-4 prs-col" data-jurusan="{{ $jurKey }}">
                                <article class="prs-card h-100">
                                    <a href="{{ route('portofolio.show', $item->id) }}" class="prs-cover-link">
                                        <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="prs-cover-img">
                                        <span class="prs-badge-cat"><i class="bx bx-trophy"></i> Prestasi</span>
                                        @if ($item->tahun)
                                            <span class="prs-badge-year">{{ $item->tahun }}</span>
                                        @endif
                                    </a>

                                    <div class="prs-card-body">
                                        <div class="prs-meta-top">
                                            <span class="prs-jurusan-tag">{{ $item->jurusan?->name ?? 'Umum / Semua Jurusan' }}</span>
                                        </div>

                                        <h3 class="prs-card-title">
                                            <a href="{{ route('portofolio.show', $item->id) }}">{{ $item->judul }}</a>
                                        </h3>

                                        @if ($item->pembuat)
                                            <div class="prs-pembuat">
                                                <i class="bx bx-user"></i> {{ $item->pembuat }}
                                            </div>
                                        @endif

                                        @if ($excerpt !== '')
                                            <p class="prs-excerpt">{{ $excerpt }}</p>
                                        @endif

                                        <div class="prs-card-foot">
                                            <a href="{{ route('portofolio.show', $item->id) }}" class="btn btn-sm btn-orange w-100">
                                                Lihat Detail Prestasi <i class="bx bx-right-arrow-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar Kanan --}}
            <div class="col-lg-4">
                <div class="info-box prs-side-box mb-4">
                    <div class="prs-side-head">
                        <span class="prs-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>

                    <div class="prs-news-list">
                        @foreach ($berita as $item)
                            <div class="prs-news-item">
                                <img class="prs-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="prs-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="prs-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="prs-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box prs-side-box">
                    <h3 class="font-weight-bold mb-3 prs-events-title">Events Sekolah</h3>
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
    .prs-empty-box,
    .prs-side-box {
        height: auto !important;
        text-align: left !important;
    }

    .prs-empty-box {
        text-align: center !important;
    }

    .prs-empty-icon {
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

    .prs-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .prs-header-icon {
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

    .prs-kicker {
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

    .prs-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .prs-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .prs-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .prs-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .prs-filter-btn {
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

    .prs-filter-btn:hover {
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-ink, #e64d12);
    }

    .prs-filter-btn.active {
        background: var(--site-accent-light, #ff6b2c);
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-contrast, #fff);
        box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25);
    }

    .prs-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .prs-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(60, 35, 20, 0.1);
    }

    .prs-cover-link {
        position: relative;
        display: block;
        height: 205px;
        background: #f8fafc;
        overflow: hidden;
    }

    .prs-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .prs-card:hover .prs-cover-img {
        transform: scale(1.04);
    }

    .prs-badge-cat {
        position: absolute;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 20px;
        background: rgba(var(--site-accent-rgb, 255, 88, 33), 0.92);
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
    }

    .prs-badge-year {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 10px;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.78);
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
    }

    .prs-card-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .prs-meta-top {
        margin-bottom: 8px;
    }

    .prs-jurusan-tag {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        background: var(--site-accent-tint, #fff3ec);
        color: var(--site-accent-ink, #d9480f);
        font-size: 11.5px;
        font-weight: 600;
    }

    .prs-card-title {
        font-size: 17px;
        font-weight: 700;
        line-height: 1.35;
        margin: 0 0 8px;
    }

    .prs-card-title a {
        color: #1f2937;
        text-decoration: none;
    }

    .prs-card-title a:hover {
        color: var(--site-accent-ink, #e64d12);
    }

    .prs-pembuat {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .prs-excerpt {
        font-size: 13.5px;
        color: #4b5563;
        line-height: 1.55;
        margin: 0 0 14px;
    }

    .prs-card-foot {
        margin-top: auto;
    }

    /* Sidebar */
    .prs-side-box {
        padding: 22px !important;
    }

    .prs-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .prs-side-icon {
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

    .prs-side-head h3,
    .prs-events-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #2f2420 !important;
    }

    .prs-news-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .prs-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .prs-news-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .prs-news-body {
        min-width: 0;
        flex: 1;
    }

    .prs-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .prs-news-link:hover {
        color: var(--site-accent-ink, #ff5821);
        text-decoration: underline;
    }

    .prs-news-date {
        font-size: 12.5px;
        color: #6b7280;
    }

    @media (max-width: 767.98px) {
        .prs-header-card {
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
        var btns = document.querySelectorAll('.prs-filter-btn');
        var cols = document.querySelectorAll('.prs-col[data-jurusan]');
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
