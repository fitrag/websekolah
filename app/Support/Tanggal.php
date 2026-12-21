<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Format tanggal Indonesia dengan nama bulan disingkat maksimal 4 huruf.
 * Contoh: Minggu, 16 Agst 2026
 */
class Tanggal
{
    public const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public const BULAN = [
        1  => 'Jan',
        2  => 'Feb',
        3  => 'Mar',
        4  => 'Apr',
        5  => 'Mei',
        6  => 'Jun',
        7  => 'Jul',
        8  => 'Agst',
        9  => 'Sept',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function format($date, bool $withDay = true, bool $withTime = false): string
    {
        if (blank($date)) {
            return '-';
        }

        $carbon = $date instanceof DateTimeInterface
            ? Carbon::instance($date)
            : Carbon::parse($date);

        $text = '';

        if ($withDay) {
            $text .= (self::HARI[$carbon->dayOfWeekIso] ?? '') . ', ';
        }

        $text .= $carbon->day . ' ' . (self::BULAN[$carbon->month] ?? $carbon->format('M')) . ' ' . $carbon->year;

        if ($withTime) {
            $text .= ' ' . $carbon->format('H:i');
        }

        return $text;
    }
}
