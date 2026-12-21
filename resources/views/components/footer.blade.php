@php
    $sosmed = \App\Models\Pengaturan::first();
    $footerRatingRaw = $sosmed->google_rating ?? '';
    $footerRating = is_numeric($footerRatingRaw) ? number_format((float) $footerRatingRaw, 1) : '4.8';
    $footerReviewUrl = filled($sosmed->google_review_url ?? null)
        ? $sosmed->google_review_url
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode('SMKN 1 Seputih Agung');
    $footerMedia = [
        'majalah' => ['heading' => 'Majalah SMK', 'badge' => 'MAJALAH', 'cta' => 'Baca Majalah', 'icon' => 'bx-book-open'],
        'brosur'  => ['heading' => 'Our Brochure', 'badge' => 'BROSUR', 'cta' => 'Lihat Brosur', 'icon' => 'bx-file'],
    ];
@endphp
<div>
    <!-- ======= Footer ======= -->
<footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-6 footer-contact">
            <h3>SMKN 1 SEPA</h3>
            <p class="footer-tagline">Sekolah Menengah Kejuruan Negeri 1 Seputih Agung, Lampung Tengah.</p>
            <p>
              <i class="bx bx-map"></i> Jl. Raya Dono Arum, Lampung Tengah, Lampung 34166<br>
              <i class="bx bx-envelope"></i> smkn.1.sepa@gmail.com
            </p>
            <div class="social-links mt-3">
              <a href="{{ filled($sosmed->facebook ?? null) ? $sosmed->facebook : '#' }}" class="facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
              <a href="{{ filled($sosmed->instagram ?? null) ? $sosmed->instagram : '#' }}" class="instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
              <a href="{{ filled($sosmed->twitter ?? null) ? $sosmed->twitter : '#' }}" class="twitter" target="_blank" rel="noopener" aria-label="Twitter"><i class="bx bxl-twitter"></i></a>
              <a href="{{ filled($sosmed->youtube ?? null) ? $sosmed->youtube : '#' }}" class="youtube" target="_blank" rel="noopener" aria-label="YouTube"><i class="bx bxl-youtube"></i></a>
            </div>
          </div>

          @foreach ($footerMedia as $kategori => $meta)
            @php $media = \App\Models\MediaSekolah::featured($kategori); @endphp
            <div class="col-lg-3 col-md-6 footer-media is-{{ $kategori }}">
              <h4>{{ $meta['heading'] }}</h4>

              @if ($media)
                @php $mediaUrl = $media->pdf_url ?: $media->image_url; @endphp
                <a class="footer-media-card" href="{{ $mediaUrl ?? '#' }}"
                   @if ($mediaUrl) target="_blank" rel="noopener" @else onclick="return false" @endif>
                  <div class="footer-media-cover">
                    @if ($media->image_url)
                      @php
                        $footerMediaFile = basename((string) $media->gambar);
                        $footerMediaImg = ($footerMediaFile !== '' && is_file(public_path(\App\Models\MediaSekolah::IMAGE_DIR . '/' . $footerMediaFile)))
                            ? \App\Support\ImageOptimizer::url(\App\Models\MediaSekolah::IMAGE_DIR . '/' . $footerMediaFile, 480, 78)
                            : $media->image_url;
                      @endphp
                      <img src="{{ $footerMediaImg }}" alt="{{ $media->judul }}" loading="lazy" decoding="async">
                    @else
                      <span class="footer-media-fallback"><i class="bx {{ $meta['icon'] }}"></i></span>
                    @endif
                    <span class="footer-media-badge">{{ $meta['badge'] }}</span>
                  </div>
                  <div class="footer-media-body">
                    <span class="footer-media-school">{{ $sosmed->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</span>
                    <strong class="footer-media-title">{{ $media->judul }}</strong>
                    @if ($media->edisi)
                      <span class="footer-media-edisi">{{ $media->edisi }}</span>
                    @endif
                    <span class="footer-media-cta">{{ $meta['cta'] }} <i class="bx bx-right-arrow-alt"></i></span>
                  </div>
                </a>
              @else
                <div class="footer-media-card is-empty">
                  <div class="footer-media-cover">
                    <span class="footer-media-fallback"><i class="bx {{ $meta['icon'] }}"></i></span>
                    <span class="footer-media-badge">{{ $meta['badge'] }}</span>
                  </div>
                  <div class="footer-media-body">
                    <span class="footer-media-school">{{ $sosmed->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</span>
                    <strong class="footer-media-title">Segera Hadir</strong>
                    <span class="footer-media-edisi">Belum ada data</span>
                  </div>
                </div>
              @endif
            </div>
          @endforeach

          <div class="col-lg-3 col-md-6 footer-review">
            <h4>Review Kami di Google</h4>
            <div class="footer-review-card">
              <div class="footer-review-brand">
                <svg class="footer-review-g" viewBox="0 0 48 48" aria-hidden="true">
                  <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.6 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.1 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/>
                  <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 18.9 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.1 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                  <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.4-11.3-8.1l-6.6 5.1C9.6 39.7 16.2 44 24 44z"/>
                  <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.1-4.1 5.5l6.2 5.2C36.9 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/>
                </svg>
                <span>Reviews</span>
              </div>
              <div class="footer-review-stars" aria-label="Rating {{ $footerRating }} dari 5">
                @for ($i = 0; $i < 5; $i++)
                  <i class="bx bxs-star"></i>
                @endfor
              </div>
              <div class="footer-review-rate">Rate <strong>{{ $footerRating }}</strong> / 5</div>
              <a href="{{ $footerReviewUrl }}" target="_blank" rel="noopener" class="footer-review-btn">
                <i class="bx bxs-pencil"></i> Tulis Review Kamu
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="container d-lg-flex py-4 footer-bottom">

      <div class="mr-lg-auto text-center text-lg-left">
        <div class="copyright">
          &copy; Copyright <strong><span>SMKN 1 SEPA</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
          Designed by <a href="{{ url('/') }}">SMKN 1 Seputih Agung</a>
        </div>
      </div>
    </div>
  </footer><!-- End Footer -->
</div>
