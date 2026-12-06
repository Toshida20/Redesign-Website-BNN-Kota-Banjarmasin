<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportBirokrasiKategori extends Model
{
    public $timestamps = false;

    protected $table = 'report_birokrasi_kategori';

    protected $fillable = [
        'report_birokrasi_id',
        'kategori',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(ReportBirokrasi::class, 'report_birokrasi_id');
    }
}
