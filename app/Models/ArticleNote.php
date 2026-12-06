<?php

namespace App\Models;

use App\Http\Controllers\BeritaController;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleNote extends Model
{
    protected $fillable = [
        'article_id',
        'user_id',
        'body',
        'quote',
        'mark_start',
        'mark_end',
        'mark_target',
        'mark_image',
        'mark_source',
        'resolved_at',
        'resolved_by',
    ];

    protected $casts = [
        'mark_start' => 'integer',
        'mark_end' => 'integer',
        'resolved_at' => 'datetime',
        'resolved_by' => 'integer',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function punyaTanda(): bool
    {
        if (in_array($this->mark_target, ['image', 'video'], true)) {
            return true;
        }

        return $this->quote !== null && $this->quote !== '' && $this->mark_start !== null && $this->mark_end !== null;
    }

    public static function sumberMedia(Article $article, string $target, ?string $key = null): ?string
    {
        if ($target === 'video') {
            return $article->jenis === 'video' && $article->featured_video
                ? ltrim($article->featured_video, '/') : null;
        }

        if ($article->jenis === 'video' && $article->featured_video) {
            return null;
        }

        if ($key && $key !== 'andalan') {
            if (!preg_match('/^galeri-(\d+)$/', $key, $match) || $article->jenis === 'video') {
                return null;
            }
            $path = $article->images->firstWhere('id', (int) $match[1])?->file_path;

            return $path ? ltrim($path, '/') : null;
        }

        $path = $article->jenis === 'foto'
            ? ($article->images->first()?->file_path ?: $article->featured_image)
            : $article->featured_image;

        return ltrim($path ?: MediaPath::DEFAULT_UNGGULAN, '/');
    }

    public function tandaAktif(Article $article): bool
    {
        if ($this->resolved_at !== null || !$this->punyaTanda()) {
            return false;
        }

        if (in_array($this->mark_target, ['image', 'video'], true)) {
            return $this->mark_source !== null
                && $this->mark_source === self::sumberMedia($article, $this->mark_target, $this->mark_image);
        }

        $text = match ($this->mark_target ?: 'body') {
            'title' => $article->title,
            'date' => BeritaController::formatTanggal($article->published_at ?? $article->created_at),
            default => html_entity_decode(strip_tags(BacaJuga::render($article->content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        };

        return str_contains($text, $this->quote);
    }
}