<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('homepage_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->default(0);
            $table->string('image');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
        });

        // Seed data awal sesuai data default Beranda Publik
        $now = now();
        DB::table('homepage_kegiatans')->insert([
            [
                'order' => 1,
                'image' => '/storage/kegiatan/contoh/deteksi-dini-supir.jpeg',
                'title' => 'Deteksi Dini Sopir Angkutan Dalam Rangka Arus Mudik',
                'description' => 'Kegiatan Deteksi Dini Sopir Angkutan dalam Rangka Arus Mudik merupakan pemeriksaan kesehatan bagi sopir angkutan umum menjelang masa mudik, meliputi cek tekanan darah, gula darah, dan kondisi fisik lainnya. Kegiatan ini bertujuan memastikan sopir dalam keadaan sehat dan siap mengemudi, guna mencegah kecelakaan akibat kelelahan atau gangguan kesehatan selama perjalanan mudik.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order' => 2,
                'image' => '/storage/kegiatan/contoh/jumat-bersinar-smpn3.jpg',
                'title' => 'Jumat Bersinar di SMPN 3 Banjarmasin',
                'description' => 'Kegiatan edukasi dan sosialisasi bahaya narkoba kepada para siswa SMPN 3 Banjarmasin. Diharapkan dengan kegiatan ini, para pelajar dapat menjauhi narkoba dan fokus pada pendidikan mereka untuk masa depan yang lebih baik.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order' => 3,
                'image' => '/storage/kegiatan/contoh/rapat.jpeg',
                'title' => 'Rapat Koordinasi BNN Kota Banjarmasin',
                'description' => 'Rapat koordinasi rutin yang diselenggarakan oleh BNN Kota Banjarmasin guna membahas strategi dan evaluasi program Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di wilayah Kota Banjarmasin.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order' => 4,
                'image' => '/storage/kegiatan/contoh/jumat-bersinar-smpn3-foto2.jpeg',
                'title' => 'Pelayanan Terpadu Keliling',
                'description' => 'Pelayanan Terpadu Keliling Mobil Bungas BNN Kota Banjarmasin dalam rangka memberikan layanan informasi dan konsultasi kepada masyarakat luas secara langsung dan mudah dijangkau.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_kegiatans');
    }
};
