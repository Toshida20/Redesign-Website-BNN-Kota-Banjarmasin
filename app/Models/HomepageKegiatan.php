<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageKegiatan extends Model
{
    use HasFactory;

    protected $table = 'homepage_kegiatans';

    protected $fillable = [
        'order',
        'image',
        'title',
        'description',
    ];
}
