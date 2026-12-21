{{-- Upload banyak file gambar & PDF + pratinjau. Params: $existing (array nama file), $max, $dir --}}
@once
@push('css')
<style>
    .mfiles-drop { position: relative; display: flex; align-items: center; justify-content: center; min-height: 120px; padding: 18px;
        border: 2px dashed #b9d4f7; border-radius: 14px; background: #f6faff; cursor: pointer; transition: .2s; }
    .mfiles-drop:hover, .mfiles-drop.is-over { border-color: #4099ff; background: #eaf3ff; box-shadow: 0 0 0 4px rgba(64,153,255,.12); }
    .mfiles-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2; }
    .mfiles-empty { display: flex; align-items: center; gap: 16px; pointer-events: none; text-align: left; }
    .mfiles-icon { flex: 0 0 54px; width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #4099ff, #73b4ff); color: #fff; font-size: 24px; box-shadow: 0 8px 18px rgba(64,153,255,.3); }
    .mfiles-empty b { display: block; color: #2f3b4c; font-size: 14px; }
    .mfiles-empty small { color: #7b8798; line-height: 1.4; display: block; }
    .mfiles-toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; margin-top: 10px; font-size: 12px; color: #6b7a90; }
    .mfiles-count { color: #4099ff; font-weight: 700; }
    .mfiles-error { display: none; margin-top: 8px; padding: 8px 12px; border-radius: 10px; background: #fff1ef; color: #c62828; font-size: 12px; font-weight: 600; }
    .mfiles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-top: 12px; }
    .mfiles-item { position: relative; overflow: hidden; background: #fff; border: 1px solid #e6ecf4; border-radius: 12px; box-shadow: 0 6px 16px rgba(40,60,90,.08); }
    .mfiles-item img { display: block; width: 100%; height: 96px; object-fit: cover; background: #eef2f7; }
    .mfiles-item .pdf-box { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; width: 100%; height: 96px;
        background: linear-gradient(135deg, #fff1f1, #ffe3e3); color: #d32f2f; text-decoration: none; }
    .mfiles-item .pdf-box i { font-size: 30px; line-height: 1; }
    .mfiles-item .pdf-box span { font-size: 10px; font-weight: 800; letter-spacing: .6px; }
    .mfiles-item .info { padding: 6px 9px 8px; }
    .mfiles-item .name { display: block; font-size: 11px; font-weight: 600; color: #3c4858; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .mfiles-item .size { display: block; font-size: 10px; color: #98a3b3; }
    .mfiles-item .badge-main { position: absolute; top: 6px; left: 6px; display: inline-block; padding: 2px 9px; border-radius: 20px; background: #4099ff; color: #fff;
        font-size: 10px; font-weight: 700; z-index: 2; }
    .mfiles-item .del { position: absolute; top: 6px; right: 6px; z-index: 3; width: 24px; height: 24px; padding: 0; border: 0; border-radius: 50%;
        background: rgba(20,28,40,.75); color: #fff; font-size: 16px; line-height: 1; cursor: pointer; transition: .2s; }
    .mfiles-item .del:hover { background: #e53935; transform: scale(1.1); }
    .mfiles-none { margin-top: 10px; padding: 12px; text-align: center; border: 1px dashed #dbe3ee; border-radius: 10px; color: #98a3b3; font-size: 12px; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var TYPES = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], MAXB = 10 * 1024 * 1024;
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-mfiles]').forEach(function (root) {
            var input = root.querySelector('.mfiles-input'), grid = root.querySelector('.mfiles-grid'), drop = root.querySelector('.mfiles-drop');
            var countEl = root.querySelector('.mfiles-count'), noneEl = root.querySelector('.mfiles-none'), errEl = root.querySelector('.mfiles-error');
            var max = parseInt(root.getAttribute('data-max'), 10) || 10;
            var snapshot = grid.innerHTML, files = [];

            function err(msg) { errEl.textContent = msg || ''; errEl.style.display = msg ? 'block' : 'none'; }
            function total() { return grid.querySelectorAll('.mfiles-item').length; }
            function meta() { countEl.textContent = total() + ' / ' + max + ' file'; noneEl.style.display = total() ? 'none' : 'block'; }
            function sync() { var dt = new DataTransfer(); files.forEach(function (f) { dt.items.add(f.file); }); input.files = dt.files; }

            function card(entry) {
                var el = document.createElement('div');
                el.className = 'mfiles-item';
                var isPdf = entry.file.type === 'application/pdf' || /\.pdf$/i.test(entry.file.name);
                el.innerHTML = (isPdf
                    ? '<div class="pdf-box"><i class="fa fa-file-pdf-o"></i><span>PDF</span></div>'
                    : '<img alt="">')
                    + '<div class="info"><span class="name"></span><span class="size"></span></div>'
                    + '<button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>';
                if (!isPdf) { el.querySelector('img').src = entry.url; }
                el.querySelector('.name').textContent = entry.file.name;
                el.querySelector('.name').title = entry.file.name;
                el.querySelector('.size').textContent = fmt(entry.file.size);
                el.querySelector('.del').addEventListener('click', function () {
                    URL.revokeObjectURL(entry.url); el.remove();
                    files = files.filter(function (f) { return f !== entry; }); sync(); meta(); err('');
                });
                return el;
            }

            function add(list) {
                err(''); var rejected = [];
                Array.prototype.forEach.call(list, function (file) {
                    if (total() >= max) { rejected.push(file.name + ' (maks ' + max + ' file)'); return; }
                    if (TYPES.indexOf(file.type) === -1) { rejected.push(file.name + ' (format tidak didukung)'); return; }
                    if (file.size > MAXB) { rejected.push(file.name + ' (maks 10 MB)'); return; }
                    var key = file.name + '|' + file.size + '|' + file.lastModified;
                    if (files.some(function (f) { return f.key === key; })) return;
                    var entry = { file: file, key: key, url: URL.createObjectURL(file) };
                    files.push(entry); grid.appendChild(card(entry));
                });
                sync(); meta();
                if (rejected.length) err('Tidak ditambahkan: ' + rejected.join(', '));
            }

            input.addEventListener('change', function () {
                var p = Array.prototype.slice.call(input.files || []);
                if (p.length) add(p);
            });
            ['dragenter', 'dragover'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.add('is-over'); }); });
            ['dragleave', 'drop'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.remove('is-over'); }); });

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

<div data-mfiles data-max="{{ $max ?? 10 }}">
    <div class="mfiles-drop">
        <input type="file" name="files[]" class="mfiles-input" accept="image/jpeg,image/png,image/webp,application/pdf" multiple>
        <div class="mfiles-empty">
            <div class="mfiles-icon"><i class="fa fa-cloud-upload"></i></div>
            <div>
                <b>Klik atau tarik file ke sini</b>
                <small>Bisa pilih banyak file sekaligus &bull; maks {{ $max ?? 10 }} file &bull; JPG, PNG, WEBP, atau PDF (maks 10 MB/file)</small>
            </div>
        </div>
    </div>
    <div class="mfiles-toolbar">
        <span class="mfiles-count"></span>
        <span><i class="fa fa-info-circle"></i> Gambar akan tampil di halaman Pengumuman, PDF dapat dibuka/diunduh pengunjung.</span>
    </div>
    <div class="mfiles-error"></div>
    <div class="mfiles-grid">
        @foreach(($existing ?? []) as $file)
            @php $isImage = \App\Models\PengumumanSekolah::isImage($file); @endphp
            <div class="mfiles-item" data-existing>
                <span class="badge-main">Tersimpan</span>
                @if ($isImage)
                    <img src="{{ asset(($dir ?? \App\Models\PengumumanSekolah::DIR) . '/' . $file) }}" alt="{{ $file }}">
                @else
                    <a href="{{ asset(($dir ?? \App\Models\PengumumanSekolah::DIR) . '/' . $file) }}" target="_blank" rel="noopener" class="pdf-box">
                        <i class="fa fa-file-pdf-o"></i><span>PDF</span>
                    </a>
                @endif
                <div class="info">
                    <span class="name" title="{{ $file }}">{{ $file }}</span>
                    <span class="size">{{ $isImage ? 'Gambar' : 'PDF' }}</span>
                </div>
                <input type="hidden" name="keep_files[]" value="{{ $file }}">
                <button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>
            </div>
        @endforeach
    </div>
    <div class="mfiles-none">Belum ada file lampiran.</div>
</div>
