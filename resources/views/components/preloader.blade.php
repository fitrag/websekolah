<div id="site-preloader" role="status" aria-label="Memuat halaman" aria-live="polite">
  <div class="sp-inner">
    <div class="sp-logo-wrap">
      <span class="sp-ring" aria-hidden="true"></span>
      <img class="sp-logo"
           src="{{ asset('images/logo-loader.webp') }}?v={{ @filemtime(public_path('images/logo-loader.webp')) ?: '2' }}"
           onerror="this.onerror=null;this.src='{{ asset('images/LOGO_SMK.png') }}';"
           width="82" height="82" alt="Logo SMKN 1 Seputih Agung">
    </div>
    <p class="sp-name">SMKN 1 Seputih Agung</p>
    <p class="sp-sub">Memuat halaman&hellip;</p>
    <div class="sp-bar" aria-hidden="true"></div>
  </div>
</div>
<script>
  (function () {
    var preloader = document.getElementById('site-preloader');
    if (!preloader) return;

    var root = document.documentElement;
    var startedAt = Date.now();
    var finished = false;

    function finishPreloader() {
      if (finished) return;
      finished = true;
      preloader.classList.add('is-hidden');
      root.classList.remove('is-preloading');
      window.setTimeout(function () {
        if (preloader && preloader.parentNode) {
          preloader.parentNode.removeChild(preloader);
        }
      }, 500);
    }

    function reveal() {
      var elapsed = Date.now() - startedAt;
      var wait = Math.max(0, 420 - elapsed);
      window.setTimeout(finishPreloader, wait);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', reveal, { once: true });
    } else {
      reveal();
    }

    window.addEventListener('load', function () {
      window.setTimeout(finishPreloader, 150);
    }, { once: true });

    // Pengaman bila ada resource eksternal yang sangat lama.
    window.setTimeout(finishPreloader, 4500);
  })();
</script>
