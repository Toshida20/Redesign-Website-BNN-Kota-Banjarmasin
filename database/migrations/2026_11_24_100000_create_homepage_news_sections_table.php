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
        Schema::create('homepage_news_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed default news sections: 'berita-artikel' dan 'berita-kegiatan'
        $artikelCat = DB::table('categories')->where('slug', 'berita-artikel')->first();
        $kegiatanCat = DB::table('categories')->where('slug', 'berita-kegiatan')->first();
        $now = now();

        $order = 1;
        if ($artikelCat) {
            DB::table('homepage_news_sections')->insert([
                'category_id' => $artikelCat->id,
                'order' => $order++,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($kegiatanCat) {
            DB::table('homepage_news_sections')->insert([
                'category_id' => $kegiatanCat->id,
                'order' => $order++,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_news_sections');
    }
};
