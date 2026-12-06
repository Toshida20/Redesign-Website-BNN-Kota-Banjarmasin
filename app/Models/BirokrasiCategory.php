<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Submenu "Reformasi Birokrasi" pada dropdown INFORMASI. `slug`-nya adalah kunci yang dipakai
 * sebagai segmen URL sekaligus isi kolom report_birokrasi_kategori.kategori, jadi laporan lama
 * tetap terbaca tanpa perubahan isi.
 */
class BirokrasiCategory extends Model
{
    use HasFactory;

    protected $table = 'birokrasi_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Submenu yang boleh dipakai penulis. Urutanya mengikuti tanggal pembuatan, seperti registry
     * lama; susunan di navbar bukan lagi urusan tabel ini sejak pindah ke navbar_items.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('id');
    }
}
