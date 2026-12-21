<?php

namespace App\Support;

class RichText
{
    /**
     * Bersihkan HTML dari editor (Summernote) agar aman ditampilkan di frontend.
     * Mengembalikan null bila konten kosong.
     */
    public static function clean(?string $html): ?string
    {
        $html = (string) $html;
        if (trim(strip_tags($html)) === '' && !preg_match('/<img\b/i', $html)) {
            return null;
        }

        $allowed = '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6>'
            . '<blockquote><a><span><div><hr><img><table><thead><tbody><tr><th><td><sub><sup>';

        $clean = strip_tags($html, $allowed);

        // Hapus atribut event (onclick, onerror, dll.) dan URL javascript:
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/\s+(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2/i', '', $clean);

        return trim($clean) ?: null;
    }

    /**
     * Untuk ringkasan teks singkat dari HTML.
     */
    public static function plain(?string $html): string
    {
        return trim(html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8'));
    }
}
