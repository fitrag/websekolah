{{-- Upload foto sampul jurusan (proporsional). Params: $current (url|null) --}}
@once
@push('css')
<style>
    .jpf { text-align: center; }
    .jpf-drop { position: relative; width: 100%; height: 170px; border-radius: 14px; cursor: pointer; overflow: hidden;
        border: 2px dashed #b9d4f7; background: #f8fbff center/cover no-repeat; transition: .2s; display: flex; align-items: center; justify-content: center; }
    .jpf-drop:hover, .jpf-drop.is-over { border-color: #4099ff; box-shadow: 0 0 0 4px rgba(64,153,255,.14); }
    .jpf-drop.has-image { border-style: solid; border-color: #dce6f5; }
    .jpf-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .jpf-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #6b7a90; padding: 14px; pointer-events: none; }
    .jpf-empty i { font-size: 32px; color: #4099ff; margin-bottom: 6px; }
    .jpf-empty b { font-size: 13px; color: #2f3b4c; }
    .jpf-empty small { font-size: 11px; }
    .jpf-drop.has-image .jpf-empty { display: none; }
    .jpf-change { position: absolute; left: 0; right: 0; bottom: 0; padding: 6px 0; background: rgba(15,23,34,.65); color: #fff; font-size: 12px;
        font-weight: 600; opacity: 0; transition: .2s; pointer-events: none; display: none; }
    .jpf-drop.has-image .jpf-change { display: block; }
    .jpf-drop:hover .jpf-change { opacity: 1; }
    .jpf-info { margin-top: 8px; font-size: 12px; color: #6b7a90; word-break: break-all; }
    .jpf-status { display: none; margin-top: 5px; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .jpf-status.ok { background: #e3f9f1; color: #14916a; }
    .jpf-status.bad { background: #ffe8ec; color: #c4223f; }
    .jpf-reset { display: none; margin-top: 8px; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .jpf-remove-pill { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; cursor: pointer; }
    .jpf-remove-pill input { position: absolute; opacity: 0; pointer-events: none; }
    .jpf-remove-pill span { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #f5c2c7; color: #b02a37; background: #fff5f6; transition: .15s; }
    .jpf-remove-pill input:checked + span { background: #dc3545; color: #fff; border-color: #dc3545; }
    .jpf-help { margin-top: 8px; font-size: 11px; color: #8a94a6; line-height: 1.5; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var MAX = 5 * 1024 * 1024, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-jpf]').forEach(function (root) {
            var drop = root.querySelector('.jpf-drop'), input = root.querySelector('.jpf-input');
            var info = root.querySelector('.jpf-info'), status = root.querySelector('.jpf-status'), reset = root.querySelector('.jpf-reset');
            var removeCb = root.querySelector('.jpf-remove-cb');
            var current = root.getAttribute('data-current') || '', url = null;

            function setStatus(cls, text) { status.className = 'jpf-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }
            function show(src) { drop.style.backgroundImage = src ? "url('" + src + "')" : ''; drop.classList.toggle('has-image', !!src); }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = '';
                if (removeCb) removeCb.checked = false;
                show(current);
                info.textContent = current ? 'Pilih file baru untuk mengganti foto jurusan' : 'Belum ada foto dipilih (opsional)';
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
                    setStatus('ok', 'Siap disimpan');
                };
                probe.onerror = function () { URL.revokeObjectURL(u); restore(); setStatus('bad', 'Gambar tidak dapat dibaca'); };
                probe.src = u;
            }

            input.addEventListener('change', function () { pick(input.files[0]); });
            reset.addEventListener('click', function (e) { e.preventDefault(); restore(); });
            if (removeCb) {
                removeCb.addEventListener('change', function () {
                    if (removeCb.checked) { input.value = ''; show(''); info.textContent = 'Foto akan dihapus saat disimpan'; }
                    else { show(current); info.textContent = current ? 'Pilih file baru untuk mengganti foto jurusan' : 'Belum ada foto dipilih (opsional)'; }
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

<div class="jpf" data-jpf data-current="{{ $current ?? '' }}">
    <div class="jpf-drop">
        <input type="file" name="gambar" class="jpf-input" accept="image/jpeg,image/png,image/webp">
        <div class="jpf-empty"><i class="fa fa-image"></i><b>Foto / Sampul Jurusan</b><small>klik atau tarik ke sini</small></div>
        <div class="jpf-change"><i class="fa fa-refresh"></i> Ganti foto</div>
    </div>
    <div class="jpf-info"></div>
    <span class="jpf-status"></span><br>
    <button type="button" class="jpf-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>
    @if (!empty($current))
        <div>
            <label class="jpf-remove-pill">
                <input type="checkbox" name="hapus_gambar" value="1" class="jpf-remove-cb">
                <span><i class="fa fa-trash"></i> Hapus foto saat ini</span>
            </label>
        </div>
    @endif
    <div class="jpf-help">Rekomendasi landscape (mis. 1200×800 px). JPG/PNG/WEBP maks 5 MB.</div>
</div>
