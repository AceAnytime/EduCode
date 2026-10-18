<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tes extends Model
{
    protected $fillable = [
        'materi_urutan',
        'tipe',
        'nilai_lulus',
        'is_default',
    ];

    public function soal()
    {
        return $this->hasMany(Soal::class);
    }

    public function hasilTes()
    {
        return $this->hasMany(HasilTes::class);
    }
}
