{{-- Isi form event (dipakai modal tambah & edit). Params: $item (Ivent|null), $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = '') => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $defaultTgl = $isEdit && $item->tgl ? \Carbon\Carbon::parse($item->tgl)->format('Y-m-d\TH:i') : '';
    $tglVal = $val('tgl', $defaultTgl);
    if ($tglVal && strlen($tglVal) === 19 && str_contains($tglVal, ' ')) {
        $tglVal = str_replace(' ', 'T', substr($tglVal, 0, 16));
    }
    $status = $val('status', $isEdit ? $item->status : 'publish');
    $existingFiles = $isEdit ? $item->files_list : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existingFiles = array_values(array_intersect($existingFiles, array_map('strval', (array) old('keep_files', []))));
    }
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="judul_{{ $uid }}">Judul Event</label>
    <input type="text" name="judul" id="judul_{{ $uid }}" class="form-control" maxlength="255" required
           placeholder="contoh: Penerimaan Peserta Didik Baru 2026"
           value="{{ $val('judul', $isEdit ? $item->judul : '') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-7 mb-3">
        <label class="form-label" for="lokasi_{{ $uid }}">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi_{{ $uid }}" class="form-control" maxlength="255" required
               placeholder="contoh: Lapangan Utama SMKN 1 Seputih Agung"
               value="{{ $val('lokasi', $isEdit ? $item->lokasi : '') }}">
        @if($errs->has('lokasi'))<div class="text-danger mt-1">{{ $errs->first('lokasi') }}</div>@endif
    </div>
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="tgl_{{ $uid }}">Tanggal &amp; Waktu</label>
        <input type="datetime-local" name="tgl" id="tgl_{{ $uid }}" class="form-control" required
               value="{{ $tglVal }}">
        @if($errs->has('tgl'))<div class="text-danger mt-1">{{ $errs->first('tgl') }}</div>@endif
    </div>
</div>

<div class="form-group mb-4">
    <label class="form-label" for="isi_{{ $uid }}">Isi / Deskripsi Event</label>
    <textarea name="isi" id="isi_{{ $uid }}" class="form-control event-editor" rows="6">{{ $val('isi', $isEdit ? $item->isi : '') }}</textarea>
    @if($errs->has('isi'))<div class="text-danger mt-1">{{ $errs->first('isi') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Lampiran Gambar / PDF <small class="text-muted">(opsional, bisa lebih dari 1 file)</small></label>
    @include('admin.event._files_field', ['existing' => $existingFiles, 'max' => \App\Models\Ivent::MAX_FILES, 'dir' => \App\Models\Ivent::DIR])
    @foreach($errs->get('files') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('files.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-0">
    <label class="form-label">Status</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
    @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
</div>
