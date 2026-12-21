{{-- Upload banyak gambar + pratinjau. Params: $existing (array nama file lama), $max --}}
@once
@push('css')
<style>
    .mimg-drop { position: relative; display: flex; align-items: center; justify-content: center; min-height: 120px; padding: 18px;
        border: 2px dashed #b9d4f7; border-radius: 14px; background: #f6faff; cursor: pointer; transition: .2s; }
    .mimg-drop:hover, .mimg-drop.is-over { border-color: #4099ff; background: #eaf3ff; box-shadow: 0 0 0 4px rgba(64,153,255,.12); }
    .mimg-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2; }
    .mimg-empty { display: flex; align-items: center; gap: 16px; pointer-events: none; text-align: left; }
    .mimg-icon { flex: 0 0 54px; width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #4099ff, #73b4ff); color: #fff; font-size: 24px; box-shadow: 0 8px 18px rgba(64,153,255,.3); }
    .mimg-empty b { display: block; color: #2f3b4c; font-size: 14px; }
    .mimg-empty small { color: #7b8798; line-height: 1.4; display: block; }
    .mimg-toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; margin-top: 10px; font-size: 12px; color: #6b7a90; }
    .mimg-count { color: #4099ff; font-weight: 700; }
    .mimg-error { display: none; margin-top: 8px; padding: 8px 12px; border-radius: 10px; background: #fff1ef; color: #c62828; font-size: 12px; font-weight: 600; }
    .mimg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; margin-top: 12px; }
    .mimg-item { position: relative; overflow: hidden; background: #fff; border: 1px solid #e6ecf4; border-radius: 12px; box-shadow: 0 6px 16px rgba(40,60,90,.08); }
    .mimg-item img { display: block; width: 100%; height: 96px; object-fit: cover; background: #eef2f7; }
    .mimg-item .info { padding: 6px 9px 8px; }
    .mimg-item .name { display: block; font-size: 11px; font-weight: 600; color: #3c4858; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .mimg-item .size { display: block; font-size: 10px; color: #98a3b3; }
    .mimg-item .badge-main { position: absolute; top: 6px; left: 6px; display: none; padding: 2px 9px; border-radius: 20px; background: #4099ff; color: #fff;
        font-size: 10px; font-weight: 700; z-index: 2; }
    .mimg-item:first-child .badge-main { display: inline-block; }
    .mimg-item .del { position: absolute; top: 6px; right: 6px; z-index: 3; width: 24px; height: 24px; padding: 0; border: 0; border-radius: 50%;
        background: rgba(20,28,40,.75); color: #fff; font-size: 16px; line-height: 1; cursor: pointer; transition: .2s; }
    .mimg-item .del:hover { background: #e53935; transform: scale(1.1); }
    .mimg-none { margin-top: 10px; padding: 12px; text-align: center; border: 1px dashed #dbe3ee; border-radius: 10px; color: #98a3b3; font-size: 12px; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var TYPES = ['image/jpeg', 'image/png', 'image/webp'], MAXB = 5 * 1024 * 1024;
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-mimg]').forEach(function (root) {
            var input = root.querySelector('.mimg-input'), grid = root.querySelector('.mimg-grid'), drop = root.querySelector('.mimg-drop');
            var countEl = root.querySelector('.mimg-count'), noneEl = root.querySelector('.mimg-none'), errEl = root.querySelector('.mimg-error');
            var max = parseInt(root.getAttribute('data-max'), 10) || 6;
            var snapshot = grid.innerHTML, files = [];

            function err(msg) { errEl.textContent = msg || ''; errEl.style.display = msg ? 'block' : 'none'; }
            function total() { return grid.querySelectorAll('.mimg-item').length; }
            function meta() { countEl.textContent = total() + ' / ' + max + ' gambar'; noneEl.style.display = total() ? 'none' : 'block'; }
            function sync() { var dt = new DataTransfer(); files.forEach(function (f) { dt.items.add(f.file); }); input.files = dt.files; }

            function card(entry) {
                var el = document.createElement('div'); el.className = 'mimg-item';
                el.innerHTML = '<span class="badge-main">Utama</span><img><div class="info"><span class="name"></span><span class="size"></span></div><button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>';
                el.querySelector('img').src = entry.url;
                el.querySelector('.name').textContent = entry.file.name; el.querySelector('.name').title = entry.file.name;
                el.querySelector('.size').textContent = fmt(entry.file.size);
                el.querySelector('.del').addEventListener('click', function () {
                    URL.revokeObjectURL(entry.url); el.remove();
                    files = files.filter(function (f) { return f !== entry; }); sync(); meta(); err('');
                });
                entry.el = el; return el;
            }

            function add(list) {
                err(''); var rejected = [];
                Array.prototype.forEach.call(list, function (file) {
                    if (total() >= max) { rejected.push(file.name + ' (maks ' + max + ' gambar)'); return; }
                    if (TYPES.indexOf(file.type) === -1) { rejected.push(file.name + ' (format tidak didukung)'); return; }
                    if (file.size > MAXB) { rejected.push(file.name + ' (maks 5 MB)'); return; }
                    var key = file.name + '|' + file.size + '|' + file.lastModified;
                    if (files.some(function (f) { return f.key === key; })) return;
                    var entry = { file: file, key: key, url: URL.createObjectURL(file) };
                    files.push(entry); grid.appendChild(card(entry));
                });
                sync(); meta();
                if (rejected.length) err('Tidak ditambahkan: ' + rejected.join(', '));
            }

            input.addEventListener('change', function () { var p = Array.prototype.slice.call(input.files || []); if (p.length) { add(p); } });
            ['dragenter', 'dragover'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.add('is-over'); }); });
            ['dragleave', 'drop'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.remove('is-over'); }); });

            // hapus gambar lama (mode edit)
            grid.addEventListener('click', function (e) {
                var btn = e.target.closest('.del'); if (!btn) return;
                var old = btn.closest('[data-existing]'); if (old) { old.remove(); meta(); err(''); }
            });

            function reset() {
                files.forEach(function (f) { URL.revokeObjectURL(f.url); });
                files = []; grid.innerHTML = snapshot; input.value = ''; err(''); meta();
            }
            var modal = root.closest('.modal');
            if (modal) modal.addEventListener('hidden.bs.modal', reset);
            meta();
        });
    })();
</script>
@endpush
@endonce

<div data-mimg data-max="{{ $max ?? 6 }}">
    <div class="mimg-drop">
        <input type="file" name="images[]" class="mimg-input" accept="image/jpeg,image/png,image/webp" multiple>
        <div class="mimg-empty">
            <div class="mimg-icon"><i class="fa fa-cloud-upload"></i></div>
            <div>
                <b>Klik atau tarik gambar ke sini</b>
                <small>Bisa pilih banyak gambar sekaligus &bull; maks {{ $max ?? 6 }} gambar &bull; JPG, PNG, WEBP (maks 5 MB/gambar)</small>
            </div>
        </div>
    </div>
    <div class="mimg-toolbar">
        <span class="mimg-count"></span>
        <span><i class="fa fa-info-circle"></i> Gambar pertama menjadi thumbnail utama.</span>
    </div>
    <div class="mimg-error"></div>
    <div class="mimg-grid">
        @foreach(($existing ?? []) as $file)
            <div class="mimg-item" data-existing>
                <span class="badge-main">Utama</span>
                <img src="{{ asset('images/eskul/' . $file) }}" alt="{{ $file }}" onerror="this.onerror=null;this.src='{{ asset('images/avtr.jpg') }}'">
                <div class="info"><span class="name" title="{{ $file }}">{{ $file }}</span><span class="size">Tersimpan</span></div>
                <input type="hidden" name="keep_images[]" value="{{ $file }}">
                <button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>
            </div>
        @endforeach
    </div>
    <div class="mimg-none">Belum ada gambar dipilih.</div>
</div>
