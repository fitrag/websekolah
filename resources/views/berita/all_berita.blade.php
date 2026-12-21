<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .category-item {
    position: relative;
    padding: 5px 16px;
    border: 1px solid #ddd;
    margin-bottom: 6px;
    background-color: #fff;
    border-radius: 6px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.category-item:hover {
    background-color: #f0f9ff;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.1);
    transform: translateX(4px);
}

.category-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 4px;
    background-color: #0d6efd;
    transform: scaleY(0);
    transform-origin: top;
    transition: transform 0.3s ease;
    border-radius: 2px;
}

.category-item:hover::before {
    transform: scaleY(1);
}

.category-title {
    font-weight: 500;
    color: #333;
    transition: color 0.3s;
}

.category-item:hover .category-title {
    color: #0d6efd;
}
</style>
@extends('components.layouts.app')
@section('title', 'Detail Berita')
@section('content')

@php
    
@endphp

    <section id="deatilberita" class="contact">
        <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . $pengaturan->header_content) }}'); height: 200px;"> 
            <div class="overlay-berita">
                <div class="container">
                    <br>
                        <h1>Berita Berdasarkan Kategori</h1> 
                        <br>
                        <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                            <a href="{{ url('beranda') }}" class="hover:text-white-600 transition duration-300">
                                Beranda
                            </a>
                            <span class="mx-2">/</span>
                            <a href="{{ url('berita') }}#berita" class="hover:text-white-600 transition duration-300">
                                Berita Sekolah
                            </a>
                            <span class="mx-2">/</span>
                            <a href="{{ url('all_berita') }}" class="hover:text-white-600 transition duration-300">
                                Semua Berita
                            </a>
                                
                        </nav> 
                        
                    
                </div>
                
            </div>
        </div>

        <div class="container mt-4">
            <div class="row">
                <!-- Artikel Utama -->
                <div class="col-md-8">
                    <div class="accordion info-box" id="accordionBerita">
                        @foreach($kategoriList as $index => $kategori)
                        <div class="accordion-item category-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                    📘 {{ $kategori->name }} ({{ $kategori->berita->count() }})
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionBerita">
                                <div class="accordion-body">
                                    @if($kategori->berita->count())
                                        <div class="row">
                                            @foreach($kategori->berita as $item)
                                            <div class="col-md-4 mb-4">
                                                <div class="card h-100 shadow-sm">
                                                    <img src="{{ asset('images/berita/' . $item->foto1) }}" class="card-img-top" alt="{{ $item->judul }}">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ $item->judul }}</h5>
                                                        <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100) }}</p>
                                                        <a href="{{ url('show/' .$headline->id) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted">Belum ada berita pada kategori ini.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach

                        @if(isset($eskulBerita) && $eskulBerita->count())
                        <div class="accordion-item category-item">
                            <h2 class="accordion-header" id="headingEskul">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEskul" aria-expanded="false" aria-controls="collapseEskul">
                                    🏅 Berita Ekstrakurikuler ({{ $eskulBerita->count() }})
                                </button>
                            </h2>
                            <div id="collapseEskul" class="accordion-collapse collapse" aria-labelledby="headingEskul" data-bs-parent="#accordionBerita">
                                <div class="accordion-body">
                                    <div class="row">
                                        @foreach($eskulBerita as $item)
                                            @php $eskulImg = $item->images[0] ?? null; @endphp
                                            <div class="col-md-4 mb-4">
                                                <div class="card h-100 shadow-sm">
                                                    <img src="{{ $eskulImg ? asset('images/eskul/' . $eskulImg) : asset('images/avtr.jpg') }}" class="card-img-top" alt="{{ $item->eks->name ?? 'Ekstrakurikuler' }}">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ $item->eks->name ?? 'Ekstrakurikuler' }}</h5>
                                                        <p class="card-text">{{ \Illuminate\Support\Str::limit(trim(strip_tags($item->kegiatan)), 100) }}</p>
                                                        <a href="{{ url('show-eskul/' . $item->id) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @php $totalJurBerita = (isset($jurusanBerita) ? $jurusanBerita->count() : 0) + (isset($jurusanProfilBerita) ? $jurusanProfilBerita->count() : 0); @endphp
                        @if($totalJurBerita > 0)
                        <div class="accordion-item category-item">
                            <h2 class="accordion-header" id="headingJurusan">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseJurusan" aria-expanded="false" aria-controls="collapseJurusan">
                                    🎓 Berita Program Keahlian ({{ $totalJurBerita }})
                                </button>
                            </h2>
                            <div id="collapseJurusan" class="accordion-collapse collapse" aria-labelledby="headingJurusan" data-bs-parent="#accordionBerita">
                                <div class="accordion-body">
                                    <div class="row">
                                        @foreach(($jurusanBerita ?? collect()) as $item)
                                            <div class="col-md-4 mb-4">
                                                <div class="card h-100 shadow-sm">
                                                    <img src="{{ $item->cover_url }}" class="card-img-top" alt="{{ $item->judul }}">
                                                    <div class="card-body">
                                                        <span class="badge bg-success mb-1">{{ $item->jurusan->kode ?? ($item->jurusan->name ?? 'P.Keahlian') }}</span>
                                                        <h5 class="card-title">{{ $item->judul }}</h5>
                                                        <p class="card-text">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->kegiatan), ENT_QUOTES, 'UTF-8')), 100) }}</p>
                                                        <a href="{{ route('jurusan.kegiatan.show', $item->id) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @foreach(($jurusanProfilBerita ?? collect()) as $jp)
                                            <div class="col-md-4 mb-4">
                                                <div class="card h-100 shadow-sm">
                                                    <img src="{{ $jp->gambar_url ?? asset('images/avtr.jpg') }}" class="card-img-top" alt="{{ $jp->name }}">
                                                    <div class="card-body">
                                                        <span class="badge bg-info mb-1">Profil Jurusan</span>
                                                        <h5 class="card-title">{{ $jp->name }}</h5>
                                                        <p class="card-text">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($jp->description), ENT_QUOTES, 'UTF-8')), 100) }}</p>
                                                        <a href="{{ route('jurusan', $jp->slug) }}" class="btn btn-sm btn-primary">Lihat Jurusan</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-md-4">
                    <!-- Berita Terkait -->
                    <div class="mb-4">
                        <div class="info-box">
                            <i class="bx bx-link"></i>
                            <h3>Update Berita</h3>
                            <br>
                            @foreach($berita as $item)
                                <div class="media my-3">
                                    <img class="rounded mr-3" src=" {{ asset('images/berita/' . $item->foto1) }}"
                                        style="height:60px; width:60px; object-fit: cover; object-position: center;" alt="">
                                    <div class="media-body">
                                        <div>
                                            <a href="{{ url('show/' . $item->id)}}"> {{  Str::limit(strip_tags($item->title), 20)}}</a>
                                        </div>
                                        {{date('d-M-Y', strtotime($item->edit_at))}}

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Event Sekolah -->
                    <div>
                        <div class="info-box mt-2">
                            <h3 class="font-weight-bold mb-3">Events Sekolah</h3>
                            @foreach($events as $event)
                            <a href="{{ route('event.show', $event->slug) }}">
                                <div class="event-card">
                                    <div class="d-flex align-items-center">
                                        <div class="event-date">
                                            <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                                            <div class="event-month">{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="event-title">{{ $event->judul }}</div>
                                            <div class="event-details">📅
                                                {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i:s') }}
                                            </div>
                                            <div class="event-details">📍 {{ $event->lokasi }}</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                            <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold">Lihat Semua Event</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection