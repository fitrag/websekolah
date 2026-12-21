<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $guarded =[''];

    public function categori()
    {
        return $this->belongsTo('App\Models\Category','category_id','id');
    }
    public function kategori()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Semua nama file gambar yang tersimpan di kolom berita (thumbnail, foto1-3), tanpa duplikat.
     */
    public function getImageFilesAttribute(): array
    {
        $fromThumbnail = collect(explode(',', (string) $this->thumbnail))
            ->map(fn ($image) => trim($image))
            ->filter()
            ->all();

        $fromFoto = collect([$this->foto1, $this->foto2, $this->foto3])
            ->filter()
            ->all();

        return collect(array_merge($fromThumbnail, $fromFoto))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Daftar nama file gambar berita yang benar-benar ada di disk (tanpa duplikat isi).
     */
    public function getGalleryImagesAttribute(): array
    {
        $candidates = array_merge(
            array_map('trim', explode(',', (string) $this->thumbnail)),
            [$this->foto1, $this->foto2, $this->foto3]
        );

        $files = [];
        $seenHashes = [];
        foreach ($candidates as $raw) {
            $name = basename((string) $raw);
            if ($name === '' || in_array($name, $files, true)) {
                continue;
            }
            $full = public_path('images/berita/' . $name);
            if (!is_file($full)) {
                continue;
            }
            $hash = @md5_file($full);
            if ($hash && isset($seenHashes[$hash])) {
                continue;
            }
            if ($hash) {
                $seenHashes[$hash] = true;
            }
            $files[] = $name;
        }

        return $files;
    }

    /**
     * URL embed yang siap dipakai di atribut src iframe.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        return self::normalizeEmbedUrl($this->emebed ?? null);
    }

    /**
     * Daftar URL embed video dari berita (kolom emebed maupun iframe di body).
     */
    public function getGalleryVideosAttribute(): array
    {
        $candidates = [];
        if (trim((string) $this->emebed) !== '') {
            $candidates[] = $this->emebed;
        }
        if (preg_match_all('/<iframe[^>]*\bsrc\s*=\s*["\']?([^"\'\s>]+)["\']?/i', (string) $this->body, $matches)) {
            foreach ($matches[1] as $src) {
                $candidates[] = $src;
            }
        }

        $urls = [];
        foreach ($candidates as $raw) {
            $normalized = self::normalizeEmbedUrl($raw);
            if ($normalized && !in_array($normalized, $urls, true)) {
                $urls[] = $normalized;
            }
        }

        return $urls;
    }

    /**
     * Ubah link video (YouTube, Vimeo, Google Drive) atau kode iframe
     * menjadi URL embed yang bisa langsung ditampilkan.
     */
    public static function normalizeEmbedUrl(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        // Ambil src jika user menempel kode <iframe>
        if (preg_match('/<iframe[^>]*\bsrc\s*=\s*["\']([^"\']+)["\']/i', $value, $matches)) {
            $value = trim($matches[1]);
        } elseif (preg_match('/<iframe[^>]*\bsrc\s*=\s*([^\s>]+)/i', $value, $matches)) {
            $value = trim($matches[1], "\"'");
        }

        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if (!preg_match('~^https?://~i', $value)) {
            if (preg_match('~^(?:www\.)?(?:youtube\.com|youtu\.be|m\.youtube\.com|music\.youtube\.com|vimeo\.com|player\.vimeo\.com|drive\.google\.com)/~i', $value)) {
                $value = 'https://' . $value;
            } elseif (preg_match('~https?://[^\s<>"\']+~i', $value, $matches)) {
                $value = $matches[0];
            } else {
                return null;
            }
        }

        $parts = parse_url($value);
        if (!$parts || empty($parts['host']) || empty($parts['scheme'])) {
            return null;
        }

        if (!in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return null;
        }

        $host = preg_replace('/^www\./', '', strtolower($parts['host']));
        $path = $parts['path'] ?? '';
        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        // YouTube: youtu.be/ID
        if ($host === 'youtu.be') {
            $path = trim($path, '/');
            $id = explode('/', $path)[0] ?? '';
            if ($id !== '') {
                return 'https://www.youtube.com/embed/' . rawurlencode($id);
            }
        }

        // YouTube: watch?v=ID, shorts/ID, embed/ID, live/ID
        if (in_array($host, ['youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtube-nocookie.com'], true)) {
            $id = '';
            if (!empty($query['v']) && is_string($query['v'])) {
                $id = $query['v'];
            } elseif (preg_match('~^/(?:embed|shorts|live|v)/([^/?#&]+)~', $path, $matches)) {
                $id = $matches[1];
            }
            if ($id !== '') {
                return 'https://www.youtube.com/embed/' . rawurlencode($id);
            }
        }

        // Vimeo
        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true)) {
            if (preg_match('~/(?:video/)?(\d+)~', $path, $matches)) {
                return 'https://player.vimeo.com/video/' . $matches[1];
            }
        }

        // Google Drive
        if ($host === 'drive.google.com') {
            if (preg_match('~/file/d/([^/]+)~', $path, $matches)) {
                return 'https://drive.google.com/file/d/' . rawurlencode($matches[1]) . '/preview';
            }
            if (!empty($query['id']) && is_string($query['id'])) {
                return 'https://drive.google.com/file/d/' . rawurlencode($query['id']) . '/preview';
            }
        }

        // URL embed langsung / layanan lain yang mendukung iframe
        return $value;
    }
    
}
