<?php

/**
 * Tujuh menu navbar beranda.
 *
 * Yang kaku hanya kerangkanya: urutan menu, label, halaman tujuan saat menu diklik, dan pola URL
 * yang membuat labelnya aktif. Isinya — daftar dropdown tiap menu — pindah ke tabel navbar_items
 * dan diatur editor lewat Pengaturan Menu, sehingga menambah atau memindahkan item tidak lagi
 * menuntut perubahan Blade.
 *
 * `url` kosong berarti menunya hanya membuka dropdown, `aktif` memakai pola request()->is().
 * `dropdown` false berarti menunya tautan langsung yang tidak pernah menampung isi, jadi ia tidak
 * muncul sama sekali di Pengaturan Menu.
 */

return [
    'menus' => [
        [
            'kunci' => 'beranda',
            'label' => 'BERANDA',
            'url' => '/',
            'aktif' => ['/'],
            'dropdown' => false,
        ],
        [
            'kunci' => 'organisasi',
            'label' => 'ORGANISASI',
            'url' => 'informasi-profil',
            'aktif' => [
                'organisasi',
                'informasi-profil',
                'visi-dan-misi',
                'tugas-dan-fungsi',
                'struktur',
                'alamat-kantor-bnnp-bnnk',
                'kepala-bnn-k-dari-masa-ke-masa',
            ],
        ],
        [
            'kunci' => 'berita',
            'label' => 'BERITA',
            'url' => 'satker/utama',
            'aktif' => ['berita*'],
        ],
        [
            'kunci' => 'publikasi',
            'label' => 'PUBLIKASI',
            'url' => null,
            'aktif' => ['artikel', 'artikel/*', 'siaran-pers', 'siaran-pers/*'],
        ],
        [
            'kunci' => 'kontak',
            'label' => 'KONTAK',
            'url' => 'kontak',
            'aktif' => ['kontak'],
        ],
        [
            'kunci' => 'layanan',
            'label' => 'LAYANAN',
            'url' => null,
            'aktif' => ['layanan'],
        ],
        [
            'kunci' => 'informasi',
            'label' => 'INFORMASI',
            'url' => 'ppid',
            'aktif' => ['ppid', 'reformasi-birokrasi*'],
        ],
    ],
];
