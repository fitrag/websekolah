{{-- Upload foto kepala sekolah (portrait) + pratinjau. Params: $current (url|null) --}}
@once
@push('css')
<style>
    .spf { text-align: center; }
    .spf-drop { position: relative; width: 190px; height: 240px; margin: 0 auto; border-radius: 14px; cursor: pointer; overflow: hidden;
        border: 2px dashed #b9d4f7; background: #f6faff center/cover no-repeat; transition: .2s; }
    .spf-drop:hover, .spf-drop.is-over { border-color: #4099ff; box-shadow: 0 0 0 4px rgba(64,153,255,.14); }
    .spf-drop.has-image { border-style: solid; border-color: #dbe6f4; background-color: #fff4ec; box-shadow: 0 8px 20px rgba(0,0,0,.12); }
    .spf-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
    .spf-empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
        color: #6b7a90; padding: 14px; pointer-events: none; }
    .spf-empty i { font-size: 36px; color: #4099ff; margin-bottom: 6px; }
    .spf-empty b { font-size: 13px; color: #2f3b4c; }
    .spf-empty small { font-size: 11px; }
    .spf-drop.has-image .spf-empty { display: none; }
    .spf-change { position: absolute; left: 0; right: 0; bottom: 0; padding: 8px 0; background: rgba(15,23,34,.62); color: #fff; font-size: 12px;
        font-weight: 600; opacity: 0; transition: .2s; pointer-events: none; display: none; }
    .spf-drop.has-image .spf-change { display: block; }
    .spf-drop:hover .spf-change { opacity: 1; }
    .spf-info { margin-top: 10px; font-size: 12px; color: #6b7a90; word-break: break-all; }
    .spf-status { display: none; margin-top: 5px; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .spf-status.ok { background: #e3f9f1; color: #14916a; }
    .spf-status.bad { background: #ffe8ec; color: #c4223f; }
    .spf-reset { display: none; margin-top: 8px; border: 0; background: #fff1f3; color: #d6334f; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .spf-help { margin-top: 8px; font-size: 11px; color: #8a94a6; line-height: 1.45; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var MAX = 5 * 1024 * 1024, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-spf]').forEach(function (root) {
            var drop = root.querySelector('.spf-drop'), input = root.querySelector('.spf-input');
            var info = root.querySelector('.spf-info'), status = root.querySelector('.spf-status'), reset = root.querySelector('.spf-reset');
            var current = root.getAttribute('data-current') || '', url = null;

            function setStatus(cls, text) { status.className = 'spf-status ' + cls; status.textContent = text; status.style.display = text ? 'inline-block' : 'none'; }
            function show(src) { drop.style.backgroundImage = src ? "url('" + src + "')" : ''; drop.classList.toggle('has-image', !!src); }

            function restore() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                input.value = ''; show(current);
                info.textContent = current ? 'Pilih file baru untuk mengganti foto' : 'Opsional • JPG/PNG/WEBP (maks 5 MB)';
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
                    setStatus('ok', 'Foto siap disimpan');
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

<div class="spf" data-spf data-current="{{ $current ?? '' }}">
    <div class="spf-drop">
        <input type="file" name="foto" class="spf-input" accept="image/jpeg,image/png,image/webp">
        <div class="spf-empty"><i class="fa fa-user"></i><b>Pilih Foto</b><small>klik atau tarik ke sini</small></div>
        <div class="spf-change"><i class="fa fa-refresh"></i> Ganti foto</div>
    </div>
    <div class="spf-info"></div>
    <span class="spf-status"></span><br>
    <button type="button" class="spf-reset"><i class="fa fa-times"></i> {{ !empty($current) ? 'Batalkan penggantian' : 'Hapus pilihan' }}</button>
    <div class="spf-help">Disarankan foto portrait (rasio 3:4 atau 4:5), latar transparan/rapi.</div>
</div>
