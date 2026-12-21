
@extends('layout.app')
@section('title', 'Home')
@section('content')
@php
  $infoImageUrl = null;
  if (!empty($info) && !empty($info->gambar)) {
      $infoFile = basename((string) $info->gambar);
      if ($infoFile !== '' && is_file(public_path('images/info/' . $infoFile))) {
          $infoImageUrl = \App\Support\ImageOptimizer::url('images/info/' . $infoFile, 900, 80, 1400);
      }
  }
@endphp
@if ($infoImageUrl)
@push('head')
<link rel="preload" as="image" href="{{ $infoImageUrl }}" fetchpriority="high">
@endpush
@endif

<!-- Modal -->
@if ($infoImageUrl)
<div class="modal fade" id="infoModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">  
        <div class="modal-dialog modal-m modal-lg" role="document">
            <div class="modal-content">
               
                <div class="modal-body text-center">
                    <img src="{{ $infoImageUrl }}" alt="{{ $info->judul ?? 'Informasi' }}" class="img-fluid" width="1131" height="1600" fetchpriority="high" decoding="async" />
                </div>
    
                <div class="modal-footer">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
            </div>
        </div>
    </div>
@endif
    

<main id="main">

    <!-- ======= Sambutan Section ======= -->
    @php
      $sambutanFile = basename((string) ($sambutan->foto ?? ''));
      if ($sambutanFile !== '' && is_file(public_path('images/kepsek/' . $sambutanFile))) {
          $sambutanFoto = \App\Support\ImageOptimizer::url('images/kepsek/' . $sambutanFile, 640, 80);
      } elseif (!empty($pengaturan->foto_kepsek) && is_file(public_path('images/kepsek/' . basename($pengaturan->foto_kepsek)))) {
          $sambutanFoto = \App\Support\ImageOptimizer::url('images/kepsek/' . basename($pengaturan->foto_kepsek), 640, 80);
      } else {
          $sambutanFoto = asset('images/avtr.jpg');
      }
      $sambutanNama = $sambutan->nama_kepsek ?? $pengaturan->nm_kepsek ?? 'Kepala Sekolah';
      $sambutanJabatan = $sambutan->jabatan ?? 'Kepala Sekolah';
      $sambutanJudul = $sambutan->judul ?? 'Sambutan Kepala Sekolah';
    @endphp
    <section id="why-us" class="sambutan">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-xl-4 col-lg-5" data-aos="fade-up">
            <div class="conten">
              <img src="{{ $sambutanFoto }}" alt="{{ $sambutanNama }}" loading="eager" fetchpriority="high" decoding="async">
              <div class="card-nama nama-guru">
                <span class="jabatan">{{ $sambutanJabatan }}</span>
                <h4><b>{{ $sambutanNama }}</b></h4>
              </div>
            </div>
          </div>
          <div class="col-xl-8 col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <div class="sambutan-body">
              <span class="section-eyebrow">Sambutan</span>
              <h2 class="sambutan-title">{{ $sambutanJudul }}</h2>
              <div class="sambutan-text">
                @if($sambutan && $sambutan->isi)
                  {!! $sambutan->isi !!}
                @else
                  <p>Assalamualaikum Warahmatullahi Wabarakatuh,<br>Selamat datang di website {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}.</p>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Sambutan Section -->

  <!-- ======= About Section ======= -->
  <section id="sejarah" class="about section-bg">
    <div class="container">

      <div class="row">
        <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch" data-aos="fade-right">
          <a href="{{ $pengaturan->video_watch_url }}" class="venobox play-btn mb-4" data-vbtype="video" data-autoplay="true"></a>

          <img src="{{ $pengaturan->video_thumbnail_url }}" class="img-fluid" alt="Video thumbnail" loading="lazy" decoding="async"
          style="width: 100%; height: auto; object-fit: cover; border-radius: 10px;">
        </div>

        <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
          <h4 data-aos="fade-up">Tentang</h4>
          <h3 data-aos="fade-up">Sejarah {{ $pengaturan->nama_sekolah ?? 'SMK Negeri 1 Seputih Agung' }}</h3>
          <p data-aos="fade-up" style="text-align: justify;">
            {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($pengaturan->sejarah), ENT_QUOTES, 'UTF-8')), 250, '...') }}
          </p>
          <div class="text-center">
                <a href="{{ url('showsejarah/' . $pengaturan->id)}}" class="more-btn">Baca selanjutnya.. <i class="bx bx-chevron-right"></i></a>
          </div>
          <div id="visi-misi" class="icon-box" data-aos="fade-up" style="scroll-margin-top: 90px;">
            <div class="icon"><i class="bx bx-glasses"></i></div>
            <h4 class="title"><a href="#visi-misi">Visi</a></h4>
            <p class="description">{!! $pengaturan->visi !!}</p>
          </div>

          <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
              <div class="icon"><i class="bx bx-bullseye"></i></div>
              <h4 class="title"><a href="#visi-misi">Misi</a></h4>

              <div class="description">
                {!! $pengaturan->misi !!}
              </div>
          </div>

          @if(filled($pengaturan->moto))
          <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
            <div class="icon"><i class="bx bx-atom"></i></div>
            <h4 class="title"><a href="#visi-misi">Moto</a></h4>
            <p class="description">{{ $pengaturan->moto }}</p>
          </div>
          @endif
        </div>
      </div>

    </div>
  </section><!-- End About Section -->

  <!-- Jurusan dan Event Sekolah -->
      
  <div class="jurusaneventcontainer py-4" style="background-image:url('{{ asset('assets/img/bg_testimoni.webp') }}'); background-repeat:no-repeat; background-position:center center; background-size:cover;" data-aos="fade-up">
    <br>  
    <div class="layerblack"></div>
    <div class="container">
      <div class="row">
        <!-- Jurusan SMK Section -->
        <div class="col-lg-8 col-md-12" data-aos="fade-up">
          <div class="section-heading section-heading-light">
            <span class="section-eyebrow">Program Keahlian</span>
            <h2>Jurusan SMK</h2>
          </div>
            <div class="row">
                @foreach($jurusans as $jurusan)
                    <div class="col-md-6 mb-3">
                      <a href="{{ route('jurusan', $jurusan->slug) }}">
                        <div class="jurusan-btn">
                          <div class="text-white jurusan-title">{{ $jurusan->name }}</div>
                          <div class="text-white jurusan-subtitle">Program 3 Tahun</div>
                        </div>
                      </a>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Event Sekolah Section -->
         @include('components.eventsekolah')
      </div>
    </div>
  </div>

  <!-- ======= berita ======= -->
  <div>
        @php
        $dataThumbnail = $headline->thumbnail;
        $thumbnail = explode(',', $dataThumbnail);
        @endphp
    
        {{-- Headline --}}
         <section id="berita" class="gambar-berita py-4" >
    
            <div class="container py-4">
                <div class="section-heading">
                  <span class="section-eyebrow">Informasi</span>
                  <h2>Berita Terbaru</h2>
                </div>
                <div class="row mb-4">
    
                    <div class="berita-item col-md-4" data-aos="fade-up">
                        <div class="image-wrapper">
                            <img src="{{ \App\Support\ImageOptimizer::url('images/berita/' . basename((string) ($thumbnail[0] ?? '')), 800, 78) }}" class="img-fluid" alt="{{ $headline->title }}" loading="lazy" decoding="async">
                            <div class="tanggal-overlay">
                                <span class="meta-item"><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($headline->created_at) }}</span>
                                <span class="meta-sep">|</span>
                                <span class="meta-item"><i class="bx bx-comment-dots"></i> {{ $headline->comments_count ?? 0 }}</span>
                                <span class="meta-sep">|</span>
                                <span class="meta-item"><i class="bx bx-show"></i> {{ $headline->views }}x dilihat</span>
                                <span class="meta-sep">|</span>
                                <x-like-button :berita="$headline" />
                            </div>
                        </div>
                        <div class="meta-info mt-2 text-muted small">
                        </div>
                    </div>
        
                    <div class="col-md-8" data-aos="fade-up">
                        <p class="text-primary fw-semibold mb-1">#headline</p>
                        <h4 class="fw-bold">{{ $headline->title }}</h4>
                        <p style="text-align: justify;">{{ Str::limit(strip_tags($headline->body), 700) }}</p>
                        <a href="{{ url('show/' .$headline->id) }}" class="btn-detail">Baca Selengkapnya <i class="bx bx-right-arrow-alt"></i></a>
                    </div>
                </div>
    
                @php
                    $feedItems = collect();
                    foreach ($berita as $b) {
                        $feedItems->push(['kind' => 'berita', 'date' => $b->created_at, 'item' => $b]);
                    }
                    foreach (($eskulBerita ?? collect()) as $e) {
                        $feedItems->push(['kind' => 'eskul', 'date' => $e->created_at, 'item' => $e]);
                    }
                    foreach (($jurusanBerita ?? collect()) as $jk) {
                        $feedItems->push(['kind' => 'jurusan_kegiatan', 'date' => $jk->created_at, 'item' => $jk]);
                    }
                    foreach (($jurusanProfilBerita ?? collect()) as $jp) {
                        $feedItems->push(['kind' => 'jurusan_profil', 'date' => $jp->updated_at ?? $jp->created_at, 'item' => $jp]);
                    }
                    $feedItems = $feedItems->sortByDesc('date')->values();
                @endphp

                <div class="row">
                    @foreach ($feedItems as $entry)
                        @php $item = $entry['item']; @endphp
                        @if ($entry['kind'] === 'eskul')
                            @php
                                $eskulImg = $item->images[0] ?? null;
                                $eskulImgUrl = ($eskulImg && is_file(public_path('images/eskul/' . basename($eskulImg))))
                                    ? \App\Support\ImageOptimizer::url('images/eskul/' . basename($eskulImg), 600, 78)
                                    : asset('images/avtr.jpg');
                            @endphp
                            <div class="col-md-4 mb-4" data-aos="fade-up">
                                <div class="image-wrapper">
                                    <img src="{{ $eskulImgUrl }}" class="card-img-top" alt="{{ $item->eks->name ?? 'Ekstrakurikuler' }}" loading="lazy" decoding="async">
                                    <div class="card-body">
                                        <span class="badge bg-primary text-white mb-1 align-self-start" style="width:fit-content;">Ekstrakurikuler</span>
                                        <h6 class="card-title mt-1 text-left"><strong>{{ $item->eks->name ?? 'Kegiatan Ekstrakurikuler' }}</strong></h6>
                                        <div class="berita-card-meta">
                                            <span class="meta-item"><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($item->created_at) }}</span>
                                            <span class="meta-sep">|</span>
                                            <span class="meta-item"><i class="bx bx-show"></i> {{ (int) $item->views }}x dilihat</span>
                                        </div>
                                        <p class="card-text" style="text-align: justify;">{{ Str::limit(trim(html_entity_decode(strip_tags($item->kegiatan), ENT_QUOTES, 'UTF-8')), 100) }}</p>
                                        <a href="{{ url('show-eskul/' . $item->id) }}" class="btn-detail btn-detail-outline">Baca Kegiatan <i class="bx bx-right-arrow-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                        @elseif ($entry['kind'] === 'jurusan_kegiatan')
                            @php
                                $jkImg = $item->images[0] ?? null;
                                $jkImgUrl = ($jkImg && is_file(public_path('images/jurusan_kegiatan/' . basename($jkImg))))
                                    ? \App\Support\ImageOptimizer::url('images/jurusan_kegiatan/' . basename($jkImg), 600, 78)
                                    : asset('images/avtr.jpg');
                            @endphp
                            <div class="col-md-4 mb-4" data-aos="fade-up">
                                <div class="image-wrapper">
                                    <img src="{{ $jkImgUrl }}" class="card-img-top" alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    <div class="card-body">
                                        <span class="badge bg-success text-white mb-1 align-self-start" style="width:fit-content;">P.Keahlian &bull; {{ $item->jurusan->kode ?? ($item->jurusan->name ?? 'Jurusan') }}</span>
                                        <h6 class="card-title mt-1 text-left"><strong>{{ $item->judul }}</strong></h6>
                                        <div class="berita-card-meta">
                                            <span class="meta-item"><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($item->created_at) }}</span>
                                            <span class="meta-sep">|</span>
                                            <span class="meta-item"><i class="bx bx-show"></i> {{ (int) $item->views }}x dilihat</span>
                                        </div>
                                        <p class="card-text" style="text-align: justify;">{{ Str::limit(trim(html_entity_decode(strip_tags($item->kegiatan), ENT_QUOTES, 'UTF-8')), 100) }}</p>
                                        <a href="{{ route('jurusan.kegiatan.show', $item->id) }}" class="btn-detail btn-detail-outline">Baca Kegiatan <i class="bx bx-right-arrow-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                        @elseif ($entry['kind'] === 'jurusan_profil')
                            @php
                                $jpImg = basename((string) ($item->gambar ?? ''));
                                $jpImgUrl = ($jpImg !== '' && is_file(public_path('images/jurusan/' . $jpImg)))
                                    ? \App\Support\ImageOptimizer::url('images/jurusan/' . $jpImg, 600, 78)
                                    : asset('images/avtr.jpg');
                            @endphp
                            <div class="col-md-4 mb-4" data-aos="fade-up">
                                <div class="image-wrapper">
                                    <img src="{{ $jpImgUrl }}" class="card-img-top" alt="{{ $item->name }}" loading="lazy" decoding="async">
                                    <div class="card-body">
                                        <span class="badge bg-info text-white mb-1 align-self-start" style="width:fit-content;">Program Keahlian{{ $item->kode ? ' • ' . $item->kode : '' }}</span>
                                        <h6 class="card-title mt-1 text-left"><strong>{{ $item->name }}</strong></h6>
                                        <div class="berita-card-meta">
                                            <span class="meta-item"><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($item->updated_at ?? $item->created_at) }}</span>
                                        </div>
                                        <p class="card-text" style="text-align: justify;">{{ Str::limit(trim(html_entity_decode(strip_tags($item->description), ENT_QUOTES, 'UTF-8')), 100) }}</p>
                                        <a href="{{ route('jurusan', $item->slug) }}" class="btn-detail btn-detail-outline">Lihat Jurusan <i class="bx bx-right-arrow-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-4 mb-4" data-aos="fade-up"> 
                                <div class="image-wrapper">
                                    <img src="{{ \App\Support\ImageOptimizer::url('images/berita/' . basename((string) $item->foto1), 800, 78) }}" class="card-img-top" alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    <div class="card-body">
                                        <h6 class="card-title mt-2 text-left"><strong>{{ $item->title }}</strong> </h6>
                                        <div class="berita-card-meta">
                                            <span class="meta-item"><i class="bx bx-calendar"></i> {{ \App\Support\Tanggal::format($item->created_at) }}</span>
                                            <span class="meta-sep">|</span>
                                            <span class="meta-item"><i class="bx bx-comment-dots"></i> {{ $item->comments_count ?? 0 }}</span>
                                            <span class="meta-sep">|</span>
                                            <span class="meta-item"><i class="bx bx-show"></i> {{ $item->views }}x dilihat</span>
                                            <span class="meta-sep">|</span>
                                            <x-like-button :berita="$item" />
                                        </div>
                                        <p class="card-text" style="text-align: justify;">{{ Str::limit(strip_tags($item->body), 100) }}</p>
                                        <a href="{{ url('show/' . $item->id)}}" class="btn-detail btn-detail-outline">Baca Berita <i class="bx bx-right-arrow-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    </div>
                    <hr>
            
                        <div class="wrapper-berita-lainnya">
                            <a href="{{ url('all_berita')}}" class="btn-berita">
                                <i class="bi bi-folder-fill"></i> BERITA LAINNYA
                            </a>
                        </div>
                </div>
            </div>
        </section>
    </div>
  
  <!-- ======= Kerjasama ======= -->
  <section id="clients" class="clients">
    <div class="container" data-aos="fade-up">
      <div class="section-heading text-center" data-aos="fade-up">
        <span class="section-eyebrow">Mitra Sekolah</span>
        <h2>Kerjasama</h2>
        <p>Bersama membangun kompetensi siswa untuk dunia kerja.</p>
      </div>
      <div class="owl-carousel clients-carousel">
        
        @foreach($mou as $item)
          <a href="{{ url('show-logo-mou/' . $item->id)}}">
            <img src="{{ \App\Support\ImageOptimizer::url('images/mou/' . basename((string) $item->logo), 240, 82) }}" alt="" decoding="async">
          </a>
        @endforeach
        
      </div>

    </div>
  </section><!-- End Clients Section -->
  

  <!-- ======= Testimonials Section ======= -->
  <section id="testimonials" class="testimonials">
    <div class="container" data-aos="fade-up">
      <div class="section-heading section-heading-light text-center">
        <span class="section-eyebrow">Alumni</span>
        <h2>Testimoni Alumni</h2>
        <p>Cerita dan pengalaman lulusan SMKN 1 Seputih Agung.</p>
      </div>
      <div class="owl-carousel testimonials-carousel">
        @foreach($alumni as $item)
          @php
            $alumniImg = basename((string) $item->foto);
            $alumniImgUrl = ($alumniImg !== '' && is_file(public_path('images/alumni/' . $alumniImg)))
                ? \App\Support\ImageOptimizer::url('images/alumni/' . $alumniImg, 160, 80)
                : asset('images/avtr.jpg');
          @endphp
          <div class="testimonial-item">
            <img src="{{ $alumniImgUrl }}" class="testimonial-img" alt="{{ $item->nama }}" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/avtr.jpg') }}';">
            <h3>{{$item->nama}}</h3>
            <h4>{{$item->status_kerja}}</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                {{ $item->pesan}}
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>
        @endforeach

      
      </div>
    </div>
  </section><!-- End Testimonials Section -->
  
  <!-- portofolio -->
  <section id="portfolio" class="portfolio">
      <div class="container">
        <div class="section-heading text-center" data-aos="fade-up">
          <span class="section-eyebrow">Galeri &amp; Karya</span>
          <h2>Portofolio</h2>
          <p>Karya siswa, fasilitas praktik, prestasi, dan dokumentasi kegiatan SMKN 1 Seputih Agung.</p>
        </div>

        @php use Illuminate\Support\Str; @endphp

        @if(isset($portofolios) && $portofolios->isNotEmpty())
          @php
            $pfCats = $portofolios->pluck('kategori')->filter()->unique()->values();
            $pfJurs = $portofolios->pluck('jurusan')->filter()->unique('id')->values();
          @endphp
          <div class="row" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-12 d-flex justify-content-center">
              <ul id="portfolio-flters">
                <li data-filter="*" class="filter-active">All</li>
                @foreach($pfCats as $cat)
                  <li data-filter=".filter-cat-{{ Str::slug($cat) }}">{{ $cat }}</li>
                @endforeach
                @foreach($pfJurs as $jur)
                  <li data-filter=".filter-jur-{{ Str::slug($jur->slug ?: $jur->name) }}">{{ strtoupper($jur->slug ?: $jur->name) }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">
            @foreach($portofolios as $item)
              @php
                $pfImg = $item->images[0] ?? null;
                $pfImgUrl = ($pfImg && is_file(public_path('images/portofolio/' . basename($pfImg))))
                    ? \App\Support\ImageOptimizer::url('images/portofolio/' . basename($pfImg), 640, 78)
                    : $item->cover_url;
              @endphp
              <div class="col-lg-4 col-md-6 portfolio-item {{ $item->filter_classes }}">
                <img src="{{ $pfImgUrl }}"
                    class="img-preview img-fluid rounded mr-3"
                    alt="{{ $item->judul }}"
                    loading="lazy" decoding="async"
                    style="height:300px; width:100%; object-fit: cover; object-position: center;">

                <div class="portfolio-info">
                  <h4>{{ Str::limit($item->judul, 32) }}</h4>
                  <p>
                    {{ $item->kategori }}@if($item->jurusan) &bull; {{ strtoupper($item->jurusan->slug ?: $item->jurusan->name) }}@endif
                  </p>
                  <a href="{{ $item->cover_url }}" data-gall="portfolioGallery" class="venobox preview-link" title="{{ $item->judul }}">
                    <i class="bx bx-image"></i>
                  </a>
                  <a href="{{ route('portofolio.show', $item->id) }}"
                    class="details-link"
                    title="Lihat Detail">
                    <i class="bx bx-link"></i>
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        @else
          @php $beritaCats = $berita->pluck('categori')->filter()->unique('id')->values(); @endphp
          <div class="row" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-12 d-flex justify-content-center">
              <ul id="portfolio-flters">
                <li data-filter="*" class="filter-active">All</li>
                @foreach($beritaCats as $cat)
                  <li data-filter=".filter-{{ Str::slug($cat->name) }}">{{ $cat->name }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">
            @foreach($berita as $item)
              <div class="col-lg-4 col-md-6 portfolio-item filter-{{ Str::slug($item->categori->name ?? 'umum') }}">
                <img src="{{ \App\Support\ImageOptimizer::url('images/berita/' . basename((string) $item->foto1), 640, 78) }}"
                    class="img-preview img-fluid rounded mr-3"
                    alt="{{ $item->title }}"
                    loading="lazy" decoding="async"
                    style="height:300px; width:100%; object-fit: cover; object-position: center;">

                <div class="portfolio-info">
                  <h4>{{ Str::limit($item->title, 26) }}</h4>
                  <p>{{ Str::limit(strip_tags($item->body), 35) }}</p>
                  <a href="{{ asset('images/berita/'.$item->foto1) }}" data-gall="portfolioGallery" class="venobox preview-link" title="{{ $item->title }}">
                    <i class="bx bx-image"></i>
                  </a>
                  <a href="{{ url('show/' . $item->id) }}"
                    class="details-link"
                    title="Lihat Detail">
                    <i class="bx bx-link"></i>
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section><!-- End Portfolio Section -->

  <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

            <div class="section-heading text-center" data-aos="fade-up">
              <span class="section-eyebrow">Kontak</span>
              <h2>Hubungi Kami</h2>
              <p>Kami siap membantu informasi seputar sekolah.</p>
            </div>
              
            <div class="row justify-content-center">
              <div class="col-xl-3 col-lg-4 mt-1" data-aos="fade-up">
                <div class="info-box">
                <i class="bx bx-map"></i>
                <h3>Alamat Kami</h3>
                <p>Jln, Raya Dono Arum, Lampung Tengah</p>
              </div>
            </div>
    
              <div class="col-xl-3 col-lg-4 mt-4" data-aos="fade-up" data-aos-delay="100">
                <div class="info-box">
                <i class="bx bx-envelope"></i>
                <h3>Email Kami</h3>
                <p>smkn.1.sepa@gmail.com</p>
                </div>
              </div>
              <div class="col-xl-3 col-lg-4 mt-4" data-aos="fade-up" data-aos-delay="200">
                <div class="info-box">
                <i class="bx bx-phone-call"></i>
                <h3>Telpon Kami</h3>
                <p></p>
                </div>
              </div>
              </div>
            <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
              <div class="col-xl-9 col-lg-12 mt-4 info-box">
                <div class="map-responsive">
                  <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d591.2287424360018!2d105.13842865768804!3d-4.9402404108934475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40ae99503530a3%3A0x92214cda2b9fff3a!2sSMK%20Negeri%201%20Seputih%20Agung!5e1!3m2!1sid!2sid!4v1753499955566!5m2!1sid!2sid" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                  </iframe>
                </div>
              </div>
            </div>
            
            @if(session('success'))
              <div class="sent-message">
                {{ session('success') }}
              </div>
            @endif
            @if(session('error'))
              <div class="error-message" style="display:block;">
                {{ session('error') }}
              </div>
            @endif
            <div class="row justify-content-center " data-aos="fade-up" data-aos-delay="300">
              <div class="col-xl-9 col-lg-12 mt-4 php-email-form">
                @if($errors->any())
                  <div class="error-message" style="display:block;">
                    @foreach($errors->all() as $err)
                      <div>{{ $err }}</div>
                    @endforeach
                  </div>
                @endif
                <form action="{{ route('contact.store') }}" method="post"  class="">
                  @csrf
                  <div class="form-row">
                    <div class="col-md-6 form-group">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" value="{{ old('name') }}" required maxlength="255" />
                    <div class="validate"></div>
                    </div>
                    <div class="col-md-6 form-group">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" value="{{ old('email') }}" required maxlength="255" />
                    <div class="validate"></div>
                    </div>
                  </div>
                  <div class="form-group">
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" value="{{ old('subject') }}" required maxlength="255" />
                    <div class="validate"></div>
                  </div>
                  <div class="form-group">
                    <textarea class="form-control" name="message" rows="5" required placeholder="Message">{{ old('message') }}</textarea>
                    <div class="validate"></div>
                  </div>
                  <div class="mb-3">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                  </div>
                  <div class="text-center"><button type="submit">Send Message</button></div>
                </form>
                
              </div>
            </div>
          </div>
      </section><!-- End Contact Section --> 
</main><!-- End #main -->
@endsection


@push('js')
@if ($infoImageUrl)
<script>
    (function () {
        var infoModalEl = document.getElementById('infoModal');
        if (!infoModalEl) return;

        if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
            jQuery(infoModalEl).modal({
                backdrop: true,
                keyboard: true,
                show: true
            });
        } else if (window.bootstrap && bootstrap.Modal) {
            new bootstrap.Modal(infoModalEl, {
                backdrop: true,
                keyboard: true
            }).show();
        }
    })();
</script>
@endif
@endpush