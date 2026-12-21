{{-- Input embed video + pratinjau 16:9. Params: $value (string|null) --}}
@once
@push('css')
<style>
    .embf-box { max-width: 520px; margin-top: 12px; }
    .embf-frame { position: relative; width: 100%; aspect-ratio: 16 / 9; background: #0f1722; border-radius: 12px; overflow: hidden; }
    .embf-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .embf-empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #8794a7; font-size: 13px; }
    .embf-empty i { font-size: 32px; margin-bottom: 6px; }
    .embf-state { margin-top: 8px; font-size: 13px; word-break: break-all; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        function normalize(raw) {
            raw = (raw || '').trim();
            if (!raw) return null;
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

        document.querySelectorAll('[data-embf]').forEach(function (root) {
            var input = root.querySelector('textarea'), frame = root.querySelector('.embf-frame');
            var empty = root.querySelector('.embf-empty'), state = root.querySelector('.embf-state');
            var timer = null, active = false;

            function clearFrame() { var f = frame.querySelector('iframe'); if (f) f.remove(); }

            function render() {
                clearFrame();
                var raw = input.value.trim();
                if (!active || !raw) { empty.style.display = 'flex'; state.innerHTML = ''; return; }
                var src = normalize(raw);
                if (!src) { empty.style.display = 'flex'; state.innerHTML = '<span class="text-danger"><i class="fa fa-times-circle"></i> Link video tidak dikenali</span>'; return; }
                empty.style.display = 'none';
                var f = document.createElement('iframe');
                f.src = src; f.allowFullscreen = true;
                f.setAttribute('allow', 'accelerometer; encrypted-media; gyroscope; picture-in-picture');
                frame.appendChild(f);
                state.innerHTML = '<span class="text-success"><i class="fa fa-check-circle"></i> Video valid</span> <small class="text-muted">' + src + '</small>';
            }

            input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(render, 400); });

            var modal = root.closest('.modal');
            if (modal) {
                // video baru dimuat saat modal dibuka, dan dihentikan saat ditutup
                modal.addEventListener('shown.bs.modal', function () { active = true; render(); });
                modal.addEventListener('hidden.bs.modal', function () { active = false; render(); });
            } else { active = true; render(); }
        });
    })();
</script>
@endpush
@endonce

<div data-embf>
    <textarea name="embeded" rows="2" class="form-control" placeholder="Tempel link YouTube / Vimeo / Google Drive, atau kode embed &lt;iframe&gt;...">{{ $value ?? '' }}</textarea>
    <small class="form-text text-muted">
        Contoh: <code>https://youtu.be/xxxx</code> atau kode <code>&lt;iframe src="..."&gt;</code>. Otomatis diubah ke format embed. Kosongkan bila tanpa video.
    </small>
    <div class="embf-box">
        <div class="embf-frame">
            <div class="embf-empty"><i class="fa fa-play-circle-o"></i><span>Pratinjau video (16:9)</span></div>
        </div>
        <div class="embf-state"></div>
    </div>
</div>
