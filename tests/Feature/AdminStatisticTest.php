<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStatisticTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_guest_cannot_access_statistik_berita(): void
    {
        $response = $this->get('/admin/statistik/berita');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_statistik_berita_and_see_mockup_elements(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/statistik/berita');
        $response->assertStatus(200);

        // Sidebar dropdown submenu
        $response->assertSee('Lihat Statistik Unggahan');
        $response->assertSee('Berita Satuan Kerja');
        $response->assertSee('LHKPN');

        // Header controls
        $response->assertSee('Statistik Berita Satuan Kerja');
        $response->assertSee('Ketik yang ingin anda cari');
        $response->assertSee('Unggulan');
        $response->assertSee('Saring');

        // Table headers
        $response->assertSee('Judul Berita');
        $response->assertSee('Diunggah Oleh');
        $response->assertSee('Jumlah Pembaca');
        $response->assertSee('Dibuat sejak');
        $response->assertSee('Aksi');
        $response->assertSee('Tanggapan');

        // Articles data
        $response->assertSee('PERANG LAWAN MODUS BARU');
        $response->assertSee('GELAR OPERASI GABUNGAN');
    }

    public function test_admin_can_access_statistik_lhkpn(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/statistik/lhkpn');
        $response->assertStatus(200);

        $response->assertSee('Statistik LHKPN');
        $response->assertSee('Judul Laporan LHKPN');
        $response->assertSee('Periode');
    }

    public function test_admin_can_delete_article_from_statistic(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $this->assertNotNull($article);

        $response = $this->actingAs($admin)->delete("/admin/statistik/berita/{$article->id}");
        $response->assertRedirect('/admin/statistik/berita');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_access_tanggapan_berita_and_see_mockup_data(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $article = Article::first();

        $response = $this->actingAs($admin)->get("/admin/statistik/berita/{$article->id}/tanggapan");
        $response->assertStatus(200);

        $response->assertSee('Tanggapan Berita');
        $response->assertSee('admin-controls-top-row');
        $response->assertSee('admin-search-wrapper');
        $response->assertSee('admin-article-title-row');
        $response->assertSee('article-title-detail-link');
        $response->assertSee(strtoupper($article->title));
        $response->assertSee('freejpgtopng1@gmail.com');
        $response->assertSee('Berita yang sangat detail, sangat informatif.');
        $response->assertSee('btn-pink-mail');
    }

    public function test_admin_can_delete_tanggapan(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $comment = \App\Models\Comment::first();

        $this->assertNotNull($comment);

        $response = $this->actingAs($admin)->delete("/admin/statistik/tanggapan/{$comment->id}");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
