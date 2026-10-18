<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Tes;
use App\Models\HasilTes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruTesController extends Controller
{
    /**
     * Tampilkan daftar tes per materi
     */
    public function index()
    {
        $tes = Tes::with('soal')
            ->where('tipe', 'tes')
            ->orderBy('materi_urutan', 'asc')
            ->get()
            ->groupBy('materi_urutan');

        return view('guru.tes.index', compact('tes'));
    }

    /**
     * Tampilkan form create tes
     */
    public function create($materiUrutan = null, $tipe = null)
    {
        return view('guru.tes.create', compact('materiUrutan', 'tipe'));
    }

    /**
     * Simpan tes baru (massal)
     */
    public function store(Request $request)
    {
        $request->validate([
            'materi_urutan' => 'required|integer|min:1',
            'tipe' => 'required|in:tes,latihan',
            'soal' => 'required|array|min:1',
            'soal.*.tipe' => 'required|in:pg,esai',
            'soal.*.pertanyaan' => 'required|string',
        ]);

        $tes = Tes::create([
            'materi_urutan' => $request->materi_urutan,
            'tipe' => $request->tipe,
            'nilai_lulus' => $request->nilai_lulus ?? 70,
            'is_default' => false,
        ]);

        foreach ($request->soal as $s) {
            $gambar = null;
            if (isset($s['gambar']) && $s['gambar']) {
                $gambar = $s['gambar']->store('soal', 'public');
            }

            Soal::create([
                'tes_id' => $tes->id,
                'tipe' => $s['tipe'],
                'pertanyaan' => $s['pertanyaan'],
                'gambar' => $gambar,
                'opsi_a' => $s['opsi_a'] ?? null,
                'opsi_b' => $s['opsi_b'] ?? null,
                'opsi_c' => $s['opsi_c'] ?? null,
                'opsi_d' => $s['opsi_d'] ?? null,
                'jawaban_pg' => $s['jawaban_pg'] ?? null,
                'jawaban_esai' => $s['jawaban_esai'] ?? null,
                'is_default' => false,
            ]);
        }

        return redirect('/guru/tes')->with('success', 'Tes berhasil dibuat!');
    }

    /**
     * STORE SOAL (satu soal) – dipanggil dari modal tambah di show.blade.php
     */
    public function storeSoal(Request $request)
    {
        $request->validate([
            'materi_urutan' => 'required|integer',
            'pertanyaan' => 'required|string',
            'tipe' => 'required|in:pg,esai',
            'opsi_a' => 'nullable|string',
            'opsi_b' => 'nullable|string',
            'opsi_c' => 'nullable|string',
            'opsi_d' => 'nullable|string',
            'jawaban_pg' => 'nullable|in:A,B,C,D',
            'jawaban_esai' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $tes = Tes::firstOrCreate(
            ['materi_urutan' => $request->materi_urutan, 'tipe' => 'tes'],
            ['is_default' => false, 'nilai_lulus' => 70]
        );

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('soal', 'public');
        }

        $tes->soal()->create([
            'tipe' => $request->tipe,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_pg' => $request->jawaban_pg,
            'jawaban_esai' => $request->jawaban_esai,
            'gambar' => $gambarPath,
            'is_default' => false,
        ]);

        return redirect()->back()->with('success', 'Soal tes berhasil ditambahkan.');
    }

    /**
     * UPDATE SOAL – jika default, buat salinan non-default; jika non-default, update langsung
     */
    public function updateSoal(Request $request, $id)
    {
        $soal = Soal::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required|string',
            'tipe' => 'required|in:pg,esai',
            'opsi_a' => 'nullable|string',
            'opsi_b' => 'nullable|string',
            'opsi_c' => 'nullable|string',
            'opsi_d' => 'nullable|string',
            'jawaban_pg' => 'nullable|in:A,B,C,D',
            'jawaban_esai' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $isDefault = $this->isDefaultSoal($id);

        if ($isDefault) {
            $newSoal = $soal->replicate();
            $newSoal->is_default = false;
            $newSoal->save();
            $targetSoal = $newSoal;
        } else {
            $targetSoal = $soal;
        }

        $gambarPath = $targetSoal->gambar;
        if ($request->hasFile('gambar')) {
            if ($targetSoal->gambar) {
                Storage::disk('public')->delete($targetSoal->gambar);
            }
            $gambarPath = $request->file('gambar')->store('soal', 'public');
        }

        $targetSoal->update([
            'pertanyaan' => $request->pertanyaan,
            'tipe' => $request->tipe,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_pg' => $request->jawaban_pg,
            'jawaban_esai' => $request->jawaban_esai,
            'gambar' => $gambarPath,
        ]);

        $message = $isDefault
            ? 'Soal default telah disalin dan diperbarui (default asli tetap tersimpan).'
            : 'Soal berhasil diperbarui.';

        return redirect()->back()->with('success', $message);
    }

    // =========================================================
    // METHOD UNTUK MENAMPILKAN SOAL DENGAN FILTER
    // =========================================================

    /**
     * Tampilkan detail tes per materi – dengan filter: sembunyikan default yang sudah memiliki salinan
     */
    public function materi($materiUrutan)
    {
        $tes = Tes::with('soal')
            ->where('materi_urutan', $materiUrutan)
            ->where('tipe', 'tes')
            ->get();

        $filteredTes = $tes->map(function ($t) {
            $soals = $t->soal->groupBy('pertanyaan');
            $filtered = [];
            foreach ($soals as $pertanyaan => $group) {
                $nonDefault = $group->firstWhere('is_default', false);
                if ($nonDefault) {
                    $filtered[] = $nonDefault;
                } else {
                    $filtered[] = $group->first();
                }
            }
            $t->soal = collect($filtered);
            return $t;
        });

        return view('guru.tes.show', [
            'tes' => $filteredTes,
            'urutan' => $materiUrutan
        ]);
    }

    /**
     * Tampilkan detail tes per materi dengan tipe – filter juga
     */
    public function detail($materiUrutan, $tipe)
    {
        $tes = Tes::with('soal')
            ->where('materi_urutan', $materiUrutan)
            ->where('tipe', $tipe)
            ->get();

        $filteredTes = $tes->map(function ($t) {
            $soals = $t->soal->groupBy('pertanyaan');
            $filtered = [];
            foreach ($soals as $pertanyaan => $group) {
                $nonDefault = $group->firstWhere('is_default', false);
                if ($nonDefault) {
                    $filtered[] = $nonDefault;
                } else {
                    $filtered[] = $group->first();
                }
            }
            $t->soal = collect($filtered);
            return $t;
        });

        return view('guru.tes.detail', [
            'tes' => $filteredTes,
            'materiUrutan' => $materiUrutan,
            'tipe' => $tipe
        ]);
    }

    // =========================================================
    // LEADERBOARD / PERINGKAT
    // =========================================================

    /**
     * Tampilkan leaderboard per tes (skor tertinggi, durasi tercepat jika skor sama)
     */
    public function leaderboard($tesId)
    {
        $tes = Tes::findOrFail($tesId);

        $peringkat = HasilTes::where('tes_id', $tesId)
            ->where('tipe', 'tes')
            ->orderBy('skor', 'desc')      // skor tertinggi dulu
            ->orderBy('durasi', 'asc')     // jika skor sama, durasi tercepat dulu
            ->with('user')                 // eager loading relasi user
            ->get();

        return view('guru.tes.leaderboard', compact('tes', 'peringkat'));
    }

    // =========================================================
    // METHOD LAINNYA
    // =========================================================

    /**
     * CEK APAKAH SOAL DEFAULT ASLI (hanya berdasarkan flag is_default pada soal)
     */
    private function isDefaultSoal($soalId)
    {
        $soal = Soal::find($soalId);
        if (!$soal) return false;

        // Hanya cek flag is_default di soal, abaikan tes
        return isset($soal->is_default) && $soal->is_default;
    }

    /**
     * CEK APAKAH TES HANYA TERDIRI DARI SOAL DEFAULT ASLI
     */
    private function isOnlyDefaultSoals($materiUrutan, $tipe)
    {
        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', $tipe)
            ->with('soal')
            ->get();

        foreach ($tes as $t) {
            foreach ($t->soal as $soal) {
                if (!$this->isDefaultSoal($soal->id)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Edit tes
     */
    public function edit($id)
    {
        $tes = Tes::with('soal')->findOrFail($id);
        return view('guru.tes.edit', compact('tes'));
    }

    /**
     * Update tes
     */
    public function update(Request $request, $id)
    {
        $tes = Tes::findOrFail($id);

        $request->validate([
            'materi_urutan' => 'required|integer|min:1',
            'nilai_lulus' => 'nullable|integer|min:0|max:100',
        ]);

        $tes->update([
            'materi_urutan' => $request->materi_urutan,
            'nilai_lulus' => $request->nilai_lulus ?? 70,
        ]);

        return redirect('/guru/tes')->with('success', 'Tes berhasil diupdate!');
    }

    /**
     * Hapus soal (dengan proteksi soal default asli)
     */
    public function destroy($id)
    {
        $soal = Soal::findOrFail($id);

        if ($this->isDefaultSoal($id)) {
            return redirect()->back()->with('error', 'Soal default sistem tidak dapat dihapus!');
        }

        if ($soal->gambar) {
            Storage::disk('public')->delete($soal->gambar);
        }

        $soal->delete();

        return redirect()->back()->with('success', 'Soal berhasil dihapus!');
    }

    /**
     * Hapus seluruh tes per materi
     */
    public function hapusTes($materiUrutan, $tipe)
    {
        if ($this->isOnlyDefaultSoals($materiUrutan, $tipe)) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus karena hanya tersisa soal default sistem!');
        }

        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', $tipe)
            ->get();

        $deletedCount = 0;

        foreach ($tes as $t) {
            if (isset($t->is_default) && $t->is_default) {
                continue;
            }

            foreach ($t->soal as $soal) {
                if (!$this->isDefaultSoal($soal->id)) {
                    if ($soal->gambar) {
                        Storage::disk('public')->delete($soal->gambar);
                    }
                    $soal->delete();
                    $deletedCount++;
                }
            }

            if ($t->soal()->count() == 0) {
                $t->delete();
            }
        }

        if ($deletedCount == 0) {
            return redirect()->back()->with('error', 'Tidak ada soal yang bisa dihapus (semua adalah soal default)');
        }

        return redirect('/guru/tes')->with('success', "$deletedCount soal berhasil dihapus!");
    }
}
