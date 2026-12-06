<?php

use App\Models\MediaLibrary;
use App\Support\MediaPath;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Ekstensi yang dianggap gambar: rak poster; selain itu dianggap dokumen: rak berkas.
     */
    private const GAMBAR = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];

    /**
     * LHKPN dulu menampung semua unggahannya di satu rak (storage/lhkpn/{tahun}), sehingga
     * poster, dokumen PDF, dan gambar unggulan saling bercampur di semua modal. Sejak pemisahan
     * ini tiap modal punya rak sendiri; rak gambar unggulan sengaja dibiarkan kosong karena
     * memang belum pernah ada unggahan ke sana.
     */
    public function up(): void
    {
        foreach ($this->barisLhkpnLama() as $media) {
            $ekstensi = strtolower(pathinfo((string) $media->file_path, PATHINFO_EXTENSION));

            $this->pindah($media, in_array($ekstensi, self::GAMBAR, true)
                ? MediaPath::LHKPN_POSTER
                : MediaPath::LHKPN_BERKAS);
        }
    }

    public function down(): void
    {
        foreach ($this->barisLhkpnLama() as $media) {
            $this->pindah($media, MediaPath::LHKPN);
        }
    }

    /**
     * Baris unggahan LHKPN di rak lama, tanpa aset contoh bawaan/default yang tidak boleh dipindah.
     */
    private function barisLhkpnLama(): \Illuminate\Support\Collection
    {
        return MediaLibrary::where('category', 'lhkpn')
            ->where('file_path', 'like', 'storage/' . MediaPath::LHKPN . '/%')
            ->where('file_path', 'not like', '%/bawaan/%')
            ->where('file_path', 'not like', '%/default/%')
            ->get();
    }

    /**
     * Pindahkan berkas ke folder rak baru lalu tulis path barunya. Berkas yang sudah tidak ada
     * di disk (pernah dibuang dari pustaka) tetap diperbarui path-nya supaya barisnya ikut
     * mengelompok ke rak yang benar; tidak ada berkas yang pernah dihapus oleh migrasi ini.
     */
    private function pindah(MediaLibrary $media, string $rak): void
    {
        $disk = Storage::disk('public');
        $asal = MediaPath::pathDisk($media->file_path);
        $nama = basename((string) $asal);
        $tahun = $this->tahunDari((string) $asal, $media);
        $tujuan = $rak . '/' . $tahun . '/' . $nama;

        if ($asal !== null && $disk->exists($asal) && !$disk->exists($tujuan)) {
            $disk->move($asal, $tujuan);
        }

        $media->file_path = MediaPath::untukPathDisk($tujuan);
        $media->save();
    }

    /**
     * Tahun pada path lama dipertahankan; kalau strukturnya menyimpang, pakai tahun unggahnya.
     */
    private function tahunDari(string $pathDisk, MediaLibrary $media): string
    {
        $segmen = explode('/', $pathDisk)[1] ?? '';

        return preg_match('/^\d{4}$/', $segmen) === 1
            ? $segmen
            : (string) ($media->created_at ?? now())->format('Y');
    }
};
