<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->timestamp('notif_updated_at')->nullable()->after('published_at');
            $table->timestamp('notif_published_at')->nullable()->after('notif_updated_at');
        });

        Schema::table('report_birokrasi', function (Blueprint $table) {
            $table->timestamp('notif_updated_at')->nullable()->after('published_at');
            $table->timestamp('notif_published_at')->nullable()->after('notif_updated_at');
        });

        Schema::create('content_notification_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('notifiable_type', 120);
            $table->unsignedBigInteger('notifiable_id');
            $table->timestamp('seen_updated_at')->nullable();
            $table->timestamp('seen_published_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'notifiable_type', 'notifiable_id'], 'cn_reads_user_notifiable_unique');
            $table->index(['notifiable_type', 'notifiable_id'], 'cn_reads_notifiable_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_notification_reads');

        Schema::table('report_birokrasi', function (Blueprint $table) {
            $table->dropColumn(['notif_updated_at', 'notif_published_at']);
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['notif_updated_at', 'notif_published_at']);
        });
    }
};
