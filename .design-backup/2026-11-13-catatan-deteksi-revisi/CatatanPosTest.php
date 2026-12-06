<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatatanPosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    protected function admin(): User
    {
        return User::where('email', 'adminbnnk@gmail.com')->first();
    }

    protected function editor(): User
    {
        return User::where('email', 'editorbnnk@gmail.com')->first();
    }

    protected function author(): User
    {
        return User::where('email', 'authorbnnk1@gmail.com')->first();
    }

    protected function artikel(): Article
    {
        return Article::where('slug', 'like', 'perang-lawan-modus-baru%')->first();
    }

    // Tautan "Lihat" pada tabel petugas membawa penanda ?lihat=1 (jalur sesi pratinjau).
    protected function urlDetail(Article $article): string
    {
        return '/satker/utama/' . $article->slug . '?lihat=1';
    }

    public function test_guest_tidak_melihat_bar_catatan(): void
    {
        $response = $this->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertDontSee('catatanBar', false);
        $response->assertDontSee('catatanDrawer', false);
        $response->assertDontSee('has-catatan-bar', false);
    }

    public function test_pengguna_publik_tidak_melihat_bar_catatan(): void
    {
        $publik = User::where('email', 'freejpgtopng1@gmail.com')->first();

        $response = $this->actingAs($publik)->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertDontSee('catatanDrawer', false);
    }

    public function test_author_melihat_drawer_baca_saja_dengan_tautan_sunting(): void
    {
        $article = $this->artikel();

        $response = $this->actingAs($this->author())->get($this->urlDetail($article));
        $response->assertStatus(200);
        $response->assertSee('catatanBar', false);
        $response->assertSee('catatanDrawer', false);
        $response->assertSee('data-boleh-menulis="0"', false);
        $response->assertSee('Catatan Pos');
        $response->assertSee('Sunting Pos');
        $response->assertSee(route('author.articles.edit', $article), false);
        $response->assertSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
        $response->assertDontSee('catatanComposer', false);
        $response->assertDontSee('catatanPinBtn', false);
    }

    public function test_editor_melihat_drawer_baca_saja_tanpa_tautan_sunting(): void
    {
        $response = $this->actingAs($this->editor())->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertSee('catatanDrawer', false);
        $response->assertSee('data-boleh-menulis="0"', false);
        $response->assertSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
        $response->assertDontSee('Sunting Pos');
        $response->assertDontSee('catatanComposer', false);
    }

    public function test_admin_melihat_composer_dan_pin(): void
    {
        $response = $this->actingAs($this->admin())->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertSee('data-boleh-menulis="1"', false);
        $response->assertSee('catatanComposer', false);
        $response->assertSee('catatanPinBtn', false);
        $response->assertDontSee('catatanHapusBtn', false);
        $response->assertSee('catatanInput', false);
        $response->assertSee('Kirim');
        $response->assertSee('Ketik Pesan Anda...');
        $response->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
    }

    public function test_pratinjau_author_punya_bar_staf_dan_komentar_baca_saja(): void
    {
        $response = $this->actingAs($this->author())->post('/author/articles/preview', [
            'title' => 'Judul Pratinjau Catatan',
            'content' => '<p>Isi pratinjau.</p>',
            'jenis' => 'berita',
        ]);
        $response->assertStatus(200);
        $response->assertSee('Judul Pratinjau Catatan');
        // Nav hitam staf + Komentar tetap tampil di pratinjau; drawer baca-saja
        // (tanpa composer) karena pos belum tersimpan.
        $response->assertSee('catatanBar', false);
        $response->assertSee('has-catatan-bar', false);
        $response->assertSee('Kembali');
        $response->assertDontSee('Sunting Pos');
        $response->assertSee('Komentar');
        $response->assertSee('catatanBarToggle', false);
        $response->assertSee('catatanDrawer', false);
        $response->assertSee('Catatan pos tersedia setelah berita ini diterbitkan.');
        $response->assertDontSee('catatanComposer', false);
        $response->assertDontSee('navigation-tab', false);
        $response->assertSee('thumbnail-skeleton', false);
        $response->assertSee('Mode Pratinjau');
    }

    public function test_staf_tanpa_jalur_lihat_melihat_tampilan_publik_biasa(): void
    {
        $response = $this->actingAs($this->admin())->get('/satker/utama/' . $this->artikel()->slug);
        $response->assertStatus(200);
        $response->assertSee('navigation-tab', false);
        $response->assertSee('thumbnail-lhkpn-report', false);
        $response->assertSee('tanggapan-section', false);
        $response->assertDontSee('thumbnail-skeleton', false);
        $response->assertDontSee('catatanBar', false);
    }

    public function test_staf_lewat_jalur_lihat_melihat_pratinjau_murni(): void
    {
        $response = $this->actingAs($this->admin())->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertDontSee('navigation-tab', false);
        $response->assertDontSee('berita-navigasi', false);
        $response->assertDontSee('tanggapan-section', false);
        $response->assertSee('thumbnail-skeleton', false);
        $response->assertSee('catatanBar', false);
    }

    public function test_admin_menyimpan_catatan_dengan_tanda(): void
    {
        $article = $this->artikel();
        $teks = strip_tags($article->content);
        $quote = 'vape narkotika senilai Rp 34,9 miliar';
        $start = strpos($teks, $quote);
        $this->assertNotFalse($start);

        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Tolong perbaiki kalimat pembuka paragraf ini.',
            'quote' => $quote,
            'mark_start' => $start,
            'mark_end' => $start + strlen($quote),
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('ok', true);
        $response->assertJsonPath('note.author_label', 'Admin BNNK');
        $response->assertJsonPath('note.quote', $quote);

        $this->assertDatabaseHas('article_notes', [
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Tolong perbaiki kalimat pembuka paragraf ini.',
            'quote' => $quote,
            'mark_start' => $start,
            'mark_end' => $start + strlen($quote),
        ]);
    }

    public function test_admin_menyimpan_catatan_tanpa_tanda(): void
    {
        $article = $this->artikel();

        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Catatan umum tanpa tanda.',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('note.quote', null);
        $response->assertJsonPath('note.mark_start', null);
        $response->assertJsonPath('note.mark_end', null);
    }

    public function test_rentang_tanda_terbalik_ditolak(): void
    {
        $article = $this->artikel();

        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Rentang salah.',
            'quote' => 'abc',
            'mark_start' => 10,
            'mark_end' => 10,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_body_wajib_diisi(): void
    {
        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $this->artikel()->id, [
            'body' => '',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_author_dan_editor_tidak_bisa_menulis_catatan(): void
    {
        $article = $this->artikel();

        $this->actingAs($this->author())->postJson('/catatan-pos/' . $article->id, ['body' => 'Coba author.'])
            ->assertRedirect(route('author.dashboard'));

        $this->actingAs($this->editor())->postJson('/catatan-pos/' . $article->id, ['body' => 'Coba editor.'])
            ->assertRedirect(route('editor.dashboard'));

        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_pengguna_publik_ditolak_menulis_catatan(): void
    {
        $publik = User::where('email', 'freejpgtopng1@gmail.com')->first();

        $this->actingAs($publik)->postJson('/catatan-pos/' . $this->artikel()->id, ['body' => 'Coba publik.'])
            ->assertStatus(403);

        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_guest_ditolak_menulis_catatan(): void
    {
        $this->postJson('/catatan-pos/' . $this->artikel()->id, ['body' => 'Coba guest.'])
            ->assertStatus(401);

        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_catatan_tampil_untuk_staf_dan_tersembunyi_untuk_publik(): void
    {
        $article = $this->artikel();
        $teks = strip_tags($article->content);
        $quote = 'vape narkotika senilai Rp 34,9 miliar';
        $start = strpos($teks, $quote);

        ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Tolong perbaiki kalimat pembuka paragraf ini.',
            'quote' => $quote,
            'mark_start' => $start,
            'mark_end' => $start + strlen($quote),
        ]);

        // Cek halaman publik lebih dulu: actingAs bertahan sepanjang test,
        // jadi permintaan guest harus terjadi sebelum login staf.
        $publik = $this->get($this->urlDetail($article));
        $publik->assertStatus(200);
        $publik->assertDontSee('Tolong perbaiki kalimat pembuka paragraf ini.');
        $publik->assertDontSee('catatanDrawer', false);

        $staf = $this->actingAs($this->author())->get($this->urlDetail($article));
        $staf->assertStatus(200);
        $staf->assertSee('Tolong perbaiki kalimat pembuka paragraf ini.');
        $staf->assertSee('Admin BNNK');
        $staf->assertSee('id="catatanEmpty" hidden', false);
        $staf->assertSee('id="catatanBarCount"', false);

        $this->assertSame(1, ArticleNote::count());
    }

    public function test_admin_menghapus_tanda_tanpa_menghapus_catatan(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan dengan tanda.',
            'quote' => 'vape narkotika',
            'mark_start' => 10,
            'mark_end' => 23,
        ]);

        $response = $this->actingAs($this->admin())
            ->deleteJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/tanda');

        $response->assertStatus(200);
        $response->assertJsonPath('ok', true);

        $this->assertDatabaseHas('article_notes', [
            'id' => $note->id,
            'body' => 'Catatan dengan tanda.',
            'quote' => null,
            'mark_start' => null,
            'mark_end' => null,
        ]);
    }

    public function test_hapus_tanda_ditolak_untuk_non_admin(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan dengan tanda.',
            'quote' => 'vape narkotika',
            'mark_start' => 10,
            'mark_end' => 23,
        ]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/tanda';

        $this->deleteJson($url)->assertStatus(401);

        $publik = User::where('email', 'freejpgtopng1@gmail.com')->first();
        $this->actingAs($publik)->deleteJson($url)->assertStatus(403);

        $this->actingAs($this->author())->deleteJson($url)->assertRedirect(route('author.dashboard'));
        $this->actingAs($this->editor())->deleteJson($url)->assertRedirect(route('editor.dashboard'));

        $this->assertDatabaseHas('article_notes', ['id' => $note->id, 'quote' => 'vape narkotika']);
    }

    public function test_hapus_tanda_milik_artikel_lain_ditolak(): void
    {
        $article = $this->artikel();
        $lain = Article::where('id', '!=', $article->id)->first();
        $note = ArticleNote::create([
            'article_id' => $lain->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan artikel lain.',
            'quote' => 'abc',
            'mark_start' => 0,
            'mark_end' => 3,
        ]);

        $this->actingAs($this->admin())
            ->deleteJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/tanda')
            ->assertStatus(404);

        $this->assertDatabaseHas('article_notes', ['id' => $note->id, 'quote' => 'abc']);
    }

    public function test_admin_menghapus_chat_catatan(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Chat yang akan dihapus.',
            'quote' => 'vape narkotika',
            'mark_start' => 10,
            'mark_end' => 23,
        ]);

        $response = $this->actingAs($this->admin())
            ->deleteJson('/catatan-pos/' . $article->id . '/notes/' . $note->id);

        $response->assertStatus(200);
        $response->assertJsonPath('ok', true);
        $this->assertDatabaseMissing('article_notes', ['id' => $note->id]);
    }

    public function test_hapus_chat_ditolak_untuk_non_admin(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Chat terlindungi.',
        ]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id;

        $this->deleteJson($url)->assertStatus(401);

        $publik = User::where('email', 'freejpgtopng1@gmail.com')->first();
        $this->actingAs($publik)->deleteJson($url)->assertStatus(403);

        $this->actingAs($this->author())->deleteJson($url)->assertRedirect(route('author.dashboard'));
        $this->actingAs($this->editor())->deleteJson($url)->assertRedirect(route('editor.dashboard'));

        $this->assertDatabaseHas('article_notes', ['id' => $note->id]);
    }

    public function test_hapus_chat_milik_artikel_lain_ditolak(): void
    {
        $article = $this->artikel();
        $lain = Article::where('id', '!=', $article->id)->first();
        $note = ArticleNote::create([
            'article_id' => $lain->id,
            'user_id' => $this->admin()->id,
            'body' => 'Chat artikel lain.',
        ]);

        $this->actingAs($this->admin())
            ->deleteJson('/catatan-pos/' . $article->id . '/notes/' . $note->id)
            ->assertStatus(404);

        $this->assertDatabaseHas('article_notes', ['id' => $note->id]);
    }

    public function test_author_mengonfirmasi_revisi_selesai(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Perbaiki kalimat ini.',
            'quote' => 'vape narkotika',
            'mark_start' => 10,
            'mark_end' => 23,
        ]);

        $response = $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai');

        $response->assertStatus(200);
        $response->assertJsonPath('ok', true);
        $response->assertJsonPath('resolved', true);

        $note->refresh();
        $this->assertNotNull($note->resolved_at);
        $this->assertSame($this->author()->id, $note->resolved_by);
    }

    public function test_selesai_bersifat_idempoten(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Perbaiki kalimat ini.',
        ]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';

        $this->actingAs($this->author())->postJson($url)->assertStatus(200);
        $pertama = $note->refresh()->resolved_at;

        $this->actingAs($this->author())->postJson($url)->assertStatus(200);
        $this->assertEquals($pertama, $note->refresh()->resolved_at);
    }

    public function test_selesai_ditolak_untuk_non_author(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan terlindungi.',
        ]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';

        $this->postJson($url)->assertStatus(401);

        $publik = User::where('email', 'freejpgtopng1@gmail.com')->first();
        $this->actingAs($publik)->postJson($url)->assertStatus(403);

        $this->actingAs($this->admin())->postJson($url)->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->editor())->postJson($url)->assertRedirect(route('editor.dashboard'));

        $this->assertNull($note->refresh()->resolved_at);
    }

    public function test_selesai_milik_artikel_lain_ditolak(): void
    {
        $article = $this->artikel();
        $lain = Article::where('id', '!=', $article->id)->first();
        $note = ArticleNote::create([
            'article_id' => $lain->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan artikel lain.',
        ]);

        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertStatus(404);

        $this->assertNull($note->refresh()->resolved_at);
    }

    public function test_payload_catatan_memuat_waktu_dan_status_resolved(): void
    {
        $article = $this->artikel();
        ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan berwaktu.',
            'quote' => 'vape narkotika',
            'mark_start' => 10,
            'mark_end' => 23,
        ]);

        $awal = $this->actingAs($this->author())->get($this->urlDetail($article));
        $awal->assertStatus(200);
        $awal->assertSee('data-peran="author"', false);
        $awal->assertSee('&quot;author_name&quot;:&quot;Admin BNNK&quot;', false);
        $awal->assertSee('&quot;time&quot;:&quot;', false);
        $awal->assertSee('&quot;resolved&quot;:false', false);

        $note = ArticleNote::first();
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertStatus(200);

        $sesudah = $this->actingAs($this->author())->get($this->urlDetail($article));
        $sesudah->assertSee('&quot;resolved&quot;:true', false);

        $admin = $this->actingAs($this->admin())->get($this->urlDetail($article));
        $admin->assertSee('data-peran="admin"', false);
        $admin->assertSee('&quot;resolved&quot;:true', false);
    }

    public function test_badge_catatan_baru_hanya_menghitung_revisi_belum_selesai(): void
    {
        $article = $this->artikel();
        $admin = $this->admin();
        $author = $this->author();
        $assertBadge = function (int $count) use ($article, $admin, $author): void {
            foreach ([
                [$author, 'author.dashboard', 'created_at'],
                [$admin, 'admin.statistik.berita', 'created_at'],
                [$admin, 'admin.statistik.berita', 'author'],
            ] as [$user, $route, $sort]) {
                $response = $this->actingAs($user)->get(route($route, [
                    'search' => $article->title,
                    'tahun' => 0,
                    'sort_by' => $sort,
                ]));
                $response->assertOk();
                $response->assertViewHas('articles', fn ($articles) =>
                    $articles->count() === 1
                    && $articles->first()->id === $article->id
                    && $articles->first()->notes_count === $count
                );
                if ($count === 0) {
                    $response->assertDontSee('class="catatan-baru-badge"', false);
                } else {
                    $response->assertSee('class="catatan-baru-badge"', false);
                    $response->assertSee('<span class="catatan-baru-angka">' . $count . '</span>', false);
                }
            }
        };

        $assertBadge(0);
        $notes = collect();
        foreach (['Perbaiki tanggal.', 'Perbaiki judul.'] as $body) {
            $notes->push(ArticleNote::create([
                'article_id' => $article->id,
                'user_id' => $admin->id,
                'body' => $body,
                'quote' => 'vape narkotika',
                'mark_start' => 10,
                'mark_end' => 23,
            ]));
        }
        $assertBadge(2);

        foreach ($notes as $index => $note) {
            $this->actingAs($author)
                ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
                ->assertOk();
            $assertBadge(1 - $index);
        }
        $this->assertSame(2, $article->notes()->whereNotNull('resolved_at')->count());

        $this->actingAs($admin)->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Catatan baru setelah revisi selesai.',
        ])->assertCreated();
        $assertBadge(1);
        $this->assertSame(3, $article->notes()->count());
    }

    public function test_store_memuat_waktu_dan_resolved(): void
    {
        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $this->artikel()->id, [
            'body' => 'Catatan baru berwaktu.',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('note.resolved', false);
        $response->assertJsonPath('note.author_name', 'Admin BNNK');
        $response->assertJsonStructure(['note' => ['time']]);
        $this->assertNotNull($response->json('note.time'));
    }
}