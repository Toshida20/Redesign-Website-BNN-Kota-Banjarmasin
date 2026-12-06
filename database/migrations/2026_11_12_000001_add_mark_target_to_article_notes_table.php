<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->string('mark_target', 16)->default('body')->after('mark_end');
        });
    }

    public function down(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->dropColumn('mark_target');
        });
    }
};