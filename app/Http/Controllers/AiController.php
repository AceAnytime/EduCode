<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AiController extends Controller
{
    protected $deepSeek;

    // Konfigurasi
    protected $maxCodeLength = 3000;
    protected $dailyLimit = 20;
    protected $cacheDuration = 3600; // 1 jam

    public function __construct(DeepSeekService $deepSeek)
    {
        $this->deepSeek = $deepSeek;
    }

    public function feedbackCpp(Request $request)
    {
        try {
            $code = $request->input('code', '');
            $output = $request->input('output', '');

            if (empty($code)) {
                return response()->json([
                    'success' => false,
                    'feedback' => 'Tidak ada kode untuk dianalisis.',
                ], 422);
            }

            if (strlen($code) > $this->maxCodeLength) {
                return response()->json([
                    'success' => false,
                    'feedback' => "Kode terlalu panjang (maksimal " . $this->maxCodeLength . " karakter). Silakan potong kode Anda.",
                ], 422);
            }

            // Batas harian per user
            $user = auth()->user();
            if ($user) {
                $dailyKey = 'ai_daily_' . $user->id . '_' . now()->toDateString();
                $dailyCount = Cache::get($dailyKey, 0);

                if ($dailyCount >= $this->dailyLimit) {
                    return response()->json([
                        'success' => false,
                        'feedback' => 'Batas penggunaan AI hari ini (' . $this->dailyLimit . ' kali) telah tercapai. Silakan coba lagi besok.',
                    ], 429);
                }
            }

            // Cache berdasarkan hash
            $hash = md5($code . $output);
            $cacheKey = 'ai_feedback_' . $hash;
            $cached = Cache::get($cacheKey);

            if ($cached) {
                return response()->json([
                    'success' => true,
                    'feedback' => $cached,
                    'cached' => true,
                ]);
            }

            // Panggil AI
            $prompt = $this->buildFeedbackPrompt($code, $output);
            $response = $this->deepSeek->analyze($prompt);

            // 🔥 Bersihkan response dari markdown berlebih
            $response = $this->cleanFeedback($response);

            // Simpan cache
            Cache::put($cacheKey, $response, $this->cacheDuration);

            // Increment counter harian
            if ($user) {
                $newCount = Cache::get($dailyKey, 0) + 1;
                Cache::put($dailyKey, $newCount, now()->endOfDay());
            }

            return response()->json([
                'success' => true,
                'feedback' => $response,
                'cached' => false,
            ]);

        } catch (\Exception $e) {
            Log::error('AI Feedback error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'feedback' => $this->getSmartFallbackFeedback($code ?? '', $output ?? ''),
            ]);
        }
    }

    /**
     * Bersihkan feedback dari markdown dan simbol yang tidak diinginkan
     */
    private function cleanFeedback(string $feedback): string
    {
        // Hilangkan semua tanda ## dan **
        $feedback = preg_replace('/##\s*/', '', $feedback);
        $feedback = preg_replace('/\*\*/', '', $feedback);
        // Hilangkan duplikasi header
        $feedback = preg_replace('/^(ANALISIS SINGKAT:)\s*ANALISIS SINGKAT:/i', '$1', $feedback);
        $feedback = preg_replace('/^(RATING PENULISAN KODE:)\s*RATING PENULISAN KODE:/i', '$1', $feedback);
        $feedback = preg_replace('/^(KELEBIHAN:)\s*KELEBIHAN:/i', '$1', $feedback);
        $feedback = preg_replace('/^(YANG BISA DITINGKATKAN:)\s*YANG BISA DITINGKATKAN:/i', '$1', $feedback);
        $feedback = preg_replace('/^(SARAN PERBAIKAN:)\s*SARAN PERBAIKAN:/i', '$1', $feedback);
        return $feedback;
    }

    public function analyzeCpp(Request $request)
    {
        try {
            $code = $request->input('code', '');

            if (empty($code)) {
                return response()->json([
                    'success' => false,
                    'feedback' => 'Tidak ada kode untuk dianalisis.',
                ], 422);
            }

            if (strlen($code) > $this->maxCodeLength) {
                return response()->json([
                    'success' => false,
                    'feedback' => "Kode terlalu panjang (maksimal " . $this->maxCodeLength . " karakter).",
                ], 422);
            }

            $hash = md5($code);
            $cacheKey = 'ai_analyze_' . $hash;
            $cached = Cache::get($cacheKey);

            if ($cached) {
                return response()->json([
                    'success' => true,
                    'feedback' => $cached,
                    'cached' => true,
                ]);
            }

            $prompt = $this->buildAnalyzePrompt($code);
            $response = $this->deepSeek->analyze($prompt);

            if (empty($response) || strlen($response) < 50) {
                $response = $this->getSmartFallbackFeedback($code, '');
            }

            // Bersihkan feedback
            $response = $this->cleanFeedback($response);

            Cache::put($cacheKey, $response, $this->cacheDuration);

            return response()->json([
                'success' => true,
                'feedback' => $response,
                'cached' => false,
            ]);

        } catch (\Exception $e) {
            Log::error('AI Analyze error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'feedback' => $this->getSmartFallbackFeedback($code, ''),
            ]);
        }
    }

    public function convertMarkdownToHtml($markdown)
    {
        if (empty($markdown)) {
            return '';
        }

        $html = $markdown;

        $html = preg_replace('/^### (.*)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.*)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.*)$/m', '<h1>$1</h1>', $html);
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
        $html = preg_replace('/```(.*?)```/s', '<pre><code>$1</code></pre>', $html);
        $html = preg_replace('/`(.*?)`/', '<code>$1</code>', $html);
        $html = nl2br($html);

        return $html;
    }

    public function getFallbackErrorFeedback($code, $error)
    {
        return $this->getSmartFallbackFeedback($code, 'Error: ' . $error);
    }

    private function buildFeedbackPrompt(string $code, string $output): string
    {
        $lines = explode("\n", $code);
        $totalLines = count($lines);

        $hasInclude = strpos($code, '#include <iostream>') !== false;
        $hasMain = strpos($code, 'int main') !== false || strpos($code, 'void main') !== false;
        $hasReturn = strpos($code, 'return 0') !== false || strpos($code, 'return EXIT_SUCCESS') !== false;
        $hasUsingNamespace = strpos($code, 'using namespace std') !== false;
        $hasCout = strpos($code, 'cout') !== false;
        $hasCin = strpos($code, 'cin') !== false;
        $hasCerr = strpos($code, 'cerr') !== false;
        $hasVariable = preg_match('/\b(int|float|double|char|string|bool|long|short|unsigned)\s+\w+/', $code);
        $hasCondition = preg_match('/\b(if|else|switch|case|default)\b/', $code);
        $hasLoop = preg_match('/\b(for|while|do)\b/', $code);
        $hasFunction = preg_match('/\b(void|int|float|double|string|bool|char)\s+\w+\s*\([^)]*\)\s*\{/', $code);
        $hasArray = preg_match('/\b\w+\s*\[[^\]]*\]/', $code);
        $hasClass = preg_match('/\bclass\s+\w+/', $code) || preg_match('/\bstruct\s+\w+/', $code);
        $hasComment = preg_match('/\/\/.*/', $code) || preg_match('/\/\*.*\*\//s', $code);

        $hasGoodIndent = false;
        $indentLevels = [];
        foreach ($lines as $line) {
            if (preg_match('/^(\s+)\S/', $line, $matches)) {
                $indentLevels[] = strlen($matches[1]);
            }
        }
        if (!empty($indentLevels)) {
            $avgIndent = array_sum($indentLevels) / count($indentLevels);
            if ($avgIndent >= 2 && $avgIndent <= 8) {
                $hasGoodIndent = true;
            }
        }

        $braceCount = 0;
        $braceErrors = [];
        foreach ($lines as $i => $line) {
            $openBraces = substr_count($line, '{');
            $closeBraces = substr_count($line, '}');
            $braceCount += $openBraces - $closeBraces;
            if ($braceCount < 0) {
                $braceErrors[] = "Baris " . ($i + 1) . ": Kurung kurawal '}' berlebih";
                $braceCount = 0;
            }
        }
        if ($braceCount > 0) {
            $braceErrors[] = "Kurung kurawal '{' tidak tertutup sebanyak " . $braceCount . " kali";
        }

        $semicolonErrors = [];
        foreach ($lines as $i => $line) {
            $trimmed = trim($line);
            if (empty($trimmed)) continue;
            if (preg_match('/^[{}]/', $trimmed)) continue;
            if (strpos($trimmed, '//') === 0) continue;
            if (strpos($trimmed, '#') === 0) continue;
            if (preg_match('/^(if|else|for|while|do|switch|try|catch|return|break|continue)\b/', $trimmed)) continue;
            if (preg_match('/^(int|void|char|float|double|bool|string|long|short|unsigned)\s+\w+\s*\(/', $trimmed)) continue;
            if (preg_match('/^(class|struct|namespace|using|template)\b/', $trimmed)) continue;

            $lastChar = substr(rtrim($trimmed), -1);
            if ($lastChar !== ';' && $lastChar !== '{' && $lastChar !== '}' && $lastChar !== ':') {
                if (substr_count($trimmed, '(') === substr_count($trimmed, ')')) {
                    $semicolonErrors[] = "Baris " . ($i + 1) . ": Kurang titik koma (;)";
                }
            }
        }

        $includeErrors = [];
        if (($hasCout || $hasCin || $hasCerr) && !$hasInclude) {
            $includeErrors[] = "Baris 1: #include <iostream> diperlukan untuk menggunakan cout/cin/cerr";
        }
        if (strpos($code, 'string') !== false && !preg_match('/#include\s*<string>/', $code)) {
            $includeErrors[] = "#include <string> diperlukan untuk menggunakan tipe data string";
        }
        if (strpos($code, 'vector') !== false && !preg_match('/#include\s*<vector>/', $code)) {
            $includeErrors[] = "#include <vector> diperlukan untuk menggunakan vector";
        }

        $mainErrors = [];
        if (!$hasMain) {
            $mainErrors[] = "Tidak ada fungsi main() sebagai entry point program";
        }

        $returnWarnings = [];
        if ($hasMain && !$hasReturn) {
            $returnWarnings[] = "Baris akhir: Tambahkan 'return 0;' untuk menandakan program berhasil";
        }

        $namespaceWarnings = [];
        if (($hasCout || $hasCin || $hasCerr) && !$hasUsingNamespace && $hasInclude) {
            $namespaceWarnings[] = "Baris 2: Tambahkan 'using namespace std;' untuk memudahkan penulisan";
        }

        $unusedVarWarnings = [];
        if ($hasVariable) {
            preg_match_all('/\b(int|float|double|char|string|bool)\s+(\w+)/', $code, $varMatches);
            if (!empty($varMatches[2])) {
                foreach ($varMatches[2] as $varName) {
                    $varUsage = substr_count($code, $varName);
                    if ($varUsage <= 1) {
                        $unusedVarWarnings[] = "Variabel '" . $varName . "' dideklarasikan tetapi tidak digunakan";
                    }
                }
            }
        }

        $magicNumberWarnings = [];
        if (preg_match_all('/\b[0-9]+\b/', $code, $numMatches)) {
            $numbers = array_unique($numMatches[0]);
            foreach ($numbers as $num) {
                if ($num !== '0' && $num !== '1' && $num !== '2' && strlen($num) > 1) {
                    if (!preg_match('/cout|cin|return|if|for|while|switch/', $code)) {
                        $magicNumberWarnings[] = "Angka '" . $num . "' sebaiknya disimpan dalam konstanta atau variabel dengan nama deskriptif";
                        break;
                    }
                }
            }
        }

        $isSimpleProgram = $totalLines < 20 && !$hasCin && !$hasVariable && $hasCout;
        $isInteractive = $hasCin && $hasVariable;
        $isComplex = $hasCondition || $hasLoop || $hasFunction || $hasArray || $hasClass;

        $errorCount = count(array_merge($includeErrors, $mainErrors, $semicolonErrors, $braceErrors));
        $warningCount = count(array_merge($returnWarnings, $namespaceWarnings, $unusedVarWarnings, $magicNumberWarnings));

        $prompt = "Analisis kode C++ berikut:\n\n```cpp\n" . $code . "\n```\n\n";
        $prompt .= "OUTPUT:\n```\n" . $output . "\n```\n\n";

        $prompt .= "STATUS:\n";
        $prompt .= "- Baris: {$totalLines}\n";
        $prompt .= "- #include <iostream>: " . ($hasInclude ? '✓' : '✗') . "\n";
        $prompt .= "- main(): " . ($hasMain ? '✓' : '✗') . "\n";
        $prompt .= "- return 0: " . ($hasReturn ? '✓' : '✗') . "\n";
        $prompt .= "- using namespace std: " . ($hasUsingNamespace ? '✓' : '✗') . "\n";
        $prompt .= "- cout/cin: " . ($hasCout || $hasCin ? '✓' : '✗') . "\n";
        $prompt .= "- Variabel: " . ($hasVariable ? '✓' : '✗') . "\n";
        $prompt .= "- Percabangan: " . ($hasCondition ? '✓' : '✗') . "\n";
        $prompt .= "- Perulangan: " . ($hasLoop ? '✓' : '✗') . "\n";
        $prompt .= "- Fungsi: " . ($hasFunction ? '✓' : '✗') . "\n";
        $prompt .= "- Array: " . ($hasArray ? '✓' : '✗') . "\n";
        $prompt .= "- Komentar: " . ($hasComment ? '✓' : '✗') . "\n";
        $prompt .= "- Indentasi: " . ($hasGoodIndent ? '✓' : '✗') . "\n";
        $prompt .= "- Error: {$errorCount}\n";
        $prompt .= "- Warning: {$warningCount}\n\n";

        $prompt .= "ERROR:\n";
        if (empty($includeErrors) && empty($mainErrors) && empty($semicolonErrors) && empty($braceErrors)) {
            $prompt .= "- Tidak ada error\n";
        } else {
            foreach ($includeErrors as $e) { $prompt .= "- " . $e . "\n"; }
            foreach ($mainErrors as $e) { $prompt .= "- " . $e . "\n"; }
            foreach ($semicolonErrors as $e) { $prompt .= "- " . $e . "\n"; }
            foreach ($braceErrors as $e) { $prompt .= "- " . $e . "\n"; }
        }

        $prompt .= "\nWARNING:\n";
        if (empty($returnWarnings) && empty($namespaceWarnings) && empty($unusedVarWarnings) && empty($magicNumberWarnings)) {
            $prompt .= "- Tidak ada warning\n";
        } else {
            foreach ($returnWarnings as $w) { $prompt .= "- " . $w . "\n"; }
            foreach ($namespaceWarnings as $w) { $prompt .= "- " . $w . "\n"; }
            foreach ($unusedVarWarnings as $w) { $prompt .= "- " . $w . "\n"; }
            foreach ($magicNumberWarnings as $w) { $prompt .= "- " . $w . "\n"; }
        }

        $prompt .= "\nTUGAS:\n";
        $prompt .= "1. ANALISIS SINGKAT (1-2 kalimat)\n";
        $prompt .= "2. RATING (1-10) berdasarkan kualitas\n";
        $prompt .= "3. KELEBIHAN (min 2 poin)\n";
        $prompt .= "4. YANG BISA DITINGKATKAN (error & warning)\n";
        $prompt .= "5. SARAN PERBAIKAN (spesifik)\n\n";

        $prompt .= "KRITERIA RATING:\n";
        $prompt .= "10= sempurna, 9= sangat baik, 8= baik, 7= cukup, 6= berfungsi, 5= masalah, 4= error, 3= banyak error, 2= hampir tidak jalan, 1= gagal kompilasi\n\n";

        $prompt .= "ATURAN: JANGAN selalu 7.5! Beri rating sesuai kualitas. Jika error, rating ≤7. Jika hello world sempurna, rating 10. Jangan temukan kekurangan yang tidak ada.";

        return $prompt;
    }

    private function buildAnalyzePrompt(string $code): string
    {
        $prompt = "Analisis kode C++ berikut:\n\n```cpp\n" . $code . "\n```\n\n";
        $prompt .= "Feedback:\n";
        $prompt .= "ANALISIS SINGKAT:\n";
        $prompt .= "RATING (1-10):\n";
        $prompt .= "KELEBIHAN:\n";
        $prompt .= "YANG BISA DITINGKATKAN:\n";
        $prompt .= "SARAN PERBAIKAN:\n\n";
        $prompt .= "Jangan selalu 7.5! Berikan rating sesuai kualitas.";

        return $prompt;
    }

    private function getSmartFallbackFeedback(string $code, string $output): string
    {
        $lines = explode("\n", $code);
        $totalLines = count($lines);

        $hasInclude = strpos($code, '#include <iostream>') !== false;
        $hasMain = strpos($code, 'int main') !== false || strpos($code, 'void main') !== false;
        $hasReturn = strpos($code, 'return 0') !== false || strpos($code, 'return EXIT_SUCCESS') !== false;
        $hasUsingNamespace = strpos($code, 'using namespace std') !== false;
        $hasCout = strpos($code, 'cout') !== false;
        $hasCin = strpos($code, 'cin') !== false;
        $hasVariable = preg_match('/\b(int|float|double|char|string|bool|long|short|unsigned)\s+\w+/', $code);
        $hasCondition = preg_match('/\b(if|else|switch|case|default)\b/', $code);
        $hasLoop = preg_match('/\b(for|while|do)\b/', $code);
        $hasFunction = preg_match('/\b(void|int|float|double|string|bool|char)\s+\w+\s*\([^)]*\)\s*\{/', $code);
        $hasArray = preg_match('/\b\w+\s*\[[^\]]*\]/', $code);
        $hasComment = preg_match('/\/\/.*/', $code) || preg_match('/\/\*.*\*\//s', $code);

        $hasGoodIndent = false;
        $indentLevels = [];
        foreach ($lines as $line) {
            if (preg_match('/^(\s+)\S/', $line, $matches)) {
                $indentLevels[] = strlen($matches[1]);
            }
        }
        if (!empty($indentLevels)) {
            $avgIndent = array_sum($indentLevels) / count($indentLevels);
            if ($avgIndent >= 2 && $avgIndent <= 8) {
                $hasGoodIndent = true;
            }
        }

        $isSimpleProgram = $totalLines < 20 && !$hasCin && !$hasVariable && $hasCout && $hasInclude && $hasMain && $hasReturn;

        $errors = [];
        $warnings = [];

        if (($hasCout || $hasCin) && !$hasInclude) {
            $errors[] = "Baris 1: #include <iostream> diperlukan untuk menggunakan cout/cin";
        }

        if (!$hasMain) {
            $errors[] = "Fungsi main() tidak ditemukan sebagai entry point program";
        }

        foreach ($lines as $i => $line) {
            $trimmed = trim($line);
            if (empty($trimmed)) continue;
            if (preg_match('/^[{}]/', $trimmed)) continue;
            if (strpos($trimmed, '//') === 0) continue;
            if (strpos($trimmed, '#') === 0) continue;
            if (preg_match('/^(if|else|for|while|do|switch|try|catch|return|break|continue)\b/', $trimmed)) continue;
            if (preg_match('/^(int|void|char|float|double|bool|string|long|short|unsigned)\s+\w+\s*\(/', $trimmed)) continue;

            $lastChar = substr(rtrim($trimmed), -1);
            if ($lastChar !== ';' && $lastChar !== '{' && $lastChar !== '}' && $lastChar !== ':') {
                if (substr_count($trimmed, '(') === substr_count($trimmed, ')')) {
                    $errors[] = "Baris " . ($i + 1) . ": Kurang titik koma (;)";
                    break;
                }
            }
        }

        $braceCount = 0;
        foreach ($lines as $i => $line) {
            $openBraces = substr_count($line, '{');
            $closeBraces = substr_count($line, '}');
            $braceCount += $openBraces - $closeBraces;
            if ($braceCount < 0) {
                $errors[] = "Baris " . ($i + 1) . ": Kurung kurawal '}' berlebih";
                $braceCount = 0;
            }
        }
        if ($braceCount > 0) {
            $errors[] = "Kurung kurawal '{' tidak tertutup sebanyak " . $braceCount . " kali";
        }

        if ($hasMain && !$hasReturn && !$isSimpleProgram) {
            $warnings[] = "Baris akhir: Tambahkan 'return 0;' untuk menandakan program berhasil";
        }

        if (($hasCout || $hasCin) && !$hasUsingNamespace && $hasInclude) {
            $warnings[] = "Baris 2: Tambahkan 'using namespace std;' untuk memudahkan penulisan";
        }

        if ($hasVariable) {
            preg_match_all('/\b(int|float|double|char|string|bool)\s+(\w+)/', $code, $varMatches);
            if (!empty($varMatches[2])) {
                foreach ($varMatches[2] as $varName) {
                    $varUsage = substr_count($code, $varName);
                    if ($varUsage <= 1) {
                        $warnings[] = "Variabel '" . $varName . "' dideklarasikan tetapi tidak digunakan";
                        break;
                    }
                }
            }
        }

        $rating = 0;
        $kelebihan = [];

        if ($isSimpleProgram) {
            $rating = 10;
            $kelebihan[] = "Program Hello World yang sempurna";
            $kelebihan[] = "Struktur dasar C++ lengkap (#include, main, return 0)";
            $kelebihan[] = "Kode bersih dan mudah dibaca";
            $errors = [];
            $warnings = [];
        } else {
            if ($hasInclude) { $rating += 1.0; $kelebihan[] = "Menggunakan #include <iostream> untuk input/output"; }
            if ($hasMain) { $rating += 2.0; $kelebihan[] = "Memiliki fungsi main() sebagai entry point program"; }
            if ($hasReturn) { $rating += 1.0; $kelebihan[] = "Menggunakan return 0 untuk menandakan program sukses"; }
            if ($hasUsingNamespace) { $rating += 0.5; $kelebihan[] = "Menggunakan using namespace std untuk memudahkan penulisan"; }
            if ($hasCout) { $rating += 0.5; $kelebihan[] = "Menggunakan cout untuk output ke layar"; }
            if ($hasCin) { $rating += 1.0; $kelebihan[] = "Program interaktif dengan input dari user (cin)"; }
            if ($hasVariable) { $rating += 0.5; $kelebihan[] = "Menggunakan variabel untuk menyimpan data"; }
            if ($hasCondition) { $rating += 1.0; $kelebihan[] = "Menggunakan percabangan (if/else) untuk logika"; }
            if ($hasLoop) { $rating += 1.0; $kelebihan[] = "Menggunakan perulangan (for/while) untuk iterasi"; }
            if ($hasFunction) { $rating += 1.0; $kelebihan[] = "Menggunakan fungsi tambahan untuk modularitas"; }
            if ($hasArray) { $rating += 0.5; $kelebihan[] = "Menggunakan array untuk menyimpan data"; }
            if ($hasComment) { $rating += 0.5; $kelebihan[] = "Ada komentar untuk dokumentasi kode"; }
            if ($hasGoodIndent) { $rating += 0.5; $kelebihan[] = "Indentasi konsisten dan rapi"; }

            $errorCount = count($errors);
            if ($errorCount > 0) {
                $rating = $rating - ($errorCount * 1.5);
                if ($errorCount >= 3) {
                    $rating = min($rating, 4);
                }
            }

            $warningCount = count($warnings);
            if ($warningCount > 0) {
                $rating = $rating - ($warningCount * 0.5);
            }

            $rating = max(1, min(10, round($rating, 1)));
        }

        $programType = "Program C++";
        if ($isSimpleProgram) {
            $programType = "Program C++ sederhana (Hello World)";
        } elseif ($hasCin && $hasVariable && !$hasCondition && !$hasLoop) {
            $programType = "Program C++ interaktif dengan input-output sederhana";
        } elseif ($hasCondition && !$hasLoop) {
            $programType = "Program C++ dengan struktur percabangan (if/else)";
        } elseif ($hasLoop && !$hasCondition) {
            $programType = "Program C++ dengan struktur perulangan (for/while)";
        } elseif ($hasCondition && $hasLoop) {
            $programType = "Program C++ dengan struktur logika kompleks";
        } elseif ($hasArray) {
            $programType = "Program C++ dengan penggunaan array";
        } elseif ($hasFunction && !$hasMain) {
            $programType = "Program C++ dengan fungsi tambahan";
        }

        $feedback = "ANALISIS SINGKAT:\n";
        $feedback .= $programType . " dengan " . $totalLines . " baris kode.\n\n";

        $feedback .= "RATING PENULISAN KODE:\n";
        $feedback .= $rating . "/10\n\n";

        if ($rating >= 9.5) {
            $feedback .= "Program sangat baik. Kode bersih, rapi, dan sesuai best practice.\n";
        } elseif ($rating >= 8) {
            $feedback .= "Kode sudah baik. Ada beberapa area kecil yang bisa dioptimalkan.\n";
        } elseif ($rating >= 6) {
            $feedback .= "Kode berfungsi dengan baik. Masih ada ruang untuk perbaikan.\n";
        } elseif ($rating >= 4) {
            $feedback .= "Kode memiliki beberapa masalah yang perlu diperbaiki.\n";
        } else {
            $feedback .= "Kode memiliki banyak masalah. Perlu perbaikan signifikan.\n";
        }
        $feedback .= "\n";

        $feedback .= "KELEBIHAN:\n";
        if (empty($kelebihan)) {
            $feedback .= "- Program berhasil dikompilasi.\n";
            $feedback .= "- Struktur dasar kode sudah ada.\n";
        } else {
            foreach (array_slice($kelebihan, 0, 5) as $k) {
                $feedback .= "- " . $k . "\n";
            }
            if (count($kelebihan) > 5) {
                $feedback .= "- Dan " . (count($kelebihan) - 5) . " kelebihan lainnya.\n";
            }
        }
        $feedback .= "\n";

        $feedback .= "YANG BISA DITINGKATKAN:\n";
        $allIssues = array_merge($errors, $warnings);
        if (empty($allIssues)) {
            if ($rating >= 9) {
                $feedback .= "- Tidak ada kekurangan yang signifikan. Program sudah sangat baik.\n";
            } else {
                $feedback .= "- Program sudah sesuai untuk kebutuhan dasarnya.\n";
            }
        } else {
            foreach ($allIssues as $issue) {
                $feedback .= "- " . $issue . "\n";
            }
        }
        $feedback .= "\n";

        $feedback .= "SARAN PERBAIKAN:\n";
        if (empty($allIssues)) {
            if ($rating >= 9) {
                $feedback .= "- Tidak ada saran perbaikan. Program sudah baik.\n";
                $feedback .= "- Selamat. Terus eksplorasi konsep C++ yang lebih lanjut.\n";
            } else {
                $feedback .= "- Tidak ada saran perbaikan yang diperlukan.\n";
            }
        } else {
            $saranCounter = 1;
            foreach ($allIssues as $issue) {
                if (strpos($issue, '#include') !== false) {
                    $feedback .= $saranCounter . ". Tambahkan '#include <iostream>' di baris pertama program\n";
                } elseif (strpos($issue, 'main') !== false) {
                    $feedback .= $saranCounter . ". Pastikan ada fungsi 'int main() { ... return 0; }' sebagai entry point\n";
                } elseif (strpos($issue, 'return 0') !== false) {
                    $feedback .= $saranCounter . ". Tambahkan 'return 0;' di akhir fungsi main()\n";
                } elseif (strpos($issue, 'using namespace std') !== false) {
                    $feedback .= $saranCounter . ". Tambahkan 'using namespace std;' setelah #include\n";
                } elseif (strpos($issue, 'titik koma') !== false || strpos($issue, 'semicolon') !== false) {
                    $feedback .= $saranCounter . ". Periksa baris yang disebutkan dan tambahkan titik koma (;) di akhir statement\n";
                } elseif (strpos($issue, 'kurung kurawal') !== false || strpos($issue, 'brace') !== false) {
                    $feedback .= $saranCounter . ". Periksa kurung kurawal { } - pastikan setiap '{' memiliki '}' penutup\n";
                } elseif (strpos($issue, 'Variabel') !== false && strpos($issue, 'tidak digunakan') !== false) {
                    $feedback .= $saranCounter . ". Gunakan variabel yang telah dideklarasikan atau hapus jika tidak diperlukan\n";
                } else {
                    $feedback .= $saranCounter . ". " . $issue . "\n";
                }
                $saranCounter++;
            }
        }
        $feedback .= "\n";

        $feedback .= "SARAN BELAJAR:\n";
        if ($isSimpleProgram) {
            $feedback .= "Bagus. Sekarang coba program yang meminta input user.\n";
            $feedback .= "Contoh: Program yang menanyakan nama lalu menyapa.\n";
        } elseif ($hasCin && $hasVariable && !$hasCondition && !$hasLoop) {
            $feedback .= "Coba tambahkan kondisi if-else untuk membuat program lebih pintar.\n";
            $feedback .= "Contoh: Cek apakah angka genap atau ganjil.\n";
        } elseif ($hasCondition && !$hasLoop) {
            $feedback .= "Coba buat program dengan perulangan (for/while).\n";
            $feedback .= "Contoh: Menampilkan deret angka 1 sampai 10.\n";
        } elseif ($hasLoop && !$hasCondition) {
            $feedback .= "Coba gabungkan perulangan dengan percabangan.\n";
            $feedback .= "Contoh: Program mencari bilangan prima.\n";
        } elseif ($hasCondition && $hasLoop) {
            $feedback .= "Coba gunakan array atau fungsi untuk kode yang lebih modular.\n";
            $feedback .= "Contoh: Program mengolah data nilai siswa.\n";
        } else {
            $feedback .= "Terus berlatih dan eksplorasi fitur C++ lainnya.\n";
            $feedback .= "Jangan ragu untuk mencoba hal baru.\n";
        }

        return $feedback;
    }
}
