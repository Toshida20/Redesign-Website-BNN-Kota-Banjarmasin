<?php

namespace Tests\Feature;

use Tests\TestCase;

class BeritaRoutesTest extends TestCase
{
    public function test_berita_satker_utama_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/utama');
        $response->assertStatus(200);
        $response->assertSee('Berita Utama');
        $response->assertSee('Category');
        $response->assertSee('BNN GANDENG APJII PERANGI PEREDARAN NARKOTIKA DI RUANG SIBER');
    }

    public function test_berita_satker_kegiatan_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/kegiatan');
        $response->assertStatus(200);
        $response->assertSee('Berita Kegiatan');
        $response->assertSee('Category');
        // Harus menampilkan berita bertag "Berita Kegiatan"
        $response->assertSee('BNN KOTA BANJARMASIN GELAR SOSIALISASI P4GN');
        // Tidak boleh menampilkan berita yang HANYA memiliki tag "Bidang Pemberantasan" tanpa "Berita Kegiatan"
        $response->assertDontSee('PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA');
    }

    public function test_berita_satker_kassubag_umum_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/kassubag-umum');
        $response->assertStatus(200);
        $response->assertSee('Kassubag Umum');
        $response->assertSee('SUB BAGIAN UMUM GELAR RAPAT KOORDINASI PENATAAN ASET');
        $response->assertDontSee('PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA');
    }

    public function test_berita_satker_dayamas_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/dayamas');
        $response->assertStatus(200);
        $response->assertSee('Bidang Pencegahan dan Pemberdayaan Masyarakat (Dayamas)');
        $response->assertSee('BNN KOTA BANJARMASIN GELAR SOSIALISASI P4GN');
        $response->assertDontSee('PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA');
    }

    public function test_berita_satker_rehab_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/rehab');
        $response->assertStatus(200);
        $response->assertSee('Bidang Rehabilitasi');
        $response->assertSee('BNN HARMONISASI NSPK MANAJEMEN REHABILITASI');
        // Tidak boleh menampilkan berita pemberantasan murni
        $response->assertDontSee('PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA');
    }

    public function test_berita_satker_berantas_renders_correctly(): void
    {
        $response = $this->get('/berita/satker/berantas');
        $response->assertStatus(200);
        $response->assertSee('Bidang Pemberantasan');
        // Berita pemberantasan harus muncul
        $response->assertSee('PATROLI GABUNGAN DAN PENINDAKAN JARINGAN PEREDARAN GELAP NARKOTIKA');
        $response->assertSee('BNN GANDENG APJII PERANGI PEREDARAN NARKOTIKA');
        // Berita rehabilitasi murni tidak boleh muncul
        $response->assertDontSee('BNN HARMONISASI NSPK MANAJEMEN REHABILITASI BERKELANJUTAN BERBASIS KETERPULIHAN');
    }

    public function test_legacy_aliases_redirect_to_satker_routes(): void
    {
        $responseUtama = $this->get('/berita-utama');
        $responseUtama->assertRedirect(route('berita.satker.utama'));

        $responseKegiatan = $this->get('/berita-kegiatan');
        $responseKegiatan->assertRedirect(route('berita.satker.kegiatan'));
    }
}
