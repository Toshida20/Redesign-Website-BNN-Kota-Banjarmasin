<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PpidReport extends Model
{
    use HasFactory;

    protected $table = 'ppid_reports';

    protected $fillable = [
        'user_id',
        'ppid_category_id',
        'title',
        'slug',
        'content',
        'status',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PpidCategory::class, 'ppid_category_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(PpidNote::class, 'ppid_report_id')->orderBy('id');
    }

    /**
     * Kelompokkan postingan per slug menu sidebar /ppid, karena tiap panel wadah membaca
     * $postinganPpid['slug']. Postingan tanpa kategori tidak punya panel, jadi disaring.
     */
    public static function kelompokPerPanel(Collection $posts): Collection
    {
        return $posts
            ->filter(fn (self $post) => $post->category)
            ->groupBy(fn (self $post) => $post->category->slug)
            ->map(fn (Collection $group) => $group->values());
    }

    /**
     * Wadah /ppid tidak menampilkan judul terpisah: heading pertama buatan author di dalam
     * isi postingan adalah namanya. Judul di baris database hanya turunan untuk tabel
     * "Semua Postingan" dan pencarian.
     */
    public static function judulDariKonten(?string $content): string
    {
        $pola = ['/<h[1-6][^>]*>(.*?)<\/h[1-6]>/is', '/<li[^>]*>(.*?)<\/li>/is', '/<p[^>]*>(.*?)<\/p>/is'];

        foreach ($pola as $regex) {
            if (preg_match($regex, (string) $content, $cocok)) {
                $judul = static::teksJudul($cocok[1]);
                if ($judul !== '') {
                    return $judul;
                }
            }
        }

        return static::teksJudul($content) ?: 'Postingan Tanpa Judul';
    }

    private static function teksJudul(?string $html): string
    {
        $teks = preg_replace(
            '/\s+/u',
            ' ',
            html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8')
        );

        return Str::limit(trim($teks), 255, '');
    }
}
