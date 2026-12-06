<?php

use App\Models\MediaLibrary;
use App\Support\MediaPath;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

/**
 * Wadah publik /ppid selama ini merujuk langsung ke berkas PDF yang ada di
 * public/pdf/ppid/. Form postingan PPID memakai mekanisme yang sama dengan LHKPN, yaitu
 * menyisipkan berkas dari rak pustaka, jadi PDF bawaan itu perlu terdaftar di rak
 * `ppid-berkas` supaya langsung tersedia di tombol "Tambahkan File" tanpa unggah ulang.
 *
 * Berkarnya disalin, tidak dipindah: tautan lama di halaman publik harus tetap hidup.
 */
return new class extends Migration
{
    /**
     * Berkas bawaan yang ikut mengisi rak: path sumber di public/pdf/ppid/peraturan dan
     * nama tampilan yang dipakai wadah publik /ppid untuk berkas yang sama.
     */
    private const BAWAAN = [
        'Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf' => 'Tindak Lanjut Inpres No. 2 Tahun 2020 Bagi Kementerian / Lembaga',
        'SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf' => 'SE Pedoman Pelaksanaan Inpres No. 2 Tahun 2020 di Lingkungan BNN',
    ];

    public function up(): void
    {
        $disk = Storage::disk('public');

        foreach (self::BAWAAN as $berkas => $namaTampilan) {
            $pathDisk = MediaPath::PPID_BERKAS . '/bawaan/' . $berkas;

            if (!$disk->exists($pathDisk)) {
                $sumber = public_path('pdf/ppid/peraturan/' . $berkas);

                if (!is_file($sumber)) {
                    continue;
                }

                $disk->put($pathDisk, file_get_contents($sumber));
            }

            $this->catat($pathDisk, $namaTampilan);
        }
    }

    /**
     * Rollback hanya membuang baris pustakanya. Folder bawaan/ sengaja tidak disentuh,
     * sama seperti aturan MediaPath::hapus() untuk aset contoh bawaan repo.
     */
    public function down(): void
    {
        foreach (array_keys(self::BAWAAN) as $berkas) {
            MediaLibrary::where('file_path', MediaPath::untukPathDisk(MediaPath::PPID_BERKAS . '/bawaan/' . $berkas))->delete();
        }
    }

    /**
     * Daftarkan satu berkas sebagai isi rak, dengan ukuran sebenarnya di disk supaya
     * sidebar pustaka bisa menampilkan "Dokumen PDF - x MB".
     */
    private function catat(string $pathDisk, string $namaTampilan): void
    {
        $disk = Storage::disk('public');
        $bytes = $disk->exists($pathDisk) ? (int) $disk->size($pathDisk) : null;

        MediaLibrary::updateOrCreate(
            ['file_path' => MediaPath::untukPathDisk($pathDisk)],
            [
                'file_name' => $namaTampilan,
                'file_size' => $bytes,
                'file_type' => 'application/pdf',
                'category' => 'ppid',
            ]
        );
    }
};
