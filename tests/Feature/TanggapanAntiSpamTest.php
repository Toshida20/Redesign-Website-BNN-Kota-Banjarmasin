<?php

namespace Tests\Feature;

use App\Http\Controllers\BeritaController;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class TanggapanAntiSpamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, AdminSeeder::class, ArticleSeeder::class]);
    }

    protected function buatUserPublik(string $email = 'pembaca@example.test'): User
    {
        $role = Role::firstOrCreate(['name' => 'user']);

        return User::create([
            'role_id' => $role->id,
            'name' => 'Pembaca Uji',
            'email' => $email,
            'password' => bcrypt('rahasia123'),
            'email_verified_at' => now(),
        ]);
    }

    protected function superAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'super_admin']);

        return User::where('role_id', $role->id)->first()
            ?? User::create([
                'role_id' => $role->id,
                'name' => 'Super Admin',
                'email' => 'superadmin@bnnk.go.id',
                'password' => bcrypt('rahasia123'),
                'email_verified_at' => now(),
            ]);
    }

    protected function duaBerita(): array
    {
        return Article::where('status', 'published')
            ->where('jenis', 'berita')
            ->with('categories')
            ->take(2)
            ->get()
            ->all();
    }

    protected function urlTanggapan(Article $article): string
    {
        $satker = BeritaController::satkerFromCategorySlug($article->categories->first()?->slug) ?? 'utama';

        return BeritaController::tanggapanUrl($satker, $article->slug);
    }

    public function test_rate_limit_satu_tanggapan_per_menit_berdasarkan_user_id(): void
    {
        [$berita1, $berita2] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);

        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita1), ['body' => 'Tanggapan pertama yang valid.'])
            ->assertStatus(200)
            ->assertJson(['sukses' => true]);

        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita2), ['body' => 'Tanggapan kedua terlalu cepat.'])
            ->assertStatus(429)
            ->assertJson([
                'sukses' => false,
                'message' => 'Anda baru saja mengirimkan tanggapan. Silakan tunggu beberapa saat sebelum mengirimkan tanggapan berikutnya.',
            ]);
    }

    public function test_batas_dua_tanggapan_per_tiga_hari_pada_berita_yang_sama(): void
    {
        [$berita1] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);

        foreach ([1, 2] as $idx) {
            $c = Comment::create([
                'user_id' => $user->id,
                'article_id' => $berita1->id,
                'body' => 'Tanggapan ke-' . $idx . ' dalam 3 hari.',
                'is_approved' => false,
                'permission_status' => Comment::PERMISSION_PENDING,
            ]);
            $c->forceFill(['created_at' => now()->subHours(24 * $idx)])->save();
        }

        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita1), ['body' => 'Memaksa tanggapan ke-3 pada berita yang sama.'])
            ->assertStatus(429)
            ->assertJson([
                'sukses' => false,
                'message' => 'Anda baru saja mengirimkan tanggapan. Silakan tunggu beberapa saat sebelum mengirimkan tanggapan berikutnya.',
            ]);
    }

    public function test_cooldown_lima_menit_per_berita_tetapi_bebas_di_berita_lain(): void
    {
        [$berita1, $berita2] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);

        $comment = Comment::create([
            'user_id' => $user->id,
            'article_id' => $berita1->id,
            'body' => 'Komentar awal dua menit lalu.',
            'is_approved' => false,
            'permission_status' => Comment::PERMISSION_PENDING,
        ]);
        $comment->forceFill(['created_at' => now()->subMinutes(2)])->save();

        // Berita sama dalam < 5 menit harus ditolak
        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita1), ['body' => 'Komentar lagi di berita sama.'])
            ->assertStatus(429)
            ->assertJson(['sukses' => false]);

        // Berita lain setelah melewati rate limit 1 menit harus diterima
        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita2), ['body' => 'Komentar di berita berbeda.'])
            ->assertStatus(200)
            ->assertJson(['sukses' => true]);
    }

    public function test_tolak_tanggapan_kosong_dan_konten_identik_berulang(): void
    {
        [$berita1, $berita2] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);

        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita1), ['body' => '    '])
            ->assertStatus(422)
            ->assertJson(['sukses' => false]);

        $lama = Comment::create([
            'user_id' => $user->id,
            'article_id' => $berita1->id,
            'body' => 'Konten identik yang sama persis.',
            'is_approved' => false,
            'permission_status' => Comment::PERMISSION_PENDING,
        ]);
        $lama->forceFill(['created_at' => now()->subMinutes(6)])->save();

        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita2), ['body' => 'Konten   identik yang sama persis.'])
            ->assertStatus(422)
            ->assertJson(['sukses' => false]);
    }

    public function test_captcha_adaptif_muncul_saat_aktivitas_mencurigakan_dan_lolos_bila_benar(): void
    {
        [$berita1, $berita2] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);

        // Buat 2 komentar dalam 10 menit terakhir agar aktivitas dianggap cepat/mencurigakan
        foreach ([$berita1, $berita2] as $idx => $art) {
            $c = Comment::create([
                'user_id' => $user->id,
                'article_id' => $art->id,
                'body' => 'Aktivitas cepat nomor ' . ($idx + 1),
                'is_approved' => false,
                'permission_status' => Comment::PERMISSION_PENDING,
            ]);
            $c->forceFill(['created_at' => now()->subMinutes(7 - $idx)])->save();
        }

        $berita3 = Article::where('status', 'published')->whereNotIn('id', [$berita1->id, $berita2->id])->firstOrFail();
        $satker3 = BeritaController::satkerFromCategorySlug($berita3->categories->first()?->slug) ?? 'utama';
        $url3 = BeritaController::tanggapanUrl($satker3, $berita3->slug);

        $resChallenge = $this->actingAs($user)
            ->postJson($url3, ['body' => 'Tanggapan ketiga yang memicu captcha.']);

        $resChallenge->assertStatus(422)
            ->assertJson([
                'sukses' => false,
                'captcha_required' => true,
            ]);

        $answer = session('tanggapan_captcha_answer');
        $this->assertNotEmpty($answer);

        $this->actingAs($user)
            ->postJson($url3, [
                'body' => 'Tanggapan ketiga yang memicu captcha.',
                'captcha_answer' => $answer,
            ])
            ->assertStatus(200)
            ->assertJson(['sukses' => true]);
    }

    public function test_memaksa_kirim_setelah_peringatan_otomatis_membatasi_tiga_hari(): void
    {
        [$berita1, $berita2] = $this->duaBerita();
        $user = $this->buatUserPublik();
        RateLimiter::clear('tanggapan-user:' . $user->id);
        Cache::forget('tanggapan-warned:' . $user->id);
        Cache::forget('tanggapan-blocked:' . $user->id);

        // Percobaan ke-1: kirim tanggapan pertama (sukses)
        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita1), ['body' => 'Komentar pertama normal.'])
            ->assertStatus(200);

        // Percobaan ke-2, ke-3, dan ke-4: hanya muncul pesan coba lagi biasa
        foreach ([2, 3, 4] as $percobaan) {
            $this->actingAs($user)
                ->postJson($this->urlTanggapan($berita2), ['body' => "Percobaan cepat ke-{$percobaan}."])
                ->assertStatus(429)
                ->assertJson([
                    'sukses' => false,
                    'message' => 'Anda baru saja mengirimkan tanggapan. Silakan tunggu beberapa saat sebelum mengirimkan tanggapan berikutnya.',
                ]);
        }
        $this->assertFalse(Cache::has('tanggapan-blocked:' . $user->id));

        // Percobaan ke-5: terdeteksi aktivitas spam & otomatis dibatasi 3 hari
        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita2), ['body' => 'Percobaan ke-5 memaksa kirim.'])
            ->assertStatus(429)
            ->assertJson([
                'sukses' => false,
                'message' => 'Pengiriman tanggapan tidak dapat diproses karena terdeteksi aktivitas spam. Silakan coba kembali beberapa saat lagi.',
            ]);

        $this->assertTrue(Cache::has('tanggapan-blocked:' . $user->id));

        // Walau rate limit 1 menit sudah di-reset, akun tetap terblokir selama 3 hari
        RateLimiter::clear('tanggapan-user:' . $user->id);
        $this->actingAs($user)
            ->postJson($this->urlTanggapan($berita2), ['body' => 'Coba kirim lagi saat diblokir otomatis.'])
            ->assertStatus(429)
            ->assertJson([
                'sukses' => false,
                'message' => 'Pengiriman tanggapan tidak dapat diproses karena terdeteksi aktivitas spam. Silakan coba kembali beberapa saat lagi.',
            ]);
    }
}
