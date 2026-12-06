<?php

use App\Models\ArticleImage;
use App\Support\AltText;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * alt_text gambar galeri yang masih berisi judul mentah diganti ke bentuk slug,
     * mengikuti aturan baru AltText. Nilai hasil tulisan tangan author tidak disentuh.
     */
    public function up(): void
    {
        $this->ubahAlt(keSlug: true);
    }

    public function down(): void
    {
        $this->ubahAlt(keSlug: false);
    }

    private function ubahAlt(bool $keSlug): void
    {
        ArticleImage::with('article')->chunkById(100, function ($gambarList) use ($keSlug) {
            foreach ($gambarList as $gambar) {
                $judul = $gambar->article?->title;
                $slug = AltText::dari($judul);

                // Hanya baris yang alt-nya masih persis hasil turunan judul yang diganti.
                $siapDiganti = $keSlug ? $gambar->alt_text === $judul : $gambar->alt_text === $slug;

                if ($judul === null || ! $siapDiganti) {
                    continue;
                }

                ArticleImage::whereKey($gambar->id)->update(['alt_text' => $keSlug ? $slug : $judul]);
            }
        });
    }
};
