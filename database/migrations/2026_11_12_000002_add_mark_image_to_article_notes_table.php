<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->string('mark_image', 40)->nullable()->after('mark_target');
        });
    }

    public function down(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->dropColumn('mark_image');
        });
    }
};