@extends('components.layouts.app')
@section('title', 'Produk Siswa')
@section('content')

<section id="produk-siswa-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Produk Siswa</h1>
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
                    <a href="{{ route('produk.siswa') }}" class="hover:text-white-600 transition duration-300">
                        Produk Siswa
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="row">
            {{-- Etalase Produk Siswa --}}
            <div class="col-lg-8 mb-4">
                <div class="prd-header-card mb-4">
                    <div class="prd-header-icon">
                        <i class="bx bx-package"></i>
                    </div>
                    <div class="prd-header-body">
                        <span class="prd-kicker">TEACHING FACTORY &amp; KREATIVITAS</span>
                        <h2 class="prd-title">Produk Siswa {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                        <p class="prd-sub mb-0">
                            Etalase produk kreatif, jasa kejuruan, dan inovasi hasil karya peserta didik dari berbagai program keahlian.
                            <span class="prd-count-pill">{{ $produks->count() }} Produk</span>
                        </p>
                    </div>
                </div>

                @if ($produks->isEmpty())
                    <div class="info-box prd-empty-box text-center py-5">
                        <div class="prd-empty-icon mb-3"><i class="bx bx-store-alt"></i></div>
                        <h4 class="mb-2">Belum Ada Produk Siswa</h4>
                        <p class="text-muted mb-0">Produk siswa yang dipublikasikan oleh admin atau pengelola jurusan akan tampil otomatis di etalase ini.</p>
                    </div>
                @else
                    @if ($jurusans->isNotEmpty())
                        <div class="prd-filters mb-4">
                            <button type="button" class="prd-filter-btn active" data-jurusan="all">
                                Semua ({{ $produks->count() }})
                            </button>
                            @if ($hasUmum)
                                <button type="button" class="prd-filter-btn" data-jurusan="umum">
                                    Umum ({{ $produks->whereNull('jurusan_id')->count() }})
                                </button>
                            @endif
                            @foreach ($jurusans as $jur)
                                <button type="button" class="prd-filter-btn" data-jurusan="j{{ $jur->id }}">
                                    {{ $jur->name }} ({{ $produks->where('jurusan_id', $jur->id)->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        @foreach ($produks as $item)
                            @php
                                $jurKey = $item->jurusan_id ? 'j' . $item->jurusan_id : 'umum';
                                $excerpt = \Illuminate\Support\Str::limit(
                                    trim(html_entity_decode(strip_tags($item->deskripsi), ENT_QUOTES, 'UTF-8')),
                                    105
                                );
                            @endphp
                            <div class="col-md-6 mb-4 prd-col" data-jurusan="{{ $jurKey }}">
                                <article class="prd-card h-100">
                                    <a href="{{ route('produk.siswa.show', $item->id) }}" class="prd-cover-link">
                                        <img src="{{ $item->cover_url }}" alt="{{ $item->nama_produk }}" class="prd-cover-img">
                                        @if ($item->kategori)
                                            <span class="prd-badge-cat">{{ $item->kategori }}</span>
                                        @endif
                                        @if ($item->harga)
                                            <span class="prd-badge-price">{{ $item->harga }}</span>
                                        @endif
                                    </a>

                                    <div class="prd-card-body">
                                        <div class="prd-meta-top">
                                            <span class="prd-jurusan-tag">{{ $item->jurusan?->name ?? 'Umum / Lintas Jurusan' }}</span>
                                            @if ($item->kelas)
                                                <span class="prd-kelas-tag">{{ $item->kelas }}</span>
                                            @endif
                                        </div>

                                        <h3 class="prd-card-title">
                                            <a href="{{ route('produk.siswa.show', $item->id) }}">{{ $item->nama_produk }}</a>
                                        </h3>

                                        <div class="prd-pembuat">
                                            <i class="bx bx-user"></i> {{ $item->pembuat }}
                                        </div>

                                        @if ($excerpt !== '')
                                            <p class="prd-excerpt">{{ $excerpt }}</p>
                                        @endif

                                        <div class="prd-card-foot">
                                            <a href="{{ route('produk.siswa.show', $item->id) }}" class="btn btn-sm btn-orange w-100">
                                                Lihat Detail Produk <i class="bx bx-right-arrow-alt"></i>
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
                <div class="info-box prd-side-box mb-4">
                    <div class="prd-side-head">
                        <span class="prd-side-icon"><i class="bx bx-link"></i></span>
                        <h3 class="mb-0">Update Berita</h3>
                    </div>

                    <div class="prd-news-list">
                        @foreach ($berita as $item)
                            <div class="prd-news-item">
                                <img class="prd-news-thumb" src="{{ asset('images/berita/' . $item->foto1) }}" alt="{{ $item->title }}">
                                <div class="prd-news-body">
                                    <a href="{{ url('show/' . $item->id) }}" class="prd-news-link">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->title), 44) }}
                                    </a>
                                    <span class="prd-news-date">{{ date('d-M-Y', strtotime($item->edit_at ?? $item->created_at)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-box prd-side-box">
                    <h3 class="font-weight-bold mb-3 prd-events-title">Events Sekolah</h3>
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
    .prd-empty-box,
    .prd-side-box {
        height: auto !important;
        text-align: left !important;
    }

    .prd-empty-box {
        text-align: center !important;
    }

    .prd-empty-icon {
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

    .prd-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .prd-header-icon {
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

    .prd-kicker {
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

    .prd-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .prd-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .prd-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .prd-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .prd-filter-btn {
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

    .prd-filter-btn:hover {
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-ink, #e64d12);
    }

    .prd-filter-btn.active {
        background: var(--site-accent-light, #ff6b2c);
        border-color: var(--site-accent-light, #ff6b2c);
        color: var(--site-accent-contrast, #fff);
        box-shadow: 0 4px 12px rgba(var(--site-accent-light-rgb, 255, 107, 44), 0.25);
    }

    .prd-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .prd-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(60, 35, 20, 0.1);
    }

    .prd-cover-link {
        position: relative;
        display: block;
        height: 205px;
        background: #f8fafc;
        overflow: hidden;
    }

    .prd-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .prd-card:hover .prd-cover-img {
        transform: scale(1.04);
    }

    .prd-badge-cat {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 11px;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.78);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }

    .prd-badge-price {
        position: absolute;
        bottom: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        background: rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.94);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.16);
    }

    .prd-card-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .prd-meta-top {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }

    .prd-jurusan-tag {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        background: var(--site-accent-tint, #fff3ec);
        color: var(--site-accent-ink, #d9480f);
        font-size: 11.5px;
        font-weight: 600;
    }

    .prd-kelas-tag {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
    }

    .prd-card-title {
        font-size: 17px;
        font-weight: 700;
        line-height: 1.35;
        margin: 0 0 8px;
    }

    .prd-card-title a {
        color: #1f2937;
        text-decoration: none;
    }

    .prd-card-title a:hover {
        color: var(--site-accent-ink, #e64d12);
    }

    .prd-pembuat {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .prd-excerpt {
        font-size: 13.5px;
        color: #4b5563;
        line-height: 1.55;
        margin: 0 0 14px;
    }

    .prd-card-foot {
        margin-top: auto;
    }

    .prd-side-box {
        padding: 22px !important;
    }

    .prd-side-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .prd-side-icon {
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

    .prd-side-head h3,
    .prd-events-title {
        margin: 0 !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #2f2420 !important;
    }

    .prd-news-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .prd-news-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .prd-news-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .prd-news-body {
        min-width: 0;
        flex: 1;
    }

    .prd-news-link {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--site-accent-ink, #e64d12);
        line-height: 1.35;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .prd-news-link:hover {
        color: var(--site-accent-ink, #ff5821);
        text-decoration: underline;
    }

    .prd-news-date {
        font-size: 12.5px;
        color: #6b7280;
    }

    @media (max-width: 767.98px) {
        .prd-header-card {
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
        var btns = document.querySelectorAll('.prd-filter-btn');
        var cols = document.querySelectorAll('.prd-col[data-jurusan]');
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
