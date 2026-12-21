{{-- Form modal Akreditasi & Penghargaan. Params: $item (model|null), $categories (array), $uid (string), $useOld (bool) --}}
@php
    $v = fn ($k, $d = '') => $useOld ? old($k, $item->$k ?? $d) : ($item->$k ?? $d);
    $kategoriVal = $v('kategori', 'akreditasi');
    $statusVal = $v('status', 'publish');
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
    <div class="col-md-4 mb-3 mb-md-0 border-right">
        <label class="d-block text-center font-weight-bold mb-2">Foto / Scan Sertifikat</label>
        @include('admin.akreditasi._photo_field', [
            'current' => $item?->gambar_url,
            'uid'     => $uid,
        ])
    </div>

    <div class="col-md-8">
        <div class="row">
            <div class="col-sm-8">
                <div class="form-group mb-3">
                    <label class="d-block">Jenis <span class="text-danger">*</span></label>
                    <div class="status-pills">
                        @foreach ($categories as $catKey => $catLabel)
                            <label>
                                <input type="radio" name="kategori" value="{{ $catKey }}" {{ $kategoriVal === $catKey ? 'checked' : '' }}>
                                <span class="{{ $catKey === 'akreditasi' ? 'pub' : 'pen' }}">
                                    <i class="fa {{ $catKey === 'akreditasi' ? 'fa-shield' : 'fa-trophy' }}"></i> {{ $catLabel }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label for="ak_urutan_{{ $uid }}">Urutan Tampil</label>
                    <input type="number" id="ak_urutan_{{ $uid }}" name="urutan" min="0" max="9999"
                           class="form-control @if($useOld && $errors->has('urutan')) is-invalid @endif"
                           value="{{ $v('urutan', 1) }}">
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="ak_judul_{{ $uid }}">Judul Akreditasi / Penghargaan <span class="text-danger">*</span></label>
            <input type="text" id="ak_judul_{{ $uid }}" name="judul"
                   class="form-control @if($useOld && $errors->has('judul')) is-invalid @endif"
                   value="{{ $v('judul') }}"
                   placeholder="contoh: Akreditasi Sekolah / Juara LKS Provinsi Lampung" maxlength="180" required>
        </div>

        <div class="row">
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label for="ak_peringkat_{{ $uid }}">Peringkat / Predikat</label>
                    <input type="text" id="ak_peringkat_{{ $uid }}" name="peringkat"
                           class="form-control @if($useOld && $errors->has('peringkat')) is-invalid @endif"
                           value="{{ $v('peringkat') }}"
                           placeholder="contoh: A / Unggul / Juara 1" maxlength="60">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label for="ak_nilai_{{ $uid }}">Nilai / Skor</label>
                    <input type="text" id="ak_nilai_{{ $uid }}" name="nilai"
                           class="form-control @if($useOld && $errors->has('nilai')) is-invalid @endif"
                           value="{{ $v('nilai') }}"
                           placeholder="contoh: 94 / 100" maxlength="30">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label for="ak_tahun_{{ $uid }}">Tahun</label>
                    <input type="text" id="ak_tahun_{{ $uid }}" name="tahun"
                           class="form-control @if($useOld && $errors->has('tahun')) is-invalid @endif"
                           value="{{ $v('tahun') }}"
                           placeholder="contoh: 2025" maxlength="20">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="ak_lembaga_{{ $uid }}">Lembaga Penerbit / Penyelenggara</label>
                    <input type="text" id="ak_lembaga_{{ $uid }}" name="lembaga"
                           class="form-control @if($useOld && $errors->has('lembaga')) is-invalid @endif"
                           value="{{ $v('lembaga') }}"
                           placeholder="contoh: BAN-S/M / Kemendikbudristek" maxlength="150">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="ak_sk_{{ $uid }}">Nomor SK / Sertifikat</label>
                    <input type="text" id="ak_sk_{{ $uid }}" name="nomor_sk"
                           class="form-control @if($useOld && $errors->has('nomor_sk')) is-invalid @endif"
                           value="{{ $v('nomor_sk') }}"
                           placeholder="contoh: No. 123/BAN-SM/SK/2025" maxlength="120">
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="ak_masa_{{ $uid }}">Masa Berlaku <small class="text-muted">(opsional)</small></label>
            <input type="text" id="ak_masa_{{ $uid }}" name="masa_berlaku"
                   class="form-control @if($useOld && $errors->has('masa_berlaku')) is-invalid @endif"
                   value="{{ $v('masa_berlaku') }}"
                   placeholder="contoh: 2024 s.d. 2029" maxlength="100">
        </div>

        <div class="form-group mb-3">
            <label for="ak_desk_{{ $uid }}">Deskripsi / Keterangan <small class="text-muted">(opsional)</small></label>
            <textarea id="ak_desk_{{ $uid }}" name="deskripsi" rows="3"
                      class="form-control @if($useOld && $errors->has('deskripsi')) is-invalid @endif"
                      placeholder="Ringkasan capaian akreditasi atau penghargaan...">{{ $v('deskripsi') }}</textarea>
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
