{{-- Form modal Peraturan Akademik. Params: $item (PeraturanAkademik|null), $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $status = (string) $v('status', 'publish');
    $existingFiles = $isEdit ? $item->files_list : [];
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="pa_nama_{{ $uid }}">Nama / Judul Peraturan <span class="text-danger">*</span></label>
    <input type="text" id="pa_nama_{{ $uid }}" name="nama" class="form-control" maxlength="255" required
           placeholder="contoh: Ketentuan Kehadiran Siswa" value="{{ $v('nama') }}">
    @if($errs->has('nama'))<div class="text-danger mt-1">{{ $errs->first('nama') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label" for="pa_ket_{{ $uid }}">Deskripsi / Isi Peraturan <small class="text-muted">(opsional)</small></label>
    <textarea id="pa_ket_{{ $uid }}" name="deskripsi" rows="3" class="form-control peraturan-editor"
              placeholder="Tuliskan isi atau rincian peraturan akademik...">{{ $v('deskripsi') }}</textarea>
    @if($errs->has('deskripsi'))<div class="text-danger mt-1">{{ $errs->first('deskripsi') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="pa-status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
    @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Lampiran PDF <small class="text-muted">(opsional, bisa lebih dari 1 file)</small></label>
    @include('admin.peraturan_akademik._files_field', [
        'existing' => $existingFiles,
        'max'      => \App\Models\PeraturanAkademik::MAX_FILES,
        'dir'      => \App\Models\PeraturanAkademik::DIR,
    ])
    @foreach ($errs->getMessages() as $key => $messages)
        @if ($key === 'files' || str_starts_with($key, 'files.'))
            @foreach ($messages as $message)
                <div class="text-danger mt-1">{{ $message }}</div>
            @endforeach
        @endif
    @endforeach
</div>
