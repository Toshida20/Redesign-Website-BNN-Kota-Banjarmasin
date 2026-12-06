<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Postingan PPID yang ditulis author.
 *
 * Wadah publik /ppid punya 12 menu di sidebar (ppid_categories) dan tiap panel berisi
 * satu judul bernomor diikuti daftar tautan PDF. Satu baris di tabel ini = satu panel
 * seperti itu: judulnya jadi heading bernomor, isinya (rich text berisi bullet list
 * tautan PDF) jadi daftar dokumennya.
 *
 * Tabel ppid_documents lama tetap dibiarkan apa adanya: isinya masih data dummy dan
 * tidak pernah dibaca halaman publik.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppid_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('ppid_category_id')->nullable()->constrained('ppid_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppid_reports');
    }
};
