@php
    $maxImages = $max ?? 4;
    $existingImages = array_values($existing ?? []);
    $uid = $uid ?? 'main';
    $uploaderId = 'beritaImages_' . $uid;
    $fileErrors = $errs ?? $errors;
@endphp

@once
@push('css')
<style>
    .berita-uploader {
        margin-bottom: 1.25rem;
    }
    .berita-uploader .uploader-dropzone {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 120px;
        padding: 22px 20px;
        text-align: center;
        background: #fffaf7;
        border: 2px dashed #ffc7b0;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .berita-uploader .uploader-dropzone:hover,
    .berita-uploader .uploader-dropzone:focus-within,
    .berita-uploader .uploader-dropzone.is-dragover {
        background: #fff3ec;
        border-color: #ff5821;
        box-shadow: 0 0 0 4px rgba(255, 88, 33, 0.1);
    }
    .berita-uploader .uploader-input {
        position: absolute;
        inset: 0;
        z-index: 2;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .berita-uploader .uploader-dropzone-content {
        display: flex;
        align-items: center;
        gap: 16px;
        text-align: left;
        pointer-events: none;
    }
    .berita-uploader .uploader-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 54px;
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: linear-gradient(135deg, #ff5821, #ff8a3d);
        color: #fff;
        font-size: 22px;
        box-shadow: 0 8px 18px rgba(255, 88, 33, 0.25);
    }
    .berita-uploader .uploader-title {
        margin-bottom: 4px;
        color: #2f2420;
        font-size: 14px;
        font-weight: 600;
    }
    .berita-uploader .uploader-hint {
        color: #7b6c66;
        font-size: 12px;
        line-height: 1.5;
    }
    .berita-uploader .uploader-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        margin-top: 10px;
        color: #6c5d57;
        font-size: 12px;
    }
    .berita-uploader .uploader-count {
        color: #ff5821;
        font-weight: 700;
    }
    .berita-uploader .uploader-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 14px;
        margin-top: 14px;
    }
    .berita-uploader .uploader-item {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #f1e3dc;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(50, 30, 20, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .berita-uploader .uploader-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(50, 30, 20, 0.13);
    }
    .berita-uploader .uploader-item img {
        display: block;
        width: 100%;
        height: 120px;
        object-fit: cover;
        background: #f6f1ee;
    }
    .berita-uploader .uploader-item-info {
        padding: 8px 10px 10px;
    }
    .berita-uploader .uploader-name {
        display: block;
        overflow: hidden;
        color: #3c322e;
        font-size: 12px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .berita-uploader .uploader-size {
        display: block;
        margin-top: 2px;
        color: #98857c;
        font-size: 11px;
    }
    .berita-uploader .uploader-main-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 2;
        display: none;
        padding: 3px 9px;
        border-radius: 999px;
        background: linear-gradient(135deg, #ff5821, #ff8a3d);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.03em;
        box-shadow: 0 4px 10px rgba(255, 88, 33, 0.35);
    }
    .berita-uploader .uploader-item:first-child .uploader-main-badge {
        display: inline-flex;
    }
    .berita-uploader .uploader-remove {
        position: absolute;
        top: 8px;
        right: 8px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: rgba(25, 17, 13, 0.75);
        color: #fff;
        font-size: 17px;
        line-height: 1;
        cursor: pointer;
        transition: all 0.2s ease;
        backdrop-filter: blur(4px);
    }
    .berita-uploader .uploader-remove:hover {
        background: #e53935;
        transform: scale(1.08);
    }
    .berita-uploader .uploader-empty {
        margin-top: 10px;
        padding: 12px;
        text-align: center;
        border: 1px dashed #ead8cf;
        border-radius: 12px;
        color: #98857c;
        font-size: 12px;
    }
    .berita-uploader .uploader-error {
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        background: #fff1ef;
        color: #c62828;
        font-size: 12px;
        font-weight: 600;
    }
    @media (max-width: 575.98px) {
        .berita-uploader .uploader-dropzone-content {
            flex-direction: column;
            text-align: center;
        }
        .berita-uploader .uploader-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .berita-uploader .uploader-item img {
            height: 100px;
        }
    }
</style>
@endpush
@endonce

<div class="form-group berita-uploader" data-berita-uploader data-max="{{ $maxImages }}">
    <label class="control-label d-block" for="{{ $uploaderId }}">
        Gambar Berita
        <small class="text-muted font-weight-normal">(Thumbnail &amp; Galeri)</small>
    </label>

    <div class="uploader-dropzone" data-dropzone>
        <input type="file"
               id="{{ $uploaderId }}"
               name="images[]"
               class="uploader-input"
               accept="image/jpeg,image/png,image/webp"
               multiple
               data-input>
        <div class="uploader-dropzone-content">
            <span class="uploader-icon"><i class="ti-cloud-up"></i></span>
            <div>
                <div class="uploader-title">Klik untuk pilih gambar atau tarik &amp; lepas ke sini</div>
                <div class="uploader-hint">
                    Bisa pilih lebih dari 1 gambar sekaligus &middot; Maks {{ $maxImages }} gambar &middot;
                    JPG, PNG, WEBP (maks 2MB/gambar)
                </div>
            </div>
        </div>
    </div>

    <div class="uploader-toolbar">
        <span class="uploader-count" data-count></span>
        <span class="uploader-tip"><i class="ti-info-alt"></i> Gambar pertama menjadi gambar utama (thumbnail).</span>
    </div>

    <div class="uploader-error" data-uploader-error style="display: none;"></div>

    @foreach ($fileErrors->getMessages() as $errorKey => $messages)
        @if ($errorKey === 'images' || \Illuminate\Support\Str::startsWith($errorKey, 'images.'))
            @foreach ($messages as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        @endif
    @endforeach

    <div class="uploader-grid" data-preview-grid>
        @foreach ($existingImages as $image)
            <div class="uploader-item" data-existing-card data-existing="{{ $image }}">
                <span class="uploader-main-badge">Gambar Utama</span>
                <img src="{{ asset('images/berita/' . $image) }}"
                     alt="{{ $image }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/avtr.jpg') }}';">
                <div class="uploader-item-info">
                    <span class="uploader-name" title="{{ $image }}">{{ $image }}</span>
                </div>
                <input type="hidden" name="keep_images[]" value="{{ $image }}">
                <button type="button" class="uploader-remove" title="Hapus gambar" aria-label="Hapus gambar">&times;</button>
            </div>
        @endforeach
    </div>

    <div class="uploader-empty" data-empty>Belum ada gambar dipilih.</div>
</div>

@once
@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-berita-uploader]').forEach(function (root) {
            var input = root.querySelector('[data-input]');
            var grid = root.querySelector('[data-preview-grid]');
            var dropzone = root.querySelector('[data-dropzone]');
            var countEl = root.querySelector('[data-count]');
            var emptyEl = root.querySelector('[data-empty]');
            var errorEl = root.querySelector('[data-uploader-error]');
            var maxImages = parseInt(root.getAttribute('data-max'), 10) || 4;
            var maxSize = 2 * 1024 * 1024;
            var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            var newFiles = [];
            var snapshot = grid.innerHTML;

            function setError(message) {
                if (!errorEl) return;
                errorEl.textContent = message || '';
                errorEl.style.display = message ? 'block' : 'none';
            }

            function totalItems() {
                return grid.querySelectorAll('.uploader-item').length;
            }

            function updateMeta() {
                var total = totalItems();
                if (countEl) {
                    countEl.textContent = total + '/' + maxImages + ' gambar dipilih';
                }
                if (emptyEl) {
                    emptyEl.style.display = total ? 'none' : 'block';
                }
            }

            function syncInput() {
                var dt = new DataTransfer();
                newFiles.forEach(function (entry) {
                    dt.items.add(entry.file);
                });
                input.files = dt.files;
            }

            function formatSize(bytes) {
                if (bytes >= 1024 * 1024) {
                    return (bytes / (1024 * 1024)).toFixed(1).replace('.0', '') + ' MB';
                }
                return Math.max(1, Math.round(bytes / 1024)) + ' KB';
            }

            function createNewCard(entry) {
                var item = document.createElement('div');
                item.className = 'uploader-item uploader-item-new';

                var badge = document.createElement('span');
                badge.className = 'uploader-main-badge';
                badge.textContent = 'Gambar Utama';
                item.appendChild(badge);

                var img = document.createElement('img');
                img.src = entry.url;
                img.alt = entry.file.name;
                item.appendChild(img);

                var info = document.createElement('div');
                info.className = 'uploader-item-info';

                var name = document.createElement('span');
                name.className = 'uploader-name';
                name.title = entry.file.name;
                name.textContent = entry.file.name;
                info.appendChild(name);

                var size = document.createElement('span');
                size.className = 'uploader-size';
                size.textContent = formatSize(entry.file.size);
                info.appendChild(size);
                item.appendChild(info);

                var removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'uploader-remove';
                removeBtn.title = 'Hapus gambar';
                removeBtn.setAttribute('aria-label', 'Hapus gambar');
                removeBtn.innerHTML = '&times;';
                removeBtn.addEventListener('click', function () {
                    removeNewFile(entry.key);
                });
                item.appendChild(removeBtn);

                return item;
            }

            function addFiles(fileList) {
                setError('');
                var rejected = [];

                Array.prototype.forEach.call(fileList, function (file) {
                    if (totalItems() >= maxImages) {
                        rejected.push(file.name + ' (maksimal ' + maxImages + ' gambar)');
                        return;
                    }
                    if (allowedTypes.indexOf(file.type) === -1) {
                        rejected.push(file.name + ' (format tidak didukung)');
                        return;
                    }
                    if (file.size > maxSize) {
                        rejected.push(file.name + ' (maksimal 2MB)');
                        return;
                    }

                    var key = file.name + '|' + file.size + '|' + file.lastModified;
                    if (newFiles.some(function (entry) { return entry.key === key; })) {
                        return;
                    }

                    var entry = {
                        file: file,
                        url: URL.createObjectURL(file),
                        key: key
                    };
                    entry.el = createNewCard(entry);
                    newFiles.push(entry);
                    grid.appendChild(entry.el);
                });

                syncInput();
                updateMeta();

                if (rejected.length) {
                    setError('Gambar tidak ditambahkan: ' + rejected.join(', '));
                }
            }

            function removeNewFile(key) {
                var index = newFiles.findIndex(function (entry) { return entry.key === key; });
                if (index === -1) return;

                URL.revokeObjectURL(newFiles[index].url);
                if (newFiles[index].el) {
                    newFiles[index].el.remove();
                }
                newFiles.splice(index, 1);
                syncInput();
                updateMeta();
                setError('');
            }

            // Hapus gambar lama (mode edit)
            grid.addEventListener('click', function (event) {
                var button = event.target.closest('.uploader-remove');
                if (!button) return;

                var existingCard = button.closest('[data-existing-card]');
                if (existingCard) {
                    existingCard.remove();
                    updateMeta();
                    setError('');
                }
            });

            input.addEventListener('change', function () {
                var picked = Array.prototype.slice.call(input.files || []);
                if (!picked.length) return;

                addFiles(picked);
                input.value = '';
                syncInput();
            });

            dropzone.addEventListener('dragenter', function (event) {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
            dropzone.addEventListener('dragover', function (event) {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
            dropzone.addEventListener('dragleave', function (event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
            dropzone.addEventListener('drop', function (event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
                if (event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length) {
                    addFiles(Array.prototype.slice.call(event.dataTransfer.files));
                }
            });

            var form = root.closest('form');
            if (form) {
                form.addEventListener('submit', function (event) {
                    if (totalItems() > maxImages) {
                        event.preventDefault();
                        setError('Total gambar maksimal ' + maxImages + '.');
                        root.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return;
                    }
                    syncInput();
                });
            }

            // Kembalikan tampilan ke kondisi awal setiap modal ditutup
            var modal = root.closest('.modal');
            if (modal) {
                modal.addEventListener('hidden.bs.modal', function () {
                    newFiles.forEach(function (entry) { URL.revokeObjectURL(entry.url); });
                    newFiles = [];
                    grid.innerHTML = snapshot;
                    input.value = '';
                    setError('');
                    updateMeta();
                });
            }

            updateMeta();
        });
    })();
</script>
@endpush
@endonce
