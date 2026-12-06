<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaLibrary extends Model
{
    protected $table = 'media_libraries';

    protected $fillable = [
        'file_path',
        'file_name',
        'original_name',
        'file_size',
        'file_type',
        'category',
    ];
}
