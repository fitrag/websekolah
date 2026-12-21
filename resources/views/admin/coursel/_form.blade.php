@use('App\Support\SliderImage')
@php
    $isEdit = $coursel->exists;
    $currentImage = ($isEdit && $coursel->thumbnail && $coursel->thumbnail !== '-')
        ? asset('images/slider/' . $coursel->thumbnail) : null;
    $embedValue = old('embeded', ($coursel->embeded && $coursel->embeded !== '-') ? $coursel->embeded : '');
    $W = SliderImage::WIDTH; $H = SliderImage::HEIGHT;
@endphp

@push('css')
<style>
    .sld-spec { display:flex; flex-wrap:wrap; gap:8px; margin:6px 0 12px; }
    .sld-spec .chip { background:#eaf3ff; color:#1f6fd1; border-radius:20px; padding:4px 12px; font-size:12px; font-weight:500; }
    .sld-spec .chip i { margin-right:5px; }

    .sld-drop { position:relative; border:2px dashed #b9d4f7; border-radius:14px; background:#f6faff; cursor:pointer;
        transition:.2s; overflow:hidden; }
    .sld-drop:hover, .sld-drop.is-over { border-color:#4099ff; background:#eaf3ff; box-shadow:0 0 0 4px rgba(64,153,255,.12); }
    .sld-drop input[type=file] { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; z-index:3; }
    /* kotak pratinjau memakai rasio persis seperti slider */
    .sld-frame { position:relative; width:100%; aspect-ratio: {{ $W }} / {{ $H }}; background:#eef2f7 center/cover no-repeat; }
    .sld-frame .sld-empty { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center;
        color:#6b7a90; text-align:center; padding:12px; pointer-events:none; }
    .sld-frame .sld-empty i { font-size:38px; color:#4099ff; margin-bottom:6px; }
    .sld-frame .sld-overlay { position:absolute; inset:0; display:none; align-items:center; justify-content:center; text-align:center;
        color:#fff; padding:6% 12%; background:linear-gradient(180deg,rgba(0,0,0,.25),rgba(0,0,0,.45)); pointer-events:none; }
    .sld-frame.has-image .sld-overlay { display:flex; }
    .sld-frame.has-image .sld-empty { display:none; }
    .sld-overlay h4 { color:#fff; margin:0; font-weight:700; font-size:clamp(14px,2.6vw,30px); text-shadow:0 2px 8px rgba(0,0,0,.5); }
    .sld-overlay small { display:block; opacity:.85; margin-bottom:6px; letter-spacing:.5px; }
    .sld-grid-guide { position:absolute; inset:0; pointer-events:none; opacity:0; transition:.2s;
        background-image:linear-gradient(rgba(255,255,255,.55) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.55) 1px,transparent 1px);
        background-size:33.333% 33.333%; }
    .sld-drop:hover .sld-grid-guide { opacity:1; }
    .sld-meta { display:flex; flex-wrap:wrap; justify-content:space-between; gap:8px; margin-top:10px; font-size:13px; align-items:center; }
    .sld-status { display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:600; }
    .sld-status.ok { background:#e3f9f1; color:#14916a; }
    .sld-status.crop { background:#fff4de; color:#b87503; }
    .sld-status.bad { background:#ffe8ec; color:#c4223f; }

    .vid-box { max-width:560px; }
    .vid-frame { position:relative; width:100%; aspect-ratio:16/9; background:#0f1722; border-radius:12px; overflow:hidden; }
    .vid-frame iframe { position:absolute; inset:0; width:100%; height:100%; border:0; }
    .vid-frame .vid-empty { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#8794a7; }
    .vid-frame .vid-empty i { font-size:34px; margin-bottom:6px; }
    .vid-state { margin-top:8px; font-size:13px; }
</style>
@endpush

<div class="form-group">
    <label for="title">Judul</label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $coursel->title) }}" required>
    @error('title')<div class="mt-2 text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="category">Kategori</label>
    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
        <option value="" disabled {{ old('category', $coursel->categorie_id) ? '' : 'selected' }}>--Pilih--</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ (string) old('category', $coursel->categorie_id) === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category')<div class="mt-2 text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="konten">Isi</label>
    <textarea name="body" id="konten" rows="10" cols="50" class="form-control">{{ old('body', $coursel->body) }}</textarea>
    @error('body')<div class="text-danger mt-2">{{ $message }}</div>@enderror
</div>

{{-- ===== Gambar slider ===== --}}
<div class="form-group">
    <label>Gambar Slider @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
    <div class="sld-spec">
        <span class="chip"><i class="fa fa-arrows-alt"></i> Ukuran standar {{ $W }} &times; {{ $H }} px</span>
        <span class="chip"><i class="fa fa-columns"></i> Rasio 12 : 5 (lanskap)</span>
        <span class="chip"><i class="fa fa-compress"></i> Minimal {{ SliderImage::MIN_WIDTH }} &times; {{ SliderImage::MIN_HEIGHT }} px</span>
        <span class="chip"><i class="fa fa-file-image-o"></i> JPG / PNG / WEBP &middot; maks {{ SliderImage::MAX_KB / 1024 }} MB</span>
    </div>

    <div class="sld-drop" id="sldDrop">
        <input type="file" name="thumbnail" id="thumbnail" accept="image/jpeg,image/png,image/webp">
        <div class="sld-frame {{ $currentImage ? 'has-image' : '' }}" id="sldFrame"
             @if($currentImage) style="background-image:url('{{ $currentImage }}')" @endif>
            <div class="sld-empty">
                <i class="fa fa-cloud-upload"></i>
                <b>Klik atau tarik gambar ke sini</b>
                <small>Pratinjau ini berukuran sama dengan tampilan slider</small>
            </div>
            <div class="sld-overlay"><div><small>PRATINJAU SLIDER</small><h4 id="sldTitle">{{ old('title', $coursel->title) }}</h4></div></div>
            <div class="sld-grid-guide"></div>
        </div>
    </div>

    <div class="sld-meta">
        <span id="sldInfo" class="text-muted">
            @if($currentImage) Gambar saat ini &bull; pilih file baru untuk menggantinya @else Belum ada gambar dipilih @endif
        </span>
        <span id="sldStatus"></span>
    </div>
    <small class="form-text text-muted">
        Gambar otomatis dipotong dari tengah dan diubah ke {{ $W }} &times; {{ $H }} px agar pas di slider.
        Taruh objek penting di bagian tengah gambar.
    </small>
    @error('thumbnail')<div class="mt-2 text-danger">{{ $message }}</div>@enderror
</div>

{{-- ===== Embed video ===== --}}
<div class="form-group">
    <label for="embeded">Embed Video <small class="text-muted">(opsional)</small></label>
    <textarea name="embeded" id="embeded" rows="2" class="form-control @error('embeded') is-invalid @enderror"
              placeholder="Tempel link YouTube / Vimeo / Google Drive, atau kode embed &lt;iframe&gt;...">{{ $embedValue }}</textarea>
    <small class="form-text text-muted">
        Contoh: <code>https://www.youtube.com/watch?v=xxxx</code>, <code>https://youtu.be/xxxx</code>, atau kode <code>&lt;iframe src="..."&gt;</code>.
        Link otomatis diubah ke format embed. Kosongkan bila tanpa video.
    </small>
    @error('embeded')<div class="mt-2 text-danger">{{ $message }}</div>@enderror

    <div class="vid-box mt-3">
        <div class="vid-frame" id="vidFrame">
            <div class="vid-empty" id="vidEmpty"><i class="fa fa-play-circle-o"></i><span>Pratinjau video (16:9)</span></div>
        </div>
        <div class="vid-state" id="vidState"></div>
    </div>
</div>

<div class="form-group">
    <label for="link">Link</label>
    <input type="text" name="link" id="link" class="form-control @error('link') is-invalid @enderror" value="{{ old('link', $coursel->link) }}" placeholder="https://...">
    @error('link')<div class="mt-2 text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="status">Status Dipublish</label>
    <select class="form-control" name="status" id="status" required>
        <option value="publish" {{ old('status', $coursel->status ?: 'publish') === 'publish' ? 'selected' : '' }}>Publish</option>
        <option value="pending" {{ old('status', $coursel->status) === 'pending' ? 'selected' : '' }}>Pending</option>
    </select>
    @error('status')<div class="mt-2 text-danger">{{ $message }}</div>@enderror
</div>

@push('scripts')
<script>
    (function () {
        var W = {{ $W }}, H = {{ $H }}, MIN_W = {{ SliderImage::MIN_WIDTH }}, MIN_H = {{ SliderImage::MIN_HEIGHT }};
        var MAX = {{ SliderImage::MAX_KB }} * 1024;
        var RATIO = W / H;

        // ---------- CKEditor ----------
        if (window.CKEDITOR && document.getElementById('konten')) {
            CKEDITOR.replace('konten', { language: 'en-gb' });
            CKEDITOR.config.allowedContent = true;
        }

        // ---------- Gambar slider ----------
        var input = document.getElementById('thumbnail');
        var drop = document.getElementById('sldDrop');
        var frame = document.getElementById('sldFrame');
        var info = document.getElementById('sldInfo');
        var status = document.getElementById('sldStatus');
        var titleInput = document.getElementById('title');
        var titleOut = document.getElementById('sldTitle');
        var objectUrl = null;

        function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }
        function setStatus(cls, text) { status.innerHTML = text ? '<span class="sld-status ' + cls + '">' + text + '</span>' : ''; }

        function handleFile(file) {
            if (!file) return;
            if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
                input.value = ''; info.textContent = file.name; setStatus('bad', 'Format harus JPG, PNG, atau WEBP'); return;
            }
            if (file.size > MAX) {
                input.value = ''; info.textContent = file.name + ' (' + fmt(file.size) + ')'; setStatus('bad', 'Ukuran file melebihi {{ SliderImage::MAX_KB / 1024 }} MB'); return;
            }
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);

            var img = new Image();
            img.onload = function () {
                frame.style.backgroundImage = "url('" + objectUrl + "')";
                frame.classList.add('has-image');
                info.innerHTML = '<b>' + file.name + '</b> &bull; ' + img.naturalWidth + ' &times; ' + img.naturalHeight + ' px &bull; ' + fmt(file.size);

                if (img.naturalWidth < MIN_W || img.naturalHeight < MIN_H) {
                    input.value = '';
                    setStatus('bad', 'Terlalu kecil (min ' + MIN_W + ' × ' + MIN_H + ' px)');
                } else if (Math.abs(img.naturalWidth / img.naturalHeight - RATIO) / RATIO > 0.03) {
                    setStatus('crop', 'Rasio berbeda: akan dipotong dari tengah');
                } else {
                    setStatus('ok', 'Ukuran sesuai');
                }
            };
            img.onerror = function () { setStatus('bad', 'Gambar tidak dapat dibaca'); };
            img.src = objectUrl;
        }

        input.addEventListener('change', function () { handleFile(input.files[0]); });
        ['dragenter', 'dragover'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.add('is-over'); }); });
        ['dragleave', 'drop'].forEach(function (e) { drop.addEventListener(e, function () { drop.classList.remove('is-over'); }); });
        if (titleInput && titleOut) titleInput.addEventListener('input', function () { titleOut.textContent = titleInput.value; });

        // ---------- Embed video ----------
        var embed = document.getElementById('embeded');
        var vFrame = document.getElementById('vidFrame');
        var vEmpty = document.getElementById('vidEmpty');
        var vState = document.getElementById('vidState');
        var timer = null;

        function normalize(raw) {
            raw = (raw || '').trim();
            if (!raw || raw === '-') return null;
            var m = raw.match(/<iframe[^>]*\bsrc\s*=\s*["']([^"']+)["']/i) || raw.match(/<iframe[^>]*\bsrc\s*=\s*([^\s>]+)/i);
            if (m) raw = m[1].replace(/^["']|["']$/g, '');
            raw = raw.replace(/&amp;/g, '&');
            if (!/^https?:\/\//i.test(raw)) {
                if (/^(?:www\.)?(?:youtube\.com|youtu\.be|m\.youtube\.com|vimeo\.com|player\.vimeo\.com|drive\.google\.com)\//i.test(raw)) raw = 'https://' + raw;
                else { var u = raw.match(/https?:\/\/[^\s<>"']+/i); if (!u) return null; raw = u[0]; }
            }
            var url; try { url = new URL(raw); } catch (e) { return null; }
            var host = url.hostname.replace(/^www\./, '').toLowerCase(), path = url.pathname, id;
            if (host === 'youtu.be') { id = path.split('/').filter(Boolean)[0]; if (id) return 'https://www.youtube.com/embed/' + id; }
            if (['youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtube-nocookie.com'].indexOf(host) > -1) {
                id = url.searchParams.get('v');
                if (!id) { var p = path.match(/^\/(?:embed|shorts|live|v)\/([^\/?#&]+)/); id = p && p[1]; }
                if (id) return 'https://www.youtube.com/embed/' + id;
            }
            if (host === 'vimeo.com' || host === 'player.vimeo.com') { var v = path.match(/\/(?:video\/)?(\d+)/); if (v) return 'https://player.vimeo.com/video/' + v[1]; }
            if (host === 'drive.google.com') {
                var d = path.match(/\/file\/d\/([^\/]+)/); id = d ? d[1] : url.searchParams.get('id');
                if (id) return 'https://drive.google.com/file/d/' + id + '/preview';
            }
            return raw;
        }

        function renderVideo() {
            var raw = embed.value.trim();
            var old = vFrame.querySelector('iframe'); if (old) old.remove();
            if (!raw) { vEmpty.style.display = 'flex'; vState.innerHTML = ''; return; }
            var src = normalize(raw);
            if (!src) { vEmpty.style.display = 'flex'; vState.innerHTML = '<span class="text-danger"><i class="fa fa-times-circle"></i> Link video tidak dikenali</span>'; return; }
            vEmpty.style.display = 'none';
            var f = document.createElement('iframe');
            f.src = src; f.allowFullscreen = true; f.loading = 'lazy';
            f.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
            vFrame.appendChild(f);
            vState.innerHTML = '<span class="text-success"><i class="fa fa-check-circle"></i> Video valid &bull; </span><small class="text-muted">' + src + '</small>';
        }
        embed.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(renderVideo, 400); });
        renderVideo();
    })();
</script>
@endpush
