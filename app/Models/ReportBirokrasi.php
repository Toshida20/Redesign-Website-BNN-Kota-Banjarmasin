<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportBirokrasi extends Model
{
    use HasFactory;

    protected $table = 'report_birokrasi';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'jenis',
        'status',
        'published_at',
        'notif_updated_at',
        'notif_published_at',
        'views_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'notif_updated_at' => 'datetime',
        'notif_published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(ReportBirokrasiComment::class, 'report_birokrasi_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ReportBirokrasiNote::class, 'report_birokrasi_id');
    }

    /**
     * Kunci submenu navbar yang menaungi laporan ini; satu laporan boleh tampil di beberapa halaman.
     */
    public function kategoris(): HasMany
    {
        return $this->hasMany(ReportBirokrasiKategori::class, 'report_birokrasi_id');
    }

    public function kategoriKunci(): array
    {
        return $this->kategoris->pluck('kategori')->all();
    }
}
