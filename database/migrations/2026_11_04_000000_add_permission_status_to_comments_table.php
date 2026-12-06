<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('permission_status', 20)->default('pending')->after('is_approved');
        });

        // Komentar yang sudah tampil sebelum kolom ini ada dianggap telah diizinkan.
        DB::table('comments')
            ->where('is_approved', true)
            ->update(['permission_status' => 'accepted']);
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('permission_status');
        });
    }
};
