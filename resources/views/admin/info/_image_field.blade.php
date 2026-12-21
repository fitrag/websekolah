{{-- Upload gambar dengan dropzone + pratinjau. Params: $current (url gambar saat ini / null), $required (bool) --}}
@once
@push('css')
<style>
    .imgf-drop { position: relative; border: 2px dashed #b9d4f7; border-radius: 14px; background: #f6faff; overflow: hidden;
        min-height: 190px; display: flex; align-items: center; justify-content: center; transition: .2s; cursor: pointer; }
    .imgf-drop:hover, .imgf-drop.is-over { border-color: #4099ff; background: #eaf3ff; box-shadow: 0 0 0 4px rgba(64,153,255,.12); }
    .imgf-drop.has-image { border-style: solid; border-color: #dbe6f4; background: #f1f4f9; }
    .imgf-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .imgf-empty { text-align: center; color: #6b7a90; padding: 28px 16px; pointer-events: none; }
    .imgf-empty .imgf-icon { width: 64px; height: 64px; margin: 0 auto 10px; border-radius: 18px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #4099ff, #73b4ff); color: #fff; font-size: 28px; box-shadow: 0 8px 18px rgba(64,153,255,.3); }
    .imgf-empty b { display: block; color: #2f3b4c; font-size: 15px; margin-bottom: 3px; }
    .imgf-empty small { display: block; line-height: 1.5; }
    .imgf-preview { display: none; position: relative; width: 100%; text-align: center; padding: 12px; pointer-events: none; }
    .imgf-drop.has-image .imgf-empty { display: none; }
    .imgf-drop.has-image .imgf-preview { display: block; }
    .imgf-preview img { max-width: 100%; max-height: 320px; border-radius: 10px; box-shadow: 0 6px 20px rgba(0,0,0,.15); background: #fff; }
    .imgf-badge { position: absolute; top: 20px; left: 22px; background: rgba(15,23,34,.75); color: #fff; font-size: 11px; font-weight: 600;
        padding: 3px 10px; border-radius: 20px; }
    .imgf-change { position: absolute; bottom: 20px; right: 22px; background: #4099ff; color: #fff; font-size: 12px; font-weight: 600;
        padding: 5px 12px; border-radius: 20px; opacity: 0; transition: .2s; }
    .imgf-drop:hover .imgf-change { opacity: 1; }
    .imgf-meta { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; margin-top: 10px; font-size: 13px; min-height: 28px; }
    .imgf-info { color: #6b7a90; word-break: break-all; }
    .imgf-reset { display: none; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .imgf-reset:hover { background: #ffdde3; }
    .imgf-status { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 6px; }
    .imgf-status.ok { background: #e3f9f1; color: #14916a; }
    .imgf-status.warn { background: #fff4de; color: #b87503; }
    .imgf-status.bad { background: #ffe8ec; color: #c4223f; }
    .imgf-help { color: #8a94a6; font-size: 12px; margin-top: 8px; }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        var MAX = 10 * 1024 * 1024, MIN_W = 800, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-imgf]').forEach(function (root) {
            var drop = root.querySelector('.imgf-drop'), input = root.querySelector('.imgf-input');
            var img = root.querySelector('.imgf-preview img'), badge = root.querySelector('.imgf-badge');
            var info = root.querySelector('.imgf-info'), status = root.querySelector('.imgf-status');
            var reset = root.querySelector('.imgf-reset');
            var current = root.getAttribute('data-current') || '';
            var url = null;

            function setStatus(cls, text) { status.className = 'imgf-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = '';
                if (current) {
                    img.src = current; badge.textContent = 'Gambar saat ini'; drop.classList.add('has-image');
                    info.textContent = 'Pilih file baru untuk mengganti gambar'; 
                } else {
                    img.removeAttribute('src'); drop.classList.remove('has-image'); info.textContent = 'Belum ada gambar dipilih';
                }
                reset.style.display = 'none'; setStatus('', '');
            }

            function pick(file) {
                if (!file) { restore(); return; }
                if (TYPES.indexOf(file.type) === -1) { restore(); info.textContent = file.name; setStatus('bad', 'Format harus JPG, PNG, atau WEBP'); return; }
                if (file.size > MAX) { restore(); info.textContent = file.name + ' (' + fmt(file.size) + ')'; setStatus('bad', 'Ukuran file melebihi 10 MB'); return; }

                if (url) URL.revokeObjectURL(url);
                url = URL.createObjectURL(file);
                var probe = new Image();
                probe.onload = function () {
                    img.src = url; badge.textContent = 'Gambar baru'; drop.classList.add('has-image');
                    info.innerHTML = '<b>' + file.name.replace(/</g, '&lt;') + '</b> &bull; ' + probe.naturalWidth + ' &times; ' + probe.naturalHeight + ' px &bull; ' + fmt(file.size);
                    reset.style.display = 'inline-block';
                    if (probe.naturalWidth < MIN_W) setStatus('warn', 'Resolusi rendah (lebar ' + probe.naturalWidth + ' px) — disarankan min ' + MIN_W + ' px');
                    else setStatus('ok', 'Resolusi baik');
                };
                probe.onerror = function () { restore(); setStatus('bad', 'Gambar tidak dapat dibaca'); };
                probe.src = url;
            }

            input.addEventListener('change', function () { pick(input.files[0]); });
            reset.addEventListener('click', function (e) { e.preventDefault(); restore(); });
            ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
            ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });

            // kosongkan lagi saat modal ditutup
            var modal = root.closest('.modal');
            if (modal) modal.addEventListener('hidden.bs.modal', restore);

            restore();
        });
    })();
</script>
@endpush
@endonce

<div data-imgf data-current="{{ $current ?? '' }}">
    <div class="imgf-drop">
        <input type="file" name="gambar" class="imgf-input" accept="image/jpeg,image/png,image/webp" @if(!empty($required)) required @endif>
        <div class="imgf-empty">
            <div class="imgf-icon"><i class="fa fa-cloud-upload"></i></div>
            <b>Klik atau tarik gambar ke sini</b>
            <small>JPG, PNG, atau WEBP &bull; maks 10 MB</small>
        </div>
        <div class="imgf-preview">
            <img alt="Pratinjau gambar">
            <span class="imgf-badge"></span>
            <span class="imgf-change"><i class="fa fa-refresh"></i> Ganti gambar</span>
        </div>
    </div>
    <div class="imgf-meta">
        <span class="imgf-info"></span>
        <button type="button" class="imgf-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>
    </div>
    <span class="imgf-status" style="display:none"></span>
    <div class="imgf-help">
        <i class="fa fa-info-circle"></i> Gambar tampil penuh sebagai pop-up informasi di beranda (lebar sekitar 800 px).
        Disarankan lebar <b>1080 px</b> (rasio bebas, poster portrait atau persegi paling nyaman).
    </div>
</div>
