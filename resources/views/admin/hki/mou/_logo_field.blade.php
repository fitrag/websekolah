{{-- Upload logo mitra MoU (proporsional, tidak terpotong). Params: $current (url|null) --}}
@once
@push('css')
<style>
    .mof { text-align: center; }
    .mof-drop { position: relative; width: 100%; height: 185px; border-radius: 14px; cursor: pointer; overflow: hidden;
        border: 2px dashed #b9d4f7; background: #f8fbff center/contain no-repeat; transition: .2s; display: flex; align-items: center; justify-content: center; }
    .mof-drop:hover, .mof-drop.is-over { border-color: #4099ff; box-shadow: 0 0 0 4px rgba(64,153,255,.14); }
    .mof-drop.has-image { border-style: solid; border-color: #dce6f5; background-color: #ffffff; }
    .mof-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .mof-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #6b7a90; padding: 14px; pointer-events: none; }
    .mof-empty i { font-size: 34px; color: #4099ff; margin-bottom: 6px; }
    .mof-empty b { font-size: 13px; color: #2f3b4c; }
    .mof-empty small { font-size: 11px; }
    .mof-drop.has-image .mof-empty { display: none; }
    .mof-change { position: absolute; left: 0; right: 0; bottom: 0; padding: 6px 0; background: rgba(15,23,34,.65); color: #fff; font-size: 12px;
        font-weight: 600; opacity: 0; transition: .2s; pointer-events: none; display: none; }
    .mof-drop.has-image .mof-change { display: block; }
    .mof-drop:hover .mof-change { opacity: 1; }
    .mof-info { margin-top: 8px; font-size: 12px; color: #6b7a90; word-break: break-all; }
    .mof-status { display: none; margin-top: 5px; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .mof-status.ok { background: #e3f9f1; color: #14916a; }
    .mof-status.bad { background: #ffe8ec; color: #c4223f; }
    .mof-reset { display: none; margin-top: 8px; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .mof-help { margin-top: 8px; font-size: 11px; color: #8a94a6; line-height: 1.5; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var MAX = 5 * 1024 * 1024, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-mof]').forEach(function (root) {
            var drop = root.querySelector('.mof-drop'), input = root.querySelector('.mof-input');
            var info = root.querySelector('.mof-info'), status = root.querySelector('.mof-status'), reset = root.querySelector('.mof-reset');
            var current = root.getAttribute('data-current') || '', url = null;

            function setStatus(cls, text) { status.className = 'mof-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }
            function show(src) { drop.style.backgroundImage = src ? "url('" + src + "')" : ''; drop.classList.toggle('has-image', !!src); }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = ''; show(current);
                info.textContent = current ? 'Pilih file baru untuk mengganti logo' : 'Belum ada logo dipilih (opsional)';
                reset.style.display = 'none'; setStatus('', '');
            }

            function pick(file) {
                if (!file) { restore(); return; }
                if (TYPES.indexOf(file.type) === -1) { restore(); setStatus('bad', 'Format harus JPG, PNG, atau WEBP'); return; }
                if (file.size > MAX) { restore(); setStatus('bad', 'Ukuran file melebihi 5 MB'); return; }
                var u = URL.createObjectURL(file), probe = new Image();
                probe.onload = function () {
                    if (url) URL.revokeObjectURL(url);
                    url = u; show(u);
                    info.innerHTML = '<b>' + file.name.replace(/</g, '&lt;') + '</b><br>' + probe.naturalWidth + ' × ' + probe.naturalHeight + ' px • ' + fmt(file.size);
                    reset.style.display = 'inline-block';
                    setStatus('ok', 'Logo siap disimpan');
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

<div class="mof" data-mof data-current="{{ $current ?? '' }}">
    <div class="mof-drop">
        <input type="file" name="logo" class="mof-input" accept="image/jpeg,image/png,image/webp">
        <div class="mof-empty"><i class="fa fa-building-o"></i><b>Unggah Logo Mitra</b><small>klik atau tarik ke sini</small></div>
        <div class="mof-change"><i class="fa fa-refresh"></i> Ganti logo</div>
    </div>
    <div class="mof-info"></div>
    <span class="mof-status"></span><br>
    <button type="button" class="mof-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>
    <div class="mof-help">
        Logo tampil di beranda &amp; halaman MoU Kerjasama.<br>
        JPG/PNG/WEBP &bull; maks 5 MB (proporsional)
    </div>
</div>
