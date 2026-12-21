@extends('components.layouts.app')
@section('title', 'Peraturan Akademik')
@section('content')

<section id="peraturan-akademik-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 200px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Peraturan Akademik</h1>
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
                    <a href="{{ route('peraturan-akademik') }}" class="hover:text-white-600 transition duration-300">
                        Peraturan Akademik
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5 text-left">
        <div class="pa-header-card mb-4">
            <div class="pa-header-icon">
                <i class="bx bx-list-ul"></i>
            </div>
            <div>
                <span class="pa-kicker">KESISWAAN</span>
                <h2 class="pa-title">Peraturan Akademik {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                <p class="pa-sub mb-0">
                    Pedoman dan ketentuan akademik yang berlaku bagi siswa.
                    <span class="pa-count-pill">{{ $items->count() }} Peraturan</span>
                </p>
            </div>
        </div>

        @if ($items->isEmpty())
            <div class="info-box pa-empty-box text-center py-5">
                <div class="pa-empty-icon mb-3"><i class="bx bx-file-blank"></i></div>
                <h4 class="mb-2">Belum Ada Peraturan Akademik</h4>
                <p class="text-muted mb-0">Peraturan yang dipublikasikan melalui admin akan tampil di halaman ini.</p>
            </div>
        @else
            <div class="pa-list">
                @foreach ($items as $item)
                    @php
                        $desc = (string) $item->deskripsi;
                        $descHasHtml = $desc !== strip_tags($desc);
                    @endphp
                    <article class="pa-card">
                        <div class="pa-num">{{ $loop->iteration }}</div>
                        <div class="pa-body">
                            <div class="pa-head">
                                <h3 class="pa-item-title">{{ $item->nama }}</h3>
                            </div>

                            @if (filled($item->deskripsi))
                                <div class="pa-desc">{!! $descHasHtml ? $desc : nl2br(e($desc)) !!}</div>
                            @endif

                            @if (count($item->files_list) > 0)
                                <div class="pa-files">
                                    <div class="pa-files-label"><i class="bx bxs-file-pdf"></i> Lampiran PDF</div>
                                    <div class="pa-file-list">
                                        @foreach ($item->files_list as $file)
                                            @php $fileUrl = $item->getFileUrl($file); @endphp
                                            <div class="pa-file-item">
                                                <button type="button" class="pa-file-preview" title="Preview {{ $file }}" aria-label="Preview {{ $file }}"
                                                        data-pdf-preview data-pdf-url="{{ $fileUrl }}" data-pdf-title="{{ $file }}">
                                                    <i class="bx bxs-file-pdf"></i>
                                                    <span>{{ $file }}</span>
                                                </button>
                                                <a href="{{ $fileUrl }}" download="{{ $file }}" class="pa-file-download" title="Download {{ $file }}" aria-label="Download {{ $file }}">
                                                    <i class="bx bx-download"></i>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<x-pdf-preview-modal />

@endsection

@push('css')
<style>
    .pa-empty-box {
        height: auto !important;
        text-align: center !important;
    }

    .pa-empty-icon {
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

    .pa-header-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: linear-gradient(135deg, var(--site-accent-tint-2, #fff7f2) 0%, #ffffff 75%);
        border: 1px solid var(--site-accent-tint-strong, #fde2d2);
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .pa-header-icon {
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

    .pa-kicker {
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

    .pa-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 4px;
    }

    .pa-sub {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.5;
    }

    .pa-count-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ffefe7;
        color: var(--site-accent-ink, #d9480f);
    }

    .pa-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .pa-card {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        background: #fff;
        border: 1px solid var(--site-border-soft, #efe4dc);
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 6px 20px rgba(60, 35, 20, 0.05);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .pa-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(60, 35, 20, 0.09);
    }

    .pa-num {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12));
        color: var(--site-accent-contrast, #fff);
        font-size: 16px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 14px rgba(var(--site-accent-dark-rgb, 230, 77, 18), 0.22);
    }

    .pa-body {
        min-width: 0;
        flex: 1;
    }

    .pa-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .pa-item-title {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
        color: #1f2937;
        margin: 0;
    }

    .pa-desc {
        font-size: 14.5px;
        line-height: 1.75;
        color: #4b5563;
        word-break: break-word;
    }

    .pa-desc p { margin: 0 0 10px; }
    .pa-desc p:last-child { margin-bottom: 0; }
    .pa-desc ul,
    .pa-desc ol { padding-left: 22px; margin: 0 0 10px; }
    .pa-desc li { margin-bottom: 4px; }
    .pa-desc a { color: var(--site-accent-ink, #e64d12); text-decoration: underline; }
    .pa-desc img { max-width: 100%; height: auto; border-radius: 10px; margin: 6px 0; }
    .pa-desc h1,
    .pa-desc h2,
    .pa-desc h3,
    .pa-desc h4,
    .pa-desc h5,
    .pa-desc h6 { color: #1f2937; font-weight: 700; line-height: 1.4; margin: 12px 0 8px; }
    .pa-desc blockquote { margin: 10px 0; padding: 8px 14px; border-left: 4px solid var(--site-accent-lighter, #ffb08a); background: var(--site-accent-tint-2, #fff7f2); border-radius: 0 8px 8px 0; }
    .pa-desc table { width: 100%; border-collapse: collapse; margin: 8px 0 12px; }
    .pa-desc table th,
    .pa-desc table td { border: 1px solid #e5e7eb; padding: 6px 10px; text-align: left; }

    .pa-files {
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #fff8f8;
        border: 1px solid #fbdcdc;
    }

    .pa-files-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #b71c1c;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .pa-files-label i {
        font-size: 17px;
        line-height: 1;
    }

    .pa-file-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pa-file-item {
        display: inline-flex;
        align-items: stretch;
        max-width: 100%;
        border-radius: 9px;
        background: #fff;
        border: 1px solid #f3c2c2;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .pa-file-item:hover {
        border-color: #e57373;
        box-shadow: 0 4px 12px rgba(183, 28, 28, 0.1);
        transform: translateY(-1px);
    }

    .pa-file-preview {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        max-width: 100%;
        padding: 6px 10px 6px 12px;
        border: 0;
        background: transparent;
        color: #b71c1c;
        font-size: 12.5px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .pa-file-preview:hover {
        background: #ffecec;
        color: #8e0000;
    }

    .pa-file-preview > span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pa-file-preview > i {
        font-size: 17px;
        line-height: 1;
        flex-shrink: 0;
    }

    .pa-file-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        border-left: 1px solid #f6d7d7;
        background: #fff6f6;
        color: #b71c1c;
        font-size: 16px;
        line-height: 1;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .pa-file-download:hover {
        background: #d32f2f;
        border-left-color: #d32f2f;
        color: #fff;
        text-decoration: none;
    }

    @media (max-width: 767.98px) {
        .pa-header-card {
            flex-direction: column;
            text-align: center;
            padding: 18px;
        }

        .pa-card {
            padding: 16px;
        }
    }
</style>
@endpush


