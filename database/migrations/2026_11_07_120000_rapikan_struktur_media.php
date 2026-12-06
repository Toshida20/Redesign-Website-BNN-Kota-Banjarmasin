<?php

use App\Support\MediaPath;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    /**
     * Kolom yang menyimpan path gambar hasil unggahan.
     */
    private const KOLOM = [
        ['media_libraries', 'file_path'],
        ['articles', 'featured_image'],
        ['article_images', 'file_path'],
        ['homepage_sliders', 'image'],
        ['homepage_kegiatans', 'image'],
    ];

    /**
     * Jenis folder tujuan => [folder asal di public/, pola nama lama, nama depan lama, pemisah lama].
     * Aset statis kurasi (Berita-*.jpeg, artikel-*.jpg, content-*-slideshow.avif, foto
     * kegiatan demo, pdf/, images/assets/) tidak ikut karena namanya bukan pola unggahan.
     */
    private const UNGGAHAN = [
        MediaPath::UNGGULAN => ['images/contents/unggahan', '#^berita-\d{9,11}-[A-Za-z0-9]{6}\.[a-z]{3,4}$#i', 'berita', '-'],
        MediaPath::SLIDER => ['uploads/media', '#^media_\d{9,11}_.+\.[a-z]{3,4}$#i', 'media', '_'],
        MediaPath::KEGIATAN => ['images/kegiatan', '#^kegiatan_\d{9,11}_.+\.[a-z]{3,4}$#i', 'kegiatan', '_'],
    ];

    public function up(): void
    {
        foreach ($this->peta('lama') as $entry) {
            if (!$this->pindahkan($entry['lama'], $entry['disk'], keStorage: true)) {
                continue;
            }

            $this->ganti([$entry['lama'], '/' . $entry['lama']], $entry['database']);
        }

        // Tinggal satu konvensi path di semua kolom gambar: relatif, tanpa slash depan.
        foreach (self::KOLOM as [$tabel, $kolom]) {
            DB::table($tabel)->where($kolom, 'like', '/%')->update([
                $kolom => DB::raw("ltrim({$kolom}, '/')"),
            ]);
        }
    }

    public function down(): void
    {
        foreach ($this->peta('baru') as $entry) {
            if (!$this->pindahkan($entry['lama'], $entry['disk'], keStorage: false)) {
                continue;
            }

            $this->ganti([$entry['database'], '/' . $entry['database']], $entry['lama']);
        }

        // Konvensi slash depan tidak dipulihkan: bentuk relatif tetap valid untuk asset().
    }

    /**
     * Berkas unggahan yang dirujuk database, dihitung dari salah satu ujung penamaan.
     * 'lama' memakai path lama di public/, 'baru' memakai path storage/ hasil up().
     *
     * @return array<string, array{lama: string, disk: string, database: string}>
     */
    private function peta(string $dariSisi): array
    {
        $peta = [];

        foreach ($this->pathTerkini() as $path) {
            $entry = $dariSisi === 'lama'
                ? $this->entryLama(ltrim($path, '/'))
                : $this->entryBaru((string) MediaPath::pathDisk($path));

            if ($entry !== null) {
                $peta[$entry['disk']] = $entry;
            }
        }

        return $peta;
    }

    /**
     * Semua nilai path pada kolom gambar yang ikut dinormalisasi.
     *
     * @return string[]
     */
    private function pathTerkini(): array
    {
        $paths = [];

        foreach (self::KOLOM as [$tabel, $kolom]) {
            $paths = array_merge($paths, DB::table($tabel)->pluck($kolom)->filter()->all());
        }

        return array_map(fn ($path) => (string) $path, $paths);
    }

    /**
     * @return array{lama: string, disk: string, database: string}|null
     */
    private function entryLama(string $lama): ?array
    {
        foreach (self::UNGGAHAN as $jenis => [$asal, $pola]) {
            if (!str_starts_with($lama, $asal . '/') || !preg_match($pola, basename($lama))) {
                continue;
            }

            $nama = $this->namaBaru($jenis, basename($lama));
            $disk = MediaPath::folder($jenis, $this->tahun($nama)) . '/' . $nama;

            return [
                'lama' => $lama,
                'disk' => $disk,
                'database' => MediaPath::untukPathDisk($disk),
            ];
        }

        return null;
    }

    /**
     * @return array{lama: string, disk: string, database: string}|null
     */
    private function entryBaru(?string $disk): ?array
    {
        if ($disk === null) {
            return null;
        }

        $jenis = explode('/', $disk)[0] ?? '';

        if (!isset(self::UNGGAHAN[$jenis])) {
            return null;
        }

        [$asal, , $depan, $pemisah] = self::UNGGAHAN[$jenis];
        $namaBaru = basename($disk);

        if (!preg_match('#^' . $jenis . '-(\d{9,11})-(.+)\.([a-z]{3,4})$#i', $namaBaru, $sisi)) {
            return null;
        }

        return [
            'lama' => $asal . '/' . $depan . $pemisah . $sisi[1] . $pemisah . $sisi[2] . '.' . strtolower($sisi[3]),
            'disk' => $disk,
            'database' => MediaPath::untukPathDisk($disk),
        ];
    }

    /**
     * Nama lama ditulis ulang ke konvensi baru: {jenis}-{stempel waktu}-{penanda}.{ekstensi}.
     */
    private function namaBaru(string $jenis, string $namaLama): string
    {
        preg_match('#^(?:berita|media|kegiatan)[_-](\d{9,11})[_-](.+)\.([a-z]{3,4})$#i', $namaLama, $sisi);

        if (!isset($sisi[1])) {
            return $namaLama;
        }

        return $jenis . '-' . $sisi[1] . '-' . $sisi[2] . '.' . strtolower($sisi[3]);
    }

    /**
     * Pindahkan berkas antara public/ dan storage/app/public/.
     * Balas true bila berkas sudah berada di tempat yang benar.
     */
    private function pindahkan(string $lama, string $disk, bool $keStorage): bool
    {
        $dari = $keStorage ? public_path($lama) : storage_path('app/public/' . $disk);
        $ke = $keStorage ? storage_path('app/public/' . $disk) : public_path($lama);

        if (is_file($ke)) {
            return true;
        }

        if (!is_file($dari)) {
            return false;
        }

        File::ensureDirectoryExists(dirname($ke));
        File::move($dari, $ke);

        return true;
    }

    /**
     * Tulis ulang nilai path lama ke nilai baru pada semua kolom gambar.
     *
     * @param string[] $dari
     */
    private function ganti(array $dari, string $ke): void
    {
        foreach (self::KOLOM as [$tabel, $kolom]) {
            DB::table($tabel)->whereIn($kolom, $dari)->update([$kolom => $ke]);
        }
    }

    /**
     * Tahun unggahan dibaca dari stempel waktu pada nama berkas
     * (unggulan-1793752308-w4kclE.jpg, slider-1793333262-6ae4180e82ba3.webp).
     */
    private function tahun(string $namaBerkas): Carbon
    {
        preg_match('/\d{9,11}/', $namaBerkas, $sisi);

        return isset($sisi[0])
            ? Carbon::createFromTimestamp((int) $sisi[0])
            : Carbon::now();
    }
};
