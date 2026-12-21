{{-- Modal preview PDF bersama (Peraturan Akademik & Pengumuman) --}}
@once
@push('css')
<style>
    .pdf-preview-modal {
        position: fixed;
        inset: 0;
        z-index: 2050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(2px);
    }

    .pdf-preview-modal.is-open {
        display: flex;
    }

    .pdf-preview-dialog {
        width: 100%;
        max-width: 1000px;
        height: min(88vh, 860px);
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    }

    .pdf-preview-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        border-bottom: 1px solid #eef1f6;
        background: #fff;
    }

    .pdf-preview-head-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .pdf-preview-head-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #ffe3e3;
        color: #d32f2f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .pdf-preview-title {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pdf-preview-head-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .pdf-preview-btn-download {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 8px;
        background: #d32f2f;
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .pdf-preview-btn-download:hover {
        background: #b71c1c;
        color: #fff;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .pdf-preview-btn-download i {
        font-size: 15px;
        line-height: 1;
    }

    .pdf-preview-close {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 50%;
        background: #f1f4f9;
        color: #4b5563;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .pdf-preview-close:hover {
        background: #ffe8ec;
        color: #c62828;
    }

    .pdf-preview-body {
        flex: 1;
        min-height: 0;
        background: #f3f4f6;
    }

    .pdf-preview-body iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        background: #fff;
    }

    .pdf-preview-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 16px;
        border-top: 1px solid #eef1f6;
        background: #fafafa;
    }

    .pdf-preview-foot-note {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: #6b7280;
    }

    .pdf-preview-foot-note i {
        font-size: 15px;
        color: #d32f2f;
    }

    .pdf-preview-btn-open {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        font-weight: 600;
        color: #d32f2f;
        text-decoration: none;
    }

    .pdf-preview-btn-open:hover {
        color: #8e0000;
        text-decoration: underline;
    }

    @media (max-width: 767.98px) {
        .pdf-preview-modal {
            padding: 8px;
        }

        .pdf-preview-dialog {
            height: 92vh;
            border-radius: 12px;
        }

        .pdf-preview-btn-download {
            padding: 7px 9px;
        }

        .pdf-preview-btn-download span {
            display: none;
        }
    }
</style>
@endpush
@push('js')
<script>
    (function () {
        var modal = document.getElementById('pdfPreviewModal');
        if (!modal) return;

        var frame = document.getElementById('pdfPreviewFrame');
        var title = document.getElementById('pdfPreviewTitle');
        var downloadLink = document.getElementById('pdfPreviewDownload');
        var openLink = document.getElementById('pdfPreviewOpen');
        var closeBtn = document.getElementById('pdfPreviewClose');

        function openModal(url, name) {
            title.textContent = name || 'Preview PDF';
            frame.src = url + '#view=FitH';
            downloadLink.href = url;
            downloadLink.setAttribute('download', name || 'dokumen.pdf');
            openLink.href = url;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            frame.src = '';
            downloadLink.href = '#';
            openLink.href = '#';
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-pdf-preview]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openModal(btn.getAttribute('data-pdf-url'), btn.getAttribute('data-pdf-title'));
            });
        });

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
        });
    })();
</script>
@endpush
@endonce

<div id="pdfPreviewModal" class="pdf-preview-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="pdfPreviewTitle">
    <div class="pdf-preview-dialog">
        <div class="pdf-preview-head">
            <div class="pdf-preview-head-info">
                <span class="pdf-preview-head-icon"><i class="bx bxs-file-pdf"></i></span>
                <span id="pdfPreviewTitle" class="pdf-preview-title"></span>
            </div>
            <div class="pdf-preview-head-actions">
                <a id="pdfPreviewDownload" href="#" download class="pdf-preview-btn-download">
                    <i class="bx bx-download"></i> <span>Download PDF</span>
                </a>
                <button type="button" id="pdfPreviewClose" class="pdf-preview-close" aria-label="Tutup">&times;</button>
            </div>
        </div>
        <div class="pdf-preview-body">
            <iframe id="pdfPreviewFrame" src="" title="Preview PDF" loading="lazy"></iframe>
        </div>
        <div class="pdf-preview-foot">
            <span class="pdf-preview-foot-note"><i class="bx bx-info-circle"></i> Jika preview tidak muncul di perangkat Anda, buka PDF di tab baru.</span>
            <a id="pdfPreviewOpen" href="#" target="_blank" rel="noopener" class="pdf-preview-btn-open">
                <i class="bx bx-link-external"></i> Buka di Tab Baru
            </a>
        </div>
    </div>
</div>
