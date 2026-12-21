

@extends('components.layouts.app')
@section('title', 'Detail Berita')
@section('content')

@php
    $dataThumbnail = $berita->thumbnail;
    $thumbnail = explode(',', $dataThumbnail);
@endphp

<section id="deatilberita" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . $pengaturan->header_content) }}'); height: 200px;"> 
        <div class="overlay-berita">
            <div class="container">
                <br>
                    <h1>{{ $berita->title }}</h1> 
                    <br>
                    <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                            <a href="#" class="hover:text-white-600 transition duration-300">
                                Beranda
                            </a>
                            <span class="mx-2">/</span>
                            <a href="#" class="hover:text-white-600 transition duration-300">
                                Artikel
                            </a>
                        
                            
                    </nav>  
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
        <!-- Artikel Utama -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="info-box">
                    <i class="bx bx-book"></i>
                    <h3> {{ $berita->title }} </h3>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                        <div class="blockquote-footer">
                            {{ date('d-M-Y', strtotime($berita->edit_at)) }}
                        </div>
                        <x-like-button :berita="$berita" class="like-btn-detail" />
                    </div>
                    <br>
                    <img src=" {{ asset('images/berita/' . $thumbnail[0]) }}" class="img-preview img-fluid mb-4 col-sm-12"
                        alt="" srcset="" style="width:980px; object-fit: cover; object-position: center;">
                    <br>
                    <div class="container text-justify">
                        {!! $berita->body !!}
                    </div>

                    <div class="text-secondary mt-3 ">
                        <a href="">{{ $berita->categori->name }} </a>
                        &middot; {{ $berita->created_at->diffForHumans() }}
                        &middot;
                        <div class="media my-1">
                            <img width="60" class="rounded-circle mr-3" src=" {{ asset('images/avtr.jpg') }}" alt="">
                            <div class="media-body">
                                <div>
                                    Wrote by {{ $berita->user->username }}
                                </div>
                                @smkn1Sepa
                            </div>
                        </div>
                    </div>
                    <hr>
                <br>
                

                <div id="komentar-section">
                <h5>Komentar</h5>
                @foreach($berita->comments->where('parent_id', null) as $comment)
                    @include('partials.comment', ['comment' => $comment])
                @endforeach

                <!-- Form Komentar -->
                <h6 id="komentar-form" class="mt-4 comment-anchor">Tinggalkan Komentar</h6>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @php $isMainOld = !old('parent_id'); @endphp
                @if($errors->any() && $isMainOld)
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('komentar.store', $berita->id) }}" method="POST" class="js-comment-form">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <input type="text" name="nama"
                                   class="form-control @if($isMainOld) @error('nama') is-invalid @enderror @endif"
                                   placeholder="Nama Anda"
                                   value="{{ $isMainOld ? old('nama') : '' }}" required>
                            @if($isMainOld)
                                @error('nama')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @endif
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email"
                                   class="form-control js-comment-email @if($isMainOld) @error('email') is-invalid @enderror @endif"
                                   placeholder="Email Anda (contoh: nama@gmail.com)"
                                   value="{{ $isMainOld ? old('email') : '' }}" required>
                            <div class="js-email-feedback small mt-1"></div>
                            @if($isMainOld)
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <textarea name="komentar"
                                  class="form-control @if($isMainOld) @error('komentar') is-invalid @enderror @endif"
                                  rows="3" placeholder="Tulis komentar..." required>{{ $isMainOld ? old('komentar') : '' }}</textarea>
                        @if($isMainOld)
                            @error('komentar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        @endif
                    </div>
                    <small class="text-muted d-block mb-2"><i class="bx bx-shield-quarter"></i> Alamat email tidak akan ditampilkan secara publik, hanya digunakan untuk verifikasi komentar.</small>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                </form>
                </div>
                </div>
            </div>
            @php
                $ber = App\Models\Berita::select('id', 'title', 'body', 'thumbnail', 'foto1', 'edit_at')
                    ->where([
                        ['category_id', '=', $berita->category_id],
                        ['status', '=', 'publish'],
                    ])
                    ->where('id', '!=', $berita->id)
                    ->orderby('id', 'DESC')
                    ->paginate(10);
            @endphp
            <!-- Video -->
            <div class="video-section">
                <div class="info-box">

                    <div class="row g-2 g-md-4">
                        <div class="col-6 col-md-4">
                            <a href="{{ asset('images/berita/' . $berita->foto1) }}" data-gall="portfolioGallery"
                                class="venobox preview-link" title="{{ $berita->title }}">
                                <img class="w-100 rounded mr-3" src="{{ asset('images/berita/' . $berita->foto1) }}"
                                    alt="">
                            </a>
                        </div>
                        <div class="col-6 col-md-4">
                            <a href="{{ asset('images/berita/' . $berita->foto2) }}" data-gall="portfolioGallery"
                                class="venobox preview-link" title="{{ $berita->title }}">
                                <img class="w-100 rounded mr-3" src="{{ asset('images/berita/' . $berita->foto2) }}"
                                    alt="">
                            </a>
                        </div>
                        <div class="col-6 col-md-4">
                            <a href="{{ asset('images/berita/' . $berita->foto3) }}" data-gall="portfolioGallery"
                                class="venobox preview-link" title="{{ $berita->title }}">
                                <img class="w-100 rounded mr-3" src="{{ asset('images/berita/' . $berita->foto3) }}"
                                    alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $embedUrl = $berita->embed_url;
            @endphp
            @if ($embedUrl)
                <div class="video-section">
                    <div class="info-box">
                        <i class="bx bx-link"></i>
                        <h3>Video</h3>
                        <br>
                        <div class="media py-4">
                            <div class="ratio ratio-16x9" style="overflow: hidden; border-radius: 14px; box-shadow: 0 12px 30px rgba(40, 25, 18, 0.12);">
                                <iframe
                                    src="{{ $embedUrl }}"
                                    title="Video {{ $berita->title }}"
                                    style="border: 0;"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Berita Terkait -->
            <div class="mb-4">
                <div class="info-box">
                    <i class="bx bx-link"></i>
                    <h3>Berita Terkait</h3>
                    <p><strong>Tentang : {{ $berita->categori->name }}</strong></p>

                    <br>
                    @foreach($ber as $item)
                        <div class="media my-3">
                            <img class="rounded mr-3" src=" {{ asset('images/berita/' . $item->foto1) }}"
                                style="height:60px; width:60px; object-fit: cover; object-position: center;" alt="">
                            <div class="media-body">
                                <div>
                                    <a href="{{ url('show/' . $item->id)}}"> {{$item->title}}</a>
                                </div>
                                {{date('d-M-Y', strtotime($item->edit_at))}}

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Event Sekolah -->
            <div>
                <div class="info-box mt-2">
                    <h3 class="font-weight-bold mb-3">Events Sekolah</h3>
                    @foreach($events as $event)
                    <a href="{{ route('event.show', $event->slug) }}">
                        <div class="event-card">
                            <div class="d-flex align-items-center">
                                <div class="event-date">
                                    <div class="event-day">{{ \Carbon\Carbon::parse($event->tgl)->format('d') }}</div>
                                    <div class="event-month">{{ \Carbon\Carbon::parse($event->tgl)->format('M') }}</div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="event-title">{{ \Illuminate\Support\Str::limit(strip_tags($event->judul), 15) }}</div>
                                    <div class="event-details">📅
                                        {{ \Carbon\Carbon::parse($event->tgl)->format('d M Y H:i:s') }}
                                    </div>
                                    <div class="event-details">📍 {{ $event->lokasi }}</div>
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                    <a href="{{ route('event.index') }}" class="btn btn-orange w-100 font-weight-bold">Lihat Semua Event</a>
                </div>
            </div>
        </div>
        </div>
    </div>
</section>
    
@endsection

@push('css')
<style>
    .article-image {
      width: 100%;
      height: auto;
      border-radius: 5px;
    }
    .event-card {
      border-left: 4px solid orange;
      padding-left: 10px;
      margin-bottom: 10px;
      background-color: #f8f9fa;
      border-radius: 5px;
    }
    .video-section {
      margin-top: 20px;
    }
    .comment-anchor {
      scroll-margin-top: 100px;
    }
    #komentar-section i {
      float: none !important;
      font-size: inherit !important;
      color: inherit !important;
      border: 0 !important;
      padding: 0 !important;
      border-radius: 0 !important;
      line-height: 1 !important;
    }
    .comment-highlight {
      background: #eff6ff !important;
      border-color: #93c5fd !important;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
      transition: background-color 0.6s ease, box-shadow 0.6s ease;
    }
  </style>
 @endpush

@push('js')
<script>
    (function () {
        var checkUrl = @json(route('komentar.check-email'));
        var newCommentId = @json(session('new_comment_id'));

        if (newCommentId) {
            window.addEventListener('load', function () {
                var target = document.getElementById('comment-' + newCommentId);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
        var csrfToken = @json(csrf_token());
        var typos = {
            'gmial.com': 'gmail.com',
            'gmai.com': 'gmail.com',
            'gamil.com': 'gmail.com',
            'gmail.co': 'gmail.com',
            'yaho.com': 'yahoo.com',
            'yahooo.com': 'yahoo.com',
            'hotmal.com': 'hotmail.com',
            'outlok.com': 'outlook.com'
        };

        // Toggle form balasan komentar
        document.addEventListener('click', function (e) {
            var toggle = e.target.closest('.js-reply-toggle');
            if (!toggle) return;
            e.preventDefault();
            var targetId = toggle.getAttribute('data-target');
            document.querySelectorAll('[id^="reply-form-"]').forEach(function (el) {
                el.style.display = el.id === targetId && el.style.display === 'none' ? 'block' : 'none';
            });
        });

        function isBasicValid(email) {
            return /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(email);
        }

        function setFeedback(input, ok, msg, pending) {
            var form = input.closest('form');
            var fb = input.parentNode.querySelector('.js-email-feedback');
            input.classList.remove('is-valid', 'is-invalid');
            if (pending) {
                input.dataset.emailValid = 'checking';
                if (fb) fb.innerHTML = '<span class="text-muted">Memeriksa email...</span>';
                return;
            }
            if (ok === null) {
                delete input.dataset.emailValid;
                if (fb) fb.innerHTML = '';
                return;
            }
            input.dataset.emailValid = ok ? '1' : '0';
            input.classList.add(ok ? 'is-valid' : 'is-invalid');
            if (fb) {
                fb.innerHTML = '<span class="' + (ok ? 'text-success' : 'text-danger') + '">' + msg + '</span>';
            }
        }

        function verifyEmail(input, onDone) {
            var email = (input.value || '').trim();
            if (!email) {
                setFeedback(input, null, '');
                if (onDone) onDone(false);
                return;
            }

            if (!isBasicValid(email)) {
                setFeedback(input, false, 'Format email tidak valid (contoh: nama@gmail.com).');
                if (onDone) onDone(false);
                return;
            }

            var domain = email.split('@')[1].toLowerCase();
            if (typos[domain]) {
                setFeedback(input, false, 'Mungkin maksud Anda <b>@' + typos[domain] + '</b>?');
                if (onDone) onDone(false);
                return;
            }

            setFeedback(input, null, '', true);
            fetch(checkUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email: email })
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                setFeedback(input, !!res.valid, res.message || (res.valid ? 'Email valid.' : 'Email tidak valid.'));
                if (onDone) onDone(!!res.valid);
            })
            .catch(function () {
                // Fallback ke validasi format dasar bila jaringan gagal; server tetap memvalidasi saat submit
                setFeedback(input, true, 'Format email valid.');
                if (onDone) onDone(true);
            });
        }

        document.addEventListener('blur', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('js-comment-email')) {
                verifyEmail(e.target);
            }
        }, true);

        document.addEventListener('input', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('js-comment-email')) {
                delete e.target.dataset.emailValid;
                e.target.classList.remove('is-invalid', 'is-valid');
                var fb = e.target.parentNode.querySelector('.js-email-feedback');
                if (fb) fb.innerHTML = '';
            }
        });

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.classList || !form.classList.contains('js-comment-form')) return;
            var input = form.querySelector('.js-comment-email');
            if (!input) return;

            if (input.dataset.emailValid === '1') return;

            e.preventDefault();
            verifyEmail(input, function (ok) {
                if (ok) {
                    form.submit();
                } else {
                    input.focus();
                }
            });
        });
    })();
</script>
@endpush