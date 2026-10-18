<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'judul',
        'urutan',
        'gaya_belajar',
        'file',
        'konten',
        'is_default',
        'video_url',
    ];
}
