<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menyalin isi navbar beranda yang hari ini masih tertulis di Blade ke navbar_items.
 *
 * Yang dulu berupa flag tampil_navbar (kategori berita & submenu birokrasi) dibaca dari flag itu,
 * jadi pilihan editor di database kerja ikut terbawa. Sisanya — tautan ORGANISASI, Satuan Kerja
 * beserta anaknya, Foto/Video, Artikel/Siaran Pers, tiga layanan eksternal, dan PPID — ditiru
 * persis supaya URL yang tampil tidak berubah sedikit pun.
 */
return new class extends Migration
{
    public function up(): void
    {
        $baris = [];

        foreach (DB::table('categories')->orderBy('id')->get() as $kategori) {
            $baris['kategori:' . $kategori->slug] = $this->sisip('kategori', $kategori->id);
        }

        foreach (DB::table('birokrasi_categories')->orderBy('id')->get() as $submenu) {
            $baris['birokrasi:' . $submenu->slug] = $this->sisip('birokrasi', $submenu->id);
        }

        foreach ([
            ['profil', 'Informasi Profil', 'informasi-profil', false],
            ['struktur', 'Struktur Organisasi', 'struktur', false],
            ['kepala', 'Kepala BNNK dari Masa Ke Masa', 'kepala-bnn-k-dari-masa-ke-masa', false],
            ['satuan-kerja', 'Satuan Kerja', null, true],
            ['ppid', 'Informasi Publik (PPID)', 'ppid', false],
            ['reformasi-birokrasi', 'Reformasi Birokrasi', 'reformasi-birokrasi', true],
            ['boss', 'BNN One Stop Service (BOSS)', 'https://boss.bnn.go.id/', false],
            ['lapor', 'Toko Stop Narkoba', 'https://www.lapor.go.id/', false],
            ['perpustakaan', 'Perpustakaan Digital', 'https://perpustakaan.bnn.go.id/id', false],
        ] as [$kunci, $label, $url, $grup]) {
            $baris['link:' . $kunci] = DB::table('navbar_items')->insertGetId([
                'source' => 'link',
                'label' => $label,
                'url' => $url,
                'is_group' => $grup,
                'urutan' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ([
            ['Kepala Sub Bagian Umum', 'satuan-kerja/kasubbag-umum'],
            ['Katim Bidang Pencegahan dan Pemberdayaan Masyarakat', 'satuan-kerja/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat'],
            ['Katim Bidang Rehabilitasi', 'satuan-kerja/katim-bidang-rehabilitasi'],
            ['Katim Bidang Pemberantasan', 'satuan-kerja/katim-bidang-pemberantasan'],
            ['BNN Provinsi, Kabupaten/Kota dan Balai Rehabilitasi', 'satuan-kerja/alamat-kantor-bnnp-bnnk'],
        ] as $urutan => [$label, $url]) {
            $baris['link:satuan-kerja-' . $urutan] = DB::table('navbar_items')->insertGetId([
                'source' => 'link',
                'label' => $label,
                'url' => $url,
                'urutan' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ORGANISASI
        $this->taruh($baris, 'link:profil', 'organisasi', null, 1);
        $this->taruh($baris, 'link:struktur', 'organisasi', null, 2);
        $this->taruh($baris, 'link:kepala', 'organisasi', null, 3);
        $this->taruh($baris, 'link:satuan-kerja', 'organisasi', null, 4);
        foreach (range(0, 4) as $urutan) {
            $this->taruh($baris, 'link:satuan-kerja-' . $urutan, 'organisasi', 'link:satuan-kerja', $urutan + 1);
        }

        // BERITA — flyout kategori mengikuti flag lama, Foto & Video mengikuti Blade lama.
        // Kategori "Berita Satker" adalah halaman agregat sekaligus grup flyout-nya.
        $this->taruh($baris, 'kategori:berita-satker', 'berita', null, 1);

        if (isset($baris['kategori:berita-satker'])) {
            DB::table('navbar_items')->where('id', $baris['kategori:berita-satker'])
                ->update(['is_group' => true]);
        }

        $urutan = DB::table('categories')
            ->where('tampil_navbar', true)
            ->orderBy('urutan_navbar')
            ->orderBy('id')
            ->pluck('slug')
            ->values();

        foreach ($urutan as $indeks => $slug) {
            $this->taruh($baris, 'kategori:' . $slug, 'berita', 'kategori:berita-satker', $indeks + 1);
        }

        // Foto, Video, Artikel dan Siaran Pers dulu ditulis tangan di Blade, bukan dari flag.
        foreach ([
            ['berita-foto', 'Foto', 'satker/foto', 'berita', 2],
            ['berita-video', 'Video', 'satker/video', 'berita', 3],
            ['berita-artikel', 'Artikel', 'artikel', 'publikasi', 1],
            ['berita-siaran-pers', 'Siaran Pers', 'siaran-pers', 'publikasi', 2],
        ] as [$slug, $label, $url, $menu, $posisi]) {
            $kunci = $this->halaman($baris, $slug, $label, $url);
            $this->taruh($baris, $kunci, $menu, null, $posisi);
        }

        // LAYANAN
        foreach (['boss', 'lapor', 'perpustakaan'] as $indeks => $kunci) {
            $this->taruh($baris, 'link:' . $kunci, 'layanan', null, $indeks + 1);
        }

        // INFORMASI — submenu birokrasi yang menyala ikut flag lama.
        $this->taruh($baris, 'link:ppid', 'informasi', null, 1);
        $this->taruh($baris, 'link:reformasi-birokrasi', 'informasi', null, 2);

        $submenu = DB::table('birokrasi_categories')
            ->where('tampil_navbar', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->pluck('slug')
            ->values();

        foreach ($submenu as $indeks => $slug) {
            $this->taruh($baris, 'birokrasi:' . $slug, 'informasi', 'link:reformasi-birokrasi', $indeks + 1);
        }
    }

    public function down(): void
    {
        DB::table('navbar_items')->delete();
    }

    /**
     * Baris sumber dinamis: label dan URL tidak disimpan karena diturunkan dari baris aslinya.
     */
    private function sisip(string $source, int $sourceId): int
    {
        return DB::table('navbar_items')->insertGetId([
            'source' => $source,
            'source_id' => $sourceId,
            'urutan' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Kunci baris milik sebuah halaman registry (Foto, Video, Artikel, Siaran Pers).
     *
     * Keempat halaman itu dulu ditulis tangan di Blade. Pada database kerja ada kategorinya, jadi
     * item navbar ikut kategori itu; pada database hasil migrasi bersih tidak ada, jadi dibuatkan
     * baris tautan dengan URL registry. Navbar akhirnya sama di kedua keadaan.
     */
    private function halaman(array &$baris, string $slug, string $label, string $url): string
    {
        if (isset($baris['kategori:' . $slug])) {
            return 'kategori:' . $slug;
        }

        $baris['link:' . $slug] = DB::table('navbar_items')->insertGetId([
            'source' => 'link',
            'label' => $label,
            'url' => $url,
            'urutan' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return 'link:' . $slug;
    }

    /**
     * Menaruh baris pada menu (atau grup) tertentu. Baris yang sumbernya tidak ada di database ini,
     * misalnya kategori yang sudah dihapus, dilewatkan saja.
     */
    private function taruh(array $baris, string $kunci, string $menu, ?string $parentKey, int $urutan): void
    {
        if (! isset($baris[$kunci])) {
            return;
        }

        $parent = $parentKey === null ? null : ($baris[$parentKey] ?? null);

        if ($parentKey !== null && $parent === null) {
            return;
        }

        DB::table('navbar_items')->where('id', $baris[$kunci])->update([
            'menu' => $menu,
            'parent_id' => $parent,
            'urutan' => $urutan,
        ]);
    }
};
