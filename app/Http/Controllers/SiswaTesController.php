<?php

namespace App\Http\Controllers;

use App\Models\HasilTes;
use App\Models\JawabanSiswa;
use App\Models\Soal;
use App\Models\Tes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaTesController extends Controller
{
    /* =========================
       LIST TES SISWA
    ========================= */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        // Show tests for all completed materials (materi_urutan <= materi_selesai)
        $tesList = Tes::withCount('soal')
            ->with(['hasilTes' => function ($q) use ($user) {
                $q->where('user_id', $user->id)->latest();
            }])
            ->where('materi_urutan', '<=', $user->materi_selesai)
            ->where('tipe', 'tes')
            ->orderBy('materi_urutan')
            ->get()
            ->map(function ($tes) {
                // Get the single hasilTes for this user (should be only one)
                $tes->hasilTes = $tes->hasilTes->first();

                return $tes;
            });

        return view('siswa.tes.index', compact('tesList'));
    }

    /* =========================
       KERJAKAN TES
    ========================= */
    public function kerjakan($materi)
    {
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        if ($materi > $user->materi_selesai + 1) {
            return redirect('/tes')
                ->with('error', 'Anda belum dapat mengakses tes ini. Selesaikan materi sebelumnya terlebih dahulu.');
        }

        $tes = Tes::where('materi_urutan', $materi)
            ->with('soal')
            ->first();

        if (! $tes) {
            return redirect('/tes')
                ->with('error', 'Tes untuk materi ini belum tersedia.');
        }

        return view('siswa.tes.tes', compact('tes'));
    }

    /* =========================
       SUBMIT TES
    ========================= */
    public function submit(Request $request)
    {
        $request->validate([
            'tes_id' => 'required|exists:tes,id',
            'jawaban' => 'required|array',
        ]);

        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        $tes = Tes::findOrFail($request->tes_id);

        // Hapus jawaban sebelumnya untuk tes ini oleh siswa ini (hanya tes, bukan latihan)
        JawabanSiswa::where('tes_id', $tes->id)
            ->where('user_id', $user->id)
            ->where('is_latihan', false)
            ->delete();

        $totalSoal = 0;
        $jawabanBenar = 0;

        foreach ($request->jawaban as $soalId => $jawaban) {

            $soal = Soal::find($soalId);
            if (! $soal) {
                continue;
            }

            // Simpan jawaban siswa untuk tes
            JawabanSiswa::create([
                'tes_id' => $tes->id,
                'soal_id' => $soal->id,
                'user_id' => $user->id,
                'jawaban' => $jawaban,
                'is_latihan' => false,
            ]);

            // Hitung nilai (khusus PG)
            if ($soal->tipe === 'pg') {
                $totalSoal++;

                if (strtoupper($jawaban) === strtoupper($soal->jawaban_pg)) {
                    $jawabanBenar++;
                }
            }
        }

        // Hitung skor
        $skor = $totalSoal > 0
            ? round(($jawabanBenar / $totalSoal) * 100)
            : null;

        $status = $skor >= $tes->nilai_lulus ? 'lulus' : 'tidak_lulus';

        // Simpan atau update hasil tes
        HasilTes::updateOrCreate(
            [
                'tes_id' => $tes->id,
                'user_id' => $user->id,
            ],
            [
                'skor' => $skor,
                'status' => $status,
            ]
        );

        // Jika lulus, buka materi selanjutnya
        if ($status === 'lulus') {
            if ($user->materi_selesai < $tes->materi_urutan + 1) {
                $user->update([
                    'materi_selesai' => $tes->materi_urutan + 1,
                ]);
            }
        }

        session(['test_score' => $skor]);

        return redirect('/dashboard');
    }

    /* =========================
       HAPUS SCORE SESSION
    ========================= */
    public function clearTestScore()
    {
        session()->forget('test_score');

        return response()->json(['success' => true]);
    }

    /* =========================
       LIST LATIHAN SISWA
    ========================= */
    public function indexLatihan()
    {
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        // Show practice for all completed materials (materi_urutan <= materi_selesai)
        $latihanList = Tes::withCount('soal')
            ->where('materi_urutan', '<=', $user->materi_selesai)
            ->where('tipe', 'latihan')
            ->orderBy('materi_urutan')
            ->get();

        return view('siswa.latihan.index', compact('latihanList', 'user'));
    }

    /* =========================
       KERJAKAN LATIHAN
    ========================= */
    public function kerjakanLatihan($materi)
    {
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        if ($materi > $user->materi_selesai + 1) {
            return redirect('/latihan')
                ->with('error', 'Anda belum dapat mengakses latihan ini. Selesaikan materi sebelumnya terlebih dahulu.');
        }

        $tes = Tes::where('materi_urutan', $materi)
            ->where('tipe', 'latihan')
            ->with('soal')
            ->first();

        if (! $tes) {
            return redirect('/latihan')
                ->with('error', 'Latihan untuk materi ini belum tersedia.');
        }

        return view('siswa.latihan.latihan', compact('tes'));
    }

    /* =========================
       SUBMIT LATIHAN
    ========================= */
    public function submitLatihan(Request $request)
    {
        $request->validate([
            'tes_id' => 'required|exists:tes,id',
            'jawaban' => 'required|array',
        ]);

        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses ditolak');
        }

        $tes = Tes::findOrFail($request->tes_id);

        // Hapus jawaban sebelumnya untuk latihan ini oleh siswa ini
        JawabanSiswa::where('tes_id', $tes->id)
            ->where('user_id', $user->id)
            ->where('is_latihan', true)
            ->delete();

        $totalSoal = 0;
        $jawabanBenar = 0;

        foreach ($request->jawaban as $soalId => $jawaban) {

            $soal = Soal::find($soalId);
            if (! $soal) {
                continue;
            }

            // Simpan jawaban siswa untuk latihan
            JawabanSiswa::create([
                'tes_id' => $tes->id,
                'soal_id' => $soal->id,
                'user_id' => $user->id,
                'jawaban' => $jawaban,
                'is_latihan' => true,
            ]);

            // Hitung nilai (khusus PG)
            if ($soal->tipe === 'pg') {
                $totalSoal++;

                if (strtoupper($jawaban) === strtoupper($soal->jawaban_pg)) {
                    $jawabanBenar++;
                }
            }
        }

        // Hitung skor untuk latihan
        $skor = $totalSoal > 0
            ? round(($jawabanBenar / $totalSoal) * 100)
            : null;

        session(['latihan_score' => $skor]);

        return redirect('/dashboard');
    }
}
