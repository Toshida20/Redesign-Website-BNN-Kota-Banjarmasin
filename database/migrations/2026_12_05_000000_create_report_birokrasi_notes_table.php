<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_birokrasi_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_birokrasi_id')->constrained('report_birokrasi')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->text('quote')->nullable();
            $table->unsignedInteger('mark_start')->nullable();
            $table->unsignedInteger('mark_end')->nullable();
            $table->string('mark_target', 16)->default('body');
            $table->string('mark_image', 40)->nullable();
            $table->text('mark_source')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_birokrasi_notes');
    }
};
