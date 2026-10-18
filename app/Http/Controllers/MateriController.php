<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MateriProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /* =====================================================
     | GURU
    ===================================================== */

    public function index()
    {
        $materi = Materi::orderBy('urutan')
            ->orderBy('gaya_belajar')
            ->get();

        return view('guru.materi.index', compact('materi'));
    }

    public function create()
    {
        return view('guru.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'urutan' => 'required|integer|min:1',
            'gaya_belajar' => 'required|in:visual,auditori,kinestetik',
            'file' => 'required|file|max:51200',
        ]);

        $exists = Materi::where('urutan', $request->urutan)
            ->where('gaya_belajar', $request->gaya_belajar)
            ->exists();

        if ($exists) {
            return back()->with('error',
                "Materi ke-{$request->urutan} untuk gaya belajar {$request->gaya_belajar} sudah ada."
            );
        }

        $ext = strtolower($request->file('file')->getClientOriginalExtension());

        $allowed = [
            'visual' => ['pdf', 'ppt', 'pptx', 'jpg', 'png'],
            'auditori' => ['mp3', 'wav'],
            'kinestetik' => ['mp4', 'pdf', 'zip'],
        ];

        if (! in_array($ext, $allowed[$request->gaya_belajar])) {
            return back()->with('error',
                "Format .$ext tidak sesuai untuk gaya belajar {$request->gaya_belajar}"
            );
        }

        $path = $request->file('file')->store('materi', 'public');

        Materi::create([
            'judul' => $request->judul,
            'urutan' => $request->urutan,
            'gaya_belajar' => $request->gaya_belajar,
            'file' => $path,
        ]);

        return redirect('/guru/materi')
            ->with('success', 'Materi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('guru.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'urutan' => 'required|integer|min:1',
            'gaya_belajar' => 'required|in:visual,auditori,kinestetik',
            'file' => 'nullable|file|max:51200',
        ]);

        $exists = Materi::where('urutan', $request->urutan)
            ->where('gaya_belajar', $request->gaya_belajar)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->with('error',
                "Materi ke-{$request->urutan} untuk gaya belajar {$request->gaya_belajar} sudah ada."
            );
        }

        $data = [
            'judul' => $request->judul,
            'urutan' => $request->urutan,
            'gaya_belajar' => $request->gaya_belajar,
        ];

        if ($request->hasFile('file')) {
            $ext = strtolower($request->file('file')->getClientOriginalExtension());

            $allowed = [
                'visual' => ['pdf', 'ppt', 'pptx', 'jpg', 'png'],
                'auditori' => ['mp3', 'wav'],
                'kinestetik' => ['mp4', 'pdf', 'zip'],
            ];

            if (! in_array($ext, $allowed[$request->gaya_belajar])) {
                return back()->with('error',
                    "Format .$ext tidak sesuai untuk gaya belajar {$request->gaya_belajar}"
                );
            }

            $path = $request->file('file')->store('materi', 'public');
            $data['file'] = $path;

            if ($materi->file && Storage::disk('public')->exists($materi->file)) {
                Storage::disk('public')->delete($materi->file);
            }
        }

        $materi->update($data);

        return redirect('/guru/materi')
            ->with('success', 'Materi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->is_default) {
            return back()->with('error', 'Materi bawaan tidak bisa dihapus.');
        }

        if ($materi->file && Storage::disk('public')->exists($materi->file)) {
            Storage::disk('public')->delete($materi->file);
        }

        $materi->delete();

        return redirect('/guru/materi')
            ->with('success', 'Materi berhasil dihapus');
    }

    public function show($urutan)
    {
        $materi = Materi::where('urutan', $urutan)->get();
        return view('guru.materi.show', compact('materi', 'urutan'));
    }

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

    public function previewGuru($id)
    {
        $materi = Materi::findOrFail($id);
        return view('guru.materi.preview', compact('materi'));
    }

    /* =====================================================
     | SISWA
    ===================================================== */

    public function indexSiswa()
{
    $user = Auth::user();
    abort_if($user->role !== 'siswa', 403);

    // Ambil semua materi, kelompokkan per urutan, pilih yang is_default = false jika ada
    $allMateri = Materi::orderBy('urutan')->get();
    $materi = $allMateri->groupBy('urutan')->map(function ($group) {
        // Cari yang is_default = false (clone/upload guru)
        $clone = $group->firstWhere('is_default', false);
        return $clone ?: $group->first(); // jika ada clone, pilih itu, else default pertama
    })->values();

    $materiStatus = MateriProgress::getStatusForAllMateri($user->id);

    return view('siswa.materi.index', [
        'materi' => $materi,
        'materiStatus' => $materiStatus,
        'user' => $user,
    ]);
}

    public function showSiswa($urutan)
{
    $user = Auth::user();
    abort_if($user->role !== 'siswa', 403);

    // 🔥 CEK APAKAH MATERI TERKUNCI (HANYA UNTUK AKSES LANGSUNG VIA URL)
    if ($urutan > 1) {
        $materiSebelumnya = MateriProgress::where('user_id', $user->id)
            ->where('materi_urutan', $urutan - 1)
            ->where('selesai', true)
            ->exists();

        if (!$materiSebelumnya) {
            return redirect()->route('siswa.materi.index')
                ->with('error', 'Selesaikan materi sebelumnya terlebih dahulu!');
        }
    }

    // 🔥 PRIORITAS: cari clone (is_default = false) dulu
    $materi = Materi::where('urutan', $urutan)
        ->where('is_default', false)
        ->first();

    // Jika tidak ada clone, ambil default
    if (!$materi) {
        $materi = Materi::where('urutan', $urutan)
            ->where('is_default', true)
            ->first();
    }

    // Jika tetap tidak ada, tampilkan 404
    if (!$materi) {
        abort(404, 'Materi tidak ditemukan');
    }

    // Cek status untuk materi ini
    $status = MateriProgress::where('user_id', $user->id)
        ->where('materi_urutan', $urutan)
        ->first();

    $materiSelesai = $status ? (bool) $status->selesai : false;
    $tesLulus = $status ? (bool) $status->tes_lulus : false;

    $next_materi = Materi::where('urutan', $urutan + 1)->first();

    return view('siswa.materi.show', compact(
        'materi',
        'user',
        'next_materi',
        'materiSelesai',
        'tesLulus'
    ));
}

    public function selesai($urutan)
    {
        $user = Auth::user();
        abort_if($user->role !== 'siswa', 403);

        // 🔥 TANDAI MATERI SELESAI
        MateriProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'materi_urutan' => $urutan,
            ],
            [
                'selesai' => true,
            ]
        );

        // Update user.materi_selesai
        $user->materi_selesai = MateriProgress::where('user_id', $user->id)
            ->where('selesai', true)
            ->count();
        $user->save();

        // Cek apakah ada tes untuk materi ini
        $tes = \App\Models\Tes::where('materi_urutan', $urutan)
            ->where('tipe', 'tes')
            ->first();

        $message = '✅ Materi berhasil diselesaikan!';
        if ($tes) {
            $message .= ' Sekarang kamu bisa mengerjakan tes.';
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'tes_available' => $tes ? true : false,
                'tes_url' => $tes ? route('siswa.tes.kerjakan', $urutan) : null,
                'materi_urutan' => $urutan,
            ]);
        }

        return redirect()->route('siswa.materi.index')
            ->with('success', $message);
    }
}
