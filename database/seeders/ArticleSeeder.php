<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MediaContohSeeder::class);

        $catUtama = Category::firstOrCreate(
            ['slug' => 'berita-utama'],
            ['name' => 'Berita Utama', 'description' => 'Kategori berita utama BNN', 'color' => '#0084ff', 'is_active' => true]
        );

        $catKegiatan = Category::firstOrCreate(
            ['slug' => 'berita-kegiatan'],
            ['name' => 'Berita Kegiatan', 'description' => 'Kategori kegiatan satuan kerja BNN', 'color' => '#10b981', 'is_active' => true]
        );

        $author1 = User::where('email', 'authorbnnk1@gmail.com')->first() ?? User::first();
        $author2 = User::where('email', 'authorbnnk2@gmail.com')->first() ?? User::first();

        $article1 = Article::updateOrCreate(
            ['slug' => Str::slug('PERANG LAWAN MODUS BARU: KEMENKO POLKAM, TNI AL, DAN BNN MUSNAHKAN 4.364 VAPE NARKOTIKA SENILAI RP 34,9 MILIAR')],
            [
                'user_id' => $author1 ? $author1->id : 1,
                'title' => 'PERANG LAWAN MODUS BARU: KEMENKO POLKAM, TNI AL, DAN BNN MUSNAHKAN 4.364 VAPE NARKOTIKA SENILAI RP 34,9 MILIAR',
                'excerpt' => 'Kemenko Polkam, TNI AL, dan BNN memusnahkan ribuan vape narkotika di dermaga pangkalan angkatan laut.',
                'content' => '<p>Badan Narkotika Nasional (BNN) bersama Kemenko Polkam dan TNI Angkatan Laut berhasil mengungkap dan memusnahkan 4.364 vape narkotika senilai Rp 34,9 miliar.</p>',
                'status' => 'published',
                'published_at' => '2026-10-20 09:00:00',
                'views_count' => 201,
                'is_featured' => true,
                'created_at' => '2026-10-20 09:00:00',
            ]
        );
        $article1->categories()->syncWithoutDetaching([$catUtama->id]);

        $article2 = Article::updateOrCreate(
            ['slug' => Str::slug('GELAR OPERASI GABUNGAN, BNN PASTIKAN PENYALAHGUNA NARKOTIKA MURNI MENDAPATKAN REHABILITASI')],
            [
                'user_id' => $author2 ? $author2->id : 1,
                'title' => "GELAR OPERASI GABUNGAN, BNN PASTIKAN PENYALAHGUNA NARKOTIKA 'MURNI' MENDAPATKAN REHABILITASI",
                'excerpt' => 'BNN menggelar operasi gabungan dan memastikan penanganan penyalahguna narkotika murni untuk asesmen rehabilitasi.',
                'content' => "<p>Dalam rangka implementasi P4GN secara humanis, BNN memastikan bahwa pengguna murni yang terjaring operasi gabungan akan diarahkan menuju layanan rehabilitasi.</p>",
                'status' => 'published',
                'published_at' => '2026-10-20 11:30:00',
                'views_count' => 214,
                'is_featured' => true,
                'created_at' => '2026-10-20 11:30:00',
            ]
        );
        $article2->categories()->syncWithoutDetaching([$catKegiatan->id]);

        // ---- Wadah sementara (dummy) untuk kategori Foto dan Video ----
        $catFoto = Category::firstOrCreate(
            ['slug' => 'berita-foto'],
            ['name' => 'Foto', 'description' => 'Dokumentasi foto kegiatan BNN Kota Banjarmasin', 'color' => '#7c3aed', 'is_active' => true]
        );

        $catVideo = Category::firstOrCreate(
            ['slug' => 'berita-video'],
            ['name' => 'Video', 'description' => 'Dokumentasi video kegiatan BNN Kota Banjarmasin', 'color' => '#e11d48', 'is_active' => true]
        );

        $galeriDummy = [
            'storage/unggulan/bawaan/Berita-2.jpeg',
            'storage/unggulan/bawaan/Berita-3.jpeg',
            'storage/unggulan/bawaan/Berita-4.jpeg',
            'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg',
            'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg',
            'storage/kegiatan/bawaan/rapat.jpeg',
            'images/contents/unggahan/berita-1793752308-w4kclE.jpg',
        ];

        $fotoDummy = [
            [
                'title' => 'DOKUMENTASI KEGIATAN SOSIALISASI BAHAYA NARKOBA DI LINGKUNGAN SEKOLAH',
                'excerpt' => 'Rangkaian kegiatan sosialisasi bahaya narkoba oleh BNN Kota Banjarmasin di lingkungan sekolah.',
                'featured' => 'storage/unggulan/bawaan/Berita-1.jpeg',
                'tanggal' => '2026-10-18 08:00:00',
            ],
            [
                'title' => 'DOKUMENTASI RATAS DAN KOORDINASI P4GN BERSAMA PEMERINTAH KOTA BANJARMASIN',
                'excerpt' => 'Dokumentasi rapat koordinasi pencegahan dan pemberantasan penyalahgunaan narkotika.',
                'featured' => 'storage/unggulan/bawaan/Berita-3.jpeg',
                'tanggal' => '2026-10-16 13:00:00',
            ],
        ];

        foreach ($fotoDummy as $data) {
            $foto = Article::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'user_id' => $author1 ? $author1->id : 1,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => '<p>' . $data['excerpt'] . '</p>',
                    'featured_image' => $data['featured'],
                    'status' => 'published',
                    'jenis' => 'berita',
                    'published_at' => $data['tanggal'],
                    'views_count' => 120,
                    'created_at' => $data['tanggal'],
                ]
            );
            $foto->categories()->syncWithoutDetaching([$catFoto->id]);

            foreach ($galeriDummy as $urutan => $path) {
                ArticleImage::updateOrCreate(
                    ['article_id' => $foto->id, 'file_path' => $path],
                    [
                        'file_name' => basename($path),
                        'alt_text' => \App\Support\AltText::dari($data['title']),
                        'sort_order' => $urutan,
                    ]
                );
            }
        }

        $videoDummy = [
            [
                'title' => 'VIDEO KEGIATAN PENCEGAHAN DAN PEMBERDAYAAN MASYARAKAT BNN KOTA BANJARMASIN',
                'excerpt' => 'Rekaman kegiatan program pencegahan dan pemberdayaan masyarakat anti-narkoba.',
                'featured' => 'storage/unggulan/bawaan/Berita-2.jpeg',
                'tanggal' => '2026-10-19 10:00:00',
            ],
            [
                'title' => 'VIDEO SOSIALISASI WAR ON DRUGS DI KELURAHAN SE-KOTA BANJARMASIN',
                'excerpt' => 'Rekaman sosialisasi War on Drugs bersama masyarakat di tingkat kelurahan.',
                'featured' => 'storage/unggulan/bawaan/Berita-4.jpeg',
                'tanggal' => '2026-10-15 15:00:00',
            ],
        ];

        foreach ($videoDummy as $data) {
            $video = Article::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'user_id' => $author2 ? $author2->id : 1,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => '<p>' . $data['excerpt'] . '</p>',
                    'featured_image' => $data['featured'],
                    'status' => 'published',
                    'jenis' => 'video',
                    'published_at' => $data['tanggal'],
                    'views_count' => 98,
                    'created_at' => $data['tanggal'],
                ]
            );
            $video->categories()->syncWithoutDetaching([$catVideo->id]);
        }

        // ---- Wadah sementara (dummy) untuk menu Publikasi: Artikel dan Siaran Pers ----
        $publikasiDummy = [
            'berita-artikel' => [
                'nama' => 'Artikel',
                'color' => '#f59e0b',
                'berita' => [
                    [
                        'title' => 'ARTIKEL: MEMBACA ULANG STRATEGI P4GN DI TATA KOTA BANJARMASIN',
                        'excerpt' => 'Tinjauan strategi pencegahan dan pemberantasan penyalahgunaan narkotika di tingkat kota.',
                        'featured' => 'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg',
                        'tanggal' => '2026-10-14 09:30:00',
                    ],
                    [
                        'title' => 'ARTIKEL: PERAN KELUARGA DALAM PENCEGAHAN NARKOBA PADA REMAJA',
                        'excerpt' => 'Keluarga menjadi lini pertama pencegahan penyalahgunaan narkotika pada kelompok remaja.',
                        'featured' => 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg',
                        'tanggal' => '2026-10-11 14:00:00',
                    ],
                ],
            ],
            'berita-siaran-pers' => [
                'nama' => 'Siaran Pers',
                'color' => '#0ea5e9',
                'berita' => [
                    [
                        'title' => 'SIARAN PERS: PEMUSNAHAN BARANG BUKTI NARKOTA HASIL PENGUNGKAPAN TRIWULAN III',
                        'excerpt' => 'BNN Kota Banjarmasin memusnahkan barang bukti narkotika hasil pengungkapan triwulan III.',
                        'featured' => 'storage/unggulan/bawaan/Berita-4.jpeg',
                        'tanggal' => '2026-10-13 10:00:00',
                    ],
                    [
                        'title' => 'SIARAN PERS: PELAYANAN ADUKSI DAN REHABILITASI TETAP BUKA SELAMA LIBUR NASIONAL',
                        'excerpt' => 'Layanan adiksi dan rehabilitasi BNN Kota Banjarmasin tetap buka pada libur nasional.',
                        'featured' => 'storage/kegiatan/bawaan/rapat.jpeg',
                        'tanggal' => '2026-10-09 16:20:00',
                    ],
                ],
            ],
        ];

        foreach ($publikasiDummy as $slug => $config) {
            $kategori = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $config['nama'], 'description' => 'Kategori ' . $config['nama'] . ' BNN Kota Banjarmasin', 'color' => $config['color'], 'is_active' => true]
            );

            foreach ($config['berita'] as $data) {
                $publikasi = Article::updateOrCreate(
                    ['slug' => Str::slug($data['title'])],
                    [
                        'user_id' => $author1 ? $author1->id : 1,
                        'title' => $data['title'],
                        'excerpt' => $data['excerpt'],
                        'content' => '<p>' . $data['excerpt'] . '</p>',
                        'featured_image' => $data['featured'],
                        'status' => 'published',
                        'jenis' => 'berita',
                        'published_at' => $data['tanggal'],
                        'views_count' => 64,
                        'created_at' => $data['tanggal'],
                    ]
                );
                $publikasi->categories()->syncWithoutDetaching([$kategori->id]);
            }
        }

        // Berikan contoh komentar / tanggapan persis sesuai mockup (akun user publik, bukan petugas)
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $userComment1 = User::updateOrCreate(
            ['email' => 'freejpgtopng1@gmail.com'],
            ['name' => 'User Publik 1', 'password' => bcrypt('password123'), 'role_id' => $userRole->id]
        );

        $userComment2 = User::updateOrCreate(
            ['email' => 'freejpgtopng2@gmail.com'],
            ['name' => 'User Publik 2', 'password' => bcrypt('password123'), 'role_id' => $userRole->id]
        );

        Comment::updateOrCreate(
            [
                'article_id' => $article1->id,
                'user_id' => $userComment1->id,
            ],
            [
                'body' => 'Berita yang sangat detail, sangat informatif.',
                'is_approved' => true,
                'permission_status' => Comment::PERMISSION_ACCEPTED,
                'created_at' => '2026-10-20 10:00:00',
            ]
        );

        Comment::updateOrCreate(
            [
                'article_id' => $article1->id,
                'user_id' => $userComment2->id,
            ],
            [
                'body' => 'Berita yang sangat detail, sangat informatif.',
                'is_approved' => true,
                'permission_status' => Comment::PERMISSION_ACCEPTED,
                'created_at' => '2026-10-20 11:00:00',
            ]
        );
    }
}
