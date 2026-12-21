{{-- Form modal Pengumuman Sekolah. Params: $item (PengumumanSekolah|null), $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $tgl = $useOld ? old('tanggal', '') : ($isEdit && $item->tanggal ? $item->tanggal->format('Y-m-d') : date('Y-m-d'));
    $existing = $isEdit ? $item->files_list : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_files', []))));
    }
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="pn_judul_{{ $uid }}">Judul Pengumuman <span class="text-danger">*</span></label>
    <input type="text" id="pn_judul_{{ $uid }}" name="judul" class="form-control" maxlength="200" required
           placeholder="contoh: Pengumuman Libur Semester Ganjil 2026/2027" value="{{ $v('judul') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="pn_tgl_{{ $uid }}">Tanggal Pengumuman</label>
        <input type="date" id="pn_tgl_{{ $uid }}" name="tanggal" class="form-control" value="{{ $tgl }}">
        @if($errs->has('tanggal'))<div class="text-danger mt-1">{{ $errs->first('tanggal') }}</div>@endif
    </div>
    <div class="form-group col-md-7 mb-3">
        <label class="form-label d-block">Status Publikasi</label>
        <div class="pn-status-pills">
            <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
            <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
        </div>
        @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label" for="pn_ket_{{ $uid }}">Deskripsi / Isi Pengumuman <small class="text-muted">(opsional)</small></label>
    <textarea id="pn_ket_{{ $uid }}" name="deskripsi" rows="3" class="form-control pengumuman-editor"
              placeholder="Tuliskan isi atau keterangan singkat pengumuman...">{{ $v('deskripsi') }}</textarea>
    @if($errs->has('deskripsi'))<div class="text-danger mt-1">{{ $errs->first('deskripsi') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label">Lampiran Gambar / PDF <small class="text-muted">(opsional, bisa lebih dari 1 file)</small></label>
    @include('admin.pengumuman_sekolah._files_field', ['existing' => $existing, 'max' => \App\Models\PengumumanSekolah::MAX_FILES, 'dir' => \App\Models\PengumumanSekolah::DIR])
    @foreach($errs->get('files') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('files.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>
