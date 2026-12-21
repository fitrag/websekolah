@extends('components.layouts.app')

@section('title', 'Sejarah, Visi & Misi')

@section('content')
<section id="deatilberita" class="contact">
    <div class="container">
        <nav class="mt-4" aria-label="Breadcrumb">
            <a href="{{ url('beranda') }}" class="hover:text-orange-600 transition duration-300">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ url('beranda') }}#sejarah" class="hover:text-orange-600 transition duration-300">Sejarah, Visi &amp; Misi</a>
        </nav>

        <div class="row mt-4 g-4">
            <div class="col-xl-8 col-lg-8" data-aos="fade-up">
                <div class="info-box h-auto mb-4">
                    <i class="bx bx-book"></i>
                    <h3>Sejarah {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h3>
                    <div class="mt-4 text-justify" style="line-height:1.8;">
                        {!! $pengaturan->sejarah !!}
                    </div>
                </div>

                <div class="info-box h-auto mb-4">
                    <i class="bx bx-glasses"></i>
                    <h3>Visi</h3>
                    <div class="mt-3" style="line-height:1.8;">
                        {!! $pengaturan->visi !!}
                    </div>
                </div>

                <div class="info-box h-auto mb-4">
                    <i class="bx bx-bullseye"></i>
                    <h3>Misi</h3>
                    <div class="mt-3" style="line-height:1.8;">
                        {!! $pengaturan->misi !!}
                    </div>
                </div>

                @if(filled($pengaturan->moto))
                    <div class="info-box h-auto mb-4">
                        <i class="bx bx-atom"></i>
                        <h3>Moto</h3>
                        <p class="mt-3">{{ $pengaturan->moto }}</p>
                    </div>
                @endif
            </div>

            <div class="col-xl-4 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="info-box h-auto">
                    <h3 class="font-weight-bold mb-3" style="margin-left:0;">Events Sekolah</h3>
                    @foreach($events as $event)
                        <a href="{{ route('event.show', $event->slug) }}">
                            <div class="event-card">
                                <div class="d-flex align-items-stretch">
                                    <div class="event-date">
                                        <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                                        <div class="event-month">{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="event-title">{{ $event->judul }}</div>
                                        <div class="event-details">📅 {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i') }}</div>
                                        <div class="event-details">📍 {{ $event->lokasi }}</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                    <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold mt-2">Lihat Semua Event</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
