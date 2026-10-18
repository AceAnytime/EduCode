<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';

    protected $fillable = [
        'tes_id',
        'soal_id',
        'user_id',
        'jawaban',
        'nilai',
        'feedback_ai',
        'is_latihan',
    ];

    public function tes()
    {
        return $this->belongsTo(Tes::class);
    }

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
