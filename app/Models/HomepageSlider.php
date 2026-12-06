<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSlider extends Model
{
    protected $table = 'homepage_sliders';

    protected $fillable = [
        'order',
        'image',
        'title',
        'has_visit_button',
        'link_url',
    ];

    protected $casts = [
        'has_visit_button' => 'boolean',
    ];
}
