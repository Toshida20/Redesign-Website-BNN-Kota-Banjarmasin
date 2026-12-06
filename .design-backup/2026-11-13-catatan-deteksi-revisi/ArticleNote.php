<?php

namespace App\Models;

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
        if ($this->mark_target === 'image') {
            return true;
        }

        return $this->quote !== null && $this->mark_start !== null && $this->mark_end !== null;
    }
}