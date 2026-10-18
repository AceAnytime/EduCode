<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTes extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tes_id',
        'skor',
        'durasi',
        'skor_dasar',
        'status',
        'jawaban_detail',
        'jawaban_user',
        'tipe',
        'percobaan',
    ];

    protected $casts = [
        'jawaban_detail' => 'array',
        'jawaban_user' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tes()
    {
        return $this->belongsTo(Tes::class);
    }
}
