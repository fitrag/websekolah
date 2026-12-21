@extends('components.layouts.app')
@section('title', 'event ' . $event->name)
@section('content')

    <section id="deatilberita" class="contact">
        <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . $pengaturan->header_content) }}'); height: 200px;"> 
            <div class="overlay-berita">
                <div class="container">
                    <br>
                        <h1>{{ $event->judul }}</h1> 
                        <br>
                        <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                                <a href="#" class="hover:text-white-600 transition duration-300">
                                    Beranda
                                </a>
                                <span class="mx-2">/</span>
                                <a href="#" class="hover:text-white-600 transition duration-300">
                                    Event
                                </a>
                            
                                
                        </nav>  
                </div>
            </div>
        </div>
        <div class="container">
            
            
            <div class="row justify-content mt-4">

                <div class="col-xl-8 col-lg-4" data-aos="fade-up">
                    <div class="info-box">
                        <i class="bx bx-book"></i>
                        
                        <h3> {{  $event->judul }} </h3>
                         <br>   
                        <div class="container text-justify mt-3">
                            {!! $event->isi !!}
                        </div>

                        @php
                            $evFiles = $event->files_list;
                            $evImages = array_values(array_filter($evFiles, fn ($f) => \App\Models\Ivent::isImage($f)));
                            $evPdfs = array_values(array_filter($evFiles, fn ($f) => strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf'));
                        @endphp

                        @if (count($evImages))
                            <div class="evt-attach-block mt-4">
                                <h4 class="evt-attach-title"><i class="bx bx-images"></i> Galeri Gambar</h4>
                                <div class="evt-gallery">
                                    @foreach ($evImages as $img)
                                        <a href="{{ $event->getFileUrl($img) }}" rel="noopener" class="evt-gallery-item evt-gallery-open"
                                           data-image-url="{{ $event->getFileUrl($img) }}"
                                           data-image-title="{{ $event->judul }}">
                                            <img src="{{ $event->getFileUrl($img) }}" alt="{{ $event->judul }} - Gambar {{ $loop->iteration }}" loading="lazy" decoding="async">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (count($evPdfs))
                            <div class="evt-attach-block mt-4">
                                <h4 class="evt-attach-title"><i class="bx bxs-file-pdf"></i> Lampiran PDF</h4>
                                <div class="evt-pdf-list">
                                    @foreach ($evPdfs as $pdf)
                                        @php $pdfUrl = $event->getFileUrl($pdf); @endphp
                                        <div class="evt-pdf-item">
                                            <button type="button" class="evt-pdf-open" title="Preview {{ $pdf }}" aria-label="Preview {{ $pdf }}"
                                                    data-pdf-preview data-pdf-url="{{ $pdfUrl }}" data-pdf-title="{{ $pdf }}">
                                                <span class="evt-pdf-icon"><i class="bx bxs-file-pdf"></i></span>
                                                <span class="evt-pdf-info">
                                                    <span class="evt-pdf-name">Lampiran PDF {{ $loop->iteration }}</span>
                                                    <span class="evt-pdf-file">{{ $pdf }}</span>
                                                </span>
                                            </button>
                                            <a href="{{ $pdfUrl }}" download="{{ $pdf }}" class="evt-pdf-download" title="Download {{ $pdf }}" aria-label="Download {{ $pdf }}">
                                                <i class="bx bx-download"></i> <span>Unduh</span>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="text-secondary py-2 ">
                            &middot; {{ $event->created_at->diffForHumans() }}
                            &middot;
                        </div>
                    </div>
                </div>
                <br>

                @include('components.eventsekolah')
                
            </div>

        </div>
    </section>

    {{-- Modal preview gambar event --}}
    <div id="evtLightbox" class="evt-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Preview gambar">
        <div class="evt-lightbox-dialog">
            <div class="evt-lightbox-head">
                <span id="evtLightboxTitle" class="evt-lightbox-title"></span>
                <button type="button" id="evtLightboxClose" class="evt-lightbox-close" aria-label="Tutup">&times;</button>
            </div>
            <img id="evtLightboxImg" src="" alt="" class="evt-lightbox-img">
        </div>
    </div>

    <x-pdf-preview-modal />
@endsection

@push('css')
<style>
    .evt-attach-block {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid #eef1f6;
    }

    .evt-attach-title {
        font-size: 16px;
        font-weight: 700;
        color: #2b1b14;
        margin: 0 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .evt-attach-title i {
        color: var(--site-accent-ink, #ff5821);
        font-size: 20px;
    }

    .evt-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
    }

    .evt-gallery-item {
        display: block;
        height: 130px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--site-border-soft, #f0e6df);
        background: #f8fafc;
        box-shadow: 0 4px 12px rgba(60, 35, 20, 0.06);
    }

    .evt-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .evt-gallery-item:hover img {
        transform: scale(1.05);
    }

    .evt-pdf-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .evt-pdf-item {
        display: flex;
        align-items: stretch;
        border: 1px solid #f6d7d7;
        border-radius: 12px;
        background: #fff8f8;
        overflow: hidden;
        transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .evt-pdf-item:hover {
        background: #fff0f0;
        border-color: #efb6b6;
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.08);
    }

    .evt-pdf-open {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border: 0;
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .evt-pdf-open:focus-visible,
    .evt-pdf-download:focus-visible {
        outline: 2px solid #ef9a9a;
        outline-offset: -2px;
    }

    .evt-pdf-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #ffe3e3;
        color: #d32f2f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .evt-pdf-info {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        line-height: 1.35;
    }

    .evt-pdf-name {
        font-size: 14px;
        font-weight: 600;
        color: #7f1d1d;
    }

    .evt-pdf-file {
        font-size: 11.5px;
        color: #9ca3af;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .evt-pdf-download {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 16px;
        border-left: 1px solid #f6d7d7;
        background: #fff6f6;
        color: #d32f2f;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .evt-pdf-download:hover {
        background: #d32f2f;
        border-left-color: #d32f2f;
        color: #fff;
        text-decoration: none;
    }

    .evt-pdf-download i {
        font-size: 15px;
        line-height: 1;
    }

    .evt-lightbox {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(2px);
    }

    .evt-lightbox.is-open {
        display: flex;
    }

    .evt-lightbox-dialog {
        width: 100%;
        max-width: 960px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    }

    .evt-lightbox-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid #eef1f6;
    }

    .evt-lightbox-title {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .evt-lightbox-close {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 50%;
        background: #f1f4f9;
        color: #4b5563;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .evt-lightbox-close:hover {
        background: #ffe8ec;
        color: #c62828;
    }

    .evt-lightbox-img {
        display: block;
        width: 100%;
        max-height: calc(92vh - 60px);
        object-fit: contain;
        background: #0f172a;
    }

    @media (max-width: 767.98px) {
        .evt-gallery {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .evt-gallery-item {
            height: 120px;
        }

        .evt-pdf-download {
            padding: 0 12px;
        }

        .evt-pdf-download span {
            display: none;
        }

        .evt-pdf-download i {
            font-size: 18px;
        }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var box = document.getElementById('evtLightbox');
        if (!box) return;
        var img = document.getElementById('evtLightboxImg');
        var title = document.getElementById('evtLightboxTitle');
        var closeBtn = document.getElementById('evtLightboxClose');

        function open(src, text) {
            img.src = src;
            img.alt = text || 'Preview gambar';
            title.textContent = text || '';
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
            img.src = '';
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.evt-gallery-open').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                open(link.getAttribute('data-image-url'), link.getAttribute('data-image-title'));
            });
        });

        closeBtn.addEventListener('click', close);
        box.addEventListener('click', function (e) {
            if (e.target === box) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && box.classList.contains('is-open')) close();
        });
    })();
</script>
@endpush