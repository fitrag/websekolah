@php
    $isThisReplyOld = (string) old('parent_id') === (string) $comment->id;
    $isJustPosted = (string) session('new_comment_id') === (string) $comment->id;
@endphp
<div id="comment-{{ $comment->id }}" class="mb-3 ps-{{ $comment->parent_id ? '4' : '0' }} comment-anchor" style="{{ $comment->parent_id ? 'border-left: 2px solid #e2e8f0; padding-left: 14px;' : '' }}">
    <div class="p-3 rounded mb-2 {{ $isJustPosted ? 'comment-highlight' : '' }}" style="background: #f8fafc; border: 1px solid #eef2f7;">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <strong>{{ $comment->nama }}</strong>
            <small class="text-muted">{{ $comment->created_at?->diffForHumans() }}</small>
        </div>
        <div class="mb-2" style="white-space: pre-line;">{{ $comment->komentar }}</div>

        <a href="#" class="btn btn-outline-success btn-sm js-reply-toggle" data-target="reply-form-{{ $comment->id }}">
            <i class="bx bx-reply"></i> Balas
        </a>

        <form action="{{ route('komentar.store', $comment->berita_id) }}" method="POST"
              id="reply-form-{{ $comment->id }}"
              style="display: {{ $isThisReplyOld && $errors->any() ? 'block' : 'none' }};"
              class="mt-3 pt-2 border-top js-comment-form">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <input type="text" name="nama" class="form-control form-control-sm @if($isThisReplyOld) @error('nama') is-invalid @enderror @endif"
                           placeholder="Nama Anda" value="{{ $isThisReplyOld ? old('nama') : '' }}" required>
                    @if($isThisReplyOld) @error('nama')<div class="text-danger small mt-1">{{ $message }}</div>@enderror @endif
                </div>
                <div class="col-md-6">
                    <input type="email" name="email" class="form-control form-control-sm js-comment-email @if($isThisReplyOld) @error('email') is-invalid @enderror @endif"
                           placeholder="Email aktif (contoh: nama@gmail.com)" value="{{ $isThisReplyOld ? old('email') : '' }}" required>
                    <div class="js-email-feedback small mt-1"></div>
                    @if($isThisReplyOld) @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror @endif
                </div>
            </div>
            <div class="mb-2">
                <textarea name="komentar" class="form-control form-control-sm @if($isThisReplyOld) @error('komentar') is-invalid @enderror @endif"
                          placeholder="Tulis balasan..." rows="2" required>{{ $isThisReplyOld ? old('komentar') : '' }}</textarea>
                @if($isThisReplyOld) @error('komentar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror @endif
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Kirim Balasan</button>
        </form>
    </div>

    @foreach($comment->replies as $reply)
        @include('partials.comment', ['comment' => $reply])
    @endforeach
</div>
