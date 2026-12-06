<?php

use App\Models\ArticleNote;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->text('mark_source')->nullable()->after('mark_image');
        });

        ArticleNote::where('mark_target', 'image')->with('article.images')->each(function (ArticleNote $note) {
            if ($note->article) {
                DB::table('article_notes')->where('id', $note->id)->update([
                    'mark_source' => ArticleNote::sumberMedia($note->article, 'image', $note->mark_image),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('article_notes', function (Blueprint $table) {
            $table->dropColumn('mark_source');
        });
    }
};
