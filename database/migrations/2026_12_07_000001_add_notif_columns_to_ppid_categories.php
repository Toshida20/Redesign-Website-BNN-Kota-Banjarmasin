<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppid_categories', function (Blueprint $table) {
            $table->timestamp('notif_updated_at')->nullable()->after('sort_order');
            $table->timestamp('notif_published_at')->nullable()->after('notif_updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('ppid_categories', function (Blueprint $table) {
            $table->dropColumn(['notif_updated_at', 'notif_published_at']);
        });
    }
};
