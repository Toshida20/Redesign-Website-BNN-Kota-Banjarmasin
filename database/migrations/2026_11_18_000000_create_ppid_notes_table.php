<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppid_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppid_report_id')->constrained('ppid_reports')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->text('quote')->nullable();
            $table->unsignedInteger('mark_start')->nullable();
            $table->unsignedInteger('mark_end')->nullable();
            $table->string('mark_target', 16)->default('body');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppid_notes');
    }
};
