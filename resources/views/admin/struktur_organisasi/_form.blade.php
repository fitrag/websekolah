{{-- Form modal Struktur Organisasi. Params: $item (model|null), $levels (array), $uid (string), $useOld (bool) --}}
@php
    $v = fn ($k, $d = '') => $useOld ? old($k, $item->$k ?? $d) : ($item->$k ?? $d);
    $statusVal = $v('status', 'publish');
    $tingkatVal = (string) $v('tingkat', array_key_first($levels));
@endphp

@if ($useOld && $errors->any())
    <div class="alert alert-danger py-2 px-3 mb-3">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-center border-right">
        @include('admin.struktur_organisasi._photo_field', [
            'current' => $item?->foto_url,
        ])
    </div>

    <div class="col-md-8">
        <div class="row">
            <div class="col-sm-8">
                <div class="form-group mb-3">
                    <label for="so_tingkat_{{ $uid }}">Tingkatan di Bagan <span class="text-danger">*</span></label>
                    <select id="so_tingkat_{{ $uid }}" name="tingkat"
                            class="form-control @if($useOld && $errors->has('tingkat')) is-invalid @endif" required>
                        @foreach ($levels as $lvlKey => $lvlLabel)
                            <option value="{{ $lvlKey }}" {{ (string) $lvlKey === $tingkatVal ? 'selected' : '' }}>
                                Level {{ $lvlKey }} — {{ $lvlLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label for="so_urutan_{{ $uid }}">Urutan Tampil</label>
                    <input type="number" id="so_urutan_{{ $uid }}" name="urutan" min="0" max="9999"
                           class="form-control @if($useOld && $errors->has('urutan')) is-invalid @endif"
                           value="{{ $v('urutan', 1) }}">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="so_jabatan_{{ $uid }}">Jabatan / Nama Unit <span class="text-danger">*</span></label>
                    <input type="text" id="so_jabatan_{{ $uid }}" name="jabatan"
                           class="form-control @if($useOld && $errors->has('jabatan')) is-invalid @endif"
                           value="{{ $v('jabatan') }}"
                           placeholder="contoh: Waka, Kepala TU, Kaprog DKV" maxlength="150" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="so_bidang_{{ $uid }}">Keterangan / Bidang <small class="text-muted">(opsional)</small></label>
                    <input type="text" id="so_bidang_{{ $uid }}" name="bidang"
                           class="form-control @if($useOld && $errors->has('bidang')) is-invalid @endif"
                           value="{{ $v('bidang') }}"
                           placeholder="contoh: Kurikulum, Tata usaha, Jaringan" maxlength="150">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-7">
                <div class="form-group mb-3">
                    <label for="so_nama_{{ $uid }}">Nama Pejabat &amp; Gelar <small class="text-muted">(opsional)</small></label>
                    <input type="text" id="so_nama_{{ $uid }}" name="nama"
                           class="form-control @if($useOld && $errors->has('nama')) is-invalid @endif"
                           value="{{ $v('nama') }}"
                           placeholder="contoh: TEGUH SETIAWAN, S.T., M.M.Pd" maxlength="150">
                    <small class="form-text text-muted">Kosongkan untuk unit kelompok (Komite, Guru, Peserta Didik).</small>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="form-group mb-3">
                    <label for="so_nip_{{ $uid }}">NIP <small class="text-muted">(opsional)</small></label>
                    <input type="text" id="so_nip_{{ $uid }}" name="nip"
                           class="form-control @if($useOld && $errors->has('nip')) is-invalid @endif"
                           value="{{ $v('nip') }}"
                           placeholder="contoh: 19780101..." maxlength="50">
                </div>
            </div>
        </div>

        <div class="form-group mb-0">
            <label class="d-block">Status Publikasi</label>
            <div class="status-pills">
                <label>
                    <input type="radio" name="status" value="publish" {{ $statusVal === 'publish' ? 'checked' : '' }}>
                    <span class="pub"><i class="fa fa-check-circle"></i> Publish (Tampil di Web)</span>
                </label>
                <label>
                    <input type="radio" name="status" value="pending" {{ $statusVal === 'pending' ? 'checked' : '' }}>
                    <span class="pen"><i class="fa fa-clock-o"></i> Pending</span>
                </label>
            </div>
        </div>
    </div>
</div>
