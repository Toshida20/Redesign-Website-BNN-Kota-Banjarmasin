<?php

namespace App\Models;

use App\Support\KontenAman;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpidNote extends Model
{
    protected $fillable = [
        'ppid_report_id',
        'user_id',
        'body',
        'quote',
        'mark_start',
        'mark_end',
        'mark_target',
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
        return $this->belongsTo(PpidReport::class, 'ppid_report_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function punyaTanda(): bool
    {
        return $this->quote !== null && $this->quote !== '' && $this->mark_start !== null && $this->mark_end !== null;
    }

    public function tandaAktif(PpidReport $report): bool
    {
        if ($this->resolved_at !== null || !$this->punyaTanda()) {
            return false;
        }

        $text = html_entity_decode(strip_tags(KontenAman::saring($report->content)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return str_contains($text, $this->quote);
    }
}
