<?php

namespace App\Models;

use App\Http\Controllers\BeritaController;
use App\Support\BacaJuga;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportNote extends Model
{
    protected $fillable = [
        'statistic_report_id',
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

    public function report(): BelongsTo
    {
        return $this->belongsTo(StatisticReport::class, 'statistic_report_id');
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

        return $this->quote !== null && $this->quote !== '' && $this->mark_start !== null && $this->mark_end !== null;
    }

    /**
     * Sumber gambar yang ditandai pada laporan. LHKPN hanya punya satu gambar
     * andalan (key "andalan"); tidak ada galeri maupun video.
     */
    public static function sumberGambar(StatisticReport $report, string $target, ?string $key = null): ?string
    {
        if ($target !== 'image') {
            return null;
        }

        if ($key !== null && $key !== 'andalan') {
            return null;
        }

        return ltrim($report->thumbnail ?: 'images/bnn-featured-thumbnail.jpg', '/');
    }

    public function tandaAktif(StatisticReport $report): bool
    {
        if ($this->resolved_at !== null || !$this->punyaTanda()) {
            return false;
        }

        if ($this->mark_target === 'image') {
            return $this->mark_source !== null
                && $this->mark_source === self::sumberGambar($report, 'image', $this->mark_image);
        }

        $text = match ($this->mark_target ?: 'body') {
            'title' => $report->title,
            'date' => BeritaController::formatTanggal($report->published_at ?? $report->created_at),
            default => html_entity_decode(strip_tags(BacaJuga::render($report->content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        };

        return str_contains($text, $this->quote);
    }
}
