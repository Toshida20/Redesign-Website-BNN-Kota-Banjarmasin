<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('statistic_reports', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('slug');
            $table->string('tags')->nullable()->after('content');
            $table->string('periode')->nullable()->after('tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('statistic_reports', function (Blueprint $table) {
            $table->dropColumn(['content', 'tags', 'periode']);
        });
    }
};
