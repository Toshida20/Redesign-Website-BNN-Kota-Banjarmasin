<?php

namespace App\Models;

use App\Http\Controllers\ReformasiBirokrasiController;
use App\Support\BacaJuga;
use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportBirokrasiNote extends Model
{
    protected $table = 'report_birokrasi_notes';

    protected $fillable = [
        'report_birokrasi_id',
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

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(ReportBirokrasi::class, 'report_birokrasi_id');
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

    public static function sumberMedia(ReportBirokrasi $laporan, string $target, ?string $key = null): ?string
    {
        if ($target !== 'image') {
            return null;
        }

        return ltrim($laporan->featured_image ?: MediaPath::DEFAULT_UNGGULAN, '/');
    }

    public function tandaAktif(ReportBirokrasi $laporan): bool
    {
        if ($this->resolved_at !== null || !$this->punyaTanda()) {
            return false;
        }

        if (in_array($this->mark_target, ['image', 'video'], true)) {
            return $this->mark_source !== null
                && $this->mark_source === self::sumberMedia($laporan, $this->mark_target, $this->mark_image);
        }

        $text = match ($this->mark_target ?: 'body') {
            'title' => $laporan->title,
            'date' => ReformasiBirokrasiController::formatTanggal($laporan->published_at ?? $laporan->created_at),
            default => html_entity_decode(strip_tags(BacaJuga::render($laporan->content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        };

        return str_contains($text, $this->quote);
    }
}
