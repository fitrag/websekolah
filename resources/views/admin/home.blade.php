@extends('layout_adm.app')

@section('title', 'Dashboard')

@push('css')
<style>
    .dash-stat { border: 0; border-radius: 14px; color: #fff; overflow: hidden; position: relative;
        box-shadow: 0 8px 20px rgba(0,0,0,.12); transition: transform .25s, box-shadow .25s; margin-bottom: 25px; }
    .dash-stat:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(0,0,0,.18); }
    .dash-stat .card-block { padding: 22px 24px; position: relative; z-index: 2; }
    .dash-stat h2 { color: #fff; font-weight: 700; margin: 0; font-size: 34px; }
    .dash-stat p { color: rgba(255,255,255,.88); margin: 2px 0 0; font-size: 14px; letter-spacing: .3px; }
    .dash-stat .dash-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
        font-size: 64px; color: rgba(255,255,255,.22); z-index: 1; }
    .dash-stat .dash-foot { background: rgba(0,0,0,.12); padding: 8px 24px; font-size: 12.5px; position: relative; z-index: 2; }
    .dash-stat .dash-foot a { color: #fff; }
    .g-blue   { background: linear-gradient(135deg,#4099ff,#73b4ff); }
    .g-green  { background: linear-gradient(135deg,#2ed8b6,#59e0c5); }
    .g-orange { background: linear-gradient(135deg,#ffb64d,#ffcb80); }
    .g-red    { background: linear-gradient(135deg,#ff5370,#ff869a); }
    .g-purple { background: linear-gradient(135deg,#7367f0,#9e95f5); }
    .g-teal   { background: linear-gradient(135deg,#00b4d8,#48cae4); }

    .welcome-card { border: 0; border-radius: 14px; background: linear-gradient(120deg,#4099ff 0%,#6a5acd 100%);
        color: #fff; margin-bottom: 25px; box-shadow: 0 8px 22px rgba(64,153,255,.35); overflow: hidden; position: relative; }
    .welcome-card:after { content:''; position:absolute; right:-60px; top:-60px; width:220px; height:220px;
        border-radius:50%; background: rgba(255,255,255,.12); }
    .welcome-card:before { content:''; position:absolute; right:90px; bottom:-90px; width:180px; height:180px;
        border-radius:50%; background: rgba(255,255,255,.08); }
    .welcome-card .card-block { padding: 28px 30px; position: relative; z-index: 2; }
    .welcome-card h3 { color: #fff; font-weight: 700; margin-bottom: 6px; }
    .welcome-card p { color: rgba(255,255,255,.9); margin: 0; }
    .welcome-card .btn-quick { background: rgba(255,255,255,.18); color: #fff; border: 1px solid rgba(255,255,255,.4);
        border-radius: 30px; margin: 14px 8px 0 0; padding: 6px 18px; font-size: 13px; transition: .2s; }
    .welcome-card .btn-quick:hover { background: #fff; color: #4099ff; }

    .dash-panel { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(0,0,0,.07); margin-bottom: 25px; }
    .dash-panel .card-header { background: transparent; border-bottom: 1px solid #f0f0f0; padding: 16px 22px; }
    .dash-panel .card-header h5 { font-weight: 600; margin: 0; font-size: 16px; }
    .dash-panel .card-header h5 i { color: #4099ff; margin-right: 8px; }
    .dash-panel .card-block { padding: 18px 22px; }

    .dash-list { list-style: none; margin: 0; padding: 0; }
    .dash-list li { display: flex; align-items: center; padding: 12px 0; border-bottom: 1px dashed #eceff3; }
    .dash-list li:last-child { border-bottom: 0; }
    .dash-list .rank { width: 32px; height: 32px; border-radius: 50%; background: #eaf3ff; color: #4099ff;
        font-weight: 700; display: flex; align-items: center; justify-content: center; margin-right: 14px; flex-shrink: 0; }
    .dash-list .rank.top { background: #4099ff; color: #fff; }
    .dash-list .info { flex: 1; min-width: 0; }
    .dash-list .info .t { font-weight: 600; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
    .dash-list .info small { color: #8a94a6; }
    .dash-list .badge-views { background: #eaf3ff; color: #4099ff; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; white-space: nowrap; }

    .event-date { width: 52px; text-align: center; border-radius: 10px; background: linear-gradient(135deg,#4099ff,#73b4ff);
        color: #fff; padding: 6px 0; margin-right: 14px; flex-shrink: 0; line-height: 1.1; }
    .event-date b { display: block; font-size: 20px; }
    .event-date span { font-size: 11px; text-transform: uppercase; }

    .avatar-ini { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg,#7367f0,#9e95f5);
        color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-right: 14px; flex-shrink: 0; }
    .empty-state { text-align: center; color: #aab2c0; padding: 28px 0; }
    .empty-state i { font-size: 38px; display: block; margin-bottom: 8px; }
    .chart-box { position: relative; height: 290px; }
</style>
@endpush

@section('kontent')
<div class="pcoded-content">
    <!-- Page-header start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Dashboard</h5>
                        <p class="m-b-0">Selamat datang di Dashboard Admin</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">Dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Page-header end -->

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">

                    {{-- Welcome banner --}}
                    <div class="row">
                        <div class="col-12">
                            <div class="card welcome-card">
                                <div class="card-block">
                                    <h3>Halo, {{ auth()->user()->name ?? 'Administrator' }} 👋</h3>
                                    <p>Berikut ringkasan aktivitas website SMKN 1 Seputih Agung hari ini,
                                        {{ \App\Support\Tanggal::format(\Carbon\Carbon::now()) }}.</p>
                                    <a href="{{ route('admin.berita.create') }}" class="btn btn-quick"><i class="fa fa-plus"></i> Tulis Berita</a>
                                    <a href="{{ route('admin.event.tambah') }}" class="btn btn-quick"><i class="fa fa-calendar"></i> Tambah Event</a>
                                    <a href="{{ route('admin.alumni.tambah') }}" class="btn btn-quick"><i class="fa fa-graduation-cap"></i> Tambah Alumni</a>
                                    <a href="{{ url('/') }}" target="_blank" class="btn btn-quick"><i class="fa fa-external-link"></i> Lihat Website</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Stat cards --}}
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card dash-stat g-blue">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['berita']) }}</h2>
                                    <p>Total Berita</p>
                                    <i class="fa fa-newspaper-o dash-icon"></i>
                                </div>
                                <div class="dash-foot">{{ $stats['publish'] }} publish &bull; {{ $stats['pending'] }} pending</div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dash-stat g-green">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['views']) }}</h2>
                                    <p>Total Dilihat</p>
                                    <i class="fa fa-eye dash-icon"></i>
                                </div>
                                <div class="dash-foot"><i class="fa fa-heart"></i> {{ number_format($stats['likes']) }} suka</div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dash-stat g-orange">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['event']) }}</h2>
                                    <p>Event Sekolah</p>
                                    <i class="fa fa-calendar dash-icon"></i>
                                </div>
                                <div class="dash-foot"><a href="{{ route('admin.event.index') }}">Kelola event &rarr;</a></div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dash-stat g-red">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['pesan']) }}</h2>
                                    <p>Pesan Masuk</p>
                                    <i class="fa fa-envelope dash-icon"></i>
                                </div>
                                <div class="dash-foot">{{ number_format($stats['komentar']) }} komentar berita</div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card dash-stat g-purple">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['jurusan']) }}</h2>
                                    <p>Jurusan</p>
                                    <i class="fa fa-university dash-icon"></i>
                                </div>
                                <div class="dash-foot"><a href="{{ route('admin.jurusan.index') }}">Kelola jurusan &rarr;</a></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card dash-stat g-teal">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['eskul']) }}</h2>
                                    <p>Ekstrakurikuler</p>
                                    <i class="fa fa-futbol-o dash-icon"></i>
                                </div>
                                <div class="dash-foot"><a href="{{ route('admin.eskul.index') }}">Kelola ekstrakurikuler &rarr;</a></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-12">
                            <div class="card dash-stat g-blue" style="background:linear-gradient(135deg,#fe9365,#feb798)">
                                <div class="card-block">
                                    <h2>{{ number_format($stats['alumni']) }}</h2>
                                    <p>Alumni</p>
                                    <i class="fa fa-graduation-cap dash-icon"></i>
                                </div>
                                <div class="dash-foot"><a href="{{ route('admin.alumni.index') }}">Kelola alumni &rarr;</a></div>
                            </div>
                        </div>
                    </div>

                    {{-- Charts --}}
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-bar-chart"></i> Berita 6 Bulan Terakhir</h5></div>
                                <div class="card-block">
                                    <div class="chart-box"><canvas id="chartBulan"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-pie-chart"></i> Berita per Kategori</h5></div>
                                <div class="card-block">
                                    @if(collect($chartKategoriData)->sum() > 0)
                                        <div class="chart-box"><canvas id="chartKategori"></canvas></div>
                                    @else
                                        <div class="empty-state"><i class="fa fa-pie-chart"></i>Belum ada data</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Lists --}}
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-fire"></i> Berita Terpopuler</h5></div>
                                <div class="card-block">
                                    <ul class="dash-list">
                                        @forelse($beritaPopuler as $i => $b)
                                            <li>
                                                <div class="rank {{ $i === 0 ? 'top' : '' }}">{{ $i + 1 }}</div>
                                                <div class="info">
                                                    <a class="t" href="{{ url('show/'.$b->id) }}" target="_blank">{{ $b->title }}</a>
                                                    <small>{{ $b->kategori->name ?? 'Tanpa kategori' }} &bull; {{ $b->created_at->diffForHumans() }}</small>
                                                </div>
                                                <span class="badge-views"><i class="fa fa-eye"></i> {{ number_format($b->views) }}</span>
                                            </li>
                                        @empty
                                            <li class="empty-state d-block w-100"><i class="fa fa-newspaper-o"></i>Belum ada berita</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-calendar-check-o"></i> Event Mendatang</h5></div>
                                <div class="card-block">
                                    <ul class="dash-list">
                                        @forelse($eventMendatang as $e)
                                            @php $tgl = \Carbon\Carbon::parse($e->tgl); @endphp
                                            <li>
                                                <div class="event-date"><b>{{ $tgl->format('d') }}</b><span>{{ $tgl->translatedFormat('M') }}</span></div>
                                                <div class="info">
                                                    <span class="t">{{ $e->judul }}</span>
                                                    <small><i class="fa fa-map-marker"></i> {{ $e->lokasi }} &bull; {{ $tgl->format('H:i') }}</small>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="empty-state d-block w-100"><i class="fa fa-calendar-o"></i>Tidak ada event mendatang</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-envelope-o"></i> Pesan Terbaru</h5></div>
                                <div class="card-block">
                                    <ul class="dash-list">
                                        @forelse($pesanTerbaru as $p)
                                            <li>
                                                <div class="avatar-ini">{{ strtoupper(substr($p->name, 0, 1)) }}</div>
                                                <div class="info">
                                                    <span class="t">{{ $p->subject }}</span>
                                                    <small>{{ $p->name }} &bull; {{ $p->email }}</small>
                                                </div>
                                                <small class="text-muted">{{ $p->created_at->diffForHumans() }}</small>
                                            </li>
                                        @empty
                                            <li class="empty-state d-block w-100"><i class="fa fa-inbox"></i>Belum ada pesan masuk</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card dash-panel">
                                <div class="card-header"><h5><i class="fa fa-comments-o"></i> Komentar Terbaru</h5></div>
                                <div class="card-block">
                                    <ul class="dash-list">
                                        @forelse($komentarTerbaru as $k)
                                            <li>
                                                <div class="avatar-ini" style="background:linear-gradient(135deg,#2ed8b6,#59e0c5)">{{ strtoupper(substr($k->nama, 0, 1)) }}</div>
                                                <div class="info">
                                                    <span class="t">{{ \Illuminate\Support\Str::limit($k->komentar, 70) }}</span>
                                                    <small>{{ $k->nama }} pada "{{ \Illuminate\Support\Str::limit($k->berita->title ?? '-', 30) }}"</small>
                                                </div>
                                                <small class="text-muted">{{ $k->created_at->diffForHumans() }}</small>
                                            </li>
                                        @empty
                                            <li class="empty-state d-block w-100"><i class="fa fa-comment-o"></i>Belum ada komentar</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        var bulan = document.getElementById('chartBulan');
        if (bulan) {
            var ctx = bulan.getContext('2d');
            var grad = ctx.createLinearGradient(0, 0, 0, 290);
            grad.addColorStop(0, 'rgba(64,153,255,.9)');
            grad.addColorStop(1, 'rgba(115,180,255,.35)');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartBulanLabel),
                    datasets: [{ label: 'Jumlah Berita', data: @json($chartBulanData), backgroundColor: grad, borderRadius: 6 }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f0f0f0' } }],
                        xAxes: [{ gridLines: { display: false }, barPercentage: .5 }]
                    }
                }
            });
        }

        var kat = document.getElementById('chartKategori');
        if (kat) {
            new Chart(kat.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: @json($chartKategoriLabel),
                    datasets: [{
                        data: @json($chartKategoriData),
                        backgroundColor: ['#4099ff', '#2ed8b6', '#ffb64d', '#ff5370', '#7367f0', '#00b4d8', '#fe9365', '#a1a8b3'],
                        borderWidth: 2
                    }]
                },
                options: { maintainAspectRatio: false, cutoutPercentage: 65, legend: { position: 'bottom' } }
            });
        }
    })();
</script>
@endpush
