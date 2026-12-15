<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Ikon garis minimalis (gaya Lucide, stroke 1.6). Satu sumber untuk Blade dan JavaScript.
 */
class Ikon
{
    private const PATH = [
        'hidangan' => '<path d="M3.5 12h17a8.5 8.5 0 0 1-17 0Z"/><path d="M8 3.5c0 1.5 1.5 1.5 1.5 3M12 3c0 1.5 1.5 1.5 1.5 3M16 3.5c0 1.5 1.5 1.5 1.5 3"/>',
        'gelas' => '<path d="M6 4h12l-1.5 14.5a2 2 0 0 1-2 1.8h-5a2 2 0 0 1-2-1.8L6 4Z"/><path d="M7 9h10"/>',
        'kue' => '<circle cx="12" cy="12" r="8"/><path d="M8.5 9.5h.01M14 8h.01M15.5 13.5h.01M10 15h.01"/>',
        'topeng' => '<path d="M5 4h14v8a7 7 0 0 1-14 0V4Z"/><path d="M9 10h.01M15 10h.01"/><path d="M9 15c1.5 1.5 4.5 1.5 6 0"/>',
        'musik' => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
        'kuas' => '<path d="M20 4 11 13"/><path d="M9.5 11.5c-2.5-.5-4.5 1-4.5 3.5 0 1.5-.8 2.7-2 3.5 3 1 8 .5 8-3a2.6 2.6 0 0 0-1.5-4Z"/>',
        'bintang' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8Z"/><path d="M19 17v4M17 19h4"/>',
        'lokasi' => '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'tiket' => '<path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V8Z"/><path d="M14 6v2M14 11v2M14 16v2"/>',
        'acak' => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8.5 8.5h.01M15.5 8.5h.01M12 12h.01M8.5 15.5h.01M15.5 15.5h.01"/>',
        'ulang' => '<path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/>',
        'play' => '<path d="M8 5.5v13l11-6.5Z" fill="currentColor"/>',
        'kiri' => '<path d="m15 6-6 6 6 6"/>',
        'kanan' => '<path d="m9 6 6 6-6 6"/>',
        'tutup' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'luar' => '<path d="M14 4h6v6M20 4l-9 9"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'panggung' => '<path d="M4 20h16"/><path d="M5 20V9l7-5 7 5v11"/><path d="M9 20v-6h6v6"/>',
    ];

    public static function semua(): array
    {
        return self::PATH;
    }

    public static function svg(string $nama, string $kelas = ''): HtmlString
    {
        $isi = self::PATH[$nama] ?? '';

        return new HtmlString('<svg class="ik '.e($kelas).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$isi.'</svg>');
    }

    /** Ikon yang mewakili sebuah lakon, ditentukan dari jenis/kategorinya. */
    public static function untuk(string $tipe, ?string $keterangan = null): string
    {
        $k = mb_strtolower((string) $keterangan);

        return match ($tipe) {
            'hidangan' => match (true) {
                str_contains($k, 'minum') => 'gelas',
                str_contains($k, 'kue'), str_contains($k, 'camilan'), str_contains($k, 'oleh') => 'kue',
                default => 'hidangan',
            },
            'tradisi' => match (true) {
                str_contains($k, 'musik') => 'musik',
                str_contains($k, 'kerajinan') => 'kuas',
                str_contains($k, 'tari'), str_contains($k, 'seni') => 'topeng',
                default => 'bintang',
            },
            default => 'lokasi',
        };
    }
}
