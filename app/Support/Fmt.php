<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Fungsi bantu tampilan SIMTOKO (rupiah, tanggal, status stok, ikon, foto).
 * Di view dipakai lewat alias: Fmt::rupiah(...), Fmt::icon('home'), dst.
 */
class Fmt
{
    public const BATAS_MENIPIS = 5;

    public static function rupiah($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }

    public static function hariIni(): string
    {
        return self::tgl(now(), true);
    }

    public static function tgl($dt, bool $panjang = false): string
    {
        $pendek = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $panjangNama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $t = $dt instanceof \DateTimeInterface ? $dt : new \DateTime((string) $dt);
        $bulan = $panjang ? $panjangNama : $pendek;
        return $t->format('j') . ' ' . $bulan[(int) $t->format('n')] . ' ' . $t->format('Y');
    }

    /** @return array{0:string,1:string} [teks, warna] */
    public static function status(int $stok): array
    {
        if ($stok <= 0) {
            return ['Habis', 'red'];
        }
        if ($stok <= self::BATAS_MENIPIS) {
            return ['Menipis', 'yellow'];
        }
        return ['Tersedia', 'green'];
    }

    public static function badge(int $stok): HtmlString
    {
        [$t, $c] = self::status($stok);
        return new HtmlString('<span class="badge ' . $c . '"><i></i>' . e($t) . '</span>');
    }

    public static function badgeTeks(string $teks, string $warna): HtmlString
    {
        return new HtmlString('<span class="badge ' . e($warna) . '"><i></i>' . e($teks) . '</span>');
    }

    public static function foto($p): HtmlString
    {
        if (!empty($p->foto) && is_file(public_path('uploads/' . $p->foto))) {
            return new HtmlString('<img src="' . e(asset('uploads/' . $p->foto)) . '" alt="' . e($p->nama) . '" loading="lazy">');
        }
        $hue = (((int) $p->kategori_id) * 57 + 190) % 360;
        $ini = mb_strtoupper(mb_substr($p->nama, 0, 1));
        return new HtmlString('<div class="ph" style="--h:' . $hue . '"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6a2 2 0 1 0-2-2"/><path d="M12 6v2l9 6a1.5 1.5 0 0 1-.8 2.7H3.8A1.5 1.5 0 0 1 3 14l9-6"/></svg><span>' . e($ini) . '</span></div>');
    }

    public static function icon(string $n): HtmlString
    {
        $p = [
            'home' => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',
            'book' => '<path d="M4 4h6a3 3 0 0 1 2 1 3 3 0 0 1 2-1h6v15h-6a3 3 0 0 0-2 1 3 3 0 0 0-2-1H4z"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
            'box' => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'trash' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>',
            'x' => '<path d="M18 6L6 18M6 6l12 12"/>',
            'cal' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'alert' => '<path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
            'eye' => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>',
            'cart' => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
            'img' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'bag' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        ];
        return new HtmlString('<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ($p[$n] ?? '') . '</svg>');
    }
}
