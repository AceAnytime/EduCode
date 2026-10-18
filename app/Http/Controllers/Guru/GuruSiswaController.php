<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HasilTes;
use Illuminate\Http\Request;

class GuruSiswaController extends Controller
{
    public function index()
    {
        $siswa = User::where('role', 'siswa')->get();
        return view('guru.siswa', compact('siswa'));
    }

    public function show($id)
    {
        $siswa = User::findOrFail($id);
        return view('guru.siswa-detail', compact('siswa'));
    }

    public function latihan($id)
    {
        $siswa = User::findOrFail($id);
        $latihan = HasilTes::where('user_id', $id)
            ->whereHas('tes', function($q) {
                $q->where('tipe', 'latihan');
            })
            ->get();
        return response()->json($latihan);
    }

    public function tes($id)
    {
        $siswa = User::findOrFail($id);
        $tes = HasilTes::where('user_id', $id)
            ->whereHas('tes', function($q) {
                $q->where('tipe', 'tes');
            })
            ->get();
        return response()->json($tes);
    }
}