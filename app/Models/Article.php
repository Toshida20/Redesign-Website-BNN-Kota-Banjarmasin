<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'featured_video',
        'status',
        'jenis',
        'published_at',
        'notif_updated_at',
        'notif_published_at',
        'views_count',
        'is_featured',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'notif_updated_at' => 'datetime',
        'notif_published_at' => 'datetime',
        'views_count' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'article_category');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Catatan revisi internal staf (drawer Catatan Pos), terurut kronologis.
     */
    public function notes(): HasMany
    {
        return $this->hasMany(ArticleNote::class)->orderBy('id');
    }

    /**
     * Gambar tambahan untuk berita berkategori Foto, terurut sesuai galeri.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ArticleImage::class)->orderBy('sort_order');
    }
}
