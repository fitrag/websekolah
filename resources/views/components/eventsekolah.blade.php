
    <div class="col-lg-4 col-md-4" data-aos="fade-up">
        <div class="section-heading section-heading-light">
          <span class="section-eyebrow">Agenda Sekolah</span>
          <h2>Event Sekolah</h2>
        </div>
        @foreach($events as $event)
        <a href="{{ route('event.show', $event->slug) }}">
            <div class="event-card">
            <div class="d-flex align-items-stretch">
                <div class="event-date">
                <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                <div class="event-month" >{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                </div>
                <div class="flex-grow-1">
                <div class="event-title">{{ \Illuminate\Support\Str::limit(strip_tags($event->judul), 25)}}</div>
                <div class="event-details">📅 {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i:s') }}</div>
                <div class="event-details">📍 {{ $event->lokasi }}</div>
                </div>
            </div>
            </div>
        </a>
        @endforeach
        <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold">Lihat Semua Event</a>
    </div>
