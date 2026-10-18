<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';

    protected $fillable = [
        'tes_id', 'tipe', 'pertanyaan', 'gambar',
        'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d',
        'jawaban_pg', 'jawaban_esai',
        'is_default',
    ];

    public function tes()
    {
        return $this->belongsTo(Tes::class);
    }
}
