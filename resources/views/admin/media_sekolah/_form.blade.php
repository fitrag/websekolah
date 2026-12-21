{{-- Form modal Media Sekolah (Majalah/Brosur). Params: $item (MediaSekolah|null), $uid, $useOld, $cfg --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $tgl = $useOld ? old('tanggal', '') : ($isEdit && $item->tanggal ? $item->tanggal->format('Y-m-d') : date('Y-m-d'));
    $urutan = $useOld ? old('urutan', 0) : ($isEdit ? $item->urutan : 0);
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="ms_judul_{{ $uid }}">Judul <span class="text-danger">*</span></label>
    <input type="text" id="ms_judul_{{ $uid }}" name="judul" class="form-control" maxlength="200" required
           placeholder="{{ $cfg['judul_placeholder'] ?? 'Tuliskan judul...' }}" value="{{ $v('judul') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label" for="ms_edisi_{{ $uid }}">{{ $cfg['edisi_label'] ?? 'Keterangan' }} <small class="text-muted">(opsional)</small></label>
    <input type="text" id="ms_edisi_{{ $uid }}" name="edisi" class="form-control" maxlength="150"
           placeholder="{{ $cfg['edisi_placeholder'] ?? '' }}" value="{{ $v('edisi') }}">
    @if($errs->has('edisi'))<div class="text-danger mt-1">{{ $errs->first('edisi') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="ms_tgl_{{ $uid }}">Tanggal</label>
        <input type="date" id="ms_tgl_{{ $uid }}" name="tanggal" class="form-control" value="{{ $tgl }}">
        @if($errs->has('tanggal'))<div class="text-danger mt-1">{{ $errs->first('tanggal') }}</div>@endif
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="ms_urut_{{ $uid }}">Urutan</label>
        <input type="number" id="ms_urut_{{ $uid }}" name="urutan" min="0" max="9999" class="form-control" value="{{ $urutan }}">
        <small class="text-muted">Kecil tampil lebih dulu</small>
        @if($errs->has('urutan'))<div class="text-danger mt-1">{{ $errs->first('urutan') }}</div>@endif
    </div>
    <div class="form-group col-md-5 mb-3">
        <label class="form-label d-block">Status Publikasi</label>
        <div class="ms-status-pills">
            <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
            <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
        </div>
        @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-0">
        <label class="form-label" for="ms_gambar_{{ $uid }}">Cover / Gambar <small class="text-muted">(opsional)</small></label>
        <div class="ms-file-box">
            @if ($isEdit && $item->image_url)
                <img src="{{ $item->image_url }}" alt="{{ $item->judul }}" class="ms-file-preview">
                <div class="custom-control custom-checkbox mb-2">
                    <input type="checkbox" class="custom-control-input" id="ms_hapus_gambar_{{ $uid }}" name="hapus_gambar" value="1">
                    <label class="custom-control-label text-danger" for="ms_hapus_gambar_{{ $uid }}">Hapus cover saat ini</label>
                </div>
            @endif
            <input type="file" id="ms_gambar_{{ $uid }}" name="gambar" class="form-control-file" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted d-block mt-1">Format JPG, PNG, atau WEBP, maks. 4 MB. Disarankan rasio 4:3.</small>
            @if($errs->has('gambar'))<div class="text-danger mt-1">{{ $errs->first('gambar') }}</div>@endif
        </div>
    </div>
    <div class="form-group col-md-6 mb-0">
        <label class="form-label" for="ms_pdf_{{ $uid }}">File PDF <small class="text-muted">(opsional)</small></label>
        <div class="ms-file-box">
            @if ($isEdit && $item->pdf_url)
                <div class="mb-2">
                    <a href="{{ $item->pdf_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger">
                        <i class="fa fa-file-pdf-o"></i> Lihat PDF Saat Ini
                    </a>
                </div>
                <div class="custom-control custom-checkbox mb-2">
                    <input type="checkbox" class="custom-control-input" id="ms_hapus_pdf_{{ $uid }}" name="hapus_pdf" value="1">
                    <label class="custom-control-label text-danger" for="ms_hapus_pdf_{{ $uid }}">Hapus PDF saat ini</label>
                </div>
            @endif
            <input type="file" id="ms_pdf_{{ $uid }}" name="file_pdf" class="form-control-file" accept="application/pdf">
            <small class="text-muted d-block mt-1">Format PDF, maks. 30 MB. Akan dibuka saat kartu di footer diklik.</small>
            @if($errs->has('file_pdf'))<div class="text-danger mt-1">{{ $errs->first('file_pdf') }}</div>@endif
        </div>
    </div>
</div>
