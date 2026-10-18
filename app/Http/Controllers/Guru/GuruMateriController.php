<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruMateriController extends Controller
{
    /**
     * Daftar semua materi (halaman guru)
     */
    public function index()
    {
        $materi = Materi::orderBy('urutan')->get();
        return view('guru.materi.index', compact('materi'));
    }

    /**
     * Form edit materi
     */
    public function edit(Materi $materi)
    {
        return view('guru.materi.edit', compact('materi'));
    }

    /**
     * Simpan perubahan materi (konten + info)
     */
    public function update(Request $request, Materi $materi)
{
    $validated = $request->validate([
        'judul'        => 'required|string|max:255',
        'urutan'       => 'required|integer|min:1',
        'konten'       => 'nullable|string',
        'file'         => 'nullable|file|mimes:pdf,ppt,pptx,mp4,mp3,wav,jpg,png,zip|max:51200',
    ]);

    // Jika materi yang diedit adalah DEFAULT
    if ($materi->is_default) {
        // Cari clone yang sudah ada untuk urutan dan gaya_belajar yang sama
        $clone = Materi::where('urutan', $request->urutan)
            ->where('gaya_belajar', $materi->gaya_belajar)
            ->where('is_default', false)
            ->first();

        // Data untuk clone (ambil dari default, modifikasi sesuai request)
        $cloneData = $materi->replicate()->toArray();
        unset($cloneData['id'], $cloneData['created_at'], $cloneData['updated_at']);
        $cloneData['is_default'] = false;
        $cloneData['judul'] = $request->input('judul');
        $cloneData['urutan'] = $request->input('urutan');

        // ========================================
        // 🔥 PERBAIKAN: Prioritas File > Konten
        // ========================================
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materi', 'public');
            $cloneData['file'] = $path;
            // Jika upload file, konten dihapus agar file tampil
            $cloneData['konten'] = null;
        } else {
            // Tidak upload file baru, gunakan file default (jika ada)
            $cloneData['file'] = $materi->file;
            if ($materi->file) {
                // Jika default memiliki file, konten dihapus agar file tampil
                $cloneData['konten'] = null;
            } else {
                // Tidak ada file, gunakan konten (dari request atau default)
                $cloneData['konten'] = $request->filled('konten') ? $request->input('konten') : $materi->konten;
            }
        }

        if ($clone) {
            // Update clone yang sudah ada
            $clone->update($cloneData);
            $message = 'Materi default telah diperbarui (clone yang sudah ada diupdate).';
        } else {
            // Buat clone baru
            Materi::create($cloneData);
            $message = 'Materi default telah dikloning dan diperbarui.';
        }

        return redirect()
            ->route('guru.materi.index')
            ->with('success', $message);
    }

    // Jika materi yang diedit adalah NON-DEFAULT (clone), update langsung
    if ($request->hasFile('file')) {
        if ($materi->file && Storage::disk('public')->exists($materi->file)) {
            Storage::disk('public')->delete($materi->file);
        }
        $validated['file'] = $request->file('file')->store('materi', 'public');
        // Jika upload file pada clone, konten dihapus agar file tampil
        $validated['konten'] = null;
    } else {
        unset($validated['file']);
    }

    $validated['is_default'] = false;
    $materi->update($validated);

    return redirect()
        ->route('guru.materi.index')
        ->with('success', 'Materi berhasil diperbarui.');
}

    /**
     * Buat materi baru
     */
    public function create()
    {
        $nextUrutan = (Materi::max('urutan') ?? 0) + 1;
        return view('guru.materi.create', compact('nextUrutan'));
    }

    /**
     * Simpan materi baru
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'judul'        => 'required|string|max:255',
        'urutan'       => 'required|integer|min:1|unique:materi,urutan',
        'konten'       => 'nullable|string',
        'file'         => 'nullable|file|mimes:pdf,ppt,pptx,mp4,mp3,wav,jpg,png,zip|max:51200',
    ]);

    if ($request->hasFile('file')) {
        $validated['file'] = $request->file('file')->store('materi', 'public');
    }

    // 🔥 PASTIKAN is_default = false (materi upload guru)
    $validated['is_default'] = false;

    Materi::create($validated);

    return redirect()
        ->route('guru.materi.index')
        ->with('success', 'Materi baru berhasil ditambahkan.');
}

    /**
     * Hapus materi
     */
    public function destroy(Materi $materi)
    {
        if ($materi->is_default) {
            return back()->with('error', 'Materi bawaan tidak bisa dihapus.');
        }

        if ($materi->file && Storage::disk('public')->exists($materi->file)) {
            Storage::disk('public')->delete($materi->file);
        }

        $materi->delete();

        return redirect()
            ->route('guru.materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Hapus semua materi berdasarkan urutan
     */
    public function destroyByUrutan($urutan)
    {
        $semuaBaris = Materi::where('urutan', $urutan)->get();

        $bisaDihapus = $semuaBaris->where('is_default', false);
        $dilindungi  = $semuaBaris->where('is_default', true);

        if ($bisaDihapus->isEmpty()) {
            return back()->with('error',
                "Materi {$urutan} hanya berisi konten bawaan yang tidak bisa dihapus."
            );
        }

        foreach ($bisaDihapus as $materi) {
            if ($materi->file && Storage::disk('public')->exists($materi->file)) {
                Storage::disk('public')->delete($materi->file);
            }
            $materi->delete();
        }

        $pesan = "Konten guru untuk Materi {$urutan} berhasil dihapus.";
        if ($dilindungi->isNotEmpty()) {
            $pesan .= ' Konten bawaan tetap dipertahankan.';
        }

        return redirect('/guru/materi')->with('success', $pesan);
    }

    /**
     * Preview konten materi khusus guru
     */
    public function preview($id)
    {
        $materi = Materi::findOrFail($id);
        return view('guru.materi.preview', compact('materi'));
    }
}
