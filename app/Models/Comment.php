<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    public const PERMISSION_PENDING = 'pending';
    public const PERMISSION_ACCEPTED = 'accepted';
    public const PERMISSION_SPAM = 'spam';
    public const PERMISSION_REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::PERMISSION_PENDING => 'Pending',
        self::PERMISSION_ACCEPTED => 'Disetujui',
        self::PERMISSION_SPAM => 'Spam',
        self::PERMISSION_REJECTED => 'Ditolak',
    ];

    protected $fillable = [
        'user_id',
        'article_id',
        'parent_id',
        'body',
        'is_approved',
        'permission_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
