<?php

namespace App\Support;

use App\Models\Pengaturan;

/**
 * Pengelola tema tampilan website publik:
 * palet warna premium, warna menu bar, dan tipografi.
 */
class SiteTheme
{
    public const DEFAULT_PRESET = 'signature';

    public const PRESETS = [
        'signature' => [
            'label' => 'Oranye Signature',
            'tagline' => 'Hangat, ramah, dan energik (default)',
            'navbar_bg_color' => '#ffffff',
            'topbar_bg_color' => '#241814',
            'navbar_text_color' => '#4b3d37',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#ff5821',
            'site_font_family' => 'Open Sans',
            'heading_font_family' => 'Poppins',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'midnight_gold' => [
            'label' => 'Midnight Gold',
            'tagline' => 'Hitam elegan dengan aksen emas',
            'navbar_bg_color' => '#14110e',
            'topbar_bg_color' => '#0a0908',
            'navbar_text_color' => '#f8ecd0',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#d4af37',
            'site_font_family' => 'Manrope',
            'heading_font_family' => 'Playfair Display',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'royal_emerald' => [
            'label' => 'Royal Emerald',
            'tagline' => 'Hijau zamrud dengan sentuhan champagne',
            'navbar_bg_color' => '#0c2a22',
            'topbar_bg_color' => '#071a15',
            'navbar_text_color' => '#f0fbf5',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#c9a45c',
            'site_font_family' => 'Plus Jakarta Sans',
            'heading_font_family' => 'Playfair Display',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'sapphire_luxe' => [
            'label' => 'Sapphire Luxe',
            'tagline' => 'Biru safir yang tenang dan mewah',
            'navbar_bg_color' => '#0b1f3a',
            'topbar_bg_color' => '#061326',
            'navbar_text_color' => '#f2f7ff',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#d9b061',
            'site_font_family' => 'Inter',
            'heading_font_family' => 'Playfair Display',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'ivory_champagne' => [
            'label' => 'Ivory Champagne',
            'tagline' => 'Terang lembut dengan aksen bronze',
            'navbar_bg_color' => '#fbf6ec',
            'topbar_bg_color' => '#2b211b',
            'navbar_text_color' => '#2c231d',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#b07d32',
            'site_font_family' => 'DM Sans',
            'heading_font_family' => 'Playfair Display',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'rosewood_elegance' => [
            'label' => 'Rosewood Elegance',
            'tagline' => 'Merah anggur dengan aksen rose gold',
            'navbar_bg_color' => '#2b121a',
            'topbar_bg_color' => '#19090f',
            'navbar_text_color' => '#fdf1f3',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#c98070',
            'site_font_family' => 'Manrope',
            'heading_font_family' => 'Playfair Display',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
        'obsidian_copper' => [
            'label' => 'Obsidian Copper',
            'tagline' => 'Modern gelap dengan tembaga hangat',
            'navbar_bg_color' => '#121212',
            'topbar_bg_color' => '#080808',
            'navbar_text_color' => '#f7f5f2',
            'navbar_auto_text' => true,
            'theme_accent_color' => '#c87533',
            'site_font_family' => 'Inter',
            'heading_font_family' => 'Outfit',
            'site_font_size' => 16,
            'navbar_font_size' => 14,
        ],
    ];

    public const FONTS = [
        'Open Sans' => [
            'label' => 'Open Sans',
            'style' => 'Sans-serif netral & mudah dibaca',
            'stack' => '"Open Sans", sans-serif',
            'google' => 'Open Sans:wght@300;400;500;600;700;800',
            'default_loaded' => true,
        ],
        'Poppins' => [
            'label' => 'Poppins',
            'style' => 'Sans-serif modern & ramah',
            'stack' => '"Poppins", sans-serif',
            'google' => 'Poppins:wght@300;400;500;600;700;800',
            'default_loaded' => true,
        ],
        'Raleway' => [
            'label' => 'Raleway',
            'style' => 'Sans-serif elegan & bersih',
            'stack' => '"Raleway", sans-serif',
            'google' => 'Raleway:wght@300;400;500;600;700;800',
            'default_loaded' => true,
        ],
        'Plus Jakarta Sans' => [
            'label' => 'Plus Jakarta Sans',
            'style' => 'Kontemporer & premium',
            'stack' => '"Plus Jakarta Sans", sans-serif',
            'google' => 'Plus Jakarta Sans:wght@400;500;600;700;800',
            'default_loaded' => false,
        ],
        'Manrope' => [
            'label' => 'Manrope',
            'style' => 'Modern & presisi',
            'stack' => '"Manrope", sans-serif',
            'google' => 'Manrope:wght@400;500;600;700;800',
            'default_loaded' => false,
        ],
        'Inter' => [
            'label' => 'Inter',
            'style' => 'UI modern & tegas',
            'stack' => '"Inter", sans-serif',
            'google' => 'Inter:wght@400;500;600;700;800',
            'default_loaded' => false,
        ],
        'DM Sans' => [
            'label' => 'DM Sans',
            'style' => 'Minimalis & halus',
            'stack' => '"DM Sans", sans-serif',
            'google' => 'DM Sans:wght@400;500;600;700',
            'default_loaded' => false,
        ],
        'Sora' => [
            'label' => 'Sora',
            'style' => 'Futuristik & premium',
            'stack' => '"Sora", sans-serif',
            'google' => 'Sora:wght@400;500;600;700;800',
            'default_loaded' => false,
        ],
        'Outfit' => [
            'label' => 'Outfit',
            'style' => 'Geometris & berkelas',
            'stack' => '"Outfit", sans-serif',
            'google' => 'Outfit:wght@400;500;600;700;800',
            'default_loaded' => false,
        ],
        'Playfair Display' => [
            'label' => 'Playfair Display',
            'style' => 'Serif mewah & klasik',
            'stack' => '"Playfair Display", Georgia, serif',
            'google' => 'Playfair Display:wght@400;500;600;700;800;900',
            'default_loaded' => false,
        ],
    ];

    public static function presets(): array
    {
        return static::PRESETS;
    }

    public static function fonts(): array
    {
        return static::FONTS;
    }

    /**
     * Nilai tema yang sudah dinormalisasi, siap dipakai untuk form & CSS.
     */
    public static function settings(?Pengaturan $pengaturan = null): array
    {
        $pengaturan = $pengaturan ?? Pengaturan::first();
        $defaults = static::PRESETS[static::DEFAULT_PRESET];

        $navbarBg = static::normalizeHex($pengaturan->navbar_bg_color ?? null, $defaults['navbar_bg_color']);
        $topbarBg = static::normalizeHex($pengaturan->topbar_bg_color ?? null, $defaults['topbar_bg_color']);
        $accent = static::normalizeHex($pengaturan->theme_accent_color ?? null, $defaults['theme_accent_color']);

        $autoText = ($pengaturan && $pengaturan->navbar_auto_text !== null)
            ? (bool) $pengaturan->navbar_auto_text
            : (bool) $defaults['navbar_auto_text'];

        $navbarText = $autoText
            ? static::autoText($navbarBg)
            : static::normalizeHex($pengaturan->navbar_text_color ?? null, $defaults['navbar_text_color']);

        $siteFont = array_key_exists((string) ($pengaturan->site_font_family ?? ''), static::FONTS)
            ? $pengaturan->site_font_family
            : $defaults['site_font_family'];

        $headingFont = array_key_exists((string) ($pengaturan->heading_font_family ?? ''), static::FONTS)
            ? $pengaturan->heading_font_family
            : $defaults['heading_font_family'];

        $storedPreset = (string) ($pengaturan->theme_preset ?? '');
        if (array_key_exists($storedPreset, static::PRESETS)) {
            $preset = $storedPreset;
        } elseif ($storedPreset === 'custom') {
            $preset = 'custom';
        } else {
            $preset = static::DEFAULT_PRESET;
        }

        return [
            'theme_preset' => $preset,
            'navbar_bg_color' => $navbarBg,
            'topbar_bg_color' => $topbarBg,
            'navbar_text_color' => $navbarText,
            'navbar_auto_text' => $autoText,
            'theme_accent_color' => $accent,
            'site_font_family' => $siteFont,
            'heading_font_family' => $headingFont,
            'site_font_size' => static::clampInt($pengaturan->site_font_size ?? null, 14, 20, (int) $defaults['site_font_size']),
            'navbar_font_size' => static::clampInt($pengaturan->navbar_font_size ?? null, 12, 18, (int) $defaults['navbar_font_size']),
        ];
    }

    /**
     * Blok CSS variabel :root yang akan disuntikkan ke layout publik.
     */
    public static function cssVariables(array $settings): string
    {
        $accent = static::normalizeHex($settings['theme_accent_color'] ?? null, static::PRESETS[static::DEFAULT_PRESET]['theme_accent_color']);
        $navbarBg = static::normalizeHex($settings['navbar_bg_color'] ?? null, static::PRESETS[static::DEFAULT_PRESET]['navbar_bg_color']);
        $topbarBg = static::normalizeHex($settings['topbar_bg_color'] ?? null, static::PRESETS[static::DEFAULT_PRESET]['topbar_bg_color']);
        $autoText = (bool) ($settings['navbar_auto_text'] ?? true);
        $navbarText = $autoText
            ? static::autoText($navbarBg)
            : static::normalizeHex($settings['navbar_text_color'] ?? null, static::autoText($navbarBg));
        $topbarText = static::autoText($topbarBg);

        $siteFont = static::fontStack($settings['site_font_family'] ?? null);
        $headingFont = static::fontStack($settings['heading_font_family'] ?? null);
        $fontSize = static::clampInt($settings['site_font_size'] ?? null, 14, 20, 16);
        $navFontSize = static::clampInt($settings['navbar_font_size'] ?? null, 12, 18, 14);
        $isLightNav = static::isLight($navbarBg);

        [$r, $g, $b] = static::hexToRgb($accent);
        $accentInk = static::darkenForContrast($accent, '#ffffff', 4.5);
        $accentLight = static::mix($accent, '#ffffff', 0.24);
        $accentDeep = static::mix($accent, '#140e0a', 0.70);
        $deepSurface = static::mix($topbarBg, $accent, 0.10);
        $footerAlt = static::mix($topbarBg, $accent, 0.12);

        [$inkR, $inkG, $inkB] = static::hexToRgb($accentInk);
        [$lightR, $lightG, $lightB] = static::hexToRgb($accentLight);

        $variables = [
            '--site-font' => $siteFont,
            '--site-heading-font' => $headingFont,
            '--site-font-size' => $fontSize . 'px',
            '--site-nav-font-size' => $navFontSize . 'px',

            '--site-accent' => $accent,
            '--site-accent-rgb' => "{$r}, {$g}, {$b}",
            '--site-accent-ink' => $accentInk,
            '--site-accent-dark' => $accentInk,
            '--site-accent-dark-rgb' => "{$inkR}, {$inkG}, {$inkB}",
            '--site-accent-contrast' => static::accentTextColor($accent),
            '--site-accent-hover' => static::mix($accent, '#ffffff', 0.12),
            '--site-accent-light' => $accentLight,
            '--site-accent-light-rgb' => "{$lightR}, {$lightG}, {$lightB}",
            '--site-accent-lighter' => static::mix($accent, '#ffffff', 0.42),
            '--site-accent-pale' => static::mix($accent, '#ffffff', 0.58),
            '--site-accent-border' => static::mix($accent, '#ffffff', 0.68),
            '--site-accent-tint-strong' => static::mix($accent, '#ffffff', 0.82),
            '--site-accent-tint' => static::mix($accent, '#ffffff', 0.91),
            '--site-accent-tint-2' => static::mix($accent, '#ffffff', 0.955),
            '--site-accent-deep' => $accentDeep,
            '--site-border-soft' => static::mix($accent, '#f2efec', 0.94),
            '--site-accent-ring' => static::rgba($accent, 0.22),
            '--site-accent-glow' => static::rgba($accent, 0.35),
            '--site-accent-soft' => static::rgba($accent, 0.12),
            '--site-accent-softer' => static::rgba($accent, 0.07),

            '--site-navbar-bg' => $navbarBg,
            '--site-navbar-text' => $navbarText,
            '--site-navbar-muted' => static::rgba($navbarText, 0.70),
            '--site-navbar-border' => static::rgba($navbarText, 0.12),
            '--site-navbar-hover-bg' => static::rgba($accent, $isLightNav ? 0.10 : 0.17),
            '--site-navbar-hover-color' => static::ensureContrast($accent, $navbarBg, 3.0),
            '--site-navbar-shadow' => $isLightNav
                ? '0 8px 30px rgba(32, 22, 16, 0.08)'
                : '0 10px 32px rgba(0, 0, 0, 0.28)',

            '--site-topbar-bg' => $topbarBg,
            '--site-topbar-bg-alt' => static::mix($topbarBg, $accent, 0.10),
            '--site-topbar-text' => $topbarText,
            '--site-topbar-muted' => static::rgba($topbarText, 0.80),

            '--site-deep-surface' => $deepSurface,
            '--site-footer-bg' => $topbarBg,
            '--site-footer-bg-alt' => $footerAlt,
            '--site-footer-deep' => static::mix($topbarBg, '#000000', 0.22),
        ];

        $lines = [];
        foreach ($variables as $name => $value) {
            $lines[] = "  {$name}: {$value};";
        }

        return ":root {\n" . implode("\n", $lines) . "\n}";
    }

    /**
     * URL Google Fonts untuk font yang belum dimuat di layout bawaan.
     */
    public static function extraGoogleFontsUrl(array $settings): ?string
    {
        $families = array_values(array_unique(array_filter([
            $settings['site_font_family'] ?? null,
            $settings['heading_font_family'] ?? null,
        ])));

        $queries = [];
        foreach ($families as $family) {
            $font = static::FONTS[$family] ?? null;
            if (!$font || !empty($font['default_loaded']) || empty($font['google'])) {
                continue;
            }
            $queries[] = static::encodeGoogleFamily($font['google']);
        }

        if (!$queries) {
            return null;
        }

        return 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $queries) . '&display=swap';
    }

    public static function googleFontUrl(string $family): ?string
    {
        $font = static::FONTS[$family] ?? null;
        if (!$font || empty($font['google'])) {
            return null;
        }

        return 'https://fonts.googleapis.com/css2?family=' . static::encodeGoogleFamily($font['google']) . '&display=swap';
    }

    public static function fontStack(?string $family): string
    {
        $family = (string) $family;

        return static::FONTS[$family]['stack'] ?? static::FONTS['Open Sans']['stack'];
    }

    public static function normalizeHex(?string $value, string $fallback = '#000000'): string
    {
        $value = trim((string) $value);
        if ($value !== '' && $value[0] !== '#') {
            $value = '#' . $value;
        }
        if (preg_match('/^#([0-9a-fA-F]{3})$/', $value, $m)) {
            $hex = strtolower($m[1]);
            return '#' . $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (preg_match('/^#([0-9a-fA-F]{6})$/', $value, $m)) {
            return '#' . strtolower($m[1]);
        }

        return $fallback;
    }

    public static function autoText(string $background): string
    {
        return static::contrastRatio('#ffffff', $background) >= static::contrastRatio('#241c18', $background)
            ? '#ffffff'
            : '#241c18';
    }

    /**
     * Warna teks di atas blok warna aksen (tombol/badge): pertahankan putih
     * selama kontrasnya masih layak, dan pakai teks gelap untuk aksen terang
     * seperti emas.
     */
    public static function accentTextColor(string $background): string
    {
        return static::contrastRatio('#ffffff', $background) >= 3.0
            ? '#ffffff'
            : '#241c18';
    }

    public static function isLight(string $hex): bool
    {
        return static::luminance($hex) > 0.48;
    }

    public static function luminance(string $hex): float
    {
        [$r, $g, $b] = static::hexToRgb($hex);
        $channels = array_map(function ($channel) {
            $c = $channel / 255;
            return $c <= 0.03928 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
        }, [$r, $g, $b]);

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    public static function contrastRatio(string $a, string $b): float
    {
        $la = static::luminance($a);
        $lb = static::luminance($b);
        $light = max($la, $lb);
        $dark = min($la, $lb);

        return ($light + 0.05) / ($dark + 0.05);
    }

    public static function mix(string $a, string $b, float $weightB): string
    {
        $weightB = max(0.0, min(1.0, $weightB));
        [$ar, $ag, $ab] = static::hexToRgb($a);
        [$br, $bg, $bb] = static::hexToRgb($b);

        return static::rgbToHex(
            $ar + ($br - $ar) * $weightB,
            $ag + ($bg - $ag) * $weightB,
            $ab + ($bb - $ab) * $weightB
        );
    }

    public static function rgba(string $hex, float $alpha): string
    {
        [$r, $g, $b] = static::hexToRgb($hex);
        $alphaText = rtrim(rtrim(number_format($alpha, 3, '.', ''), '0'), '.');

        return "rgba({$r}, {$g}, {$b}, {$alphaText})";
    }

    public static function darkenForContrast(string $color, string $against = '#ffffff', float $target = 4.5): string
    {
        if (static::contrastRatio($color, $against) >= $target) {
            return $color;
        }

        for ($step = 1; $step <= 60; $step++) {
            $candidate = static::mix($color, '#000000', min(1.0, $step * 0.02));
            if (static::contrastRatio($candidate, $against) >= $target) {
                return $candidate;
            }
        }

        return '#000000';
    }

    public static function ensureContrast(string $color, string $background, float $target = 3.0): string
    {
        if (static::contrastRatio($color, $background) >= $target) {
            return $color;
        }

        $toward = static::isLight($background) ? '#000000' : '#ffffff';
        for ($step = 1; $step <= 60; $step++) {
            $candidate = static::mix($color, $toward, min(1.0, $step * 0.02));
            if (static::contrastRatio($candidate, $background) >= $target) {
                return $candidate;
            }
        }

        return static::autoText($background);
    }

    private static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    private static function rgbToHex(float $r, float $g, float $b): string
    {
        $toHex = fn ($v) => str_pad(dechex((int) max(0, min(255, round($v)))), 2, '0', STR_PAD_LEFT);

        return '#' . $toHex($r) . $toHex($g) . $toHex($b);
    }

    private static function clampInt($value, int $min, int $max, int $fallback): int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return $fallback;
        }

        return max($min, min($max, (int) round((float) $value)));
    }

    private static function encodeGoogleFamily(string $google): string
    {
        return str_replace(['%3A', '%3B', '%2C', '%40'], [':', ';', ',', '@'], rawurlencode($google));
    }
}
