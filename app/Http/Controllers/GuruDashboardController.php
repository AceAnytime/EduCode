<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use App\Models\Tes;
use App\Models\HasilTes;
use App\Models\HasilPraktik;
use Illuminate\Http\Request;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $totalMateri = Materi::count();
        $totalSiswa = User::where('role', 'siswa')->count();

        $totalTes = Tes::where('tipe', 'tes')->count();
        $totalLatihan = Tes::where('tipe', 'latihan')->count();
        $totalPraktik = HasilPraktik::count();

        $rataPraktik = HasilPraktik::whereNotNull('rating')->avg('rating');
        $rataPraktik = $rataPraktik ? round($rataPraktik, 1) : 0;

        $siswa = User::where('role', 'siswa')->get();
        $laporan = [];

        foreach ($siswa as $s) {
            $materiSelesai = $s->materi_selesai ?? 0;

            $latihanData = HasilTes::where('user_id', $s->id)
                ->whereHas('tes', function($q) {
                    $q->where('tipe', 'latihan');
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    $detail = $item->jawaban_detail ?? [];
                    if (is_string($detail)) {
                        $detail = json_decode($detail, true) ?? [];
                    }
                    if (!is_array($detail)) {
                        $detail = [];
                    }

                    $benar = 0;
                    $salah = 0;
                    $total = 0;

                    foreach ($detail as $d) {
                        $total++;
                        if (isset($d['is_benar']) && $d['is_benar'] === true) {
                            $benar++;
                        } elseif (isset($d['is_benar']) && $d['is_benar'] === false) {
                            $salah++;
                        }
                    }

                    return [
                        'materi' => $item->tes->materi_urutan ?? '?',
                        'nilai' => $item->skor ?? 0,
                        'benar' => $benar,
                        'salah' => $salah,
                        'total' => $total,
                        'detail_jawaban' => $detail,
                        'tanggal' => $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-',
                        'status' => $item->status ?? 'belum',
                        'has_detail' => !empty($detail) && count($detail) > 0
                    ];
                });

            $tesData = HasilTes::where('user_id', $s->id)
                ->whereHas('tes', function($q) {
                    $q->where('tipe', 'tes');
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    $detail = $item->jawaban_detail ?? [];
                    if (is_string($detail)) {
                        $detail = json_decode($detail, true) ?? [];
                    }
                    if (!is_array($detail)) {
                        $detail = [];
                    }

                    $benar = 0;
                    $salah = 0;
                    $total = 0;

                    foreach ($detail as $d) {
                        $total++;
                        if (isset($d['is_benar']) && $d['is_benar'] === true) {
                            $benar++;
                        } elseif (isset($d['is_benar']) && $d['is_benar'] === false) {
                            $salah++;
                        }
                    }

                    return [
                        'materi' => $item->tes->materi_urutan ?? '?',
                        'skor' => $item->skor ?? 0,
                        'status' => $item->status ?? 'belum',
                        'benar' => $benar,
                        'salah' => $salah,
                        'total' => $total,
                        'detail_jawaban' => $detail,
                        'tanggal' => $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-',
                        'has_detail' => !empty($detail) && count($detail) > 0
                    ];
                });

            // =========================================================
            // DATA PRAKTIK
            // =========================================================
            $praktikData = HasilPraktik::where('user_id', $s->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($item) {
                    try {
                        $id = $item->id;
                        $feedbackText = $item->feedback;

                        // Proses feedback
                        if ($feedbackText) {
                            if (is_string($feedbackText) && str_starts_with(trim($feedbackText), '{')) {
                                try {
                                    $parsed = json_decode($feedbackText, true);
                                    if (isset($parsed['feedback'])) {
                                        $feedbackText = $parsed['feedback'];
                                    } elseif (isset($parsed['message'])) {
                                        $feedbackText = $parsed['message'];
                                    }
                                } catch (\Exception $e) {
                                    // Jika gagal parse, biarkan sebagai string asli
                                }
                            }
                            $feedbackText = str_replace(['\\n', '\\"', '\\t'], ["\n", '"', "\t"], $feedbackText);
                        }

                        // Ekstrak rating dari feedback
                        $rating = $item->rating;
                        if ($rating === null && $feedbackText) {
                            if (preg_match('/(\d+\.?\d*)\s*\/\s*10/', $feedbackText, $matches)) {
                                $rating = (float) $matches[1];
                            }
                        }

                        return [
                            'id'            => $item->id,
                            'judul'         => $item->judul ?? 'Praktik C++',
                            'materi_urutan' => $item->materi_urutan ?? null,
                            'rating'        => $rating,
                            'status'        => $item->status,
                            'feedback'      => $feedbackText,
                            'has_feedback'  => !empty($feedbackText),
                            'output'        => !empty($item->output),
                            'error'         => $item->error,
                            'tanggal'       => $item->created_at ? $item->created_at->format('d/m/Y H:i') : null,
                            'created_at'    => $item->created_at,
                        ];
                    } catch (\Exception $e) {
                        \Log::error('Error processing praktik ID ' . $item->id . ': ' . $e->getMessage(), [
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                        ]);
                        return null;
                    }
                })
                ->filter();

            // =========================================================
            // STATISTIK PRAKTIK PER SISWA
            // =========================================================
            $praktikSuccess = $praktikData->where('status', 'success')->count();
            $praktikError = $praktikData->where('status', 'error')->count();
            $totalPraktikSiswa = $praktikData->count();

            // =========================================================
            // RATA-RATA - AMBIL DARI RATING DAN FEEDBACK
            // =========================================================
            $rataPraktikSiswa = HasilPraktik::where('user_id', $s->id)
                ->whereNotNull('rating')
                ->avg('rating');

            if (!$rataPraktikSiswa) {
                $allPraktik = HasilPraktik::where('user_id', $s->id)->get();
                $totalRating = 0;
                $countRating = 0;
                foreach ($allPraktik as $p) {
                    if ($p->feedback) {
                        $feedbackText = $p->feedback;
                        if (is_string($feedbackText) && str_starts_with(trim($feedbackText), '{')) {
                            try {
                                $parsed = json_decode($feedbackText, true);
                                $feedbackText = $parsed['feedback'] ?? $feedbackText;
                            } catch (\Exception $e) {}
                        }
                        if (preg_match('/(\d+\.?\d*)\s*\/\s*10/', $feedbackText, $matches)) {
                            $totalRating += (float) $matches[1];
                            $countRating++;
                        }
                    }
                }
                if ($countRating > 0) {
                    $rataPraktikSiswa = round($totalRating / $countRating, 1);
                } else {
                    $rataPraktikSiswa = 0;
                }
            }

            $rataPraktikSiswa = $rataPraktikSiswa ? round($rataPraktikSiswa, 1) : 0;

            // =========================================================
            // DATA GRAFIK
            // =========================================================
            $grafikPraktik = HasilPraktik::where('user_id', $s->id)
                ->whereNotNull('rating')
                ->orderBy('materi_urutan', 'asc')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'materi' => $item->materi_urutan ?? 0,
                        'rating' => $item->rating ?? 0,
                        'tanggal' => $item->created_at ? $item->created_at->format('d/m/Y') : null,
                        'status' => $item->status,
                    ];
                });

            $chartData = [];
            foreach ($grafikPraktik as $g) {
                $materi = $g['materi'];
                if (!isset($chartData[$materi])) {
                    $chartData[$materi] = [
                        'materi' => $materi,
                        'ratings' => [],
                        'total' => 0,
                        'rata_rata' => 0,
                    ];
                }
                $chartData[$materi]['ratings'][] = $g['rating'];
                $chartData[$materi]['total']++;
            }

            foreach ($chartData as &$cd) {
                $cd['rata_rata'] = count($cd['ratings']) > 0
                    ? round(array_sum($cd['ratings']) / count($cd['ratings']), 1)
                    : 0;
            }
            $chartData = array_values($chartData);

            // =========================================================
            // ERROR ANALYSIS
            // =========================================================
            $errorAnalysis = HasilPraktik::where('user_id', $s->id)
                ->where('status', 'error')
                ->whereNotNull('error')
                ->get()
                ->map(function($item) {
                    $errorMsg = $item->error ?? '';
                    $errorType = 'Unknown Error';
                    if (strpos($errorMsg, 'semicolon') !== false || strpos($errorMsg, ';') !== false) {
                        $errorType = 'Missing Semicolon (;)';
                    } elseif (strpos($errorMsg, 'undeclared') !== false) {
                        $errorType = 'Undeclared Variable';
                    } elseif (strpos($errorMsg, 'iostream') !== false || strpos($errorMsg, 'cout') !== false) {
                        $errorType = 'Missing #include <iostream> or using namespace std';
                    } elseif (strpos($errorMsg, 'main') !== false) {
                        $errorType = 'Main Function Issue';
                    } elseif (strpos($errorMsg, 'return') !== false) {
                        $errorType = 'Return Statement Issue';
                    } elseif (strpos($errorMsg, 'bracket') !== false || strpos($errorMsg, '{') !== false || strpos($errorMsg, '}') !== false) {
                        $errorType = 'Missing or Extra Bracket {}';
                    } elseif (strpos($errorMsg, 'parenthesis') !== false || strpos($errorMsg, '(') !== false || strpos($errorMsg, ')') !== false) {
                        $errorType = 'Missing or Extra Parenthesis ()';
                    } elseif (strpos($errorMsg, 'undefined reference') !== false) {
                        $errorType = 'Undefined Reference / Linking Error';
                    }
                    return [
                        'error_type' => $errorType,
                        'materi' => $item->materi_urutan ?? 0,
                        'tanggal' => $item->created_at ? $item->created_at->format('d/m/Y') : null,
                    ];
                });

            $errorFrequency = [];
            foreach ($errorAnalysis as $ea) {
                $type = $ea['error_type'];
                if (!isset($errorFrequency[$type])) {
                    $errorFrequency[$type] = 0;
                }
                $errorFrequency[$type]++;
            }
            arsort($errorFrequency);

            $laporan[] = [
                'id' => $s->id,
                'name' => $s->name,
                'email' => $s->email,
                'materi' => $materiSelesai,
                'latihan_data' => $latihanData,
                'tes_data' => $tesData,
                'praktik_data' => $praktikData,
                'total_latihan' => $latihanData->count(),
                'total_tes' => $tesData->count(),
                'total_praktik' => $totalPraktikSiswa,
                'praktik_success' => $praktikSuccess,
                'praktik_error' => $praktikError,
                'rata_praktik' => $rataPraktikSiswa,
                'chart_data' => $chartData,
                'error_frequency' => $errorFrequency,
                'error_analysis' => $errorAnalysis,
            ];
        }

        // =========================================================
        // STATISTIK NILAI PER MATERI (TES) + DAFTAR SISWA DENGAN NILAI TERTINGGI
        // =========================================================
        $nilaiPerMateri = [];
        $materiList = Tes::where('tipe', 'tes')->pluck('materi_urutan')->unique()->sort()->values();

        foreach ($materiList as $materi) {
            $hasil = HasilTes::whereHas('tes', function($q) use ($materi) {
                $q->where('materi_urutan', $materi)->where('tipe', 'tes');
            })->get();

            $nilai = $hasil->pluck('skor')->filter();
            $count = $nilai->count();

            if ($count > 0) {
                $rata = $nilai->avg();
                $tertinggi = $nilai->max();
                $terendah = $nilai->min();
                $lulus = $hasil->where('status', 'lulus')->count();
                $gagal = $hasil->where('status', 'gagal')->count();
                $siswaUnik = $hasil->pluck('user_id')->unique()->count();

                // Ambil siswa dengan nilai tertinggi (bisa lebih dari 1 jika ada nilai yang sama)
                $siswaTertinggi = $hasil->where('skor', $tertinggi)
                    ->map(function($item) {
                        return [
                            'nama' => $item->user->name ?? 'Unknown',
                            'skor' => $item->skor,
                            'durasi' => $item->durasi,
                        ];
                    })->unique('nama')->values(); // untuk menghindari duplikat jika siswa ikut beberapa kali
            } else {
                $rata = $tertinggi = $terendah = $lulus = $gagal = $siswaUnik = 0;
                $siswaTertinggi = collect();
            }

            $nilaiPerMateri[] = [
                'materi'      => $materi,
                'rata_rata'   => round($rata, 1),
                'tertinggi'   => round($tertinggi, 1),
                'terendah'    => round($terendah, 1),
                'lulus'       => $lulus,
                'gagal'       => $gagal,
                'total_siswa' => $siswaUnik,
                'siswa_tertinggi' => $siswaTertinggi,
            ];
        }

        // Kirim ke view
        return view('guru.dashboard', compact(
            'laporan',
            'totalMateri',
            'totalSiswa',
            'totalTes',
            'totalLatihan',
            'totalPraktik',
            'rataPraktik',
            'nilaiPerMateri'
        ));
    }
}
