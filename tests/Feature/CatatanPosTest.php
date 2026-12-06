<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CatatanPosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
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

    protected function simpanTanda(Article $article, array $tanda): ArticleNote
    {
        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, $tanda + [
            'body' => 'Perbaiki bagian terpilih.',
        ])->assertCreated()->assertJsonPath('note.mark_active', true)->assertJsonPath('note.resolved', false);

        $note = ArticleNote::findOrFail($response->json('note.id'));
        $response->assertJsonPath('note.mark_target', $note->mark_target)
            ->assertJsonPath('note.mark_image', $note->mark_image)
            ->assertJsonPath('note.quote', $note->quote)
            ->assertJsonPath('note.mark_start', $note->mark_start)
            ->assertJsonPath('note.mark_end', $note->mark_end);

        return $note;
    }

    protected function assertTandaDiPratinjau(ArticleNote $note, bool $aktif): void
    {
        $note->refresh();
        $article = $note->article()->firstOrFail();
        $this->assertSame($aktif, $note->tandaAktif($article));
        $response = $this->actingAs($this->author())
            ->get(route('author.articles.preview.saved', $article))->assertOk();
        $this->assertSame(1, preg_match('/data-notes="([^"]*)"/u', $response->getContent(), $matches));
        $payload = json_decode(html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), true, 512, JSON_THROW_ON_ERROR);
        $item = collect($payload)->firstWhere('id', $note->id);
        $this->assertNotNull($item);
        $this->assertSame($aktif, $item['mark_active']);
        $this->assertSame($note->resolved_at !== null, $item['resolved']);
        $this->assertSame($note->mark_target ?: 'body', $item['mark_target']);
        $this->assertSame($note->mark_image, $item['mark_image']);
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
        $response->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
        $response->assertDontSee('catatan-readonly-note', false);
        $response->assertDontSee('catatanComposer', false);
        $response->assertDontSee('catatanPinBtn', false);
    }

    public function test_editor_melihat_drawer_baca_saja_tanpa_tautan_sunting(): void
    {
        $response = $this->actingAs($this->editor())->get($this->urlDetail($this->artikel()));
        $response->assertStatus(200);
        $response->assertSee('catatanDrawer', false);
        $response->assertSee('data-boleh-menulis="0"', false);
        $response->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
        $response->assertDontSee('catatan-readonly-note', false);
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
        $response->assertDontSee('Catatan pos tersedia setelah berita ini diterbitkan.');
        $response->assertDontSee('Hanya admin yang dapat menambah catatan dan tanda revisi.');
        $response->assertDontSee('catatan-readonly-note', false);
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
        $response->assertJsonPath('note.mark_active', true);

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
        $response->assertJsonPath('note.mark_active', false);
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
        $this->assertTrue($note->tandaAktif($article));
        $article->update(['content' => str_replace($note->quote, 'rokok elektronik ilegal', $article->content)]);
        $this->assertFalse($note->tandaAktif($article->fresh()));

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
        $isiAwal = $article->content;
        $note = $this->simpanTanda($article, [
            'quote' => 'vape narkotika',
            'mark_start' => strpos(strip_tags($isiAwal), 'vape narkotika'),
            'mark_end' => strpos(strip_tags($isiAwal), 'vape narkotika') + strlen('vape narkotika'),
        ]);
        $article->update(['content' => str_replace($note->quote, 'rokok elektronik ilegal', $isiAwal)]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';

        $this->actingAs($this->author())->postJson($url)->assertOk();
        $pertama = $note->refresh()->resolved_at;
        $pelaksana = $note->resolved_by;
        $this->assertNotNull($pertama);

        $this->travel(2)->minutes();
        $article->update(['content' => $isiAwal]);
        $this->assertFalse($note->tandaAktif($article->fresh()));
        $this->actingAs($this->author())->postJson($url)->assertOk()->assertJsonPath('resolved', true);
        $this->assertEquals($pertama, $note->refresh()->resolved_at);
        $this->assertSame($pelaksana, $note->resolved_by);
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
        $awal->assertSee('&quot;mark_active&quot;:true', false);

        $note = ArticleNote::first();
        $article->update(['content' => str_replace($note->quote, 'rokok elektronik ilegal', $article->content)]);
        $this->assertTandaDiPratinjau($note, false);
        $this->assertNull($note->refresh()->resolved_at);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertStatus(200);

        $sesudah = $this->actingAs($this->author())->get($this->urlDetail($article));
        $sesudah->assertSee('&quot;resolved&quot;:true', false);
        $sesudah->assertSee('&quot;mark_active&quot;:false', false);

        $admin = $this->actingAs($this->admin())->get($this->urlDetail($article));
        $admin->assertSee('data-peran="admin"', false);
        $admin->assertSee('&quot;resolved&quot;:true', false);
        $admin->assertSee('&quot;mark_active&quot;:false', false);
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
                    $response->assertDontSee('notification-badge--catatan', false);
                } else {
                    $response->assertSee('notification-badge notification-badge--catatan', false);
                    $response->assertSee('<span class="notification-badge-count">' . $count . '</span>', false);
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
        $article->update(['content' => str_replace('vape narkotika', 'rokok elektronik ilegal', $article->content)]);
        // Hilangnya tanda belum menyelesaikan catatan: badge menunggu konfirmasi author.
        $assertBadge(2);

        foreach ($notes as $index => $note) {
            $this->assertFalse($note->tandaAktif($article->fresh()));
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

    public static function targetTeks(): array
    {
        return [
            'isi dengan pergeseran offset' => ['body', 'Bagian terpilih', [
                'content' => '<p>Paragraf tambahan.</p><p>Bagian terpilih tetap.</p><p>Paragraf lain direvisi.</p>',
                'published_at' => '2026-11-14 08:00:00',
            ], ['content' => '<p>Bagian sudah diperbaiki.</p>']],
            'judul' => ['title', 'Bagian terpilih', [
                'title' => 'Awalan baru: Bagian terpilih tetap.',
                'published_at' => '2026-11-14 08:00:00',
            ], ['title' => 'Judul sudah diperbaiki.']],
            'tanggal tanpa jam' => ['date', '13 November 2026', [
                'published_at' => '2026-11-13 23:59:00',
                'title' => 'Judul lain.',
            ], ['published_at' => '2026-11-14 23:59:00']],
        ];
    }

    #[DataProvider('targetTeks')]
    public function test_tanda_teks_hanya_hilang_setelah_kutipan_pada_target_berubah(
        string $target, string $quote, array $perubahanLain, array $revisi
    ): void {
        $article = $this->artikel();
        $article->update([
            'title' => 'Bagian terpilih tetap.',
            'content' => '<p>Bagian terpilih tetap.</p><p>13 November 2026</p>',
            'published_at' => '2026-11-13 08:00:00',
        ]);
        $note = $this->simpanTanda($article, [
            'quote' => $quote,
            'mark_target' => $target,
            'mark_start' => 0,
            'mark_end' => strlen($quote),
        ]);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';
        $atributAwal = $note->getAttributes();

        $this->assertTandaDiPratinjau($note, true);
        $this->actingAs($this->author())->postJson($url)->assertUnprocessable();
        $this->assertSame($atributAwal, $note->fresh()->getAttributes());

        $article->update($perubahanLain);
        $this->assertTandaDiPratinjau($note, true);
        $this->actingAs($this->author())->postJson($url)->assertUnprocessable();
        $this->assertSame($atributAwal, $note->fresh()->getAttributes());

        $article->update($revisi);
        $this->assertTandaDiPratinjau($note, false);
        $this->assertTrue($note->punyaTanda());
        $this->assertSame($atributAwal, $note->fresh()->getAttributes());
        $this->actingAs($this->author())->postJson($url)->assertOk()->assertJsonPath('resolved', true);
        $this->assertSame($this->author()->id, $note->refresh()->resolved_by);
        $this->assertNotNull($note->resolved_at);
        $this->assertTandaDiPratinjau($note, false);
    }

    public function test_perubahan_format_html_saja_mempertahankan_tanda_teks(): void
    {
        $article = $this->artikel();
        $article->update(['content' => '<p>Bagian terpilih.</p>']);
        $note = $this->simpanTanda($article, [
            'quote' => 'Bagian terpilih', 'mark_start' => 0, 'mark_end' => 14,
        ]);
        $article->update(['content' => '<div><strong>Bagian</strong> <em style="color: red;">terpilih</em>.</div>']);

        $this->assertTandaDiPratinjau($note, true);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertUnprocessable();
        $this->assertNull($note->refresh()->resolved_at);
    }

    public static function teksDom(): array
    {
        return [
            'isi Unicode dan entitas HTML' => ['body', 'content',
                '<p>&#x1D11E; Awal: Caf&eacute;&nbsp;&amp; <strong>“warga”</strong> &#39;aman&#39;.</p>',
                '<div>&#119070; Awal: Caf&#233;&#160;&#38; “warga” &apos;aman&apos;.</div>',
                "\u{1D11E} Awal: ", "Café\u{00A0}& “warga” 'aman'"],
            'judul Unicode dan ampersand' => ['title', 'title',
                'Awal: Café & “warga”.', 'Awal: Café & “warga”.', 'Awal: ', 'Café & “warga”'],
            'entitas literal pada judul di-escape oleh Blade' => ['title', 'title',
                'Awal: Café &amp; warga.', 'Awal: Café &amp; warga.', 'Awal: ', 'Café &amp; warga'],
        ];
    }

    #[DataProvider('teksDom')]
    public function test_pencocokan_kutipan_mengikuti_teks_dom_bukan_byte_atau_markup(
        string $target, string $field, string $awal, string $formatBaru, string $prefix, string $quote
    ): void {
        $article = $this->artikel();
        $article->update([$field => $awal]);
        // Offset Range browser dihitung sebagai unit UTF-16, bukan byte UTF-8.
        $start = strlen(mb_convert_encoding($prefix, 'UTF-16LE', 'UTF-8')) / 2;
        $end = $start + strlen(mb_convert_encoding($quote, 'UTF-16LE', 'UTF-8')) / 2;
        $note = $this->simpanTanda($article, [
            'quote' => $quote, 'mark_target' => $target, 'mark_start' => (int) $start, 'mark_end' => (int) $end,
        ]);
        $this->assertSame($quote, $note->quote);
        $article->update([$field => $formatBaru]);
        $this->assertTandaDiPratinjau($note, true);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';
        $this->actingAs($this->author())->postJson($url)->assertUnprocessable();

        $article->update([$field => 'Teks sudah diperbaiki.']);
        $this->assertTandaDiPratinjau($note, false);
        $this->actingAs($this->author())->postJson($url)->assertOk();
    }

    public function test_tanda_tanggal_draf_memakai_created_at_saat_belum_terbit(): void
    {
        $article = $this->artikel();
        $article->forceFill(['status' => 'draft', 'published_at' => null, 'created_at' => '2026-11-13 08:00:00'])->save();
        $note = $this->simpanTanda($article, [
            'quote' => '13 November 2026', 'mark_target' => 'date', 'mark_start' => 0, 'mark_end' => 16,
        ]);
        $this->assertTandaDiPratinjau($note, true);
        $article->update(['published_at' => '2026-11-14 08:00:00']);
        $this->assertTandaDiPratinjau($note, false);
    }

    public function test_catatan_tanpa_tanda_tidak_bisa_diselesaikan_meski_artikel_berubah(): void
    {
        $article = $this->artikel();
        $response = $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Catatan umum tanpa bagian terpilih.',
        ])->assertCreated()->assertJsonPath('note.mark_active', false);
        $note = ArticleNote::findOrFail($response->json('note.id'));
        $article->update(['content' => '<p>Seluruh isi diganti.</p>', 'title' => 'Judul baru.']);

        $this->assertFalse($note->punyaTanda());
        $this->assertTandaDiPratinjau($note, false);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertUnprocessable();
        $this->assertNull($note->refresh()->resolved_at);
        $this->assertNull($note->resolved_by);
    }

    public function test_catatan_lama_resolved_tanpa_tanda_tetap_idempoten(): void
    {
        $article = $this->artikel();
        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => $this->admin()->id,
            'body' => 'Catatan lama selesai.',
            'resolved_at' => now()->subDay(),
            'resolved_by' => $this->author()->id,
        ]);
        $awal = $note->fresh()->getAttributes();
        $this->assertTandaDiPratinjau($note, false);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')
            ->assertOk()->assertJsonPath('resolved', true);
        $this->assertSame($awal, $note->fresh()->getAttributes());
    }

    public function test_snapshot_gambar_andalan_diambil_server_dan_hanya_penggantian_sumber_menghapus_tanda(): void
    {
        $article = $this->artikel();
        $sumber = 'storage/unggulan/2026/sebelum.jpg';
        $pengganti = 'storage/unggulan/2026/sesudah.jpg';
        $article->update(['jenis' => 'berita', 'featured_image' => '/' . $sumber]);
        $note = $this->simpanTanda($article, [
            'mark_target' => 'image',
            'mark_image' => 'andalan',
            'mark_source' => $pengganti,
            'quote' => 'Kutipan klien diabaikan untuk media.',
            'mark_start' => 0,
            'mark_end' => 10,
        ]);
        $this->assertSame($sumber, ArticleNote::sumberMedia($article->fresh(), 'image', 'andalan'));
        $this->assertSame($sumber, $note->mark_source);
        $this->assertSame('andalan', $note->mark_image);
        $this->assertNull($note->quote);
        $this->assertNull($note->mark_start);
        $this->assertNull($note->mark_end);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';

        $article->update(['title' => 'Judul lain, gambar tetap.', 'content' => '<p>Isi lain.</p>']);
        $this->assertTandaDiPratinjau($note, true);
        $this->actingAs($this->author())->postJson($url)->assertUnprocessable();
        $this->assertNull($note->refresh()->resolved_at);

        $article->update(['featured_image' => $pengganti]);
        $this->assertTandaDiPratinjau($note, false);
        $this->assertSame($sumber, $note->refresh()->mark_source);
        $this->actingAs($this->author())->postJson($url)->assertOk()->assertJsonPath('resolved', true);
        $this->assertTandaDiPratinjau($note, false);
    }

    public function test_key_gambar_default_andalan_pada_foto_memakai_galeri_pertama(): void
    {
        $article = $this->artikel();
        $article->update(['jenis' => 'foto', 'featured_image' => 'storage/unggulan/2026/poster.jpg']);
        $article->images()->delete();
        $foto = $article->images()->create([
            'file_path' => 'storage/galeri/2026/pertama.jpg', 'file_name' => 'pertama.jpg', 'sort_order' => 0,
        ]);
        $andalan = $this->simpanTanda($article, ['mark_target' => 'image']);
        $galeri = $this->simpanTanda($article, ['mark_target' => 'image', 'mark_image' => 'galeri-' . $foto->id]);
        $this->assertSame('andalan', $andalan->mark_image);
        $this->assertSame($foto->file_path, $andalan->mark_source);
        $this->assertSame($foto->file_path, $galeri->mark_source);
        $this->assertSame($foto->file_path, ArticleNote::sumberMedia($article->fresh(), 'image', 'andalan'));

        $article->update(['featured_image' => 'storage/unggulan/2026/poster-baru.jpg']);
        $this->assertTandaDiPratinjau($andalan, true);
        $this->assertTandaDiPratinjau($galeri, true);

        $foto->update(['file_path' => 'storage/galeri/2026/pertama-baru.jpg']);
        foreach ([$andalan, $galeri] as $note) {
            $this->assertTandaDiPratinjau($note, false);
            $this->actingAs($this->author())
                ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')->assertOk();
        }
    }

    public static function perubahanGaleri(): array
    {
        return ['sumber diganti' => [false], 'foto dihapus' => [true]];
    }

    #[DataProvider('perubahanGaleri')]
    public function test_perubahan_galeri_hanya_menghapus_tanda_foto_terpilih(bool $hapus): void
    {
        $article = $this->artikel();
        $article->update(['jenis' => 'foto']);
        $article->images()->delete();
        $foto = $article->images()->create([
            'file_path' => 'storage/galeri/2026/terpilih.jpg', 'file_name' => 'terpilih.jpg', 'sort_order' => 0,
        ]);
        $lain = $article->images()->create([
            'file_path' => 'storage/galeri/2026/tetap.jpg', 'file_name' => 'tetap.jpg', 'sort_order' => 1,
        ]);
        $note = $this->simpanTanda($article, ['mark_target' => 'image', 'mark_image' => 'galeri-' . $foto->id]);
        $noteLain = $this->simpanTanda($article, ['mark_target' => 'image', 'mark_image' => 'galeri-' . $lain->id]);
        $this->assertSame($foto->file_path, $note->mark_source);
        $this->assertSame($lain->file_path, $noteLain->mark_source);
        $this->assertTandaDiPratinjau($note, true);

        if ($hapus) {
            $foto->delete();
        } else {
            $foto->update(['file_path' => 'storage/galeri/2026/pengganti.jpg']);
        }
        $this->assertTandaDiPratinjau($note, false);
        $this->assertSame('storage/galeri/2026/terpilih.jpg', $note->mark_source);
        $this->assertTandaDiPratinjau($noteLain, true);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $noteLain->id . '/selesai')
            ->assertUnprocessable();
        $this->assertNull($noteLain->refresh()->resolved_at);
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')->assertOk();
    }

    public function test_tanda_video_menyimpan_snapshot_dan_bisa_selesai_setelah_video_diganti(): void
    {
        $article = $this->artikel();
        $sumber = 'storage/video/2026/sebelum.mp4';
        $article->update(['jenis' => 'video', 'featured_video' => '/' . $sumber]);
        // Frontend mengirim pending.imageKey sebagai mark_image, termasuk key "video".
        $note = $this->simpanTanda($article, [
            'mark_target' => 'video', 'mark_image' => 'video', 'mark_source' => 'storage/video/2026/palsu.mp4',
        ]);
        $this->assertSame('video', $note->mark_target);
        $this->assertNull($note->mark_image);
        $this->assertNull($note->quote);
        $this->assertNull($note->mark_start);
        $this->assertNull($note->mark_end);
        $this->assertSame($sumber, $note->mark_source);
        $this->assertSame($sumber, ArticleNote::sumberMedia($article->fresh(), 'video'));
        $article->update(['content' => '<p>Uraian video direvisi.</p>', 'featured_image' => 'storage/unggulan/2026/poster.jpg']);
        $this->assertTandaDiPratinjau($note, true);
        $url = '/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai';
        $this->actingAs($this->author())->postJson($url)->assertUnprocessable();

        $article->update(['featured_video' => 'storage/video/2026/sesudah.mp4']);
        $this->assertTandaDiPratinjau($note, false);
        $this->assertSame($sumber, $note->mark_source);
        $this->actingAs($this->author())->postJson($url)->assertOk()->assertJsonPath('resolved', true);
        $this->assertTandaDiPratinjau($note, false);
    }

    public static function mediaTidakValid(): array
    {
        return [
            'key gambar tidak dikenal' => ['image', 'featured', 'berita', null],
            'key galeri bukan angka' => ['image', 'galeri-abc', 'foto', null],
            'galeri tidak ditemukan' => ['image', 'galeri-0', 'foto', null],
            'galeri artikel lain' => ['image', 'asing', 'foto', null],
            'video kosong' => ['video', 'video', 'video', null],
            'video pada jenis berita' => ['video', 'video', 'berita', 'storage/video/2026/ada.mp4'],
            'gambar tertutup video' => ['image', 'andalan', 'video', 'storage/video/2026/ada.mp4'],
        ];
    }

    #[DataProvider('mediaTidakValid')]
    public function test_media_tidak_valid_ditolak_tanpa_membuat_catatan(
        string $target, string $key, string $jenis, ?string $video
    ): void {
        $article = $this->artikel();
        $article->update(['jenis' => $jenis, 'featured_video' => $video]);
        if ($key === 'asing') {
            $lain = Article::whereKeyNot($article->id)->firstOrFail();
            $foto = $lain->images()->create([
                'file_path' => 'storage/galeri/2026/asing.jpg', 'file_name' => 'asing.jpg', 'sort_order' => 0,
            ]);
            $key = 'galeri-' . $foto->id;
        }

        $this->assertNull(ArticleNote::sumberMedia($article->fresh(), $target, $key));
        $this->actingAs($this->admin())->postJson('/catatan-pos/' . $article->id, [
            'body' => 'Sumber klien tidak boleh meloloskan media yang tidak tersedia.',
            'mark_target' => $target,
            'mark_image' => $key,
            'mark_source' => 'storage/galeri/2026/palsu.jpg',
        ])->assertUnprocessable();
        $this->assertDatabaseCount('article_notes', 0);
    }

    public function test_menghapus_tanda_media_juga_menghapus_snapshot_dan_menolak_selesai(): void
    {
        $article = $this->artikel();
        $note = $this->simpanTanda($article, ['mark_target' => 'image', 'mark_image' => 'andalan']);
        $this->assertNotNull($note->mark_source);
        $this->actingAs($this->admin())
            ->deleteJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/tanda')->assertOk();

        $this->assertDatabaseHas('article_notes', [
            'id' => $note->id, 'mark_target' => 'body', 'mark_image' => null, 'mark_source' => null,
            'quote' => null, 'mark_start' => null, 'mark_end' => null,
        ]);
        $this->assertTandaDiPratinjau($note, false);
        $this->assertFalse($note->punyaTanda());
        $this->actingAs($this->author())
            ->postJson('/catatan-pos/' . $article->id . '/notes/' . $note->id . '/selesai')->assertUnprocessable();
    }

    public function test_migrasi_mark_source_backfill_catatan_gambar_lama_di_sqlite_memory(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $article = $this->artikel();
        $article->update(['jenis' => 'berita', 'featured_image' => '/storage/unggulan/2026/warisan.jpg']);
        $foto = $article->images()->create([
            'file_path' => '/storage/galeri/2026/warisan.jpg', 'file_name' => 'warisan.jpg', 'sort_order' => 0,
        ]);
        $cases = [
            [['mark_target' => 'image', 'mark_image' => 'andalan'], 'storage/unggulan/2026/warisan.jpg'],
            [['mark_target' => 'image', 'mark_image' => null], 'storage/unggulan/2026/warisan.jpg'],
            [['mark_target' => 'image', 'mark_image' => 'galeri-' . $foto->id], 'storage/galeri/2026/warisan.jpg'],
            [['mark_target' => 'image', 'mark_image' => 'galeri-0'], null],
            [['mark_target' => 'image', 'mark_image' => 'andalan',
                'resolved_at' => now()->subDay(), 'resolved_by' => $this->author()->id], 'storage/unggulan/2026/warisan.jpg'],
            [['mark_target' => 'body', 'quote' => 'vape narkotika', 'mark_start' => 10, 'mark_end' => 23], null],
            [['mark_target' => 'body'], null],
        ];
        $notes = [];
        foreach ($cases as [$data, $source]) {
            $note = ArticleNote::create($data + [
                'article_id' => $article->id, 'user_id' => $this->admin()->id, 'body' => 'Catatan warisan.',
            ])->fresh();
            $notes[] = [$note->id, $note->getAttributes(), $source];
        }
        // Jalankan hanya migrasi kolom ini pada koneksi RefreshDatabase yang sudah dipastikan in-memory.
        $migration = require database_path('migrations/2026_11_13_000000_add_mark_source_to_article_notes_table.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('article_notes', 'mark_source'));
        $migration->up();
        $this->assertTrue(Schema::hasColumn('article_notes', 'mark_source'));

        foreach ($notes as [$id, $before, $source]) {
            $note = ArticleNote::findOrFail($id);
            $this->assertSame($source, $note->mark_source);
            $after = $note->getAttributes();
            unset($before['mark_source'], $after['mark_source']);
            $this->assertEquals($before, $after, 'Backfill tidak boleh mengubah isi atau status catatan.');
            if ($note->mark_target === 'image') {
                $this->assertSame($source !== null && $note->resolved_at === null, $note->tandaAktif($article->fresh()));
            }
        }
        $this->assertDatabaseCount('article_notes', count($cases));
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