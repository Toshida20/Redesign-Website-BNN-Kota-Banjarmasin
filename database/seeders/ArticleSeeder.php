<?php

namespace Database\Seeders;

use App\Models\Article;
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
                'created_at' => '2026-10-20 11:00:00',
            ]
        );
    }
}
