{{-- Form modal Agenda Sekolah. Params: $item (Agenda|null), $categories, $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $selKat = (string) $v('kategori', $categories[0] ?? 'Umum');
    $mulai = $useOld ? old('tgl_mulai', '') : ($isEdit && $item->tgl_mulai ? $item->tgl_mulai->format('Y-m-d') : date('Y-m-d'));
    $selesai = $useOld ? old('tgl_selesai', '') : ($isEdit && $item->tgl_selesai ? $item->tgl_selesai->format('Y-m-d') : '');
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-row">
    <div class="form-group col-md-8 mb-3">
        <label class="form-label" for="ag_judul_{{ $uid }}">Judul Agenda <span class="text-danger">*</span></label>
        <input type="text" id="ag_judul_{{ $uid }}" name="judul" class="form-control" maxlength="180" required
               placeholder="contoh: Penilaian Akhir Semester (PAS) Ganjil" value="{{ $v('judul') }}">
        @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
    </div>
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="ag_kat_{{ $uid }}">Kategori <span class="text-danger">*</span></label>
        <select id="ag_kat_{{ $uid }}" name="kategori" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selKat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="ag_mulai_{{ $uid }}">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" id="ag_mulai_{{ $uid }}" name="tgl_mulai" class="form-control" required value="{{ $mulai }}">
        @if($errs->has('tgl_mulai'))<div class="text-danger mt-1">{{ $errs->first('tgl_mulai') }}</div>@endif
    </div>
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="ag_selesai_{{ $uid }}">Tanggal Selesai <small class="text-muted">(opsional)</small></label>
        <input type="date" id="ag_selesai_{{ $uid }}" name="tgl_selesai" class="form-control" value="{{ $selesai }}">
        @if($errs->has('tgl_selesai'))<div class="text-danger mt-1">{{ $errs->first('tgl_selesai') }}</div>@endif
    </div>
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="ag_waktu_{{ $uid }}">Waktu <small class="text-muted">(opsional)</small></label>
        <input type="text" id="ag_waktu_{{ $uid }}" name="waktu" class="form-control" maxlength="60"
               placeholder="contoh: 07.30 - 12.00 WIB" value="{{ $v('waktu') }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="ag_lokasi_{{ $uid }}">Lokasi / Tempat <small class="text-muted">(opsional)</small></label>
        <input type="text" id="ag_lokasi_{{ $uid }}" name="lokasi" class="form-control" maxlength="180"
               placeholder="contoh: Aula / Lapangan SMKN 1 Seputih Agung" value="{{ $v('lokasi') }}">
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="ag_penyelenggara_{{ $uid }}">Penanggung Jawab / Unit</label>
        <input type="text" id="ag_penyelenggara_{{ $uid }}" name="penyelenggara" class="form-control" maxlength="150"
               placeholder="contoh: Waka Kurikulum / OSIS" value="{{ $v('penyelenggara') }}">
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label" for="ag_desk_{{ $uid }}">Keterangan Agenda <small class="text-muted">(opsional)</small></label>
    <textarea id="ag_desk_{{ $uid }}" name="deskripsi" rows="3" class="form-control"
              placeholder="Catatan penting, peserta, atau perlengkapan yang diperlukan...">{{ $v('deskripsi') }}</textarea>
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
</div>
