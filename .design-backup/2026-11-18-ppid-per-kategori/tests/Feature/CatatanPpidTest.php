<?php

namespace Tests\Feature;

use App\Models\PpidCategory;
use App\Models\PpidNote;
use App\Models\PpidReport;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\PpidSeeder;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CatatanPpidTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        // Fail before migrations, rather than ever refreshing a development database.
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed([RoleSeeder::class, AdminSeeder::class, PpidSeeder::class]);
    }

    private function staf(string $role): User
    {
        return User::where('email', $role . '@bnnk.go.id')->firstOrFail();
    }

    private function masukSebagai(string $role): void
    {
        if ($role === 'guest') {
            return;
        }

        $user = $role === 'user'
            ? User::factory()->create([
                'role_id' => Role::where('name', 'user')->firstOrFail()->id,
                'is_active' => true,
            ])
            : $this->staf($role);

        $this->actingAs($user);
    }

    private function kategori(string $slug = 'peraturan'): PpidCategory
    {
        return PpidCategory::where('slug', $slug)->firstOrFail();
    }

    private function postingan(array $attributes = []): PpidReport
    {
        return PpidReport::create(array_merge([
            'user_id' => $this->staf('author')->id,
            'ppid_category_id' => $this->kategori()->id,
            'title' => 'Dokumen PPID untuk revisi',
            'slug' => 'dokumen-ppid-' . (PpidReport::count() + 1),
            'content' => '<p>Teks lama &amp; lengkap.</p>',
            'status' => 'published',
            'published_at' => '2026-11-10 09:00:00',
            'views_count' => 0,
        ], $attributes))->fresh();
    }

    private function catatan(PpidReport $report, array $attributes = []): PpidNote
    {
        return $report->notes()->create(array_merge([
            'user_id' => $this->staf('admin')->id,
            'body' => 'Perbaiki "teks" & periksa kembali.',
            'quote' => 'Teks lama',
            'mark_start' => 0,
            'mark_end' => 9,
            'mark_target' => 'body',
        ], $attributes))->fresh();
    }

    private function dom(TestResponse $response): DOMXPath
    {
        // Assertions on counts/attributes avoid dumping an entire HTML page on failure.
        $this->assertSame(200, $response->status(), 'Halaman PPID harus berhasil dirender.');
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            $this->assertTrue($document->loadHTML(
                '<?xml encoding="UTF-8">' . $response->getContent(), LIBXML_NONET
            ));
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }

    private function assertNodes(int $expected, DOMXPath $dom, string $query): void
    {
        $this->assertSame($expected, $dom->query($query)->length, $query);
    }

    private function drawer(DOMXPath $dom): DOMElement
    {
        $this->assertNodes(1, $dom, '//*[@id="catatanDrawer"]');

        return $dom->query('//*[@id="catatanDrawer"]')->item(0);
    }

    private function payloadCatatan(DOMXPath $dom): array
    {
        return json_decode($this->drawer($dom)->getAttribute('data-notes'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function assertTampilanPetugas(DOMXPath $dom, string $role, bool $canWrite): void
    {
        $this->assertNodes(0, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " navigation-tab ")]');
        $this->assertNodes(0, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " profil-header ")]');
        $this->assertNodes(0, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " hero-line-long ")]');
        $this->assertNodes(1, $dom, '//*[@id="catatanBar"]');
        $this->assertNodes(1, $dom, '//*[@id="catatanBarToggle"]');
        $this->assertSame($role, $this->drawer($dom)->getAttribute('data-peran'));
        $this->assertSame($canWrite ? '1' : '0', $this->drawer($dom)->getAttribute('data-boleh-menulis'));
        $this->assertNodes($canWrite ? 1 : 0, $dom, '//*[@id="catatanComposer"]');
        $this->assertNodes($canWrite ? 1 : 0, $dom, '//*[@id="catatanPinBtn"]');
    }

    private function assertPanelAktif(DOMXPath $dom, string $slug): void
    {
        $this->assertNodes(1, $dom, '//section[@id="' . $slug . '" and @aria-hidden="false" and not(@hidden)'
            . ' and contains(concat(" ", normalize-space(@class), " "), " active ")]');
        $this->assertNodes(1, $dom, '//button[@data-target="' . $slug . '" and @aria-selected="true"'
            . ' and contains(concat(" ", normalize-space(@class), " "), " active ")]');
        $this->assertNodes(1, $dom, '//section[contains(concat(" ", normalize-space(@class), " "), " profil-panel ")'
            . ' and @aria-hidden="false"]');
    }

    private function assertDitolak(TestResponse $response, string $role, bool $json = true): void
    {
        if ($role === 'guest' && !$json) {
            $response->assertRedirect(route('masuk'));
        } elseif ($role === 'guest' || $role === 'user') {
            $this->assertSame($role === 'guest' ? 401 : 403, $response->status());
        } else {
            $response->assertRedirect(route($role . '.dashboard'));
        }
    }

    public function test_admin_menyimpan_catatan_umum_tanpa_mengubah_postingan(): void
    {
        $report = $this->postingan();
        $other = $this->postingan();
        $before = $report->getAttributes();
        $admin = $this->staf('admin');

        $response = $this->actingAs($admin)->postJson(route('catatan-ppid.store', $report), [
            'body' => 'Catatan umum untuk PPID.',
            // The URL and authenticated user, not client-supplied ownership, are authoritative.
            'ppid_report_id' => $other->id,
            'user_id' => $this->staf('author')->id,
            'resolved_at' => '2026-11-18 10:00:00',
            'resolved_by' => $admin->id,
        ])->assertCreated()->assertJson([
            'ok' => true,
            'note' => [
                'body' => 'Catatan umum untuk PPID.',
                'quote' => null,
                'mark_start' => null,
                'mark_end' => null,
                'mark_target' => 'body',
                'mark_image' => null,
                'mark_active' => false,
                'resolved' => false,
                'author_name' => $admin->name,
            ],
        ]);

        $note = PpidNote::sole();
        $this->assertSame($note->id, $response->json('note.id'));
        $this->assertSame($report->id, $note->ppid_report_id);
        $this->assertSame($admin->id, $note->user_id);
        $this->assertNull($note->resolved_at);
        $this->assertNull($note->resolved_by);
        $this->assertFalse($note->punyaTanda());
        $this->assertSame(0, $other->notes()->count());
        $this->assertSame($before, $report->fresh()->getAttributes());
    }

    public static function targetIsi(): array
    {
        return ['default' => [[]], 'null' => [['mark_target' => null]], 'body' => [['mark_target' => 'body']]];
    }

    #[DataProvider('targetIsi')]
    public function test_admin_menyimpan_tanda_isi_dengan_target_body_saja(array $target): void
    {
        $report = $this->postingan(['content' => '<p>Teks <em>lama</em> &amp; lengkap.</p>']);
        $payload = $target + [
            'body' => 'Periksa kutipan ini.',
            'quote' => 'Teks lama & lengkap',
            'mark_start' => 0,
            'mark_end' => 19,
        ];

        $response = $this->actingAs($this->staf('admin'))
            ->postJson(route('catatan-ppid.store', $report), $payload)
            ->assertCreated()->assertJsonPath('ok', true)
            ->assertJsonPath('note.mark_target', 'body')
            ->assertJsonPath('note.mark_image', null)
            ->assertJsonPath('note.mark_active', true)
            ->assertJsonPath('note.resolved', false);

        $note = PpidNote::findOrFail($response->json('note.id'));
        foreach (['body', 'quote', 'mark_start', 'mark_end'] as $field) {
            $this->assertSame($payload[$field], $note->$field);
            $response->assertJsonPath('note.' . $field, $payload[$field]);
        }
        $this->assertSame('body', $note->mark_target);
        $this->assertTrue($note->tandaAktif($report));
        $this->assertSame([$note->id], $report->notes()->pluck('id')->all());
    }

    public function test_batas_panjang_catatan_dan_kutipan_diterima(): void
    {
        $quote = str_repeat('a', 1000);
        $report = $this->postingan(['content' => '<p>' . $quote . '</p>']);
        $this->actingAs($this->staf('admin'))->postJson(route('catatan-ppid.store', $report), [
            'body' => str_repeat('b', 2000),
            'quote' => $quote,
            'mark_start' => 0,
            'mark_end' => 1000,
        ])->assertCreated()->assertJsonPath('note.mark_active', true);
        $this->assertDatabaseCount('ppid_notes', 1);
    }

    public static function catatanTidakValid(): array
    {
        return [
            'body missing' => [['body' => null], ['body']],
            'body empty' => [['body' => ''], ['body']],
            'body whitespace' => [['body' => '   '], ['body']],
            'body not string' => [['body' => ['text']], ['body']],
            'body too long' => [['body' => str_repeat('a', 2001)], ['body']],
            'quote too long' => [['quote' => str_repeat('a', 1001), 'mark_start' => 0, 'mark_end' => 1001], ['quote']],
            'quote only' => [['quote' => 'Teks lama'], ['mark_start', 'mark_end']],
            'start only' => [['mark_start' => 0], ['quote', 'mark_end']],
            'end only' => [['mark_end' => 9], ['quote', 'mark_start']],
            'missing quote' => [['mark_start' => 0, 'mark_end' => 9], ['quote']],
            'missing start' => [['quote' => 'Teks lama', 'mark_end' => 9], ['mark_start']],
            'missing end' => [['quote' => 'Teks lama', 'mark_start' => 0], ['mark_end']],
            'empty quote' => [['quote' => '', 'mark_start' => 0, 'mark_end' => 9], ['quote']],
            'negative start' => [['quote' => 'Teks lama', 'mark_start' => -1, 'mark_end' => 9], ['mark_start']],
            'negative end' => [['quote' => 'Teks lama', 'mark_start' => 0, 'mark_end' => -1], ['mark_end']],
            'zero end' => [['quote' => 'Teks lama', 'mark_start' => 0, 'mark_end' => 0], ['mark_end']],
            'fractional start' => [['quote' => 'Teks lama', 'mark_start' => 0.5, 'mark_end' => 9], ['mark_start']],
            'noninteger end' => [['quote' => 'Teks lama', 'mark_start' => 0, 'mark_end' => 'end'], ['mark_end']],
            'equal range' => [['quote' => 'Teks lama', 'mark_start' => 9, 'mark_end' => 9], []],
            'reversed range' => [['quote' => 'Teks lama', 'mark_start' => 10, 'mark_end' => 9], []],
            'image target' => [['mark_target' => 'image'], ['mark_target']],
            'poster target' => [['mark_target' => 'poster'], ['mark_target']],
            'thumbnail target' => [['mark_target' => 'thumbnail'], ['mark_target']],
            'gallery target' => [['mark_target' => 'gallery'], ['mark_target']],
            'document target' => [['mark_target' => 'document'], ['mark_target']],
            'title target' => [['mark_target' => 'title'], ['mark_target']],
        ];
    }

    #[DataProvider('catatanTidakValid')]
    public function test_catatan_tidak_valid_ditolak_tanpa_menyimpan(array $invalid, array $errors): void
    {
        $report = $this->postingan();
        $before = $report->getAttributes();
        $response = $this->actingAs($this->staf('admin'))
            ->postJson(route('catatan-ppid.store', $report), $invalid + ['body' => 'Perbaiki isi.'])
            ->assertUnprocessable();
        if ($errors !== []) {
            $response->assertJsonValidationErrors($errors);
        } else {
            $response->assertJsonPath('message', 'Rentang tanda tidak valid.');
        }
        $this->assertDatabaseCount('ppid_notes', 0);
        $this->assertSame($before, $report->fresh()->getAttributes());
    }

    public static function bukanAdmin(): array
    {
        return [['guest'], ['user'], ['editor'], ['author']];
    }

    #[DataProvider('bukanAdmin')]
    public function test_hanya_admin_boleh_menulis_dan_menghapus_catatan(string $role): void
    {
        $report = $this->postingan();
        $note = $this->catatan($report);
        $before = $note->getAttributes();
        $this->masukSebagai($role);

        $this->assertDitolak($this->postJson(route('catatan-ppid.store', $report), ['body' => 'Tidak boleh.']), $role);
        $this->assertDitolak($this->deleteJson(route('catatan-ppid.destroy', [$report, $note])), $role);
        $this->assertDatabaseCount('ppid_notes', 1);
        $this->assertSame($before, $note->fresh()->getAttributes());
    }

    public static function bukanAuthor(): array
    {
        return [['guest'], ['user'], ['editor'], ['admin']];
    }

    #[DataProvider('bukanAuthor')]
    public function test_hanya_author_boleh_menyelesaikan_catatan(string $role): void
    {
        $report = $this->postingan(['content' => '<p>Bagian sudah diperbaiki.</p>']);
        $note = $this->catatan($report);
        $before = $note->getAttributes();
        $this->masukSebagai($role);

        $this->assertDitolak($this->postJson(route('catatan-ppid.selesai', [$report, $note])), $role);
        $this->assertSame($before, $note->fresh()->getAttributes());
    }

    public static function mutasiDenganInduk(): array
    {
        return ['delete' => ['admin', 'destroy'], 'resolve' => ['author', 'selesai']];
    }

    #[DataProvider('mutasiDenganInduk')]
    public function test_catatan_laporan_lain_tidak_boleh_dihapus_atau_diselesaikan(string $role, string $action): void
    {
        $report = $this->postingan(['content' => '<p>Sudah diperbaiki.</p>']);
        $other = $this->postingan(['content' => '<p>Sudah diperbaiki juga.</p>']);
        $note = $this->catatan($report);
        $before = $note->getAttributes();
        $this->actingAs($this->staf($role));
        $url = route('catatan-ppid.' . $action, [$other, $note]);

        ($action === 'destroy' ? $this->deleteJson($url) : $this->postJson($url))->assertNotFound();
        $this->assertSame($before, $note->fresh()->getAttributes());
        $this->assertDatabaseCount('ppid_reports', 2);
    }

    public function test_author_harus_mengubah_bagian_bertanda_sebelum_selesai_dan_selesai_idempoten(): void
    {
        $report = $this->postingan();
        $note = $this->catatan($report);
        $url = route('catatan-ppid.selesai', [$report, $note]);
        $this->actingAs($this->staf('author'))->postJson($url)->assertUnprocessable();
        $this->assertNull($note->fresh()->resolved_at);

        // Moving/formatting the quote or changing unrelated text does not resolve it.
        $report->update([
            'title' => 'Judul baru saja',
            'content' => '<p>Paragraf tambahan.</p><p>Teks <strong>lama</strong> &amp; lengkap.</p>',
        ]);
        $this->postJson($url)->assertUnprocessable();
        $this->assertNull($note->fresh()->resolved_at);
        $this->assertNull($note->fresh()->resolved_by);

        $newContent = '<p>Bagian yang dikoreksi sudah benar.</p>';
        $this->put(route('author.ppid.update', $report), [
            'content' => $newContent,
            'ppid_category_id' => $report->ppid_category_id,
            'action' => 'publish',
        ])->assertRedirect(route('author.ppid.index'))->assertSessionHasNoErrors();
        $this->assertNull($note->fresh()->resolved_at, 'Menyunting isi tidak otomatis menyelesaikan catatan.');
        $pending = $this->payloadCatatan($this->dom($this->get(route('author.ppid.preview.saved', $report))));
        $this->assertFalse($pending[0]['mark_active']);
        $this->assertFalse($pending[0]['resolved']);

        $this->postJson($url)->assertOk()->assertExactJson(['ok' => true, 'resolved' => true]);
        $note->refresh();
        $this->assertNotNull($note->resolved_at);
        $this->assertSame($this->staf('author')->id, $note->resolved_by);
        $resolved = $note->getAttributes();
        $this->assertSame($newContent, $report->fresh()->content);

        // A second author is allowed by role, but must not overwrite the first resolver.
        $this->travel(5)->minutes();
        try {
            $this->actingAs(User::where('email', 'authorbnnk1@gmail.com')->firstOrFail())
                ->postJson($url)->assertOk()->assertExactJson(['ok' => true, 'resolved' => true]);
            $this->assertSame($resolved, $note->fresh()->getAttributes());
            $payload = $this->payloadCatatan($this->dom($this->get(route('author.ppid.preview.saved', $report))));
            $this->assertTrue($payload[0]['resolved']);
            $this->assertFalse($payload[0]['mark_active']);
        } finally {
            $this->travelBack();
        }
    }

    public function test_catatan_tanpa_tanda_tidak_bisa_diselesaikan_meski_isi_berubah(): void
    {
        $report = $this->postingan();
        $note = $this->catatan($report, ['quote' => null, 'mark_start' => null, 'mark_end' => null]);
        $report->update(['content' => '<p>Seluruh isi diganti.</p>']);
        $this->actingAs($this->staf('author'))
            ->postJson(route('catatan-ppid.selesai', [$report, $note]))->assertUnprocessable();
        $this->assertNull($note->fresh()->resolved_at);
        $this->assertNull($note->fresh()->resolved_by);
    }

    public function test_admin_menghapus_catatan_tanpa_mengubah_isi_atau_catatan_lain(): void
    {
        $report = $this->postingan();
        $note = $this->catatan($report, [
            'user_id' => User::where('email', 'adminbnnk@gmail.com')->firstOrFail()->id,
        ]);
        $remaining = $this->catatan($report, ['body' => 'Catatan yang harus dipertahankan.']);
        $before = $report->getAttributes();
        $remainingBefore = $remaining->getAttributes();

        $this->actingAs($this->staf('admin'))->deleteJson(route('catatan-ppid.destroy', [$report, $note]))
            ->assertOk()->assertExactJson(['ok' => true]);
        $this->assertDatabaseMissing('ppid_notes', ['id' => $note->id]);
        $this->assertSame($before, $report->fresh()->getAttributes());
        $this->assertSame($remainingBefore, $remaining->fresh()->getAttributes());
    }

    public static function peranPetugas(): array
    {
        return [['admin'], ['editor'], ['author']];
    }

    #[DataProvider('peranPetugas')]
    public function test_lihat_petugas_hanya_memuat_satu_laporan_dan_catatannya(string $role): void
    {
        $report = $this->postingan(['status' => 'draft', 'content' => '<p>Isi laporan terpilih.</p>']);
        $note = $this->catatan($report);
        $other = $this->postingan(['content' => '<p>Isi laporan lain satu kategori.</p>']);
        $this->catatan($other, ['body' => 'Catatan rahasia laporan lain.']);
        $differentCategory = $this->postingan([
            'ppid_category_id' => $this->kategori('renja-rkt')->id,
            'content' => '<p>Isi laporan kategori lain.</p>',
        ]);
        $this->catatan($differentCategory);
        $before = $report->getAttributes();

        $response = $this->actingAs($this->staf($role))->get(route('ppid.lihat', $report));
        $dom = $this->dom($response);
        $response->assertViewHas('modeLihat', true);
        $this->assertSame($report->id, $response->viewData('report')->id);
        $this->assertSame([$note->id], $response->viewData('catatanPos')->modelKeys());
        $this->assertTampilanPetugas($dom, $role, $role === 'admin');
        $this->assertSame(route('catatan-ppid.store', $report), $this->drawer($dom)->getAttribute('data-store-url'));
        $this->assertSame([$note->id], array_column($this->payloadCatatan($dom), 'id'));
        $this->assertNodes(1, $dom, '//*[@data-catatan-body]');
        $this->assertTrue(str_contains($response->getContent(), 'Isi laporan terpilih.'));
        $this->assertFalse(str_contains($response->getContent(), 'Isi laporan lain satu kategori.'));
        $this->assertFalse(str_contains($response->getContent(), 'Isi laporan kategori lain.'));
        $this->assertSame($before, $report->fresh()->getAttributes());
    }

    public static function bukanPetugas(): array
    {
        return [['guest'], ['user']];
    }

    #[DataProvider('bukanPetugas')]
    public function test_guest_dan_publik_tidak_boleh_membuka_lihat(string $role): void
    {
        $report = $this->postingan();
        $this->catatan($report);
        $this->masukSebagai($role);
        $response = $this->get(route('ppid.lihat', $report));
        if ($role === 'guest') {
            // This route uses auth before role, unlike the role-only author routes.
            $response->assertRedirect(route('login'));
        } else {
            $this->assertDitolak($response, $role, false);
        }
    }

    #[DataProvider('bukanAuthor')]
    public function test_pratinjau_author_tidak_terbuka_untuk_peran_lain(string $role): void
    {
        $report = $this->postingan();
        $this->masukSebagai($role);
        $this->assertDitolak($this->get(route('author.ppid.preview.saved', $report)), $role, false);
        $this->assertDitolak($this->post(route('author.ppid.preview'), [
            'content' => '<p>Pratinjau yang dilarang.</p>',
            'ppid_category_id' => $report->ppid_category_id,
        ]), $role, false);
        $this->assertDatabaseCount('ppid_reports', 1);
    }

    public function test_pratinjau_tersimpan_baca_saja_dan_catatan_terisolasi_per_laporan(): void
    {
        $first = $this->postingan();
        $second = $this->postingan(['content' => '<p>Laporan kedua.</p>']);
        $firstNote = $this->catatan($first);
        $secondNote = $this->catatan($second, ['body' => 'Hanya untuk laporan kedua.']);
        $this->actingAs($this->staf('author'));

        foreach ([[$first, $firstNote], [$second, $secondNote]] as [$report, $note]) {
            $response = $this->get(route('author.ppid.preview.saved', $report));
            $dom = $this->dom($response);
            $response->assertViewHas('pratinjau', true);
            $this->assertTampilanPetugas($dom, 'author', false);
            $this->assertSame([$note->id], $response->viewData('catatanPos')->modelKeys());
            $payload = $this->payloadCatatan($dom);
            $this->assertSame([$note->id], array_column($payload, 'id'));
            $this->assertSame($note->body, $payload[0]['body']);
            $this->assertSame('body', $payload[0]['mark_target']);
            $this->assertNull($payload[0]['mark_image']);
            $this->assertNodes(1, $dom, '//*[@data-catatan-body]');
        }
        $this->assertDatabaseCount('ppid_notes', 2);
    }

    public function test_pratinjau_belum_tersimpan_catatan_kosong_tanpa_url_simpan_atau_perubahan_database(): void
    {
        $report = $this->postingan();
        $note = $this->catatan($report);
        $before = $report->getAttributes();
        $noteBefore = $note->getAttributes();
        $response = $this->actingAs($this->staf('author'))->post(route('author.ppid.preview'), [
            'content' => '<p>Isi pratinjau sementara.</p>',
            'ppid_category_id' => $this->kategori('infografis-triwulan')->id,
            // An unsaved preview cannot borrow a saved report's notes or store URL.
            'id' => $report->id,
            'ppid_report_id' => $report->id,
            'body' => 'Jangan simpan catatan ini.',
        ]);
        $dom = $this->dom($response);
        $this->assertTampilanPetugas($dom, 'author', false);
        $this->assertFalse($response->viewData('report')->exists);
        $this->assertTrue($response->viewData('catatanPos')->isEmpty());
        $this->assertSame([], $this->payloadCatatan($dom));
        $this->assertSame('', $this->drawer($dom)->getAttribute('data-store-url'));
        $this->assertNodes(1, $dom, '//*[@id="catatanEmpty" and not(@hidden)]');
        $this->assertNodes(1, $dom, '//*[@data-catatan-body]');
        $this->assertTrue(str_contains($response->getContent(), 'Isi pratinjau sementara.'));
        $this->assertDatabaseCount('ppid_reports', 1);
        $this->assertDatabaseCount('ppid_notes', 1);
        $this->assertSame($before, $report->fresh()->getAttributes());
        $this->assertSame($noteBefore, $note->fresh()->getAttributes());
    }

    public static function semuaPeran(): array
    {
        return [['guest'], ['user'], ['admin'], ['editor'], ['author']];
    }

    #[DataProvider('semuaPeran')]
    public function test_halaman_publik_mengabaikan_lihat_dan_tidak_membocorkan_catatan_bahkan_ke_staf(string $role): void
    {
        $report = $this->postingan(['content' => '<p>Dokumen publik pertama.</p>']);
        $this->catatan($report, ['body' => 'Catatan internal tidak untuk publik.']);
        $this->postingan(['content' => '<p>Dokumen publik kedua.</p>']);
        $this->postingan(['status' => 'draft', 'content' => '<p>Dokumen draf rahasia.</p>']);
        $this->masukSebagai($role);

        foreach ([[], ['lihat' => 1]] as $query) {
            $response = $this->get(route('ppid', $query));
            $dom = $this->dom($response);
            $this->assertNodes(1, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " navigation-tab ")]');
            $this->assertNodes(1, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " profil-header ")]');
            $this->assertNodes(1, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " hero-line-long ")]');
            $this->assertNodes(0, $dom, '//*[@id="catatanBar" or @id="catatanDrawer" or @data-notes or @data-catatan-body]');
            $this->assertNodes(2, $dom, '//*[contains(concat(" ", normalize-space(@class), " "), " ppid-post ")]');
            $this->assertFalse(str_contains($response->getContent(), 'Catatan internal tidak untuk publik.'));
            $this->assertFalse(str_contains($response->getContent(), 'Dokumen draf rahasia.'));
            $this->assertTrue(str_contains($response->getContent(), 'Dokumen publik pertama.'));
            $this->assertTrue(str_contains($response->getContent(), 'Dokumen publik kedua.'));
            $this->assertPanelAktif($dom, 'peraturan');
        }
    }

    public static function modePratinjau(): array
    {
        return ['staff view' => ['lihat'], 'saved preview' => ['saved'], 'unsaved preview' => ['unsaved']];
    }

    private function pratinjau(string $mode, PpidReport $report): TestResponse
    {
        $this->actingAs($this->staf($mode === 'lihat' ? 'admin' : 'author'));

        return match ($mode) {
            'lihat' => $this->get(route('ppid.lihat', $report)),
            'saved' => $this->get(route('author.ppid.preview.saved', $report)),
            'unsaved' => $this->post(route('author.ppid.preview'), [
                'content' => $report->content,
                'ppid_category_id' => $report->ppid_category_id,
            ]),
        };
    }

    #[DataProvider('modePratinjau')]
    public function test_infografis_triwulan_otomatis_aktif_di_halaman_menu_ketiga(string $mode): void
    {
        $report = $this->postingan(['ppid_category_id' => $this->kategori('infografis-triwulan')->id]);
        $dom = $this->dom($this->pratinjau($mode, $report));
        $this->assertPanelAktif($dom, 'infografis-triwulan');
        // The browser activates the sidebar page containing this server-selected button.
        $this->assertNodes(1, $dom, '//*[@data-page="3"]//button[@data-target="infografis-triwulan" and @aria-selected="true"]');
        $this->assertNodes(1, $dom, '//section[@id="peraturan" and @aria-hidden="true" and @hidden]');
        $this->assertNodes(1, $dom, '//section[@id="infografis-triwulan"]//*[@data-catatan-body]');
        $this->assertNodes(1, $dom, '//*[@data-catatan-body]');
    }

    #[DataProvider('modePratinjau')]
    public function test_kategori_null_tetap_merender_pratinjau_dan_drawer_tanpa_error(string $mode): void
    {
        $report = $this->postingan(['ppid_category_id' => null, 'status' => 'draft']);
        $note = $this->catatan($report);
        $dom = $this->dom($this->pratinjau($mode, $report));
        $this->assertTampilanPetugas($dom, $mode === 'lihat' ? 'admin' : 'author', $mode === 'lihat');
        $this->assertPanelAktif($dom, 'peraturan');
        $this->assertSame($mode === 'unsaved' ? [] : [$note->id], array_column($this->payloadCatatan($dom), 'id'));
        $this->assertNull($report->fresh()->ppid_category_id);
        $this->assertDatabaseCount('ppid_reports', 1);
        $this->assertDatabaseCount('ppid_notes', 1);
    }
}
