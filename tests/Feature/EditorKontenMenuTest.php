<?php

namespace Tests\Feature;

use App\Models\BnnLeader;
use App\Models\OrganizationMember;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorKontenMenuTest extends TestCase
{
    use RefreshDatabase;

    protected $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $roleEditor = Role::firstOrCreate(['name' => 'editor']);
        $this->editor = User::factory()->create([
            'role_id' => $roleEditor->id,
            'is_active' => true,
        ]);

        // Seed organization members
        (new \Database\Seeders\OrganizationMemberSeeder())->run();
    }

    public function test_sidebar_editor_menampilkan_menu_pengaturan_navigasi_dan_pengaturan_menu(): void
    {
        $response = $this->actingAs($this->editor)->get(route('editor.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Navigasi');
        $response->assertSee('icon_pengaturan_navigasi.png');
        $response->assertSee('Pengaturan Menu');
        $response->assertSee('icon-preferences.png');
    }

    public function test_halaman_pengaturan_konten_menu_dapat_diakses_editor(): void
    {
        $response = $this->actingAs($this->editor)->get(route('editor.konten-menu.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Menu');
        $response->assertSee('beranda-section-title');
        $response->assertSee('Pengaturan Struktur Organisasi');
        $response->assertSee('Preview');
        $response->assertSee('Atur Ulang Gambar');
        $response->assertSee('Edit Data Informasi');
    }

    public function test_filter_submenu_satker_dan_kepala_bnnk(): void
    {
        // Filter ke Satuan Kerja Kasubbag Umum
        $responseSatker = $this->actingAs($this->editor)->get(route('editor.konten-menu.index', [
            'menu' => 'organisasi',
            'submenu' => 'satker-kasubbag-umum',
        ]));
        $responseSatker->assertStatus(200);
        $responseSatker->assertSee('Pengaturan Satuan Kerja - Kasubbag Umum');
        $responseSatker->assertSee('Diagram Struktur Bidang');

        // Filter ke Kepala BNNK dari masa ke masa
        $responseLeader = $this->actingAs($this->editor)->get(route('editor.konten-menu.index', [
            'menu' => 'organisasi',
            'submenu' => 'kepala-bnnk',
        ]));
        $responseLeader->assertStatus(200);
        $responseLeader->assertSee('Pengaturan Kepala BNNK dari Masa Ke Masa');
        $responseLeader->assertSee('btnAddLeaderCard');
        $responseLeader->assertSee('Tambah Foto');
    }

    public function test_editor_dapat_mengubah_data_informasi_pejabat(): void
    {
        $kepala = OrganizationMember::where('kode', 'kepala')->first();
        $this->assertNotNull($kepala);

        $response = $this->actingAs($this->editor)->putJson(route('editor.konten-menu.member.update', $kepala->id), [
            'nama' => 'DR. WURYANTONO, S.I.K., M.H.',
            'pangkat' => 'KOMISARIS BESAR POLISI',
            'nip_nrp' => 'NRP. 77090906',
            'jabatan' => 'KEPALA BNN KOTA',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('organization_members', [
            'id' => $kepala->id,
            'nama' => 'DR. WURYANTONO, S.I.K., M.H.',
        ]);

        // Cek halaman publik struktur organisasi ikut terupdate
        $publicResponse = $this->get('/struktur');
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('DR. WURYANTONO, S.I.K., M.H.');
    }

    public function test_halaman_publik_organisasi_menampilkan_data_dinamis(): void
    {
        $responseStruktur = $this->get('/struktur');
        $responseStruktur->assertStatus(200);
        $responseStruktur->assertSee('Struktur Organisasi');

        $responseKasubbag = $this->get('/satuan-kerja/kasubbag-umum');
        $responseKasubbag->assertStatus(200);
        $responseKasubbag->assertSee('Kasubbag Bidang Umum');
        $responseKasubbag->assertSee('Struktur-Seksi-SUBBAG-UMUM.png');

        $responsePemberantasan = $this->get('/satuan-kerja/katim-bidang-pemberantasan');
        $responsePemberantasan->assertStatus(200);
        $responsePemberantasan->assertSee('Struktur Seksi PEMBERANTASAN.png');

        $responseRehab = $this->get('/satuan-kerja/katim-bidang-rehabilitasi');
        $responseRehab->assertStatus(200);
        $responseRehab->assertSee('Struktur Seksi REHABILITASI.png');

        // Pastikan halaman kepala BNNK tidak memuat broken path
        $responseKepala = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $responseKepala->assertStatus(200);
        $responseKepala->assertSee('Kepala BNNK dari Masa Ke Masa');
        $responseKepala->assertDontSee('kepala-bnn/wuryantono.png');
    }

    public function test_pola_zigzag_timeline_kepala_bnnk(): void
    {
        // Kondisi 1: Hanya 1 kepala BNNK di database
        BnnLeader::truncate();
        $leader1 = BnnLeader::create([
            'nama_lengkap' => 'Komisaris Besar Polisi H. Siswo P., S.I.K., M.Si',
            'periode' => '2020 - 2023',
            'foto' => 'images/Wuryantono.jpeg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $res1 = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $res1->assertStatus(200);
        // Kartu pertama ini berada di kanan (right)
        $res1->assertSee('timeline-item right');

        // Kondisi 2: Tambah kepala baru via editor (akan jadi urutan 1 terbaru)
        $this->actingAs($this->editor)->postJson(route('editor.konten-menu.leader.store'), [
            'nama_lengkap' => 'Komisaris Besar Polisi Wuryantono, S.I.K.,MH',
            'periode' => '2023 - Sekarang',
            'foto_path' => 'images/Wuryantono.jpeg',
        ]);

        $res2 = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $res2->assertStatus(200);
        // Kepala baru di kiri (left) dan kepala sebelumnya di kanan (right)
        $res2->assertSee('timeline-item left');
        $res2->assertSee('timeline-item right');
    }

    public function test_tambah_foto_kepala_bnnk_baru_dan_lengkapi_data(): void
    {
        BnnLeader::truncate();

        // 1. Tambah foto saja via kotak hijau (alur baru)
        $response = $this->actingAs($this->editor)->postJson(route('editor.konten-menu.leader.store'), [
            'foto_path' => 'images/Wuryantono.jpeg',
            'nama_lengkap' => '',
            'periode' => '',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $leaderId = $response->json('data.id');

        // Belum muncul di halaman publik navbar karena belum ada nama
        $resPublikAwal = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $resPublikAwal->assertStatus(200);
        $resPublikAwal->assertDontSee('timeline-item right');

        // 2. Editor melengkapi data informasi via Edit Data Informasi
        $updateRes = $this->actingAs($this->editor)->putJson(route('editor.konten-menu.leader.update', $leaderId), [
            'nama_lengkap' => 'Komisaris Besar Polisi Wuryantono, S.I.K.,MH',
            'periode' => '2023 - Sekarang',
            'mulai_menjabat' => '15 November 2023 s.d Sekarang',
        ]);
        $updateRes->assertStatus(200);
        $updateRes->assertJson(['success' => true]);

        // Setelah disimpan, data dan gambar muncul di halaman publik
        $resPublikAkhir = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $resPublikAkhir->assertStatus(200);
        $resPublikAkhir->assertSee('Komisaris Besar Polisi Wuryantono, S.I.K.,MH');
        $resPublikAkhir->assertSee('15 November 2023 s.d Sekarang');
    }

    public function test_thumbnail_struktur_dan_kepala_bnnk_menggunakan_default_team_member(): void
    {
        // 1. Cek halaman Pengaturan Menu editor menampilkan team-member-default.jpg untuk struktur
        $response = $this->actingAs($this->editor)->get(route('editor.konten-menu.index'));
        $response->assertStatus(200);
        $response->assertSee('images/team-member-default.jpg');
        $response->assertDontSee('images/Wuryantono.jpeg');

        // 2. Cek halaman publik struktur organisasi
        $resStruktur = $this->get('/struktur');
        $resStruktur->assertStatus(200);
        $resStruktur->assertSee('images/team-member-default.jpg');
        $resStruktur->assertDontSee('images/Wuryantono.jpeg');

        // 3. Cek halaman publik kepala bnnk dari masa ke masa
        $resKepala = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $resKepala->assertStatus(200);
        $resKepala->assertSee('team-member-default.jpg');
        $resKepala->assertDontSee('Wuryantono.jpeg');
    }

    public function test_format_otomatis_spasi_nip_dan_nrp_di_struktur_organisasi(): void
    {
        $memberRehab = OrganizationMember::where('kode', 'katim-rehabilitasi')->first();
        $this->assertNotNull($memberRehab);

        // 1. Editor mengisi jenis NIP dan nomor 18 digit tanpa spasi: 196906201992032008
        $response = $this->actingAs($this->editor)->putJson(route('editor.konten-menu.member.update', $memberRehab->id), [
            'nama' => 'EKA FITRIANA Y.S.R., S.E.',
            'pangkat' => 'PENATA TINGKAT I',
            'nip_type' => 'NIP',
            'nip_nomor' => '196906201992032008',
            'jabatan' => 'KATIM REHABILITAS',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'nip_nrp' => 'NIP. 19690620 199203 2 008',
            ],
        ]);

        $this->assertDatabaseHas('organization_members', [
            'id' => $memberRehab->id,
            'nip_nrp' => 'NIP. 19690620 199203 2 008',
        ]);

        // Cek halaman publik struktur organisasi menampilkan NIP dengan spasi yang disesuaikan
        $resStruktur = $this->get('/struktur');
        $resStruktur->assertStatus(200);
        $resStruktur->assertSee('NIP. 19690620 199203 2 008');

        // 2. Editor mengisi jenis NRP dan nomor: 75050790
        $memberPemberantasan = OrganizationMember::where('kode', 'katim-pemberantasan')->first();
        $this->assertNotNull($memberPemberantasan);

        $responseNrp = $this->actingAs($this->editor)->putJson(route('editor.konten-menu.member.update', $memberPemberantasan->id), [
            'nama' => 'HERU COKRO GATI S.',
            'nip_type' => 'NRP',
            'nip_nomor' => '75050790',
            'jabatan' => 'KATIM PEMBERANTASAN',
        ]);

        $responseNrp->assertStatus(200);
        $responseNrp->assertJson([
            'success' => true,
            'data' => [
                'nip_nrp' => 'NRP. 75050790',
            ],
        ]);

        $this->assertDatabaseHas('organization_members', [
            'id' => $memberPemberantasan->id,
            'nip_nrp' => 'NRP. 75050790',
        ]);

        $resStruktur2 = $this->get('/struktur');
        $resStruktur2->assertStatus(200);
        $resStruktur2->assertSee('NRP. 75050790');
    }

    public function test_media_pustaka_terpisah_per_divisi_dan_scrollpad_di_dalam_card(): void
    {
        $response = $this->actingAs($this->editor)->get(route('editor.konten-menu.index'));
        $response->assertStatus(200);

        // Pastikan card wrapper dan scrollpad modal pustaka media ada
        $response->assertSee('media-gallery-card');
        $response->assertSee('media-sidebar-card');
        $response->assertSee('author-modal-scrollpad media-gallery-scrollpad');
        $response->assertSee('mediaGalleryScrollpad');

        // Pastikan kategori media terpisah per divisi / pejabat
        $response->assertSee('data-category="organisasi-struktur-kepala"', false);
        $response->assertSee('data-category="organisasi-struktur-kasubbag-umum"', false);
        $response->assertSee('data-category="organisasi-struktur-katim-pemberantasan"', false);
        $response->assertSee('data-category="organisasi-satker-satker-kasubbag-umum-pejabat"', false);
        $response->assertSee('data-category="organisasi-satker-satker-kasubbag-umum-diagram"', false);
        $response->assertSee('data-category="organisasi-kepala"', false);

        // Simulasi item di media library untuk Kepala dan Kasubbag Umum
        \App\Models\MediaLibrary::create([
            'file_name' => 'foto-kepala-khusus.jpg',
            'file_path' => 'storage/organisasi-struktur-kepala/2026/foto-kepala.jpg',
            'file_type' => 'image/jpeg',
            'file_size' => 12345,
            'category' => 'organisasi-struktur-kepala',
        ]);

        \App\Models\MediaLibrary::create([
            'file_name' => 'foto-kasubbag-khusus.jpg',
            'file_path' => 'storage/organisasi-struktur-kasubbag-umum/2026/foto-kasubbag.jpg',
            'file_type' => 'image/jpeg',
            'file_size' => 12345,
            'category' => 'organisasi-struktur-kasubbag-umum',
        ]);

        // Query media list untuk Kepala -> hanya memunculkan foto kepala
        $resKepala = $this->actingAs($this->editor)->getJson(route('editor.konten-menu.media.list', [
            'category' => 'organisasi-struktur-kepala',
        ]));
        $resKepala->assertStatus(200);
        $resKepala->assertJsonFragment(['file_name' => 'foto-kepala-khusus.jpg']);
        $resKepala->assertJsonMissing(['file_name' => 'foto-kasubbag-khusus.jpg']);

        // Query media list untuk Kasubbag Umum -> hanya memunculkan foto kasubbag
        $resKasubbag = $this->actingAs($this->editor)->getJson(route('editor.konten-menu.media.list', [
            'category' => 'organisasi-struktur-kasubbag-umum',
        ]));
        $resKasubbag->assertStatus(200);
        $resKasubbag->assertJsonFragment(['file_name' => 'foto-kasubbag-khusus.jpg']);
        $resKasubbag->assertJsonMissing(['file_name' => 'foto-kepala-khusus.jpg']);
    }

    public function test_edit_data_kepala_bnnk_tanggal_lahir_format_date_dan_tanpa_foto(): void
    {
        $leader = BnnLeader::create([
            'nama_lengkap' => 'Kepala Test',
            'periode' => '2021 - 2024',
            'foto' => 'images/team-member-default.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Pastikan modal edit tidak lagi menampilkan preview foto, dan menggunakan input tanggal lahir 3 kolom
        $page = $this->actingAs($this->editor)->get(route('editor.konten-menu.index'));
        $page->assertStatus(200);
        $page->assertDontSee('id="leaderFotoPreview"', false);
        $page->assertSee('id="leaderLahirBulan"', false);
        $page->assertSee('id="leaderLahirTanggal"', false);
        $page->assertSee('id="leaderLahirTahun"', false);

        // Simpan data tanggal lahir terpisah (Bulan, Tanggal, Tahun)
        $resUpdate = $this->actingAs($this->editor)->putJson(route('editor.konten-menu.leader.update', $leader->id), [
            'nama_lengkap' => 'Kepala Test Updated',
            'periode' => '2021 - 2024',
            'tempat_lahir' => 'Banjarmasin',
            'lahir_bulan' => 8,
            'lahir_tanggal' => 17,
            'lahir_tahun' => 1975,
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S2 Hukum',
            'mulai_menjabat' => '10 Januari 2021',
        ]);

        $resUpdate->assertStatus(200);
        $resUpdate->assertJson([
            'success' => true,
            'data' => [
                'tanggal_lahir' => '1975-08-17',
            ],
        ]);

        $this->assertEquals('1975-08-17', $leader->fresh()->tanggal_lahir->format('Y-m-d'));

        // Halaman publik menampilkan format tanggal lahir Indonesia
        $publicPage = $this->get('/kepala-bnn-k-dari-masa-ke-masa');
        $publicPage->assertStatus(200);
        $publicPage->assertSee('Banjarmasin, 17 Agustus 1975');
    }
}
