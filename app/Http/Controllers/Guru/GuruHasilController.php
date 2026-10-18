<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\HasilTes;
use Illuminate\Http\Request;

class GuruHasilController extends Controller
{
    public function index()
    {
        $hasil = HasilTes::with(['user', 'tes'])->get();
        return view('guru.hasil', compact('hasil'));
    }

    public function show($id)
    {
        $hasil = HasilTes::with(['user', 'tes'])->findOrFail($id);
        return view('guru.hasil-detail', compact('hasil'));
    }
}