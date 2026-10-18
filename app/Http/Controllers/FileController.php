<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Tampilkan atau unduh file dari storage
     */
    public function show($path)
    {
        // Cek apakah file ada
        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        // Ambil file dan tampilkan langsung
        return Storage::disk('public')->response($path);
    }

    /**
     * Tampilkan file di browser (gambar, PDF, dll)
     * Bisa juga langsung menggunakan response() di atas,
     * tapi method ini lebih eksplisit jika ingin inline.
     */
    public function view($path)
    {
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('public')->get($path);
        $mime = Storage::disk('public')->mimeType($path);

        return response($file, 200)->header('Content-Type', $mime);
    }
}
