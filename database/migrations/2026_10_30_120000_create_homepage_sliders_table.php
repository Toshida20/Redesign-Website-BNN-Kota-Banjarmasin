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
        Schema::create('homepage_sliders', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->default(0);
            $table->string('image');
            $table->string('title')->nullable();
            $table->boolean('has_visit_button')->default(false);
            $table->string('link_url')->nullable();
            $table->timestamps();
        });

        // Seed 3 slider bawaan beranda
        $now = now();
        DB::table('homepage_sliders')->insert([
            [
                'order' => 1,
                'image' => '/storage/slider/contoh/content-1-slideshow.avif',
                'title' => 'Konten Slider 1',
                'has_visit_button' => false,
                'link_url' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order' => 2,
                'image' => '/storage/slider/contoh/content-2-slideshow.avif',
                'title' => 'Konten Slider 2 - Tolak Narkoba',
                'has_visit_button' => false,
                'link_url' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order' => 3,
                'image' => '/storage/slider/contoh/content-3-slideshow.avif',
                'title' => 'Konten Slider 3 - Alur Pengaduan',
                'has_visit_button' => false,
                'link_url' => null,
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
        Schema::dropIfExists('homepage_sliders');
    }
};
