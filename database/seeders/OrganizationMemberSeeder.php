<?php

namespace Database\Seeders;

use App\Models\OrganizationMember;
use Illuminate\Database\Seeder;

class OrganizationMemberSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Struktur Organisasi
            [
                'kategori' => 'struktur',
                'kode' => 'kepala',
                'label' => 'Kepala',
                'nama' => 'WURYANTONO, S.I.K.,MH',
                'pangkat' => 'KOMISARIS BESAR POLISI',
                'nip_nrp' => 'NRP. 77090906',
                'jabatan' => 'KEPALA',
                'foto' => null,
                'gambar_struktur' => null,
                'sort_order' => 1,
            ],
            [
                'kategori' => 'struktur',
                'kode' => 'kasubbag-umum',
                'label' => 'Kasubbag Umum',
                'nama' => 'AHMAD TIJANI A.MD.KOM',
                'pangkat' => null,
                'nip_nrp' => 'NRP. 77090906',
                'jabatan' => 'KASUBBAG UMUM',
                'foto' => null,
                'gambar_struktur' => null,
                'sort_order' => 2,
            ],
            [
                'kategori' => 'struktur',
                'kode' => 'katim-pemberantasan',
                'label' => 'Katim Pemberantasan',
                'nama' => 'HERU COKRO GATI S.',
                'pangkat' => null,
                'nip_nrp' => 'NRP. 75050790',
                'jabatan' => 'KATIM PEMBERANTASAN',
                'foto' => null,
                'gambar_struktur' => null,
                'sort_order' => 3,
            ],
            [
                'kategori' => 'struktur',
                'kode' => 'katim-p2m',
                'label' => 'Katim P2M',
                'nama' => 'FARIDA APRIANA, SKM.',
                'pangkat' => null,
                'nip_nrp' => 'NIP. 19780409 200701 2 016',
                'jabatan' => 'KATIM P2M',
                'foto' => null,
                'gambar_struktur' => null,
                'sort_order' => 4,
            ],
            [
                'kategori' => 'struktur',
                'kode' => 'katim-rehabilitasi',
                'label' => 'Katim Rehabilitas',
                'nama' => 'EKA FITRIANA Y.S.R., S.E.',
                'pangkat' => null,
                'nip_nrp' => 'NIP. 19690620 199203 2 008',
                'jabatan' => 'KATIM REHABILITAS',
                'foto' => null,
                'gambar_struktur' => null,
                'sort_order' => 5,
            ],

            // Satuan Kerja
            [
                'kategori' => 'satker',
                'kode' => 'satker-kasubbag-umum',
                'label' => 'Kasubbag Umum',
                'nama' => 'Hj. Susanti, S.Kep., MM',
                'pangkat' => null,
                'nip_nrp' => null,
                'jabatan' => 'Kasubbag Umum',
                'foto' => 'images/team-member-default.jpg',
                'gambar_struktur' => 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png',
                'deskripsi' => 'Kepala Sub Bagian Umum Badan Narkotika Nasional Kota Banjarmasin Subbagian Umum mempunyai tugas melakukan penyiapan bahan pelaksanaan koordinasi penyusunan rencana program dan anggaran, pengelolaan sarana prasarana dan urusan rumah tangga, pengelolaan data informasi P4GN, layanan hukum dan kerja sama, urusan tata persuratan, kepegawaian, keuangan,kearsipan, dokumentasi, hubungan masyarakat, dan penyusunan evaluasi dan pelaporan dalam wilayah BNNK/Kota.',
                'sort_order' => 1,
            ],
            [
                'kategori' => 'satker',
                'kode' => 'satker-pemberantasan',
                'label' => 'Katim Pemberantasan',
                'nama' => 'Heru Cokro Gati S.',
                'pangkat' => null,
                'nip_nrp' => null,
                'jabatan' => 'Katim Pemberantasan',
                'foto' => 'images/team-member-default.jpg',
                'gambar_struktur' => 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png',
                'deskripsi' => 'Kepala Tim Bidang Pemberantasan Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pemberantasan, meliputi kegiatan intelijen, penyelidikan, penyidikan, dan pengejaran terhadap jaringan peredaran gelap narkotika, psikotropika, prekursor, dan bahan adiktif lainnya dalam wilayah BNNK/Kota. Seksi Pemberantasan berperan dalam penegakan hukum tindak pidana narkotika melalui operasi interdiksi, pengungkapan kasus, pengawasan distribusi prekursor narkotika, serta pelaksanaan koordinasi dengan instansi penegak hukum terkait guna mewujudkan Indonesia bebas dari penyalahgunaan dan peredaran gelap narkoba.',
                'sort_order' => 2,
            ],
            [
                'kategori' => 'satker',
                'kode' => 'satker-p2m',
                'label' => 'Katim P2M',
                'nama' => 'Farida Apriana, SKM.',
                'pangkat' => null,
                'nip_nrp' => null,
                'jabatan' => 'Katim Pencegahan dan Pemberdayaan Masyarakat (P2M)',
                'foto' => 'images/team-member-default.jpg',
                'gambar_struktur' => 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png',
                'deskripsi' => 'Kepala Tim Bidang Pencegahan dan Pemberdayaan Masyarakat (P2M) Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pencegahan, meliputi kegiatan diseminasi informasi, advokasi, dan pemberdayaan masyarakat secara alternatif melalui peran serta masyarakat dalam wilayah BNNK/Kota. Seksi P2M berperan dalam upaya pencegahan penyalahgunaan dan peredaran gelap narkoba melalui sosialisasi bahaya narkoba kepada seluruh lapisan masyarakat, pembentukan dan pembinaan kader anti narkoba, serta penguatan ketahanan masyarakat agar terhindar dari ancaman penyalahgunaan narkotika.',
                'sort_order' => 3,
            ],
            [
                'kategori' => 'satker',
                'kode' => 'satker-rehabilitasi',
                'label' => 'Katim Rehabilitasi',
                'nama' => 'Eka Fitriana Y.S.R., S.E.',
                'pangkat' => null,
                'nip_nrp' => null,
                'jabatan' => 'Katim Rehabilitasi',
                'foto' => 'images/team-member-default.jpg',
                'gambar_struktur' => 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png',
                'deskripsi' => 'Kepala Tim Bidang Rehabilitasi Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang rehabilitasi, meliputi kegiatan asesmen, perencanaan terapi dan rehabilitasi, penyelenggaraan rehabilitasi rawat jalan, penguatan lembaga rehabilitasi, serta pascarehabilitasi bagi penyalah guna dan/atau pecandu narkotika dalam wilayah BNNK/Kota. Seksi Rehabilitasi berperan dalam pemulihan korban penyalahgunaan narkoba melalui layanan konseling, terapi medis dan sosial, pembinaan lanjutan, serta pendampingan reintegrasi sosial agar mantan penyalah guna dapat kembali produktif dan diterima di tengah masyarakat.',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            OrganizationMember::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}
