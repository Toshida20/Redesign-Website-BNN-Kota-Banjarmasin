<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Kolom database yang menyimpan path media berfolder contoh/.
     */
    private const KOLOM = [
        ['media_libraries', 'file_path'],
        ['articles', 'featured_image'],
        ['article_images', 'file_path'],
        ['homepage_sliders', 'image'],
        ['homepage_kegiatans', 'image'],
        ['statistic_items', 'image_path'],
        ['statistic_items', 'link_pdf'],
    ];

    private const JENIS = ['unggulan', 'galeri', 'slider', 'kegiatan', 'lhkpn'];

    public function up(): void
    {
        $this->pindahkanFolder('contoh', 'bawaan');
        $this->gantiPathDatabase('contoh', 'bawaan');
    }

    public function down(): void
    {
        $this->gantiPathDatabase('bawaan', 'contoh');
        $this->pindahkanFolder('bawaan', 'contoh');
    }

    /**
     * Rename folder runtime {jenis}/{asal} menjadi {jenis}/{tujuan} di disk public.
     * Folder yang belum ada (mis. instalasi baru sebelum seeding) dilewati.
     */
    private function pindahkanFolder(string $asal, string $tujuan): void
    {
        $disk = Storage::disk('public');

        foreach (self::JENIS as $jenis) {
            $folderAsal = $jenis . '/' . $asal;

            if (!$disk->exists($folderAsal)) {
                continue;
            }

            foreach ($disk->allFiles($folderAsal) as $berkas) {
                $disk->move($berkas, $jenis . '/' . $tujuan . '/' . basename($berkas));
            }

            $disk->deleteDirectory($folderAsal);
        }
    }

    private function gantiPathDatabase(string $asal, string $tujuan): void
    {
        foreach (self::KOLOM as [$tabel, $kolom]) {
            DB::table($tabel)
                ->where($kolom, 'like', '%/' . $asal . '/%')
                ->update([$kolom => DB::raw("REPLACE({$kolom}, '/{$asal}/', '/{$tujuan}/')")]);
        }
    }
};