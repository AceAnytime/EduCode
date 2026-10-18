<?php

namespace App\Http\Controllers;

use App\Models\Tes;
use App\Models\Soal;
use App\Models\HasilTes;
use App\Models\MateriProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TesController extends Controller
{
    /**
     * Tampilkan daftar tes per materi (untuk guru)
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
     * Simpan tes baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'materi_urutan' => 'required|integer|min:1',
            'tipe' => 'required|in:tes,latihan',
            'nilai_lulus' => 'required|integer|min:0|max:100',
            'maksimal_percobaan' => 'required|integer|min:0',
            'soal' => 'required|array|min:1',
            'soal.*.tipe' => 'required|in:pg,esai',
            'soal.*.pertanyaan' => 'required|string',
        ]);

        $tes = Tes::create([
            'materi_urutan' => $request->materi_urutan,
            'tipe' => $request->tipe,
            'nilai_lulus' => $request->nilai_lulus ?? 70,
            'maksimal_percobaan' => $request->maksimal_percobaan ?? 0,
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
     * Tampilkan detail soal per materi
     */
    public function show($materiUrutan)
    {
        $tes = Tes::with('soal')
            ->where('materi_urutan', $materiUrutan)
            ->where('tipe', 'tes')
            ->get();

        return view('guru.tes.show', compact('tes', 'materiUrutan'));
    }

    /**
     * Hapus semua tes per materi
     */
    public function hapusPerMateri($materiUrutan)
    {
        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', 'tes')
            ->get();

        foreach ($tes as $t) {
            $t->soal()->delete();
            $t->delete();
        }

        return redirect('/guru/tes')->with('success', 'Tes materi ke-' . $materiUrutan . ' berhasil dihapus!');
    }

    /**
     * Hapus soal per ID
     */
    public function destroy($id)
    {
        $soal = Soal::findOrFail($id);
        $soal->delete();

        return redirect()->back()->with('success', 'Soal berhasil dihapus!');
    }

    // =========================================================
    // METHOD UNTUK SISWA
    // =========================================================

    /**
     * Tampilkan daftar tes untuk siswa
     */
    public function indexSiswa()
    {
        $tes = Tes::with('soal')
            ->where('tipe', 'tes')
            ->orderBy('materi_urutan', 'asc')
            ->get()
            ->groupBy('materi_urutan');

        return view('siswa.tes.index', compact('tes'));
    }

    /**
     * Tampilkan halaman pengerjaan tes
     */
    public function kerjakan($materiUrutan)
    {
        // Cek apakah materi sudah selesai
        $materiSelesai = MateriProgress::where('user_id', Auth::id())
            ->where('materi_urutan', $materiUrutan)
            ->where('selesai', true)
            ->exists();

        if (!$materiSelesai) {
            return redirect()->route('siswa.tes.index')
                ->with('error', 'Selesaikan materi ' . $materiUrutan . ' terlebih dahulu!');
        }

        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', 'tes')
            ->first();

        if (!$tes) {
            return redirect()->back()->with('error', 'Tes tidak ditemukan untuk materi ini.');
        }

        // Cek apakah pernah lulus
        $pernahLulus = HasilTes::where('tes_id', $tes->id)
            ->where('user_id', Auth::id())
            ->where('tipe', 'tes')
            ->where('status', 'lulus')
            ->exists();

        if ($pernahLulus) {
            return redirect()->route('siswa.tes.hasil', $tes->id)
                ->with('info', 'Kamu sudah lulus tes ini.');
        }

        // Hitung jumlah percobaan (hanya untuk info di view)
        $jumlahPercobaan = HasilTes::where('tes_id', $tes->id)
            ->where('user_id', Auth::id())
            ->where('tipe', 'tes')
            ->count();

        // Ambil 20 soal PG secara acak
        $soal = Soal::where('tes_id', $tes->id)->where('tipe', 'pg')->get();
        $soalTerurut = $soal->shuffle()->take(20);

        if ($soalTerurut->count() < 20) {
            $soalTerurut = $soal->shuffle();
        }

        return view('siswa.tes.kerjakan', compact(
            'tes',
            'soalTerurut',
            'materiUrutan',
            'jumlahPercobaan'
        ));
    }

    /**
     * Submit jawaban tes (skor dasar, durasi untuk sorting)
     */
    public function submit(Request $request)
    {
        $request->validate([
            'tes_id' => 'required|exists:tes,id',
            'jawaban' => 'required|array',
            'soal_ids' => 'nullable|string',
            'durasi' => 'nullable|integer|min:0',
        ]);

        $tes = Tes::findOrFail($request->tes_id);
        $durasi = $request->input('durasi', 0);

        // Ambil soal yang dikerjakan
        $soalIds = $request->filled('soal_ids') ? explode(',', $request->soal_ids) : [];
        $soal = Soal::whereIn('id', $soalIds)->where('tipe', 'pg')->get();

        if ($soal->isEmpty()) {
            $soal = Soal::where('tes_id', $tes->id)->where('tipe', 'pg')->get();
        }

        // Hitung jawaban benar
        $totalSoal = $soal->count();
        $jawabanBenar = 0;
        $detailJawaban = [];

        foreach ($soal as $s) {
            $jawabanUser = $request->jawaban[$s->id] ?? null;
            $isBenar = ($jawabanUser == $s->jawaban_pg);
            if ($isBenar) $jawabanBenar++;

            $detailJawaban[$s->id] = [
                'soal_id' => $s->id,
                'soal' => $s->pertanyaan,
                'tipe' => $s->tipe,
                'jawaban_user' => $jawabanUser,
                'jawaban_benar' => $s->jawaban_pg,
                'is_benar' => $isBenar,
            ];
        }

        // Skor dasar (tanpa bonus)
        $skorDasar = ($totalSoal > 0) ? round(($jawabanBenar / $totalSoal) * 100) : 0;

        // Bonus kecepatan dihitung tetapi tidak disimpan sebagai skor,
        // hanya digunakan untuk sorting di leaderboard (durasi)
        // Kita tetap simpan durasi

        // Status berdasarkan skor dasar
        $status = ($skorDasar >= ($tes->nilai_lulus ?? 70)) ? 'lulus' : 'tidak_lulus';

        // Percobaan ke berapa
        $percobaanKe = HasilTes::where('tes_id', $tes->id)
            ->where('user_id', Auth::id())
            ->where('tipe', 'tes')
            ->max('percobaan');
        $percobaanKe = $percobaanKe ? $percobaanKe + 1 : 1;

        // Simpan hasil
        $hasil = HasilTes::create([
            'user_id' => Auth::id(),
            'tes_id' => $tes->id,
            'skor' => $skorDasar,
            'durasi' => $durasi,
            'skor_dasar' => $skorDasar,
            'status' => $status,
            'jawaban_detail' => $detailJawaban,
            'jawaban_user' => $request->jawaban,
            'tipe' => 'tes',
            'percobaan' => $percobaanKe,
        ]);

        // Update progress jika lulus
        if ($status == 'lulus') {
            MateriProgress::updateOrCreate(
                ['user_id' => Auth::id(), 'materi_urutan' => $tes->materi_urutan],
                ['tes_lulus' => true]
            );
        }

        $pesan = 'Tes berhasil disubmit! (Percobaan ke-' . $percobaanKe . ')';
        if ($status == 'lulus') {
            $pesan = 'Selamat! Kamu lulus tes ini!';
        } else {
            $pesan .= ' Silakan coba lagi sampai lulus.';
        }

        return redirect()->route('siswa.tes.hasil', $tes->id)
            ->with($status == 'lulus' ? 'success' : 'error', $pesan);
    }

    /**
     * Tampilkan hasil tes
     */
    public function hasil($id)
    {
        $tes = Tes::findOrFail($id);

        $hasil = HasilTes::where('tes_id', $id)
            ->where('user_id', Auth::id())
            ->where('tipe', 'tes')
            ->orderBy('percobaan', 'desc')
            ->first();

        if (!$hasil) {
            return redirect()->route('siswa.tes.index')
                ->with('error', 'Hasil tes tidak ditemukan.');
        }

        $soal = Soal::where('tes_id', $tes->id)->get();
        $detailJawaban = $hasil->jawaban_detail ?? [];

        return view('siswa.tes.hasil', compact('tes', 'hasil', 'soal', 'detailJawaban'));
    }

    // =========================================================
    // METHOD UNTUK LATIHAN (tetap dipertahankan)
    // =========================================================

    public function indexLatihan()
    {
        $latihan = Tes::with('soal')
            ->where('tipe', 'latihan')
            ->orderBy('materi_urutan', 'asc')
            ->get()
            ->groupBy('materi_urutan');

        return view('siswa.latihan.index', compact('latihan'));
    }

    public function kerjakanLatihan($materiUrutan)
    {
        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', 'latihan')
            ->first();

        if (!$tes) {
            return redirect()->back()->with('error', 'Latihan tidak ditemukan untuk materi ini.');
        }

        $soal = Soal::where('tes_id', $tes->id)->where('tipe', 'pg')->get();
        $soalTerurut = $soal->shuffle()->take(20);

        if ($soalTerurut->count() < 20) {
            $soalTerurut = $soal->shuffle();
        }

        return view('siswa.latihan.kerjakan', compact('tes', 'soalTerurut', 'materiUrutan'));
    }

    public function submitLatihan(Request $request)
    {
        $request->validate([
            'tes_id' => 'required|exists:tes,id',
            'jawaban' => 'required|array',
            'soal_ids' => 'nullable|string',
        ]);

        $tes = Tes::findOrFail($request->tes_id);

        $soalIds = $request->filled('soal_ids') ? explode(',', $request->soal_ids) : [];
        $soal = Soal::whereIn('id', $soalIds)->where('tipe', 'pg')->get();

        if ($soal->isEmpty()) {
            $soal = Soal::where('tes_id', $tes->id)->where('tipe', 'pg')->get();
        }

        $totalSoal = $soal->count();
        $jawabanBenar = 0;
        $detailJawaban = [];

        foreach ($soal as $s) {
            $jawabanUser = $request->jawaban[$s->id] ?? null;

            $isBenar = ($jawabanUser == $s->jawaban_pg);
            if ($isBenar) {
                $jawabanBenar++;
            }

            $detailJawaban[$s->id] = [
                'soal_id' => $s->id,
                'soal' => $s->pertanyaan,
                'tipe' => $s->tipe,
                'jawaban_user' => $jawabanUser,
                'jawaban_benar' => $s->jawaban_pg,
                'is_benar' => $isBenar,
            ];
        }

        $skor = ($totalSoal > 0) ? round(($jawabanBenar / $totalSoal) * 100) : 0;
        $status = $skor >= 70 ? 'lulus' : 'tidak_lulus';

        HasilTes::where('user_id', Auth::id())
            ->where('tes_id', $tes->id)
            ->where('tipe', 'latihan')
            ->delete();

        $hasil = HasilTes::create([
            'user_id' => Auth::id(),
            'tes_id' => $tes->id,
            'skor' => $skor,
            'status' => $status,
            'jawaban_detail' => $detailJawaban,
            'jawaban_user' => $request->jawaban,
            'tipe' => 'latihan',
            'percobaan' => 1,
        ]);

        return redirect()->route('siswa.latihan.hasil', $tes->id)
            ->with('success', 'Latihan selesai! Skor: ' . $skor);
    }

    public function hasilLatihan($id)
    {
        $tes = Tes::findOrFail($id);
        $hasil = HasilTes::where('tes_id', $id)
            ->where('user_id', Auth::id())
            ->where('tipe', 'latihan')
            ->first();

        if (!$hasil) {
            return redirect()->route('siswa.latihan.index')
                ->with('error', 'Hasil latihan tidak ditemukan.');
        }

        $soal = Soal::where('tes_id', $tes->id)->get();
        $detailJawaban = $hasil->jawaban_detail ?? [];

        return view('siswa.latihan.hasil', compact('tes', 'hasil', 'soal', 'detailJawaban'));
    }
}
