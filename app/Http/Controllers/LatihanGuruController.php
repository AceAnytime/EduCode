<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use App\Models\Tes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\GeminiService;

class LatihanGuruController extends Controller
{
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
    private function isOnlyDefaultSoals($materiUrutan)
    {
        $tes = Tes::where('materi_urutan', $materiUrutan)
            ->where('tipe', 'latihan')
            ->with('soal')
            ->get();

        foreach ($tes as $t) {
            foreach ($t->soal as $soal) {
                // Pakai isDefaultSoal yang sudah diperbaiki
                if (!$this->isDefaultSoal($soal->id)) {
                    return false;
                }
            }
        }

        return true;
    }

    /* =======================
       LIST LATIHAN
    ======================= */
    public function index()
    {
        $latihan = Tes::where('tipe', 'latihan')
            ->orderBy('materi_urutan')
            ->get()
            ->groupBy('materi_urutan');

        return view('guru.latihan.index', compact('latihan'));
    }

    /* =======================
       FORM TAMBAH LATIHAN (BANYAK SOAL)
    ======================= */
    public function create()
    {
        return view('guru.latihan.create');
    }

    /* =======================
       SIMPAN LATIHAN (BANYAK SOAL)
    ======================= */
    public function store(Request $request)
    {
        $request->validate([
            'urutan' => 'required|integer',
            'soal' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $tes = Tes::firstOrCreate(
                ['materi_urutan' => $request->urutan, 'tipe' => 'latihan'],
                ['is_default' => false]
            );

            foreach ($request->soal as $s) {
                $gambarPath = null;
                if (isset($s['gambar'])) {
                    $gambarPath = $s['gambar']->store('soal', 'public');
                }

                $tes->soal()->create([
                    'tipe' => $s['tipe'],
                    'pertanyaan' => $s['pertanyaan'],
                    'opsi_a' => $s['opsi_a'] ?? null,
                    'opsi_b' => $s['opsi_b'] ?? null,
                    'opsi_c' => $s['opsi_c'] ?? null,
                    'opsi_d' => $s['opsi_d'] ?? null,
                    'jawaban_pg' => $s['jawaban_pg'] ?? null,
                    'jawaban_esai' => $s['jawaban_esai'] ?? null,
                    'gambar' => $gambarPath,
                    'is_default' => false,
                ]);
            }

            DB::commit();

            return redirect('/guru/latihan')->with('success', 'Latihan berhasil disimpan');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan latihan: ' . $e->getMessage());
        }
    }

    /* =======================
       SIMPAN SATU SOAL (DARI MODAL)
    ======================= */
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
            ['materi_urutan' => $request->materi_urutan, 'tipe' => 'latihan'],
            ['is_default' => false]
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

        return redirect()->back()->with('success', '✅ Soal latihan berhasil ditambahkan');
    }

    /* =======================
       HAPUS LATIHAN PER MATERI (DENGAN PROTEKSI)
    ======================= */
    public function hapusPerMateri($urutan)
    {
        if ($this->isOnlyDefaultSoals($urutan)) {
            return redirect()->back()->with('error', '❌ Tidak dapat menghapus karena hanya tersisa soal default sistem!');
        }

        $tes = Tes::where('materi_urutan', $urutan)
            ->where('tipe', 'latihan')
            ->get();

        $deletedCount = 0;

        foreach ($tes as $t) {
            if (isset($t->is_default) && $t->is_default) {
                continue;
            }

            foreach ($t->soal as $soal) {
                // Hanya hapus jika bukan default asli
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
            return redirect()->back()->with('error', '❌ Tidak ada soal yang bisa dihapus (semua adalah soal default)');
        }

        return redirect('/guru/latihan')->with('success', "✅ $deletedCount soal latihan berhasil dihapus!");
    }

    /* =======================
       GENERATE SOAL AI (GEMINI)
    ======================= */
    public function generateAI(Request $request)
    {
        $request->validate([
            'topik' => 'required|string',
            'jumlah' => 'required|integer|min:1|max:10',
            'jenis' => 'required|string',
        ]);

        $prompt = "Buat {$request->jumlah} soal {$request->jenis} tentang materi C++ '{$request->topik}' untuk latihan pemula.

Format JSON array saja, tanpa teks lain:
[
  {
    \"tipe\": \"pg\",
    \"pertanyaan\": \"Pertanyaan?\",
    \"opsi\": {\"A\": \"...\", \"B\": \"...\", \"C\": \"...\", \"D\": \"...\"},
    \"jawaban\": \"A\"
  },
  {
    \"tipe\": \"esai\",
    \"pertanyaan\": \"Pertanyaan?\",
    \"jawaban_ideal\": \"Jawaban ideal\"
  }
]";

        try {
            $gemini = app(GeminiService::class);
            $text = $gemini->analyze($prompt);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memanggil AI: ' . $e->getMessage()], 500);
        }

        $cleanText = trim(str_replace(['```json', '```', '```JSON'], '', $text));

        if (strpos($cleanText, '[') !== false && strpos($cleanText, ']') !== false) {
            $start = strpos($cleanText, '[');
            $end = strrpos($cleanText, ']');
            $cleanText = substr($cleanText, $start, $end - $start + 1);
        }

        $data = json_decode($cleanText, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            return response()->json(['error' => 'AI gagal menghasilkan format JSON yang valid'], 500);
        }

        $transformedData = [];
        foreach ($data as $index => $soal) {
            if (!isset($soal['tipe']) || !isset($soal['pertanyaan'])) {
                continue;
            }

            $transformedSoal = [
                'tipe' => $soal['tipe'],
                'pertanyaan' => $soal['pertanyaan'],
            ];

            if ($soal['tipe'] === 'pg') {
                if (isset($soal['opsi']) && is_array($soal['opsi'])) {
                    $transformedSoal['opsi'] = $soal['opsi'];
                    $transformedSoal['jawaban'] = $soal['jawaban'] ?? '';
                } elseif (isset($soal['opsi_a'])) {
                    $transformedSoal['opsi'] = [
                        'A' => $soal['opsi_a'],
                        'B' => $soal['opsi_b'],
                        'C' => $soal['opsi_c'],
                        'D' => $soal['opsi_d'],
                    ];
                    $transformedSoal['jawaban'] = $soal['jawaban_pg'] ?? '';
                }
            } elseif ($soal['tipe'] === 'esai') {
                $transformedSoal['jawaban_ideal'] = $soal['jawaban_ideal'] ?? $soal['jawaban_esai'] ?? '';
            }

            $transformedData[] = $transformedSoal;
        }

        if (empty($transformedData)) {
            return response()->json(['error' => 'AI tidak menghasilkan soal yang valid'], 500);
        }

        return response()->json($transformedData);
    }

    /* =======================
       SHOW SOAL PER MATERI – DENGAN FILTER
    ======================= */
    public function showSoal($urutan)
    {
        $tes = Tes::where('materi_urutan', $urutan)
            ->where('tipe', 'latihan')
            ->with('soal')
            ->get();

        $filteredTes = $tes->map(function ($t) {
            $soals = $t->soal->groupBy('pertanyaan');
            $filtered = [];
            foreach ($soals as $pertanyaan => $group) {
                // Ambil non-default jika ada, jika tidak ambil default asli
                $nonDefault = $group->firstWhere('is_default', false);
                if ($nonDefault) {
                    $filtered[] = $nonDefault;
                } else {
                    $filtered[] = $group->first(); // default asli
                }
            }
            $t->soal = collect($filtered);
            return $t;
        });

        return view('guru.latihan.show', [
            'tes' => $filteredTes,
            'urutan' => $urutan
        ]);
    }

    /* =======================
       UPDATE SOAL
    ======================= */
    public function updateSoal(Request $request, $id)
    {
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

        $soal = Soal::findOrFail($id);
        $isDefault = $this->isDefaultSoal($id); // sekarang hanya cek flag soal

        if ($isDefault) {
            // Buat salinan non-default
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
            : '✅ Soal latihan berhasil diperbarui';

        return redirect()->back()->with('success', $message);
    }

    /* =======================
       HAPUS SOAL
    ======================= */
    public function hapusSoal($id)
    {
        $soal = Soal::findOrFail($id);

        // Hanya cek flag is_default pada soal
        if ($this->isDefaultSoal($id)) {
            return redirect()->back()->with('error', '❌ Soal default sistem tidak dapat dihapus!');
        }

        if ($soal->gambar) {
            Storage::disk('public')->delete($soal->gambar);
        }

        $soal->delete();

        return redirect()->back()->with('success', '✅ Soal latihan berhasil dihapus');
    }
}
