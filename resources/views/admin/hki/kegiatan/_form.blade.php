{{-- Form Kegiatan HKI (Prakerin, Kunjungan Industri, Magang). Params: $item, $types, $jurusans, $userJurusan, $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $val = fn ($k, $d = null) => $useOld ? old($k, $d) : $d;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $selJenis = (string) $val('jenis', $isEdit ? $item->jenis : ($jenisFilter ?? 'prakerin'));
    $selJur = (string) $val('jurusan_id', $userJurusan ? $userJurusan->id : ($isEdit ? $item->jurusan_id : ''));
    $mulaiVal = $val('tgl_mulai', $isEdit && $item->tgl_mulai ? $item->tgl_mulai->format('Y-m-d') : date('Y-m-d'));
    $selesaiVal = $val('tgl_selesai', $isEdit && $item->tgl_selesai ? $item->tgl_selesai->format('Y-m-d') : '');

    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $embedVal = $val('embeded', $isEdit ? $item->embeded : '');
    $status = (string) $val('status', $isEdit ? $item->status : 'publish');
@endphp

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="hki_jenis_{{ $uid }}">Program / Jenis HKI <span class="text-danger">*</span></label>
        <select name="jenis" id="hki_jenis_{{ $uid }}" class="form-control" required>
            @foreach($types as $tKey => $tLabel)
                <option value="{{ $tKey }}" {{ $selJenis === $tKey ? 'selected' : '' }}>{{ $tLabel }}</option>
            @endforeach
        </select>
        @if($errs->has('jenis'))<div class="text-danger mt-1">{{ $errs->first('jenis') }}</div>@endif
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="hki_jur_{{ $uid }}">Jurusan <small class="text-muted">(opsional)</small></label>
        @if($userJurusan)
            <input type="hidden" name="jurusan_id" value="{{ $userJurusan->id }}">
            <input type="text" class="form-control" value="{{ $userJurusan->name }}" disabled>
        @else
            <select name="jurusan_id" id="hki_jur_{{ $uid }}" class="form-control">
                <option value="">Umum / Semua Jurusan</option>
                @foreach($jurusans as $jur)
                    <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                @endforeach
            </select>
        @endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label" for="hki_judul_{{ $uid }}">Judul Kegiatan / Program <span class="text-danger">*</span></label>
    <input type="text" name="judul" id="hki_judul_{{ $uid }}" class="form-control" maxlength="180" required
           placeholder="contoh: Penerjunan Prakerin Gelombang I / Kunjungan Industri ke PT Telkom"
           value="{{ $val('judul', $isEdit ? $item->judul : '') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="hki_mitra_{{ $uid }}">Mitra Industri (DUDI) <small class="text-muted">(opsional)</small></label>
        <input type="text" name="mitra_industri" id="hki_mitra_{{ $uid }}" class="form-control" maxlength="160"
               placeholder="contoh: PT Astra Honda Motor / Telkom Indonesia"
               value="{{ $val('mitra_industri', $isEdit ? $item->mitra_industri : '') }}">
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="hki_lokasi_{{ $uid }}">Lokasi <small class="text-muted">(opsional)</small></label>
        <input type="text" name="lokasi" id="hki_lokasi_{{ $uid }}" class="form-control" maxlength="180"
               placeholder="contoh: Bandar Lampung / Karawang"
               value="{{ $val('lokasi', $isEdit ? $item->lokasi : '') }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="hki_tp_{{ $uid }}">Tahun Pelajaran</label>
        <input type="text" name="tp" id="hki_tp_{{ $uid }}" class="form-control" maxlength="30"
               placeholder="2026/2027" value="{{ $val('tp', $isEdit ? $item->tp : '') }}">
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="hki_mulai_{{ $uid }}">Tanggal Mulai</label>
        <input type="date" name="tgl_mulai" id="hki_mulai_{{ $uid }}" class="form-control" value="{{ $mulaiVal }}">
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="hki_selesai_{{ $uid }}">Tanggal Selesai</label>
        <input type="date" name="tgl_selesai" id="hki_selesai_{{ $uid }}" class="form-control" value="{{ $selesaiVal }}">
        @if($errs->has('tgl_selesai'))<div class="text-danger mt-1">{{ $errs->first('tgl_selesai') }}</div>@endif
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="hki_peserta_{{ $uid }}">Peserta <small class="text-muted">(opsional)</small></label>
        <input type="text" name="peserta" id="hki_peserta_{{ $uid }}" class="form-control" maxlength="100"
               placeholder="contoh: XI TKJ (70 Siswa)" value="{{ $val('peserta', $isEdit ? $item->peserta : '') }}">
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Foto Dokumentasi <span class="text-danger">*</span></label>
    @include('admin.portofolio._images_field', ['existing' => $existing, 'max' => 6, 'dir' => \App\Models\HkiKegiatan::DIR])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-3">
    <label class="form-label" for="hki_desk_{{ $uid }}">Deskripsi &amp; Laporan Kegiatan <span class="text-danger">*</span></label>
    <textarea name="deskripsi" id="hki_desk_{{ $uid }}" class="form-control hki-editor" rows="5">{{ $val('deskripsi', $isEdit ? $item->deskripsi : '') }}</textarea>
    @if($errs->has('deskripsi'))<div class="text-danger mt-1">{{ $errs->first('deskripsi') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Embed Video Dokumentasi <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
</div>
