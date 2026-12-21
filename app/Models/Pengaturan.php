<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $guarded = [''];

    /** Ekstrak ID video YouTube dari URL watch/youtu.be/embed untuk thumbnail & lightbox. */
    public function getYoutubeIdAttribute(): ?string
    {
        $url = Berita::normalizeEmbedUrl($this->video_profil);
        if ($url && preg_match('~youtube\.com/embed/([^/?#&]+)~i', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function getVideoWatchUrlAttribute(): string
    {
        if ($id = $this->youtube_id) {
            return 'https://www.youtube.com/watch?v=' . $id;
        }

        return filled($this->video_profil) ? $this->video_profil : 'https://www.youtube.com/watch?v=P19bjxy-PDk';
    }

    public function getVideoThumbnailUrlAttribute(): string
    {
        $id = $this->youtube_id ?: 'P19bjxy-PDk';

        return "https://img.youtube.com/vi/{$id}/maxresdefault.jpg";
    }
}
