{{-- Upload banyak file PDF + pratinjau. Params: $existing (array nama file), $max, $dir --}}
@once
@push('css')
<style>
    .pafiles-drop { position: relative; display: flex; align-items: center; justify-content: center; min-height: 120px; padding: 18px;
        border: 2px dashed #f3c2c2; border-radius: 14px; background: #fff8f8; cursor: pointer; transition: .2s; }
    .pafiles-drop:hover, .pafiles-drop.is-over { border-color: #e53935; background: #fff1f1; box-shadow: 0 0 0 4px rgba(229,57,53,.1); }
    .pafiles-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2; }
    .pafiles-empty { display: flex; align-items: center; gap: 16px; pointer-events: none; text-align: left; }
    .pafiles-icon { flex: 0 0 54px; width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #ef5350, #c62828); color: #fff; font-size: 24px; box-shadow: 0 8px 18px rgba(198,40,40,.28); }
    .pafiles-empty b { display: block; color: #2f3b4c; font-size: 14px; }
    .pafiles-empty small { color: #7b8798; line-height: 1.4; display: block; }
    .pafiles-toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; margin-top: 10px; font-size: 12px; color: #6b7a90; }
    .pafiles-count { color: #c62828; font-weight: 700; }
    .pafiles-error { display: none; margin-top: 8px; padding: 8px 12px; border-radius: 10px; background: #fff1ef; color: #c62828; font-size: 12px; font-weight: 600; }
    .pafiles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 12px; margin-top: 12px; }
    .pafiles-item { position: relative; overflow: hidden; background: #fff; border: 1px solid #e6ecf4; border-radius: 12px; box-shadow: 0 6px 16px rgba(40,60,90,.08); }
    .pafiles-item .pdf-box { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; width: 100%; height: 96px;
        background: linear-gradient(135deg, #fff1f1, #ffe3e3); color: #d32f2f; text-decoration: none; }
    .pafiles-item .pdf-box i { font-size: 30px; line-height: 1; }
    .pafiles-item .pdf-box span { font-size: 10px; font-weight: 800; letter-spacing: .6px; }
    .pafiles-item .info { padding: 6px 9px 8px; }
    .pafiles-item .name { display: block; font-size: 11px; font-weight: 600; color: #3c4858; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pafiles-item .size { display: block; font-size: 10px; color: #98a3b3; }
    .pafiles-item .badge-main { position: absolute; top: 6px; left: 6px; display: inline-block; padding: 2px 9px; border-radius: 20px; background: #c62828; color: #fff;
        font-size: 10px; font-weight: 700; z-index: 2; }
    .pafiles-item .del { position: absolute; top: 6px; right: 6px; z-index: 3; width: 24px; height: 24px; padding: 0; border: 0; border-radius: 50%;
        background: rgba(20,28,40,.75); color: #fff; font-size: 16px; line-height: 1; cursor: pointer; transition: .2s; }
    .pafiles-item .del:hover { background: #e53935; transform: scale(1.1); }
    .pafiles-none { margin-top: 10px; padding: 12px; text-align: center; border: 1px dashed #dbe3ee; border-radius: 10px; color: #98a3b3; font-size: 12px; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var TYPES = ['application/pdf'], MAXB = 15 * 1024 * 1024;
        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

        document.querySelectorAll('[data-pafiles]').forEach(function (root) {
            var input = root.querySelector('.pafiles-input'), grid = root.querySelector('.pafiles-grid'), drop = root.querySelector('.pafiles-drop');
            var countEl = root.querySelector('.pafiles-count'), noneEl = root.querySelector('.pafiles-none'), errEl = root.querySelector('.pafiles-error');
            var max = parseInt(root.getAttribute('data-max'), 10) || 10;
            var snapshot = grid.innerHTML, files = [];

            function err(msg) { errEl.textContent = msg || ''; errEl.style.display = msg ? 'block' : 'none'; }
            function total() { return grid.querySelectorAll('.pafiles-item').length; }
            function meta() { countEl.textContent = total() + ' / ' + max + ' file'; noneEl.style.display = total() ? 'none' : 'block'; }
            function sync() { var dt = new DataTransfer(); files.forEach(function (f) { dt.items.add(f.file); }); input.files = dt.files; }

            function card(entry) {
                var el = document.createElement('div');
                el.className = 'pafiles-item';
                el.innerHTML = '<div class="pdf-box"><i class="fa fa-file-pdf-o"></i><span>PDF</span></div>'
                    + '<div class="info"><span class="name"></span><span class="size"></span></div>'
                    + '<button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>';
                el.querySelector('.name').textContent = entry.file.name;
                el.querySelector('.name').title = entry.file.name;
                el.querySelector('.size').textContent = fmt(entry.file.size);
                el.querySelector('.del').addEventListener('click', function () {
                    el.remove();
                    files = files.filter(function (f) { return f !== entry; }); sync(); meta(); err('');
                });
                return el;
            }

            function add(list) {
                err(''); var rejected = [];
                Array.prototype.forEach.call(list, function (file) {
                    if (total() >= max) { rejected.push(file.name + ' (maks ' + max + ' file)'); return; }
                    var okType = TYPES.indexOf(file.type) !== -1 || /\.pdf$/i.test(file.name);
                    if (!okType) { rejected.push(file.name + ' (harus PDF)'); return; }
                    if (file.size > MAXB) { rejected.push(file.name + ' (maks 15 MB)'); return; }
                    var key = file.name + '|' + file.size + '|' + file.lastModified;
                    if (files.some(function (f) { return f.key === key; })) return;
                    var entry = { file: file, key: key };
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

<div data-pafiles data-max="{{ $max ?? 10 }}">
    <div class="pafiles-drop">
        <input type="file" name="files[]" class="pafiles-input" accept="application/pdf,.pdf" multiple>
        <div class="pafiles-empty">
            <div class="pafiles-icon"><i class="fa fa-cloud-upload"></i></div>
            <div>
                <b>Klik atau tarik file PDF ke sini</b>
                <small>Bisa pilih lebih dari 1 file sekaligus &bull; maks {{ $max ?? 10 }} file &bull; hanya PDF (maks 15 MB/file)</small>
            </div>
        </div>
    </div>
    <div class="pafiles-toolbar">
        <span class="pafiles-count"></span>
        <span><i class="fa fa-info-circle"></i> Lampiran PDF dapat dibuka/diunduh pengunjung di halaman Peraturan Akademik.</span>
    </div>
    <div class="pafiles-error"></div>
    <div class="pafiles-grid">
        @foreach(($existing ?? []) as $file)
            <div class="pafiles-item" data-existing>
                <span class="badge-main">Tersimpan</span>
                <a href="{{ asset(($dir ?? \App\Models\PeraturanAkademik::DIR) . '/' . $file) }}" target="_blank" rel="noopener" class="pdf-box">
                    <i class="fa fa-file-pdf-o"></i><span>PDF</span>
                </a>
                <div class="info">
                    <span class="name" title="{{ $file }}">{{ $file }}</span>
                    <span class="size">PDF</span>
                </div>
                <input type="hidden" name="keep_files[]" value="{{ $file }}">
                <button type="button" class="del" title="Hapus" aria-label="Hapus">&times;</button>
            </div>
        @endforeach
    </div>
    <div class="pafiles-none">Belum ada file lampiran PDF.</div>
</div>
