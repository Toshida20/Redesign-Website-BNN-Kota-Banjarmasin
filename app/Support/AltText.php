<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Satu-satunya tempat yang mendefinisikan isi atribut alt gambar berita.
 *
 * Alt selalu slug judul: "Penangkapan Pengedar Narkoba" menjadi
 * "penangkapan-pengedar-narkoba", sama dengan nilai yang ditulis ke
 * article_images.alt_text dan dengan isian otomatis Text Alt di form author
 * (fungsi slugDariJudul pada view author).
 */
class AltText
{
    public static function dari(?string $judul): string
    {
        return Str::slug($judul);
    }

    /**
     * Nama tampilan yang dibersihkan dari nama berkas asli: buang ekstensi,
     * ganti pemisah (-, _, +) jadi spasi, rapikan spasi berlebih. Dipakai
     * sebagai file_name MediaLibrary bila penulis tidak mengisi Text Alt.
     */
    public static function bersihkanNamaBerkas(?string $namaBerkas): string
    {
        $nama = pathinfo((string) $namaBerkas, PATHINFO_FILENAME);
        $nama = str_replace(['-', '_', '+'], ' ', $nama);
        $nama = (string) preg_replace('/\s+/', ' ', $nama);

        return trim($nama) !== '' ? trim($nama) : 'Berkas';
    }
}
