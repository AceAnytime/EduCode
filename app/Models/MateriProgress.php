<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriProgress extends Model
{
    protected $table = 'materi_progress';

    protected $fillable = [
        'user_id',
        'materi_urutan',
        'selesai',
        'tes_lulus',
    ];

    protected $casts = [
        'selesai' => 'boolean',
        'tes_lulus' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔥 CEK APAKAH MATERI TERKUNCI
     * Materi terkunci jika materi sebelumnya belum selesai
     */
    public static function isMateriTerkunci($userId, $materiUrutan)
    {
        // Materi 1 selalu terbuka
        if ($materiUrutan == 1) {
            return false;
        }

        // Cek apakah materi sebelumnya sudah selesai
        $progressSebelumnya = self::where('user_id', $userId)
            ->where('materi_urutan', $materiUrutan - 1)
            ->where('selesai', true)
            ->exists();

        // Jika belum selesai, materi terkunci
        return !$progressSebelumnya;
    }

    /**
     * 🔥 TANDAI MATERI SELESAI
     */
    public static function tandaiMateriSelesai($userId, $materiUrutan)
    {
        return self::updateOrCreate(
            [
                'user_id' => $userId,
                'materi_urutan' => $materiUrutan,
            ],
            [
                'selesai' => true,
            ]
        );
    }

    /**
     * 🔥 TANDAI TES LULUS
     */
    public static function tandaiTesLulus($userId, $materiUrutan)
    {
        return self::updateOrCreate(
            [
                'user_id' => $userId,
                'materi_urutan' => $materiUrutan,
            ],
            [
                'tes_lulus' => true,
            ]
        );
    }

    /**
     * 🔥 CEK APAKAH TES SUDAH LULUS
     */
    public static function isTesLulus($userId, $materiUrutan)
    {
        $progress = self::where('user_id', $userId)
            ->where('materi_urutan', $materiUrutan)
            ->first();

        return $progress ? (bool) $progress->tes_lulus : false;
    }

    /**
     * 🔥 CEK APAKAH MATERI SUDAH SELESAI
     */
    public static function isMateriSelesai($userId, $materiUrutan)
    {
        $progress = self::where('user_id', $userId)
            ->where('materi_urutan', $materiUrutan)
            ->first();

        return $progress ? (bool) $progress->selesai : false;
    }

    /**
     * 🔥 AMBIL STATUS LENGKAP UNTUK SEMUA MATERI
     */
    public static function getStatusForAllMateri($userId)
    {
        $progress = self::where('user_id', $userId)
            ->get()
            ->keyBy('materi_urutan');

        $materi = \App\Models\Materi::orderBy('urutan')->get();

        $result = [];
        foreach ($materi as $item) {
            $p = $progress->get($item->urutan);

            $result[$item->urutan] = [
                'materi' => $item,
                'terkunci' => self::isMateriTerkunci($userId, $item->urutan),
                'tes_lulus' => $p ? (bool) $p->tes_lulus : false,
                'selesai' => $p ? (bool) $p->selesai : false,
            ];
        }

        return $result;
    }
}