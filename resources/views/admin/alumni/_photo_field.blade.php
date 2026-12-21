{{-- Upload foto alumni (persegi, ditampilkan bulat) + pratinjau. Params: $current (url|null), $required (bool) --}}
@once
@push('css')
<style>
    .apf { text-align: center; }
    .apf-drop { position: relative; width: 190px; height: 190px; margin: 0 auto; border-radius: 50%; cursor: pointer; overflow: hidden;
        border: 3px dashed #b9d4f7; background: #f6faff center/cover no-repeat; transition: .2s; }
    .apf-drop:hover, .apf-drop.is-over { border-color: #4099ff; box-shadow: 0 0 0 5px rgba(64,153,255,.15); }
    .apf-drop.has-image { border-style: solid; border-color: #fff; box-shadow: 0 6px 20px rgba(0,0,0,.2); }
    .apf-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; border-radius: 50%; }
    .apf-empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
        color: #6b7a90; padding: 12px; pointer-events: none; }
    .apf-empty i { font-size: 38px; color: #4099ff; margin-bottom: 4px; }
    .apf-empty b { font-size: 13px; color: #2f3b4c; }
    .apf-empty small { font-size: 11px; }
    .apf-drop.has-image .apf-empty { display: none; }
    .apf-change { position: absolute; left: 0; right: 0; bottom: 0; padding: 8px 0; background: rgba(15,23,34,.6); color: #fff; font-size: 12px;
        font-weight: 600; opacity: 0; transition: .2s; pointer-events: none; display: none; }
    .apf-drop.has-image .apf-change { display: block; }
    .apf-drop:hover .apf-change { opacity: 1; }
    .apf-info { margin-top: 12px; font-size: 12px; color: #6b7a90; word-break: break-all; }
    .apf-status { display: none; margin-top: 6px; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .apf-status.ok { background: #e3f9f1; color: #14916a; }
    .apf-status.warn { background: #fff4de; color: #b87503; }
    .apf-status.bad { background: #ffe8ec; color: #c4223f; }
    .apf-reset { display: none; margin-top: 8px; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .apf-help { margin-top: 10px; font-size: 11px; color: #8a94a6; line-height: 1.5; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var MAX = 5 * 1024 * 1024, MIN = 200, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-apf]').forEach(function (root) {
            var drop = root.querySelector('.apf-drop'), input = root.querySelector('.apf-input');
            var info = root.querySelector('.apf-info'), status = root.querySelector('.apf-status'), reset = root.querySelector('.apf-reset');
            var current = root.getAttribute('data-current') || '', url = null;

            function setStatus(cls, text) { status.className = 'apf-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }
            function show(src) { drop.style.backgroundImage = src ? "url('" + src + "')" : ''; drop.classList.toggle('has-image', !!src); }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = ''; show(current);
                info.textContent = current ? 'Pilih file baru untuk mengganti foto' : 'Belum ada foto dipilih';
                reset.style.display = 'none'; setStatus('', '');
            }

            function pick(file) {
                if (!file) { restore(); return; }
                if (TYPES.indexOf(file.type) === -1) { restore(); setStatus('bad', 'Format harus JPG, PNG, atau WEBP'); return; }
                if (file.size > MAX) { restore(); setStatus('bad', 'Ukuran file melebihi 5 MB'); return; }
                var u = URL.createObjectURL(file), probe = new Image();
                probe.onload = function () {
                    if (probe.naturalWidth < MIN || probe.naturalHeight < MIN) {
                        URL.revokeObjectURL(u); restore(); setStatus('bad', 'Terlalu kecil (' + probe.naturalWidth + '×' + probe.naturalHeight + ' px). Minimal ' + MIN + '×' + MIN + ' px'); return;
                    }
                    if (url) URL.revokeObjectURL(url);
                    url = u; show(u);
                    info.innerHTML = '<b>' + file.name.replace(/</g, '&lt;') + '</b><br>' + probe.naturalWidth + ' × ' + probe.naturalHeight + ' px • ' + fmt(file.size);
                    reset.style.display = 'inline-block';
                    var sq = Math.abs(probe.naturalWidth / probe.naturalHeight - 1) < 0.05;
                    setStatus(sq ? 'ok' : 'warn', sq ? 'Rasio persegi, pas' : 'Bukan persegi: dipotong dari tengah');
                };
                probe.onerror = function () { URL.revokeObjectURL(u); restore(); setStatus('bad', 'Gambar tidak dapat dibaca'); };
                probe.src = u;
            }

            input.addEventListener('change', function () { pick(input.files[0]); });
            reset.addEventListener('click', function (e) { e.preventDefault(); restore(); });
            ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
            ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
            var modal = root.closest('.modal');
            if (modal) modal.addEventListener('hidden.bs.modal', restore);
            restore();
        });
    })();
</script>
@endpush
@endonce

<div class="apf" data-apf data-current="{{ $current ?? '' }}">
    <div class="apf-drop">
        <input type="file" name="foto" class="apf-input" accept="image/jpeg,image/png,image/webp" @if(!empty($required)) required @endif>
        <div class="apf-empty"><i class="fa fa-camera"></i><b>Pilih Foto</b><small>klik atau tarik ke sini</small></div>
        <div class="apf-change"><i class="fa fa-refresh"></i> Ganti foto</div>
    </div>
    <div class="apf-info"></div>
    <span class="apf-status"></span><br>
    <button type="button" class="apf-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>
    <div class="apf-help">
        Foto tampil <b>bulat</b> di testimonial beranda.<br>
        Otomatis dipotong persegi dari tengah &amp; diubah ke {{ \App\Models\Alumni::FOTO_SIZE }}×{{ \App\Models\Alumni::FOTO_SIZE }} px.<br>
        Min 200×200 px &bull; JPG/PNG/WEBP &bull; maks 5 MB
    </div>
</div>
