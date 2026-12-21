{{-- Form modal Teks Berjalan. Params: $item (TeksBerjalan|null), $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="tb_teks_{{ $uid }}">Teks Berjalan <span class="text-danger">*</span></label>
    <textarea id="tb_teks_{{ $uid }}" name="teks" rows="3" class="form-control" maxlength="500" required
              placeholder="contoh: Pendaftaran siswa baru dibuka mulai 1 Juli 2026">{{ $v('teks') }}</textarea>
    <small class="text-muted">Maksimal 500 karakter. Teks yang berstatus Publish akan tampil bergantian di halaman depan.</small>
    @if($errs->has('teks'))<div class="text-danger mt-1">{{ $errs->first('teks') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-eye-slash"></i> Tidak Publish</span></label>
    </div>
</div>
