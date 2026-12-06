<?php

namespace App\Support;

use App\Http\Controllers\BeritaController;
use App\Models\Article;

/**
 * Mesin penyisip "Baca juga:" ala situs BNN Pusat.
 *
 * Author menanam penanda sederhana di konten editor:
 *   [baca-juga slug=judul-artikel-target]
 * Saat halaman berita dirender, penanda diganti kotak berisi judul dan tautan
 * artikel target yang dibaca langsung dari database, jadi judul link tidak pernah
 * basi dan tidak ada tautan mati. Penanda yang artikelnya tidak ditemukan
 * (draft, diarsipkan, atau slug salah) hilang tanpa jejak.
 *
 * Tidak ada migrasi database: penanda tersimpan apa adanya di kolom content.
 */
class BacaJuga
{
    private const POLA = '/\[baca-juga\s+slug=["\']?([a-z0-9\-]+)["\']?\]/i';

    /** @var array<string,string> Memo hasil per slug selama satu request. */
    private static array $blok = [];

    public static function render(?string $html): string
    {
        $html = (string) $html;

        if (! str_contains($html, 'baca-juga')) {
            return $html;
        }

        // Penanda yang berdiri sendiri sebagai satu paragraf tidak boleh menyisakan <p> kosong.
        $html = preg_replace('#<p>\s*(\[baca-juga[^\]]*\])\s*</p>#i', '$1', $html);

        return preg_replace_callback(self::POLA, fn (array $m): string => self::blok($m[1]), $html);
    }

    /**
     * Buang penanda dari teks biasa (mis. excerpt) agar tidak bocor sebagai teks mentah.
     */
    public static function strip(?string $teks): ?string
    {
        return $teks === null ? null : preg_replace(self::POLA, '', $teks);
    }

    private static function blok(string $slug): string
    {
        if (! array_key_exists($slug, self::$blok)) {
            $artikel = Article::where('slug', $slug)->where('status', 'published')->first();
            $url = $artikel ? self::url($artikel) : null;

            self::$blok[$slug] = $url === null ? '' : '<div class="baca-juga">'
                . '<span class="baca-juga-label">Baca juga:</span> '
                . '<a class="baca-juga-link" href="' . e($url) . '">' . e($artikel->title) . '</a>'
                . '</div>';
        }

        return self::$blok[$slug];
    }

    /**
     * URL detail artikel lewat kategori satker pertamanya; null bila tidak ada yang dikenal.
     */
    private static function url(Article $artikel): ?string
    {
        foreach ($artikel->categories as $kategori) {
            $jalur = BeritaController::categoryUrl($kategori->slug);

            if ($jalur !== null) {
                return $jalur . '/' . $artikel->slug;
            }
        }

        return null;
    }
}
