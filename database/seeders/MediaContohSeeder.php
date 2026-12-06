<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MediaContohSeeder extends Seeder
{
    /**
     * Salin aset contoh bawaan repo (database/seeders/assets) ke disk public supaya path
     * storage/{jenis}/bawaan/... yang ditulis seeder konten benar-benar punya berkas.
     * Subfolder default/ di dalam folder jenis ikut tersalin ke {jenis}/default/, yaitu
     * gambar cadangan untuk berita yang penulisnya tidak memilih gambar unggulan.
     * Berkas yang sudah ada tidak ditimpa agar perubahan runtime selamat saat seed ulang.
     */
    public function run(): void
    {
        foreach (glob(database_path('seeders/assets') . '/*', GLOB_ONLYDIR) as $folder) {
            $jenis = basename($folder);

            foreach (glob($folder . '/*') as $berkas) {
                if (is_dir($berkas)) {
                    $this->salinKe($berkas, $jenis . '/' . basename($berkas));

                    continue;
                }

                $this->salinKe($berkas, $jenis . '/bawaan');
            }
        }
    }

    /**
     * Salin satu berkas atau seluruh isi satu folder ke folder tujuan di disk public.
     */
    private function salinKe(string $sumber, string $folderTujuan): void
    {
        $daftar = is_dir($sumber) ? glob($sumber . '/*') : [$sumber];

        foreach ($daftar as $berkas) {
            if (!is_file($berkas)) {
                continue;
            }

            $tujuan = $folderTujuan . '/' . basename($berkas);

            if (!Storage::disk('public')->exists($tujuan)) {
                Storage::disk('public')->put($tujuan, file_get_contents($berkas));
            }
        }
    }
}
