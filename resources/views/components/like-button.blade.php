@props(['berita'])
@php
    $likes = (int) ($berita->likes ?? 0);
    $isLiked = session()->has('liked_berita_' . $berita->id);
@endphp
<button type="button"
        {{ $attributes->merge(['class' => 'like-btn' . ($isLiked ? ' is-liked' : '')]) }}
        data-like-btn
        data-berita-id="{{ $berita->id }}"
        data-like-url="{{ route('berita.like', $berita->id) }}"
        data-csrf="{{ csrf_token() }}"
        data-liked="{{ $isLiked ? '1' : '0' }}"
        aria-pressed="{{ $isLiked ? 'true' : 'false' }}"
        aria-label="Sukai berita ini"
        title="{{ $isLiked ? 'Anda sudah menyukai berita ini' : 'Sukai berita ini' }}">
    <i class="bx {{ $isLiked ? 'bxs-like' : 'bx-like' }}"></i>
    <span data-like-count>{{ $likes }}</span>
</button>
