{{-- Upload gambar sertifikat/piagam (proporsional, tidak terpotong) + pratinjau. Params: $current (url|null), $uid (string) --}}
@once
@push('css')
<style>
    .akf { text-align: center; }
    .akf-drop { position: relative; width: 100%; height: 210px; border-radius: 14px; cursor: pointer; overflow: hidden;
        border: 2px dashed #b9d4f7; background: #f8fbff center/contain no-repeat; transition: .2s; display: flex; align-items: center; justify-content: center; }
    .akf-drop:hover, .akf-drop.is-over { border-color: #4099ff; box-shadow: 0 0 0 4px rgba(64,153,255,.14); }
    .akf-drop.has-image { border-style: solid; border-color: #dce6f5; background-color: #f8fafc; }
    .akf-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .akf-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #6b7a90; padding: 14px; pointer-events: none; }
    .akf-empty i { font-size: 36px; color: #4099ff; margin-bottom: 6px; }
    .akf-empty b { font-size: 13px; color: #2f3b4c; }
    .akf-empty small { font-size: 11px; }
    .akf-drop.has-image .akf-empty { display: none; }
    .akf-change { position: absolute; left: 0; right: 0; bottom: 0; padding: 7px 0; background: rgba(15,23,34,.65); color: #fff; font-size: 12px;
        font-weight: 600; opacity: 0; transition: .2s; pointer-events: none; display: none; }
    .akf-drop.has-image .akf-change { display: block; }
    .akf-drop:hover .akf-change { opacity: 1; }
    .akf-info { margin-top: 8px; font-size: 12px; color: #6b7a90; word-break: break-all; }
    .akf-status { display: none; margin-top: 5px; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .akf-status.ok { background: #e3f9f1; color: #14916a; }
    .akf-status.bad { background: #ffe8ec; color: #c4223f; }
    .akf-reset { display: none; margin-top: 8px; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .akf-remove-pill { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; cursor: pointer; }
    .akf-remove-pill input { position: absolute; opacity: 0; pointer-events: none; }
    .akf-remove-pill span { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #f5c2c7; color: #b02a37; background: #fff5f6; transition: .15s; }
    .akf-remove-pill input:checked + span { background: #dc3545; color: #fff; border-color: #dc3545; }
    .akf-help { margin-top: 8px; font-size: 11px; color: #8a94a6; line-height: 1.5; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var MAX = 5 * 1024 * 1024, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-akf]').forEach(function (root) {
            var drop = root.querySelector('.akf-drop'), input = root.querySelector('.akf-input');
            var info = root.querySelector('.akf-info'), status = root.querySelector('.akf-status'), reset = root.querySelector('.akf-reset');
            var removeCb = root.querySelector('.akf-remove-cb');
            var current = root.getAttribute('data-current') || '', url = null;

            function setStatus(cls, text) { status.className = 'akf-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }
            function show(src) { drop.style.backgroundImage = src ? "url('" + src + "')" : ''; drop.classList.toggle('has-image', !!src); }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = '';
                if (removeCb) removeCb.checked = false;
                show(current);
                info.textContent = current ? 'Pilih file baru untuk mengganti sertifikat' : 'Belum ada file dipilih (opsional)';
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
                    if (removeCb) removeCb.checked = false;
                    info.innerHTML = '<b>' + file.name.replace(/</g, '&lt;') + '</b><br>' + probe.naturalWidth + ' × ' + probe.naturalHeight + ' px • ' + fmt(file.size);
                    reset.style.display = 'inline-block';
                    setStatus('ok', 'Siap disimpan (proporsional)');
                };
                probe.onerror = function () { URL.revokeObjectURL(u); restore(); setStatus('bad', 'Gambar tidak dapat dibaca'); };
                probe.src = u;
            }

            input.addEventListener('change', function () { pick(input.files[0]); });
            reset.addEventListener('click', function (e) { e.preventDefault(); restore(); });
            if (removeCb) {
                removeCb.addEventListener('change', function () {
                    if (removeCb.checked) {
                        input.value = '';
                        show('');
                        info.textContent = 'Gambar akan dihapus saat disimpan';
                    } else {
                        show(current);
                        info.textContent = current ? 'Pilih file baru untuk mengganti sertifikat' : 'Belum ada file dipilih (opsional)';
                    }
                });
            }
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

<div class="akf" data-akf data-current="{{ $current ?? '' }}">
    <div class="akf-drop">
        <input type="file" name="gambar" class="akf-input" accept="image/jpeg,image/png,image/webp">
        <div class="akf-empty"><i class="fa fa-certificate"></i><b>Unggah Sertifikat / Piagam</b><small>klik atau tarik gambar ke sini</small></div>
        <div class="akf-change"><i class="fa fa-refresh"></i> Ganti sertifikat</div>
    </div>
    <div class="akf-info"></div>
    <span class="akf-status"></span><br>
    <button type="button" class="akf-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>

    @if (!empty($current))
        <div>
            <label class="akf-remove-pill">
                <input type="checkbox" name="hapus_gambar" value="1" class="akf-remove-cb">
                <span><i class="fa fa-trash"></i> Hapus gambar saat ini</span>
            </label>
        </div>
    @endif

    <div class="akf-help">
        Gambar sertifikat / piagam tidak akan terpotong (maks 1200 px).<br>
        JPG/PNG/WEBP &bull; maks 5 MB (opsional)
    </div>
</div>
