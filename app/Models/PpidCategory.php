<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PpidCategory extends Model
{
    use HasFactory;

    protected $table = 'ppid_categories';

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'sort_order',
        'notif_updated_at',
        'notif_published_at',
    ];

    protected $casts = [
        'notif_updated_at' => 'datetime',
        'notif_published_at' => 'datetime',
    ];

    public function report(): HasOne
    {
        return $this->hasOne(PpidReport::class, 'ppid_category_id')->latestOfMany();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PpidDocument::class, 'ppid_category_id')->orderBy('sort_order', 'asc');
    }
}
