<?php

namespace App\Http\Controllers;

use App\Models\HasilPraktik;
use App\Http\Controllers\AiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PraktikController extends Controller
{
    /**
     * Menampilkan halaman praktik dengan data challenge dan riwayat.
     */
    public function show()
    {
        if (Auth::check() && Auth::user()->role !== 'siswa') {
            return redirect('/guru/dashboard');
        }

        $currentMaterialLevel = Auth::check() ? Auth::user()->materi_selesai + 1 : 1;
        $dailyChallenge      = $this->getDailyChallenge($currentMaterialLevel);

        $praktikTerakhir = HasilPraktik::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $rataRata = HasilPraktik::where('user_id', auth()->id())
            ->whereNotNull('rating')
            ->avg('rating');

        return view('praktik.praktik', compact('dailyChallenge', 'praktikTerakhir', 'rataRata'));
    }

    /**
     * Mengompilasi kode C++ tanpa input interaktif.
     */
    public function compile(Request $request)
    {
        $code = $request->input('code', '');
        $materiUrutan = $request->input('materi_urutan', null);

        Log::info('Compile request received', [
            'user_id' => auth()->id(),
            'code_preview' => substr($code, 0, 200),
            'has_cin' => strpos($code, 'cin') !== false,
            'materi_urutan' => $materiUrutan,
        ]);

        if (strpos($code, 'cin') !== false) {
            Log::info('Auto-detected cin, forwarding to interactive mode');
            return $this->compileInteractive($request);
        }

        $result = null;
        $success = false;
        $output = '';
        $error = '';
        $feedback = null;
        $saveResult = null;

        try {
            $result = $this->executeCode($code);
            $success = $result['success'];
            $output = $result['output'] ?? '';
            $error = $result['error'] ?? '';
        } catch (\Exception $e) {
            $success = false;
            $error = $e->getMessage();
            Log::error('Compilation exception: ' . $e->getMessage());
        }

        $feedback = $this->getFeedbackWithFallback($code, $output, $success, $error);

        $saveResult = $this->savePraktikResult(
            $code,
            $output,
            $feedback,
            $success,
            $materiUrutan
        );

        if (!$success && isset($result['error_details'])) {
            $this->logCompilationErrors($result['error_details']);
        }

        return response()->json([
            'success'       => $success,
            'compilation'   => [
                'success' => $success,
                'message' => $success ? 'Compilation successful' : 'Compilation failed',
                'error'   => $error,
            ],
            'output'        => $output,
            'input_info'    => null,
            'feedback'      => $feedback,
            'error_details' => $result['error_details'] ?? null,
            'debug'         => [
                'save_result'  => $saveResult,
                'user_id'      => auth()->id(),
                'is_login'     => auth()->check(),
                'materi_urutan'=> $materiUrutan,
            ],
        ]);
    }

    /**
     * Mengompilasi kode C++ dengan input interaktif.
     */
    public function compileInteractive(Request $request)
    {
        try {
            $code = $request->input('code', '');
            $inputs = $request->input('inputs', []);
            $materiUrutan = $request->input('materi_urutan', null);

            Log::info('Compile Interactive request received', [
                'user_id' => auth()->id(),
                'code_preview' => substr($code, 0, 200),
                'inputs' => $inputs,
                'materi_urutan' => $materiUrutan,
            ]);

            $result = null;
            $success = false;
            $output = '';
            $error = '';
            $feedback = null;
            $saveResult = null;

            try {
                $result = $this->executeInteractiveCode($code, $inputs);
                $success = $result['success'];
                $output = $result['output'] ?? '';
                $error = $result['error'] ?? '';
            } catch (\Exception $e) {
                $success = false;
                $error = $e->getMessage();
                Log::error('Interactive compilation exception: ' . $e->getMessage());
            }

            // Ekstrak output akhir (hapus prompt, ambil bagian yang relevan)
            $finalOutput = $this->extractFinalOutput($output);

            // Jika hasil ekstraksi kosong, gunakan output mentah sebagai fallback
            if (empty($finalOutput)) {
                $finalOutput = $output;
            }

            $feedback = $this->getFeedbackWithFallback($code, $output, $success, $error);

            try {
                $saveResult = $this->savePraktikResult(
                    $code,
                    $finalOutput,
                    $feedback,
                    $success,
                    $materiUrutan
                );
            } catch (\Exception $e) {
                Log::error('Save praktik error: ' . $e->getMessage());
                $saveResult = ['status' => 'error', 'message' => $e->getMessage()];
            }

            if (!$success && isset($result['error_details'])) {
                $this->logCompilationErrors($result['error_details']);
            }

            $inputInfo = 'Input provided: ' . implode(', ', $inputs);

            return response()->json([
                'success'       => $success,
                'compilation'   => [
                    'success' => $success,
                    'message' => $success ? 'Compilation successful' : 'Compilation failed',
                    'error'   => $error,
                ],
                'output'        => $finalOutput,
                'raw_output'    => $output,
                'input_info'    => $inputInfo,
                'feedback'      => $feedback,
                'error_details' => $result['error_details'] ?? null,
                'debug'         => [
                    'save_result' => $saveResult,
                    'user_id'     => auth()->id(),
                    'is_login'    => auth()->check(),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Critical error in compileInteractive: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'compilation' => [
                    'success' => false,
                    'message' => 'Internal server error',
                    'error' => $e->getMessage(),
                ],
                'output' => '',
                'input_info' => null,
                'feedback' => [
                    'status' => 'error',
                    'feedback' => 'Terjadi error: ' . $e->getMessage()
                ],
                'error_details' => [
                    ['line' => $e->getLine(), 'message' => $e->getMessage(), 'type' => 'error']
                ],
            ], 500);
        }
    }

    /**
     * Mendapatkan feedback dari AI, jika gagal gunakan fallback.
     */
    private function getFeedbackWithFallback($code, $output, $success, $error): array
    {
        try {
            Log::info('Trying AI feedback...');
            $aiController = app(AiController::class);
            $request = new \Illuminate\Http\Request([
                'code' => $code,
                'output' => $output
            ]);

            $response = $aiController->feedbackCpp($request);
            $data = $response->getData();

            if ($data->success && !empty($data->feedback)) {
                Log::info('AI feedback success', [
                    'feedback_preview' => substr($data->feedback, 0, 100)
                ]);
                return [
                    'status' => 'success',
                    'feedback' => $data->feedback
                ];
            } else {
                Log::warning('AI feedback empty or failed');
            }
        } catch (\Exception $e) {
            Log::warning('AI feedback exception: ' . $e->getMessage());
        }

        Log::info('Using fallback feedback');
        if ($success) {
            $fallback = $this->buildFallbackFeedback($code, $output);
        } else {
            $fallback = $this->getFallbackErrorFeedback($code, $error);
        }

        return [
            'status' => 'info',
            'feedback' => $fallback
        ];
    }

    /**
     * Menyimpan hasil praktik ke database.
     */
    private function savePraktikResult($code, $output, $feedback, $success, $materiUrutan = null)
    {
        Log::info('savePraktikResult START', [
            'user_id' => auth()->id(),
            'code_preview' => substr($code, 0, 100),
            'success' => $success,
            'materi_urutan' => $materiUrutan,
        ]);

        try {
            if (!Auth::check()) {
                Log::error('savePraktikResult failed: User not logged in');
                return ['status' => 'error', 'message' => 'User tidak login', 'user_id' => null];
            }

            $userId = auth()->id();
            $feedbackText = $this->extractFeedbackText($feedback);
            $rating = $this->extractRatingFromFeedback($feedbackText);

            if ($rating !== null) {
                $rating = max(0, min(10, (float) $rating));
            }

            $judul   = $this->extractTitle($code);
            $status  = $success ? 'success' : 'error';
            $errorMessage = !$success ? ($feedbackText ?: null) : null;

            $feedbackString = '';
            if (is_array($feedback)) {
                $feedbackString = json_encode($feedback, JSON_UNESCAPED_UNICODE);
                if ($feedbackString === false) {
                    $feedbackString = json_encode(['error' => 'Failed to encode feedback']);
                }
            } elseif (is_string($feedback)) {
                $feedbackString = $feedback;
            } elseif ($feedback !== null) {
                $feedbackString = json_encode($feedback, JSON_UNESCAPED_UNICODE);
            }

            if ($errorMessage && strlen($errorMessage) > 5000) {
                $errorMessage = substr($errorMessage, 0, 5000) . '... (truncated)';
            }

            $data = [
                'user_id'       => $userId,
                'materi_urutan' => $materiUrutan,
                'code'          => $code,
                'output'        => $output ?? '',
                'error'         => $errorMessage,
                'feedback'      => $feedbackString,
                'rating'        => $rating,
                'status'        => $status,
                'judul'         => $judul,
            ];

            Log::info('Data ready to save', [
                'judul' => $judul,
                'rating' => $rating,
                'status' => $status,
            ]);

            $praktik = HasilPraktik::create($data);

            Log::info('Praktik saved successfully', [
                'id' => $praktik->id,
                'rating' => $rating,
                'user_id' => $userId,
                'judul' => $judul,
            ]);

            return [
                'status'        => 'success',
                'id'            => $praktik->id,
                'user_id'       => $userId,
                'materi_urutan' => $materiUrutan,
                'judul'         => $judul,
                'rating'        => $rating,
                'created_at'    => $praktik->created_at?->toDateTimeString(),
            ];

        } catch (\Exception $e) {
            Log::error('Save praktik error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'status'  => 'error',
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ];
        }
    }

    /**
     * Ekstrak teks feedback dari berbagai format.
     */
    private function extractFeedbackText($feedback): string
    {
        if (is_array($feedback) && isset($feedback['feedback'])) {
            return $feedback['feedback'];
        }

        if (is_string($feedback)) {
            return $feedback;
        }

        if (is_array($feedback)) {
            return json_encode($feedback, JSON_UNESCAPED_UNICODE) ?: '';
        }

        return (string) $feedback;
    }

    /**
     * Ekstrak rating dari teks feedback (misal "8.5/10").
     */
    private function extractRatingFromFeedback(string $feedback): ?float
    {
        if (preg_match('/(\d+\.?\d*)\s*\/\s*10/', $feedback, $matches)) {
            return (float) $matches[1];
        }

        return null;
    }

    /**
     * Ekstrak judul dari komentar atau output pertama kode.
     */
    private function extractTitle(string $code): string
    {
        if (preg_match('/\/\/\s*(Judul|Title|Program|Nama):\s*(.+)/i', $code, $matches)) {
            return trim($matches[2]);
        }

        if (preg_match('/^\/\/\s*(.+)/', trim($code), $matches)) {
            return trim($matches[1]);
        }

        if (preg_match('/cout\s*<<\s*"([^"]+)"/', $code, $matches)) {
            return trim($matches[1]);
        }

        if (strpos($code, 'int main') !== false || strpos($code, 'void main') !== false) {
            if (preg_match('/cout\s*<<\s*"([^"]*?(Hello|Halo|Selamat|Program|C\\+\\+)[^"]*?)"/i', $code, $matches)) {
                return trim($matches[1]);
            }
        }

        return 'Praktik ' . now()->format('d/m/Y H:i');
    }

    /**
     * Fallback feedback untuk error kompilasi (tanpa AI).
     */
    private function getFallbackErrorFeedback($code, $error): string
    {
        $lines = explode("\n", $code);

        preg_match_all('/Line (\d+)/', $error, $matches);
        $errorLines = $matches[1] ?? [];

        $feedback = "COMPILATION ERROR DETECTED!\n\n";
        $feedback .= "Error:\n```\n" . $error . "\n```\n\n";
        $feedback .= "SARAN PERBAIKAN:\n";

        if (!empty($errorLines)) {
            $feedback .= "Periksa baris berikut yang disebutkan dalam error:\n";
            foreach ($errorLines as $lineNum) {
                $lineNum = (int) $lineNum;
                if ($lineNum > 0 && $lineNum <= count($lines)) {
                    $feedback .= "- Baris {$lineNum}: " . trim($lines[$lineNum - 1]) . "\n";
                }
            }
            $feedback .= "\n";
        }

        $suggestions = [
            'semicolon'  => "- Periksa apakah ada titik koma (;) yang hilang di akhir statement\n",
            'undeclared' => "- Periksa apakah semua variabel sudah dideklarasikan sebelum digunakan\n",
            'iostream'   => "- Pastikan #include <iostream> dan 'using namespace std;' sudah ditambahkan\n",
            'main'       => "- Pastikan ada fungsi 'int main()' sebagai entry point program\n",
            'return'     => "- Periksa apakah fungsi mengembalikan nilai yang sesuai\n",
        ];

        foreach ($suggestions as $key => $suggestion) {
            if (strpos($error, $key) !== false) {
                $feedback .= $suggestion;
            }
        }

        $feedback .= "\nPeriksa setiap error satu per satu dan perbaiki sesuai saran di atas.";

        return $feedback;
    }

    /**
     * Fallback feedback untuk kode sukses (tanpa AI) — teks polos.
     */
    private function buildFallbackFeedback($code, $output): string
    {
        $lines = explode("\n", $code);
        $totalLines = count($lines);

        $checks = [
            'hasInclude'     => strpos($code, '#include <iostream>') !== false,
            'hasMain'        => preg_match('/\b(int|void)\s+main\s*\(/', $code),
            'hasReturn'      => strpos($code, 'return 0') !== false || strpos($code, 'return EXIT_SUCCESS') !== false,
            'hasUsingNS'     => strpos($code, 'using namespace std') !== false,
            'hasCout'        => strpos($code, 'cout') !== false,
            'hasCin'         => strpos($code, 'cin') !== false,
            'hasVariable'    => preg_match('/\b(int|float|double|char|string|bool|long|short|unsigned)\s+\w+/', $code),
            'hasCondition'   => preg_match('/\b(if|else|switch|case|default)\b/', $code),
            'hasLoop'        => preg_match('/\b(for|while|do)\b/', $code),
            'hasFunction'    => preg_match('/\b(void|int|float|double|string|bool|char)\s+\w+\s*\([^)]*\)\s*\{/', $code),
            'hasArray'       => preg_match('/\b\w+\s*\[[^\]]*\]/', $code),
            'hasComment'     => preg_match('/\/\/.*|\/\*.*\*\//s', $code),
            'hasGoodIndent'  => $this->checkIndentation($lines),
        ];

        $isSimple = $totalLines < 20 && !$checks['hasCin'] && !$checks['hasVariable']
                    && $checks['hasCout'] && $checks['hasInclude'] && $checks['hasMain'] && $checks['hasReturn'];

        $rating = $this->calculateRating($checks, $isSimple);
        $kelebihan = $this->buildAdvantages($checks, $isSimple);

        $feedback = "ANALISIS SINGKAT:\n";
        $feedback .= $this->determineProgramType($checks, $isSimple) . " dengan " . $totalLines . " baris kode.\n\n";
        $feedback .= "RATING PENULISAN KODE:\n" . $rating . "/10\n\n";
        $feedback .= $this->getRatingDescription($rating) . "\n\n";
        $feedback .= "KELEBIHAN:\n" . (empty($kelebihan) ? "- Program berhasil dikompilasi.\n" : implode("\n", array_slice($kelebihan, 0, 5)) . (count($kelebihan) > 5 ? "\n- Dan " . (count($kelebihan) - 5) . " kelebihan lainnya.\n" : "")) . "\n";
        $feedback .= "YANG BISA DITINGKATKAN:\n" . ($rating >= 9 ? "- Tidak ada kekurangan yang signifikan.\n" : "- Program sudah sesuai untuk kebutuhan dasarnya.\n") . "\n";
        $feedback .= "SARAN PERBAIKAN:\n" . ($rating >= 9 ? "- Tidak ada saran perbaikan. Program sudah baik.\n- Selamat. Terus eksplorasi konsep C++ yang lebih lanjut.\n" : "- Tidak ada saran perbaikan yang diperlukan.\n") . "\n";
        $feedback .= "SARAN BELAJAR:\n" . $this->getLearningSuggestion($checks, $isSimple);

        return $feedback;
    }

    /**
     * Cek indentasi rata-rata.
     */
    private function checkIndentation(array $lines): bool
    {
        $indentLevels = [];
        foreach ($lines as $line) {
            if (preg_match('/^(\s+)\S/', $line, $matches)) {
                $indentLevels[] = strlen($matches[1]);
            }
        }
        if (empty($indentLevels)) {
            return false;
        }
        $avg = array_sum($indentLevels) / count($indentLevels);
        return $avg >= 2 && $avg <= 8;
    }

    /**
     * Hitung rating berdasarkan fitur kode.
     */
    private function calculateRating(array $checks, bool $isSimple): float
    {
        if ($isSimple) {
            return 10.0;
        }

        $rating = 0.0;
        $rating += $checks['hasInclude'] ? 1.0 : 0;
        $rating += $checks['hasMain'] ? 2.0 : 0;
        $rating += $checks['hasReturn'] ? 1.0 : 0;
        $rating += $checks['hasUsingNS'] ? 0.5 : 0;
        $rating += $checks['hasCout'] ? 0.5 : 0;
        $rating += $checks['hasCin'] ? 1.0 : 0;
        $rating += $checks['hasVariable'] ? 0.5 : 0;
        $rating += $checks['hasCondition'] ? 1.0 : 0;
        $rating += $checks['hasLoop'] ? 1.0 : 0;
        $rating += $checks['hasFunction'] ? 1.0 : 0;
        $rating += $checks['hasArray'] ? 0.5 : 0;
        $rating += $checks['hasComment'] ? 0.5 : 0;
        $rating += $checks['hasGoodIndent'] ? 0.5 : 0;

        return max(1, min(10, round($rating, 1)));
    }

    /**
     * Daftar kelebihan berdasarkan fitur.
     */
    private function buildAdvantages(array $checks, bool $isSimple): array
    {
        if ($isSimple) {
            return [
                "Program Hello World yang sempurna",
                "Struktur dasar C++ lengkap (#include, main, return 0)",
                "Kode bersih dan mudah dibaca",
            ];
        }

        $advantages = [];
        if ($checks['hasInclude'])     $advantages[] = "Menggunakan #include <iostream> untuk input/output";
        if ($checks['hasMain'])        $advantages[] = "Memiliki fungsi main() sebagai entry point program";
        if ($checks['hasReturn'])      $advantages[] = "Menggunakan return 0 untuk menandakan program sukses";
        if ($checks['hasUsingNS'])     $advantages[] = "Menggunakan using namespace std untuk memudahkan penulisan";
        if ($checks['hasCout'])        $advantages[] = "Menggunakan cout untuk output ke layar";
        if ($checks['hasCin'])         $advantages[] = "Program interaktif dengan input dari user (cin)";
        if ($checks['hasVariable'])    $advantages[] = "Menggunakan variabel untuk menyimpan data";
        if ($checks['hasCondition'])   $advantages[] = "Menggunakan percabangan (if/else) untuk logika";
        if ($checks['hasLoop'])        $advantages[] = "Menggunakan perulangan (for/while) untuk iterasi";
        if ($checks['hasFunction'])    $advantages[] = "Menggunakan fungsi tambahan untuk modularitas";
        if ($checks['hasArray'])       $advantages[] = "Menggunakan array untuk menyimpan数据";
        if ($checks['hasComment'])     $advantages[] = "Ada komentar untuk dokumentasi kode";
        if ($checks['hasGoodIndent'])  $advantages[] = "Indentasi konsisten dan rapi";

        return $advantages;
    }

    /**
     * Tentukan tipe program berdasarkan fitur.
     */
    private function determineProgramType(array $checks, bool $isSimple): string
    {
        if ($isSimple) {
            return "Program C++ sederhana (Hello World)";
        }
        if ($checks['hasCin'] && $checks['hasVariable'] && !$checks['hasCondition'] && !$checks['hasLoop']) {
            return "Program C++ interaktif dengan input-output sederhana";
        }
        if ($checks['hasCondition'] && !$checks['hasLoop']) {
            return "Program C++ dengan struktur percabangan (if/else)";
        }
        if ($checks['hasLoop'] && !$checks['hasCondition']) {
            return "Program C++ dengan struktur perulangan (for/while)";
        }
        if ($checks['hasCondition'] && $checks['hasLoop']) {
            return "Program C++ dengan struktur logika kompleks";
        }
        if ($checks['hasArray']) {
            return "Program C++ dengan penggunaan array";
        }
        if ($checks['hasFunction'] && !$checks['hasMain']) {
            return "Program C++ dengan fungsi tambahan";
        }
        return "Program C++";
    }

    /**
     * Deskripsi rating.
     */
    private function getRatingDescription(float $rating): string
    {
        if ($rating >= 9.5) return "Program sangat baik. Kode bersih, rapi, dan sesuai best practice.";
        if ($rating >= 8)   return "Kode sudah baik. Ada beberapa area kecil yang bisa dioptimalkan.";
        if ($rating >= 6)   return "Kode berfungsi dengan baik. Masih ada ruang untuk perbaikan.";
        if ($rating >= 4)   return "Kode memiliki beberapa masalah yang perlu diperbaiki.";
        return "Kode memiliki banyak masalah. Perlu perbaikan signifikan.";
    }

    /**
     * Saran belajar berdasarkan fitur.
     */
    private function getLearningSuggestion(array $checks, bool $isSimple): string
    {
        if ($isSimple) {
            return "Bagus. Sekarang coba program yang meminta input user.\nContoh: Program yang menanyakan nama lalu menyapa.\n";
        }
        if ($checks['hasCin'] && $checks['hasVariable'] && !$checks['hasCondition'] && !$checks['hasLoop']) {
            return "Coba tambahkan kondisi if-else untuk membuat program lebih pintar.\nContoh: Cek apakah angka genap atau ganjil.\n";
        }
        if ($checks['hasCondition'] && !$checks['hasLoop']) {
            return "Coba buat program dengan perulangan (for/while).\nContoh: Menampilkan deret angka 1 sampai 10.\n";
        }
        if ($checks['hasLoop'] && !$checks['hasCondition']) {
            return "Coba gabungkan perulangan dengan percabangan.\nContoh: Program mencari bilangan prima.\n";
        }
        if ($checks['hasCondition'] && $checks['hasLoop']) {
            return "Coba gunakan array atau fungsi untuk kode yang lebih modular.\nContoh: Program mengolah data nilai siswa.\n";
        }
        return "Terus berlatih dan eksplorasi fitur C++ lainnya.\nJangan ragu untuk mencoba hal baru.\n";
    }

    /**
     * Ekstrak output akhir dari program (untuk disimpan).
     * Hanya membuang baris kosong dan prompt, tidak memfilter terlalu ketat.
     */
    private function extractFinalOutput(string $output): string
    {
        if (empty($output)) {
            return '';
        }

        $lines = explode("\n", $output);
        $result = [];
        $foundSeparator = false;
        $separatorKeywords = ['BIODATA', 'Rata-rata', 'Ringkasan', '==='];

        // Cari separator (header) – jika ada, ambil semua setelah separator
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (!$foundSeparator) {
                foreach ($separatorKeywords as $kw) {
                    if (strpos($trimmed, $kw) !== false) {
                        $foundSeparator = true;
                        break;
                    }
                }
            }
            if ($foundSeparator) {
                $result[] = $line;
            }
        }

        // Jika tidak ada separator, cari baris prompt terakhir
        if (!$foundSeparator) {
            $lastPromptIdx = -1;
            foreach ($lines as $idx => $line) {
                if (strpos($line, 'Masukkan') !== false || strpos($line, '?') !== false || strpos($line, 'Enter') !== false) {
                    $lastPromptIdx = $idx;
                }
            }
            if ($lastPromptIdx !== -1) {
                // Ambil semua baris setelah prompt terakhir
                $result = array_slice($lines, $lastPromptIdx + 1);
            } else {
                // Tidak ada prompt, ambil semua baris
                $result = $lines;
            }
        }

        // Hanya hapus baris kosong (tidak pakai filter ketat)
        $filtered = array_filter($result, function($line) {
            return trim($line) !== '';
        });

        return implode("\n", $filtered);
    }

    /**
     * Menampilkan detail hasil praktik berdasarkan ID.
     * Guru bisa melihat semua data, siswa hanya miliknya sendiri.
     */
    public function detailPraktik($id)
    {
        try {
            Log::info('Detail praktik dipanggil', [
                'id' => $id,
                'user_id' => auth()->id(),
                'role' => auth()->user()->role ?? 'guest'
            ]);

            $user = auth()->user();
            $query = HasilPraktik::query();

            if ($user->role === 'guru') {
                $data = $query->find($id);
            } else {
                $data = $query->where('user_id', $user->id)->find($id);
            }

            if (!$data) {
                Log::warning('Data praktik tidak ditemukan', [
                    'id' => $id,
                    'role' => $user->role,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            Log::info('Data praktik ditemukan', [
                'id' => $data->id,
                'user_id' => $data->user_id,
                'judul' => $data->judul
            ]);

            $feedback = $data->feedback;
            if (is_array($feedback) || is_object($feedback)) {
                $feedback = json_encode($feedback, JSON_PRETTY_PRINT);
            }

            return response()->json([
                'success'       => true,
                'id'            => $data->id,
                'judul'         => $data->judul ?? 'Praktik C++',
                'materi_urutan' => $data->materi_urutan ?? null,
                'code'          => $data->code,
                'output'        => $data->output,
                'error'         => $data->error,
                'feedback'      => $feedback,
                'rating'        => $data->rating,
                'status'        => $data->status,
                'nama_siswa'    => $data->user ? $data->user->name : 'Siswa',
                'created_at'    => $data->created_at?->format('d/m/Y H:i'),
            ]);

        } catch (\Exception $e) {
            Log::error('Error di detailPraktik: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mendapatkan riwayat praktik siswa tertentu (untuk guru).
     */
    public function getPraktikSiswa($siswaId)
    {
        $data = HasilPraktik::where('user_id', $siswaId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'judul'         => $item->judul ?? 'Praktik C++',
                    'materi_urutan' => $item->materi_urutan,
                    'rating'        => $item->rating,
                    'status'        => $item->status,
                    'feedback'      => !empty($item->feedback),
                    'output'        => !empty($item->output),
                    'tanggal'       => $item->created_at?->format('d/m/Y H:i'),
                    'code'          => $item->code,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    // ---------- Metode kompilasi (executeCode, compileWithGPP, dsb.) ----------
    private function executeCode(string $code): array
    {
        if (strpos($code, 'int main') === false && strpos($code, 'void main') === false) {
            return [
                'success' => false,
                'error'   => 'Code must contain a main function',
                'compilation_time' => null,
            ];
        }
        return $this->compileWithGPP($code);
    }

    private function executeInteractiveCode(string $code, array $inputs): array
    {
        $inputString = implode("\n", $inputs);
        return $this->compileWithGPP($code, $inputString);
    }

    private function compileWithGPP(string $code, ?string $stdin = null): array
    {
        try {
            $tmpDir   = sys_get_temp_dir();
            $unique   = uniqid();
            $srcFile  = $tmpDir . DIRECTORY_SEPARATOR . 'main_' . $unique . '.cpp';
            $binFile  = $tmpDir . DIRECTORY_SEPARATOR . 'main_' . $unique . '.exe';

            file_put_contents($srcFile, $code);

            $gppPath = $this->locateGpp();
            if (!$gppPath) {
                return $this->compilerNotFoundError();
            }

            $compileCmd = escapeshellcmd($gppPath) . ' -o ' . escapeshellarg($binFile) . ' ' . escapeshellarg($srcFile) . ' 2>&1';
            $compileOutput = shell_exec($compileCmd);

            if (!file_exists($binFile)) {
                $errors = $this->parseCompilationErrors($compileOutput ?: '');
                $preCheckErrors = $this->detectSyntaxErrors($code);
                $allErrors = $this->mergeErrors($errors, $preCheckErrors);
                $this->cleanTempFiles($srcFile);
                return $this->compilationFailed($allErrors, $compileOutput);
            }

            $output = $this->runBinary($binFile, $stdin, $tmpDir, $unique);
            $this->cleanTempFiles($srcFile, $binFile);
            return [
                'success' => true,
                'output'  => $output ?? '',
                'error'   => '',
                'error_details' => null,
                'compilation_time' => 0.1,
            ];

        } catch (\Exception $e) {
            Log::error('g++ compile error: ' . $e->getMessage());
            return [
                'success' => false,
                'output'  => '',
                'error'   => $e->getMessage(),
                'error_details' => null,
                'compilation_time' => null,
            ];
        }
    }

    private function locateGpp(): ?string
    {
        $paths = [
            'C:\\mingw64\\bin\\g++.exe',
            'C:\\MinGW\\bin\\g++.exe',
            'C:\\msys64\\mingw64\\bin\\g++.exe',
            'C:\\Program Files\\mingw-w64\\x86_64-8.1.0-posix-seh-rt_v6-rev0\\mingw64\\bin\\g++.exe',
            'g++',
        ];
        foreach ($paths as $path) {
            if (file_exists($path) || $path === 'g++') {
                return $path;
            }
        }
        return null;
    }

    private function compilerNotFoundError(): array
    {
        return [
            'success' => false,
            'error'   => 'Compiler g++ tidak ditemukan. Pastikan MinGW sudah terinstall.',
            'error_details' => null,
            'compilation_time' => 0,
        ];
    }

    private function runBinary(string $binFile, ?string $stdin, string $tmpDir, string $unique): ?string
    {
        if ($stdin !== null) {
            $inputFile = $tmpDir . DIRECTORY_SEPARATOR . 'input_' . $unique . '.txt';
            file_put_contents($inputFile, $stdin);
            $runCmd = escapeshellcmd($binFile) . ' < ' . escapeshellarg($inputFile) . ' 2>&1';
            $output = shell_exec($runCmd);
            @unlink($inputFile);
            return $output;
        }
        $runCmd = escapeshellcmd($binFile) . ' 2>&1';
        return shell_exec($runCmd);
    }

    private function cleanTempFiles(...$files): void
    {
        foreach ($files as $file) {
            if ($file && file_exists($file)) {
                @unlink($file);
            }
        }
    }

    private function mergeErrors(array $compilerErrors, array $preCheckErrors): array
    {
        $seen = [];
        $all = [];
        foreach (array_merge($compilerErrors, $preCheckErrors) as $err) {
            $key = $err['line'] . ':' . ($err['type'] ?? 'error');
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $all[] = $err;
            }
        }
        usort($all, fn($a, $b) => $a['line'] - $b['line']);
        return $all;
    }

    private function compilationFailed(array $errors, ?string $rawOutput): array
    {
        $errorMessage = !empty($errors)
            ? implode("\n", array_map(fn($e) => "Line {$e['line']}: {$e['message']}", $errors))
            : ($rawOutput ?: 'Compilation failed');
        return [
            'success' => false,
            'output'  => '',
            'error'   => $errorMessage,
            'error_details' => $errors,
            'compilation_time' => 0,
        ];
    }

    private function parseCompilationErrors(string $errorOutput): array
    {
        $errors = [];
        $seen = [];
        foreach (explode("\n", $errorOutput) as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            if (preg_match('/^(In file included|from |~|\^|#include|\|)/', $line)) continue;
            if (strpos($line, 'note:') !== false || strpos($line, 'candidate') !== false) continue;
            if (preg_match('/^.+:(\d+):(\d+):\s*(error|warning):\s*(.+)$/', $line, $matches)) {
                $lineNum = (int) $matches[1];
                $type    = $matches[3];
                $message = $this->simplifyErrorMessage(trim($matches[4]), $errorOutput);
                $key = $lineNum . ':' . $type;
                if (isset($seen[$key])) continue;
                $seen[$key] = true;
                $errors[] = [
                    'line'    => $lineNum,
                    'column'  => (int) $matches[2],
                    'type'    => $type,
                    'message' => $message,
                ];
            }
        }
        return $errors;
    }

    private function simplifyErrorMessage(string $message, string $rawOutput = ''): string
    {
        $patterns = [
            '/no match for \'operator<<\'/' => function () use ($rawOutput) {
                if (strpos($rawOutput, "std::end'") !== false || strpos($rawOutput, "convert 'std::end") !== false) {
                    return "Typo: tulis 'endl' bukan 'end'";
                }
                return "Operator << salah — periksa penggunaan cout dan tipe variabel";
            },
            '/no match for \'operator>>\'/' => "Operator >> salah — periksa penggunaan cin dan tipe variabel",
            '/expected \';\' before \'(.+)\'/' => "Titik koma ';' hilang sebelum '{$matches[1]}'",
            '/expected \';\' before end of input/' => "Titik koma ';' hilang di akhir program",
            '/expected \';\'/' => "Titik koma ';' hilang",
            '/expected \'}\' at end of input/' => "Kurung kurawal '}' penutup hilang di akhir program",
            '/expected \'}\'/' => "Kurung kurawal '}' hilang",
            '/expected \'{\'/' => "Kurung kurawal '{' hilang",
            '/expected \'\)\' before \'(.+)\'/' => "Tanda kurung ')' hilang sebelum '{$matches[1]}'",
            '/expected \'\(\'/' => "Tanda kurung '(' hilang",
            '/\'(.+)\' was not declared in this scope/' => "'{$matches[1]}' tidak dideklarasikan — deklarasikan variabel sebelum digunakan",
            '/\'(.+)\' undeclared/' => "'{$matches[1]}' belum dideklarasikan",
            '/redeclaration of \'(.+)\'/' => "'{$matches[1]}' sudah dideklarasikan sebelumnya",
            '/cannot convert \'(.+)\' to \'(.+)\'/' => "Tidak bisa mengkonversi tipe '{$matches[1]}' ke '{$matches[2]}'",
            '/control reaches end of non-void function/' => "Fungsi harus mengembalikan nilai — tambahkan 'return'",
            '/return-statement with no value/' => "Fungsi ini harus mengembalikan nilai",
            '/return-statement with a value/' => "Fungsi void tidak boleh mengembalikan nilai",
            '/too few arguments/' => "Fungsi membutuhkan lebih banyak argumen",
            '/too many arguments/' => "Terlalu banyak argumen untuk fungsi ini",
            '/\'cout\' is not a member of \'std\'/' => "Tambahkan 'using namespace std;' di atas kode",
            '/\'cin\' is not a member of \'std\'/' => "Tambahkan 'using namespace std;' di atas kode",
            '/\'endl\' is not a member of \'std\'/' => "Tambahkan 'using namespace std;' di atas kode",
            '/is used uninitialized/' => "Variabel digunakan sebelum diberi nilai awal",
            '/division by zero/' => "Pembagian dengan nol tidak diperbolehkan",
            '/no such file or directory/' => "File header tidak ditemukan — periksa #include",
        ];
        foreach ($patterns as $pattern => $replacement) {
            if (preg_match($pattern, $message)) {
                if (is_callable($replacement)) {
                    return $replacement();
                }
                return $replacement;
            }
        }
        return strlen($message) > 100 ? substr($message, 0, 100) . '...' : $message;
    }

    private function detectSyntaxErrors(string $code): array
    {
        $errors = [];
        $lines = explode("\n", $code);
        if (strpos($code, 'int main') === false && strpos($code, 'void main') === false) {
            $errors[] = [
                'line'    => 0,
                'column'  => 0,
                'type'    => 'error',
                'message' => 'Code must contain a main function (int main or void main)',
            ];
            return $errors;
        }
        $this->detectCommonTypos($code, $errors);
        $this->checkBraceBalance($lines, $errors);
        $this->checkParenBalance($lines, $errors);
        $this->checkIncludeDirectives($lines, $errors);
        $this->checkMissingSemicolons($lines, $errors);
        return $errors;
    }

    private function detectCommonTypos(string $code, array &$errors): void
    {
        $cleanCode = $this->removeCommentsAndStrings($code);
        $hasIostream = preg_match('/#include\s*<\s*iostream\s*>/', $code);
        $typos = [
            '/\bcou\b(?!\s*>>)/'    => 'Apakah maksud Anda "cout"?',
            '/\bdl\b/'              => 'Apakah maksud Anda "endl"?',
            '/\bend\b(?!\s*;)/'     => 'Apakah maksud Anda "endl"?',
        ];
        foreach ($typos as $pattern => $message) {
            if (preg_match($pattern, $cleanCode)) {
                if (strpos($message, 'iostream') !== false && !$hasIostream) {
                    $errors[] = ['line' => 0, 'column' => 0, 'type' => 'error', 'message' => $message];
                } else {
                    $lines = explode("\n", $code);
                    foreach ($lines as $num => $line) {
                        if (preg_match($pattern, $this->removeCommentsAndStrings($line))) {
                            $errors[] = ['line' => $num + 1, 'column' => 0, 'type' => 'error', 'message' => $message];
                        }
                    }
                }
            }
        }
        if (preg_match('/\bcout\b/', $cleanCode) && !preg_match('/cout\s*<<\s*/', $cleanCode)) {
            $errors[] = ['line' => 0, 'column' => 0, 'type' => 'error', 'message' => 'cout harus digunakan dengan operator << (contoh: cout << "teks")'];
        }
        if (preg_match('/\bcin\b/', $cleanCode) && !preg_match('/cin\s*>>\s*/', $cleanCode)) {
            $errors[] = ['line' => 0, 'column' => 0, 'type' => 'error', 'message' => 'cin harus digunakan dengan operator >> (contoh: cin >> variabel)'];
        }
        if (preg_match('/(?<!cout)\s*<</', $cleanCode) && !preg_match('/cout\s*<<\s*/', $cleanCode)) {
            $errors[] = ['line' => 0, 'column' => 0, 'type' => 'error', 'message' => 'Operator << harus digunakan dengan cout (contoh: cout << "teks")'];
        }
        if (preg_match('/(?<!cin)\s*>>/', $cleanCode) && !preg_match('/cin\s*>>\s*/', $cleanCode)) {
            $errors[] = ['line' => 0, 'column' => 0, 'type' => 'error', 'message' => 'Operator >> harus digunakan dengan cin (contoh: cin >> variabel)'];
        }
    }

    private function removeCommentsAndStrings(string $code): string
    {
        $result = '';
        $inString = false;
        $stringChar = '';
        $inBlockComment = false;
        $inLineComment = false;
        $chars = str_split($code);
        for ($i = 0; $i < count($chars); $i++) {
            $char = $chars[$i];
            if (!$inString && !$inLineComment && $i < count($chars) - 1) {
                if ($char === '/' && $chars[$i + 1] === '*') {
                    $inBlockComment = true;
                    $i++;
                    continue;
                }
                if ($char === '*' && $chars[$i + 1] === '/' && $inBlockComment) {
                    $inBlockComment = false;
                    $i++;
                    continue;
                }
            }
            if ($inBlockComment) continue;
            if (!$inString && $char === '/' && $i + 1 < count($chars) && $chars[$i + 1] === '/') {
                $inLineComment = true;
                $i++;
                continue;
            }
            if ($inLineComment) {
                if ($char === "\n") {
                    $inLineComment = false;
                    $result .= $char;
                }
                continue;
            }
            if (!$inString && ($char === '"' || $char === "'")) {
                $inString = true;
                $stringChar = $char;
                continue;
            }
            if ($inString) {
                if ($char === $stringChar && ($i === 0 || $chars[$i - 1] !== '\\')) {
                    $inString = false;
                    $stringChar = '';
                }
                continue;
            }
            $result .= $char;
        }
        return $result;
    }

    private function checkBraceBalance(array $lines, array &$errors): void
    {
        $count = 0;
        foreach ($lines as $num => $line) {
            $lineNum = $num + 1;
            $clean = $this->removeCommentsAndStrings($line);
            $open  = substr_count($clean, '{');
            $close = substr_count($clean, '}');
            $count += $open - $close;
            if ($count < 0) {
                $errors[] = ['line' => $lineNum, 'column' => 0, 'type' => 'error', 'message' => 'Unexpected closing brace "}"'];
                $count = 0;
            }
        }
        if ($count !== 0) {
            $errors[] = [
                'line'    => count($lines),
                'column'  => 0,
                'type'    => 'error',
                'message' => $count > 0 ? "Missing $count closing brace(s)" : "Extra closing brace(s)",
            ];
        }
    }

    private function checkParenBalance(array $lines, array &$errors): void
    {
        $count = 0;
        foreach ($lines as $num => $line) {
            $lineNum = $num + 1;
            $clean = $this->removeCommentsAndStrings($line);
            $open  = substr_count($clean, '(');
            $close = substr_count($clean, ')');
            $count += $open - $close;
            if ($count < 0) {
                $errors[] = ['line' => $lineNum, 'column' => 0, 'type' => 'error', 'message' => 'Unexpected closing parenthesis ")"'];
                $count = 0;
            }
        }
        if ($count !== 0) {
            $errors[] = [
                'line'    => count($lines),
                'column'  => 0,
                'type'    => 'error',
                'message' => $count > 0 ? "Missing $count closing parenthesis" : "Extra closing parenthesis",
            ];
        }
    }

    private function checkIncludeDirectives(array $lines, array &$errors): void
    {
        foreach ($lines as $num => $line) {
            $lineNum = $num + 1;
            $trimmed = trim($line);
            if (preg_match('/^#include\s*<[^>]*$/', $trimmed) && !preg_match('/#include\s*<[^>]*>$/', $trimmed)) {
                $errors[] = ['line' => $lineNum, 'column' => 0, 'type' => 'error', 'message' => 'Incomplete include directive - missing ">"'];
            }
        }
    }

    private function checkMissingSemicolons(array $lines, array &$errors): void
    {
        foreach ($lines as $num => $line) {
            $lineNum = $num + 1;
            $clean = trim(preg_replace('/\/\/.*$/', '', $line));
            if (empty($clean)) continue;
            if (preg_match('/^[{}]/', $clean)) continue;
            if ($clean[0] === '#') continue;
            if (preg_match('/^(if|else|for|while|do|switch|try|catch)\b/', $clean)) continue;
            if (preg_match('/^(int|void|char|float|double|bool|string)\s+\w+\s*\(/', $clean)) continue;
            if (preg_match('/^(namespace|class|struct|using)\b/', $clean)) continue;
            $last = substr(rtrim($clean), -1);
            if ($last !== ';' && $last !== '{' && $last !== '}') {
                if (substr_count($clean, '(') === substr_count($clean, ')')) {
                    $errors[] = ['line' => $lineNum, 'column' => strlen($clean) + 1, 'type' => 'error', 'message' => 'Missing semicolon ";" — baris ini tidak diakhiri dengan titik koma'];
                }
            }
        }
    }

    private function logCompilationErrors(array $errorDetails): void
    {
        $message = "Compilation Error Details:\n";
        foreach ($errorDetails as $err) {
            $message .= "Line {$err['line']}: {$err['message']}\n";
        }
        Log::error($message);
    }

    private function getDailyChallenge($level): array
    {
        return [
            'title'       => 'Hello World Program',
            'description' => 'Write a C++ program that prints "Hello World!" to the console.',
            'difficulty'  => 'Easy',
            'points'      => 10,
        ];
    }
}
