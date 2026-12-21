<div>
  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container">
      <div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6000">

        <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

        <div class="carousel-inner" role="listbox">
          <!-- Slide 1 -->
          <div class="carousel-item active hero-slide" style="background-image: url('{{ \App\Support\ImageOptimizer::url('images/slider/gerbang.jpg', 1600, 72) }}');">
            <div class="carousel-container">
              <div class="container">
                <div class="carousel-content text-white">
                  <span class="hero-badge animate__animated animate__fadeInDown">Selamat Datang</span>
                  <h2 class="animate__animated animate__fadeInDown">SMKN 1 <span>Seputih Agung</span></h2>
                  <p class="animate__animated animate__fadeInUp">Sekolah Menengah Kejuruan di Kabupaten Lampung Tengah dengan 6 paket keahlian yang siap mencetak generasi terampil dan berdaya saing.</p>
                  <div class="hero-actions animate__animated animate__fadeInUp">
                    <a href="#sejarah" class="hero-btn hero-btn-primary">Tentang Sekolah <i class="bx bx-right-arrow-alt"></i></a>
                    <a href="#berita" class="hero-btn hero-btn-outline">Berita Terbaru</a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide Lainnya -->
          @if($coursel->count() > 0)
            @foreach($coursel as $item)
              <div class="carousel-item hero-slide" data-bg="{{ \App\Support\ImageOptimizer::url('images/slider/' . basename((string) $item->thumbnail), 1600, 72) }}">
                <div class="carousel-container">
                  <div class="container">
                    <div class="carousel-content text-white">
                      <span class="hero-badge animate__animated animate__fadeInDown">Informasi Sekolah</span>
                      <h2 class="animate__animated animate__fadeInDown">{!! $item->title !!}</h2>
                      <p class="animate__animated animate__fadeInUp">{{ Str::limit(strip_tags($item->body), 150) }}</p>
                      <div class="hero-actions animate__animated animate__fadeInUp">
                        <a href="#berita" class="hero-btn hero-btn-primary">Lihat Berita <i class="bx bx-right-arrow-alt"></i></a>
                        @if($item->embed_url)
                          <a href="#" class="hero-btn hero-btn-outline js-hero-video" data-src="{{ $item->embed_url }}" data-title="{{ strip_tags($item->title) }}"><i class="bx bx-play-circle"></i> Tonton Video</a>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @endif

        </div>

        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
          <span class="hero-control"><i class="bx bx-chevron-left"></i></span>
          <span class="sr-only">Previous</span>
        </a>

        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
          <span class="hero-control"><i class="bx bx-chevron-right"></i></span>
          <span class="sr-only">Next</span>
        </a>

      </div>
    </div>
  </section><!-- End Hero -->

  {{-- Pemutar video slider (embed) --}}
  <div id="heroVideoModal" class="hero-video-modal" aria-hidden="true">
    <div class="hero-video-dialog" role="dialog" aria-modal="true">
      <button type="button" class="hero-video-close" aria-label="Tutup">&times;</button>
      <div class="hero-video-ratio"><iframe id="heroVideoFrame" src="" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
    </div>
  </div>
  <style>
    .hero-video-modal { position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center;
      background: rgba(8, 12, 20, .85); padding: 20px; }
    .hero-video-modal.is-open { display: flex; }
    .hero-video-dialog { position: relative; width: min(960px, 100%); }
    .hero-video-ratio { position: relative; width: 100%; aspect-ratio: 16 / 9; background: #000; border-radius: 12px; overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,.5); }
    .hero-video-ratio iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .hero-video-close { position: absolute; top: -42px; right: 0; width: 34px; height: 34px; border: 0; border-radius: 50%;
      background: rgba(255,255,255,.18); color: #fff; font-size: 24px; line-height: 1; cursor: pointer; }
    .hero-video-close:hover { background: #e53935; }
  </style>
  <script>
    (function () {
      var modal = document.getElementById('heroVideoModal');
      var frame = document.getElementById('heroVideoFrame');
      if (!modal || !frame) return;

      function open(src) {
        frame.src = src + (src.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
      }
      function close() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        frame.src = '';
      }

      document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-hero-video');
        if (btn) { e.preventDefault(); open(btn.getAttribute('data-src')); return; }
        if (e.target === modal || e.target.closest('.hero-video-close')) close();
      });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();

    (function () {
      var slides = document.querySelectorAll('#heroCarousel .hero-slide[data-bg]');
      if (!slides.length) return;

      function applyBg(el) {
        if (!el || !el.getAttribute('data-bg') || el.getAttribute('data-bg-loaded')) return;
        el.style.backgroundImage = "url('" + el.getAttribute('data-bg') + "')";
        el.setAttribute('data-bg-loaded', '1');
      }

      function loadAll() {
        slides.forEach(applyBg);
      }

      // Slide pertama langsung tampil; slide lain dimuat setelah halaman siap.
      window.setTimeout(loadAll, 700);
      if ('requestIdleCallback' in window) {
        window.requestIdleCallback(loadAll, { timeout: 2200 });
      }
      window.addEventListener('load', loadAll, { once: true });

      var carousel = document.getElementById('heroCarousel');
      if (carousel && window.jQuery) {
        jQuery(carousel).on('slide.bs.carousel', function (e) {
          applyBg(e.relatedTarget);
        });
      }
    })();
  </script>
</div>
