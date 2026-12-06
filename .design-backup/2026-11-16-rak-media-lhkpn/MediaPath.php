<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Satu-satunya tempat yang mendefinisikan ke mana berkas unggahan disimpan.
 *
 * Semua unggahan (kecuali foto profil yang sudah punya rumah sendiri) masuk ke disk
 * `public` dengan folder per fungsi dan subfolder tahun:
 *   storage/app/public/unggulan/2026/unggulan-1793800000-aB3xYz.jpg
 *   storage/app/public/galeri/2026/galeri-1793800000-cD4yZw.png
 *   storage/app/public/slider/2026/slider-1793800000-eF5zAx.webp
 *   storage/app/public/kegiatan/2026/kegiatan-1793800000-gH6bAy.jpeg
 *   storage/app/public/video/2026/video-1793800000-hI7cBz.mp4
 *   storage/app/public/sisipan/2026/sisipan-1793800000-iJ8dAz.jpg
 *
 * Aset contoh bawaan repo tinggal di {jenis}/bawaan/ dan dihasilkan runtime oleh
 * MediaContohSeeder dari database/seeders/assets; folder itu diabaikan git dan tidak
 * pernah dihapus otomatis saat gambarnya diganti.
 *
 * Nilai yang disimpan ke database memakai awalan `storage/` (contoh
 * `storage/slider/2026/slider-...webp`) sehingga tetap dibaca `asset()` apa adanya,
 * sama seperti konvensi foto profil yang sudah ada.
 */
class MediaPath
{
    public const UNGGULAN = 'unggulan';

    public const GALERI = 'galeri';

    public const SLIDER = 'slider';

    public const KEGIATAN = 'kegiatan';

    /**
     * Rumah khusus video andalan berita, supaya pustaka video tidak tercampur gambar.
     */
    public const VIDEO = 'video';

    /**
     * Rumah gambar sisipan di isi berita; raknya dipisah dari gambar andalan.
     */
    public const SISIPAN = 'sisipan';

    /**
     * Rumah gambar poster LHKPN (accordion item).
     */
    public const POSTER = 'poster';

    public const LHKPN = 'lhkpn';

    /**
     * Gambar unggulan cadangan: dipakai berita yang pengunggah atau penulisnya tidak
     * memilih gambar unggulan. Berkasnya tinggal di {jenis}/default/ dan ikut dilindungi
     * dari penghapusan otomatis karena dirujuk banyak baris sekaligus.
     */
    public const DEFAULT_UNGGULAN = 'storage/unggulan/default/bnn-featured-1600x900-900x604.jpg';

    /**
     * Jenis folder yang boleh menampung unggahan.
     *
     * @return string[]
     */
    public static function jenis(): array
    {
        return [self::UNGGULAN, self::GALERI, self::SLIDER, self::KEGIATAN, self::VIDEO, self::SISIPAN, self::POSTER, self::LHKPN];
    }

    /**
     * Folder tujuan di disk public untuk satu jenis media: {jenis}/{tahun}.
     * Tahun diambil dari $saat supaya migrasi berkas lama bisa memakai waktu unggahnya.
     */
    public static function folder(string $jenis, ?Carbon $saat = null): string
    {
        $jenis = in_array($jenis, self::jenis(), true) ? $jenis : self::UNGGULAN;

        return $jenis . '/' . ($saat ?? Carbon::now())->format('Y');
    }

    /**
     * Simpan berkas ke folder jenisnya lalu kembalikan path untuk database.
     */
    public static function simpan(UploadedFile $file, string $jenis): string
    {
        $folder = self::folder($jenis);
        $nama = self::nama($file, $jenis);

        $file->storeAs($folder, $nama, 'public');

        return 'storage/' . $folder . '/' . $nama;
    }

    /**
     * Nama berkas seragam: {jenis}-{unix}-{6 karakter acak}.{ekstensi}.
     */
    public static function nama(UploadedFile $file, string $jenis): string
    {
        $ekstensi = strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));

        return $jenis . '-' . time() . '-' . Str::random(6) . '.' . ($ekstensi !== '' ? $ekstensi : 'jpg');
    }

    /**
     * Path database dari berkas yang sudah berada di disk public.
     */
    public static function untukPathDisk(string $pathDisk): string
    {
        return 'storage/' . ltrim($pathDisk, '/');
    }

    /**
     * Path di disk public dari path database, atau null bila path itu bukan unggahan kita
     * (mis. aset statis images/... yang memang tidak boleh ikut terhapus).
     */
    public static function pathDisk(?string $pathDatabase): ?string
    {
        $path = ltrim((string) $pathDatabase, '/');

        return Str::startsWith($path, 'storage/') ? substr($path, strlen('storage/')) : null;
    }

    /**
     * Apakah path database menunjuk ke unggahan media kita (storage/{jenis}/{tahun}/...)?
     * Dipakai untuk menyaring path mana yang boleh dibuang saat gambar diganti.
     */
    public static function adalahUnggahan(?string $pathDatabase): bool
    {
        $pathDisk = self::pathDisk($pathDatabase);

        if ($pathDisk === null) {
            return false;
        }

        return in_array(explode('/', $pathDisk)[0] ?? '', self::jenis(), true);
    }

    /**
     * Hapus berkas lama ketika gambar diganti. Hanya berkas hasil unggahan yang dihapus;
     * aset statis di public/, aset contoh bawaan repo (folder bawaan/), dan gambar cadangan
     * (folder default/) dilewati karena satu berkas bisa dirujuk banyak baris sekaligus.
     */
    public static function hapus(?string $pathDatabase): void
    {
        if (!self::adalahUnggahan($pathDatabase)) {
            return;
        }

        $pathDisk = self::pathDisk($pathDatabase);

        if (Str::contains($pathDisk, ['/bawaan/', '/default/'])) {
            return;
        }

        Storage::disk('public')->delete($pathDisk);
    }
}
