@extends('components.layouts.app')
@section('title', 'Struktur Organisasi')
@section('content')

<section id="struktur-organisasi" class="py-5 bg-white">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Struktur Organisasi Sekolah</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                        Beranda
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ url('struktur/organisasi') }}" class="hover:text-white-600 transition duration-300">
                        Struktur Organisasi
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="mb-2">Struktur Organisasi SMKN 1 Seputih Agung</h2>
            <p class="text-muted mb-0">Bagan kepemimpinan, koordinasi bidang, program keahlian, dan unsur sekolah</p>
        </div>

        @php
            $g = $strukturGroups ?? collect();
            $lvl1 = $g->get(1, collect()); // Kepala Sekolah
            $lvl2 = $g->get(2, collect()); // Komite Sekolah
            $lvl3 = $g->get(3, collect()); // Kepala TU & Waka
            $lvl4 = $g->get(4, collect()); // Kepala Program Keahlian
            $lvl5 = $g->get(5, collect()); // Guru, wali kelas, teknisi
            $lvl6 = $g->get(6, collect()); // Peserta didik
            $hasAny = $lvl1->isNotEmpty() || $lvl2->isNotEmpty() || $lvl3->isNotEmpty() || $lvl4->isNotEmpty() || $lvl5->isNotEmpty() || $lvl6->isNotEmpty();
        @endphp

        @if (!$hasAny)
            <div class="alert alert-info text-center">
                Data struktur organisasi belum tersedia.
            </div>
        @else
            <div class="so-chart">
                {{-- Level 1 (Kepala Sekolah) & Level 2 (Komite Sekolah) --}}
                @if ($lvl1->isNotEmpty() || $lvl2->isNotEmpty())
                    <div class="so-top-grid">
                        <div class="so-top-spacer"></div>

                        <div class="so-top-center">
                            @foreach ($lvl1 as $person)
                                <div class="so-card so-card-teal so-card-kepsek">
                                    <div class="so-card-head">
                                        <div class="so-card-title">{{ $person->jabatan }}</div>
                                        @if ($person->bidang)
                                            <div class="so-card-sub">{{ $person->bidang }}</div>
                                        @endif
                                    </div>
                                    @if ($person->nama || $person->foto_url || $person->nip)
                                        <div class="so-card-person">
                                            @if ($person->foto_url)
                                                <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                            @endif
                                            <div class="so-person-meta">
                                                @if ($person->nama)
                                                    <div class="so-person-name">{{ $person->nama }}</div>
                                                @endif
                                                @if ($person->nip)
                                                    <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="so-top-right">
                            @if ($lvl2->isNotEmpty())
                                @if ($lvl1->isNotEmpty())
                                    <span class="so-dash-h" aria-hidden="true"></span>
                                @endif
                                <div class="so-komite-stack">
                                    @foreach ($lvl2 as $person)
                                        <div class="so-card so-card-gray so-card-komite">
                                            <div class="so-card-head">
                                                <div class="so-card-title">{{ $person->jabatan }}</div>
                                                @if ($person->bidang)
                                                    <div class="so-card-sub">{{ $person->bidang }}</div>
                                                @endif
                                            </div>
                                            @if ($person->nama || $person->foto_url || $person->nip)
                                                <div class="so-card-person">
                                                    @if ($person->foto_url)
                                                        <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                                    @endif
                                                    <div class="so-person-meta">
                                                        @if ($person->nama)
                                                            <div class="so-person-name">{{ $person->nama }}</div>
                                                        @endif
                                                        @if ($person->nip)
                                                            <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Batang vertikal ke Level 3 (Kepala TU & Waka) --}}
                @if ($lvl1->isNotEmpty() && $lvl3->isNotEmpty())
                    <div class="so-trunk-down" aria-hidden="true"></div>
                @endif

                {{-- Level 3: Kepala TU & Waka --}}
                @if ($lvl3->isNotEmpty())
                    <div class="so-branch-row {{ $lvl1->isEmpty() ? 'no-trunk' : '' }}">
                        @foreach ($lvl3 as $person)
                            <div class="so-branch-col">
                                @if ($lvl1->isNotEmpty())
                                    <span class="so-col-arrow" aria-hidden="true"></span>
                                @endif
                                <div class="so-card so-card-teal so-card-waka">
                                    <div class="so-card-head">
                                        <div class="so-card-title">{{ $person->jabatan }}</div>
                                        @if ($person->bidang)
                                            <div class="so-card-sub">{{ $person->bidang }}</div>
                                        @endif
                                    </div>
                                    @if ($person->nama || $person->foto_url || $person->nip)
                                        <div class="so-card-person">
                                            @if ($person->foto_url)
                                                <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                            @endif
                                            <div class="so-person-meta">
                                                @if ($person->nama)
                                                    <div class="so-person-name">{{ $person->nama }}</div>
                                                @endif
                                                @if ($person->nip)
                                                    <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Panah turun menuju Level 4 (Kepala program keahlian) --}}
                @if ($lvl4->isNotEmpty())
                    @if ($lvl1->isNotEmpty() || $lvl3->isNotEmpty())
                        <div class="so-arrow-down" aria-hidden="true"></div>
                    @endif

                    <div class="so-kaprog-container">
                        <div class="so-kaprog-heading">Kepala program keahlian</div>
                        <div class="so-kaprog-grid">
                            @foreach ($lvl4 as $person)
                                <div class="so-card so-card-peach so-card-kaprog">
                                    <div class="so-card-head">
                                        <div class="so-card-title">{{ $person->jabatan }}</div>
                                        @if ($person->bidang)
                                            <div class="so-card-sub">{{ $person->bidang }}</div>
                                        @endif
                                    </div>
                                    @if ($person->nama || $person->foto_url || $person->nip)
                                        <div class="so-card-person">
                                            @if ($person->foto_url)
                                                <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                            @endif
                                            <div class="so-person-meta">
                                                @if ($person->nama)
                                                    <div class="so-person-name">{{ $person->nama }}</div>
                                                @endif
                                                @if ($person->nip)
                                                    <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Level 5: Guru, wali kelas, teknisi --}}
                @if ($lvl5->isNotEmpty())
                    @if ($lvl1->isNotEmpty() || $lvl3->isNotEmpty() || $lvl4->isNotEmpty())
                        <div class="so-arrow-down" aria-hidden="true"></div>
                    @endif

                    <div class="so-wide-row">
                        @foreach ($lvl5 as $person)
                            <div class="so-card so-card-gray so-card-wide">
                                <div class="so-card-head">
                                    <div class="so-card-title">{{ $person->jabatan }}</div>
                                    @if ($person->bidang)
                                        <div class="so-card-sub">{{ $person->bidang }}</div>
                                    @endif
                                </div>
                                @if ($person->nama || $person->foto_url || $person->nip)
                                    <div class="so-card-person">
                                        @if ($person->foto_url)
                                            <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                        @endif
                                        <div class="so-person-meta">
                                            @if ($person->nama)
                                                <div class="so-person-name">{{ $person->nama }}</div>
                                            @endif
                                            @if ($person->nip)
                                                <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Level 6: Peserta didik --}}
                @if ($lvl6->isNotEmpty())
                    @if ($lvl1->isNotEmpty() || $lvl3->isNotEmpty() || $lvl4->isNotEmpty() || $lvl5->isNotEmpty())
                        <div class="so-arrow-down" aria-hidden="true"></div>
                    @endif

                    <div class="so-wide-row">
                        @foreach ($lvl6 as $person)
                            <div class="so-card so-card-gray so-card-wide so-card-peserta">
                                <div class="so-card-head">
                                    <div class="so-card-title">{{ $person->jabatan }}</div>
                                    @if ($person->bidang)
                                        <div class="so-card-sub">{{ $person->bidang }}</div>
                                    @endif
                                </div>
                                @if ($person->nama || $person->foto_url || $person->nip)
                                    <div class="so-card-person">
                                        @if ($person->foto_url)
                                            <img src="{{ $person->foto_url }}" alt="{{ $person->nama ?? $person->jabatan }}" class="so-avatar">
                                        @endif
                                        <div class="so-person-meta">
                                            @if ($person->nama)
                                                <div class="so-person-name">{{ $person->nama }}</div>
                                            @endif
                                            @if ($person->nip)
                                                <div class="so-person-nip">NIP. {{ $person->nip }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection

@push('css')
<style>
    .so-chart {
        max-width: 1120px;
        margin: 0 auto;
        padding: 4px 0 12px;
    }

    /* Kartu Umum */
    .so-card {
        border-radius: 12px;
        padding: 14px 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }

    .so-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }

    .so-card-title {
        font-size: 15px;
        font-weight: 600;
        line-height: 1.3;
    }

    .so-card-sub {
        font-size: 13px;
        margin-top: 2px;
        line-height: 1.3;
    }

    /* Warna Palet Sesuai Bagan */
    .so-card-teal {
        background: #e6f4f1;
        border: 1.5px solid #2c8a7d;
    }
    .so-card-teal .so-card-title { color: #0c544b; }
    .so-card-teal .so-card-sub { color: #167669; }

    .so-card-gray {
        background: #eeeeee;
        border: 1.5px solid #9ca3af;
    }
    .so-card-gray .so-card-title { color: #1f2937; }
    .so-card-gray .so-card-sub { color: #4b5563; }

    .so-card-peach {
        background: var(--site-accent-tint-2, #fdf0ea);
        border: 1.5px solid #c9886c;
    }
    .so-card-peach .so-card-title { color: #6b2e18; }
    .so-card-peach .so-card-sub { color: #9b4e30; }

    /* Blok Nama & Foto Pejabat Opsional */
    .so-card-person {
        margin-top: 9px;
        padding-top: 8px;
        border-top: 1px solid rgba(15, 23, 42, 0.09);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-align: left;
    }

    .so-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 1.5px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.14);
    }

    .so-person-meta {
        min-width: 0;
        overflow-wrap: break-word;
    }

    .so-person-name {
        font-size: 12px;
        font-weight: 500;
        color: #1f2937;
        line-height: 1.3;
    }

    .so-person-nip {
        font-size: 10.5px;
        color: #6b7280;
        line-height: 1.25;
        margin-top: 1px;
    }

    /* Baris Atas: Kepala Sekolah Center + Komite Sekolah Kanan */
    .so-top-grid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
    }

    .so-top-center {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .so-card-kepsek {
        min-width: 260px;
        max-width: 320px;
        padding: 15px 24px;
    }

    .so-top-right {
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .so-dash-h {
        width: 44px;
        height: 0;
        border-top: 2px dashed #cbd5e1;
        flex-shrink: 0;
    }

    .so-komite-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .so-card-komite {
        min-width: 195px;
        max-width: 240px;
        padding: 15px 20px;
    }

    /* Batang Turun & Percabangan ke Level 3 */
    .so-trunk-down {
        width: 2px;
        height: 24px;
        background: #8c9198;
        margin: 0 auto;
    }

    .so-branch-row {
        display: flex;
        justify-content: center;
        align-items: stretch;
    }

    .so-branch-col {
        flex: 1 1 0;
        max-width: 215px;
        padding: 24px 8px 0;
        position: relative;
        display: flex;
    }

    .so-card-waka {
        width: 100%;
    }

    .so-branch-row:not(.no-trunk) .so-branch-col::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: #8c9198;
    }

    .so-branch-row:not(.no-trunk) .so-branch-col:first-child::before {
        left: 50%;
        width: 50%;
    }

    .so-branch-row:not(.no-trunk) .so-branch-col:last-child::before {
        left: 0;
        width: 50%;
    }

    .so-branch-row:not(.no-trunk) .so-branch-col:only-child::before {
        display: none;
    }

    .so-branch-row:not(.no-trunk) .so-branch-col::after {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 23px;
        background: #8c9198;
    }

    .so-col-arrow {
        position: absolute;
        top: 14px;
        left: 50%;
        width: 8px;
        height: 8px;
        border-right: 2px solid #8c9198;
        border-bottom: 2px solid #8c9198;
        transform: translateX(-50%) rotate(45deg);
        z-index: 1;
    }

    /* Panah Vertikal Antar Tingkat */
    .so-arrow-down {
        width: 2px;
        height: 30px;
        background: #8c9198;
        margin: 0 auto;
        position: relative;
    }

    .so-arrow-down::after {
        content: '';
        position: absolute;
        bottom: 1px;
        left: 50%;
        width: 8px;
        height: 8px;
        border-right: 2px solid #8c9198;
        border-bottom: 2px solid #8c9198;
        transform: translateX(-50%) rotate(45deg);
    }

    /* Kotak Putus-Putus Level 4 (Kepala Program Keahlian) */
    .so-kaprog-container {
        border: 1.5px dashed #d1d5db;
        border-radius: 18px;
        padding: 18px 20px 22px;
        background: #ffffff;
        max-width: 1060px;
        margin: 0 auto;
    }

    .so-kaprog-heading {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 14px;
        padding-left: 4px;
        text-align: left;
    }

    .so-kaprog-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
    }

    .so-card-kaprog {
        flex: 1 1 175px;
        min-width: 165px;
        max-width: 210px;
    }

    /* Level 5 & 6 */
    .so-wide-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
    }

    .so-card-wide {
        min-width: 320px;
        max-width: 440px;
        padding: 15px 32px;
    }

    .so-card-peserta {
        min-width: 260px;
        max-width: 360px;
    }

    /* Responsif Tablet & Ponsel */
    @media (max-width: 991.98px) {
        .so-top-grid {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .so-top-spacer,
        .so-dash-h,
        .so-trunk-down,
        .so-col-arrow {
            display: none;
        }

        .so-branch-row {
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 14px;
        }

        .so-branch-col {
            flex: 1 1 210px;
            max-width: 280px;
            padding: 0;
        }

        .so-branch-row:not(.no-trunk) .so-branch-col::before,
        .so-branch-row:not(.no-trunk) .so-branch-col::after {
            display: none;
        }

        .so-arrow-down {
            height: 22px;
            margin: 8px auto;
        }

        .so-card-wide {
            min-width: 250px;
            width: 100%;
            max-width: 380px;
        }
    }
</style>
@endpush
