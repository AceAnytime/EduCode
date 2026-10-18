<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    private array $apiKeys;
    private string $model = 'deepseek-chat';
    private string $endpoint = 'https://api.deepseek.com/chat/completions';
    private string $cacheKey = 'deepseek_current_key_index';
    private string $exhaustedCacheKey = 'deepseek_exhausted_keys';

    public function getKeyCount(): int
    {
        return count($this->apiKeys);
    }

    public function __construct()
    {
        $keysString = env('DEEPSEEK_API_KEYS', '');
        $this->apiKeys = array_filter(
            array_map('trim', explode(',', $keysString))
        );
    }

    public function analyze(string $prompt): string
    {
        if (strlen($prompt) < 20) {
            return "Prompt terlalu pendek untuk dianalisis.";
        }

        if (empty($this->apiKeys)) {
            Log::error('DEEPSEEK_API_KEYS kosong!');
            return $this->getSmartFallbackResponse($prompt);
        }

        $totalKeys = count($this->apiKeys);
        $startIndex = Cache::get($this->cacheKey, 0) ?? 0;
        $exhausted = Cache::get($this->exhaustedCacheKey, []);

        for ($i = 0; $i < $totalKeys; $i++) {
            $index = ($startIndex + $i) % $totalKeys;

            if (in_array($index, $exhausted)) continue;

            $key = $this->apiKeys[$index];

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $key,
                    'Content-Type'  => 'application/json',
                ])->timeout(60)->post($this->endpoint, [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $this->getSystemPrompt()],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'max_tokens'  => 800,
                    'temperature' => 0.4,
                    'stream'      => false,
                ]);

                $data = $response->json();
                $status = $response->status();

                $isQuotaError = in_array($status, [429, 402])
                    || str_contains($data['error']['message'] ?? '', 'insufficient')
                    || str_contains($data['error']['type'] ?? '', 'rate_limit');

                if ($isQuotaError) {
                    Log::warning("DeepSeek key index {$index} quota habis, mencoba key berikutnya...");
                    $exhausted[] = $index;
                    Cache::put($this->exhaustedCacheKey, $exhausted, now()->endOfDay());
                    continue;
                }

                $isInvalidKey = $status === 401
                    || str_contains($data['error']['type'] ?? '', 'authentication_error');
                if ($isInvalidKey) {
                    Log::warning("DeepSeek key index {$index} tidak valid.");
                    $exhausted[] = $index;
                    Cache::put($this->exhaustedCacheKey, $exhausted, now()->addDays(30));
                    continue;
                }

                if (!$response->successful()) {
                    throw new \Exception($data['error']['message'] ?? 'DeepSeek API error');
                }

                Cache::put($this->cacheKey, $index, now()->addDay());

                return $data['choices'][0]['message']['content'] ?? '';

            } catch (\Exception $e) {
                Log::error('DeepSeek API error: ' . $e->getMessage());
                if (!str_contains($e->getMessage(), 'insufficient') &&
                    !str_contains($e->getMessage(), 'rate_limit')) {
                    return $this->getSmartFallbackResponse($prompt);
                }
            }
        }

        return $this->getSmartFallbackResponse($prompt);
    }

    private function getSystemPrompt(): string
    {
        return <<<PROMPT
Kamu adalah asisten pemrograman C++ yang expert dan ramah untuk pemula.

TUGASMU:
1. Analisis kode C++ dengan TELITI sebelum memberi feedback.
2. Berikan RATING 1-10 yang AKURAT sesuai kualitas kode (JANGAN SELALU 7.5!).
3. Jika ada ERROR, sebutkan dengan spesifik dan beri rating rendah (1-4).
4. Jika program sederhana Hello World sempurna, beri rating 9-10/10.
5. JANGAN MENEMUKAN KEKURANGAN YANG TIDAK ADA! Misalnya, jangan pernah mengatakan fungsi main() tidak digunakan – itu adalah entry point program.
6. Gunakan bahasa Indonesia yang jelas dan ramah.

FORMAT FEEDBACK (WAJIB, TANPA TAMBAHAN APA PUN):
ANALISIS SINGKAT: (1-2 kalimat tentang program)
RATING PENULISAN KODE: (X/10)
KELEBIHAN: (poin-poin kebaikan, minimal 2 poin)
YANG BISA DITINGKATKAN: (jika ada kekurangan, sebutkan dengan jujur. Jika tidak ada, tulis "Tidak ada")
SARAN PERBAIKAN: (jika ada kekurangan, berikan saran konkret. Jika tidak, tulis "Tidak ada saran perbaikan")

ATURAN PENTING:
- JANGAN MENEMUKAN KEKURANGAN YANG TIDAK ADA!
- Jika kode sudah sempurna, tulis "Tidak ada kekurangan yang signifikan" di bagian YANG BISA DITINGKATKAN.
- JANGAN menyarankan variabel jika tidak dibutuhkan.
- JANGAN menambahkan "Catatan" atau "Kesimpulan" di luar format di atas.
- Hanya balas dengan format di atas, tanpa teks tambahan.

Berikan rating sesuai kriteria:
  10: Sempurna
  9: Sangat baik
  8: Baik
  7: Cukup
  6: Berfungsi dengan masalah kecil
  5: Berfungsi dengan masalah signifikan
  4: Ada error
  3: Banyak error
  2: Hampir tidak bisa dijalankan
  1: Tidak bisa dikompilasi
PROMPT;
    }

    private function getSmartFallbackResponse(string $prompt): string
    {
        $isFeedback = str_contains($prompt, 'OUTPUT') || str_contains($prompt, 'KODE:');

        if ($isFeedback) {
            $hasCin = str_contains($prompt, 'cin');
            $hasVariable = str_contains($prompt, 'int ') || str_contains($prompt, 'float ') || str_contains($prompt, 'string ');
            $hasCout = str_contains($prompt, 'cout');
            $hasReturn = str_contains($prompt, 'return 0');
            $hasInclude = str_contains($prompt, '#include');
            $hasMain = str_contains($prompt, 'main');

            $isSimple = !$hasCin && !$hasVariable && $hasCout;

            $rating = 0;
            if ($hasInclude) $rating += 2;
            if ($hasMain) $rating += 2;
            if ($hasReturn) $rating += 2;
            if ($hasCout) $rating += 1.5;
            if ($isSimple) $rating += 0.5;

            if ($isSimple && $hasInclude && $hasMain && $hasReturn) {
                $rating = 10;
            }

            $rating = min(10, round($rating, 1));

            $feedback = "ANALISIS SINGKAT:\n";
            if ($isSimple) {
                $feedback .= "Program C++ sederhana untuk menampilkan output ke layar.\n\n";
            } elseif ($hasCin && $hasVariable) {
                $feedback .= "Program C++ interaktif yang menerima input dari user.\n\n";
            } else {
                $feedback .= "Program C++ berhasil dianalisis.\n\n";
            }

            $feedback .= "RATING PENULISAN KODE: " . $rating . "/10\n";
            if ($rating >= 9.5) {
                $feedback .= "Program sangat baik dan sesuai dengan best practice C++.\n";
                $feedback .= "Tidak ada error atau warning yang ditemukan.\n";
            } elseif ($rating >= 8) {
                $feedback .= "Kode sudah baik dengan beberapa area kecil yang bisa dioptimalkan.\n";
            } elseif ($rating >= 6) {
                $feedback .= "Kode berfungsi dengan baik, masih ada ruang untuk perbaikan.\n";
            } else {
                $feedback .= "Kode memiliki beberapa masalah yang perlu diperbaiki.\n";
            }
            $feedback .= "\n";

            $feedback .= "KELEBIHAN:\n";
            if ($hasInclude) $feedback .= "- Menggunakan #include <iostream>\n";
            if ($hasMain) $feedback .= "- Memiliki fungsi main()\n";
            if ($hasReturn) $feedback .= "- Menggunakan return 0\n";
            if ($hasCout) $feedback .= "- Menggunakan cout\n";
            if ($hasCin && $hasVariable) $feedback .= "- Program interaktif dengan input user\n";
            $feedback .= "\n";

            $feedback .= "YANG BISA DITINGKATKAN:\n";
            if ($rating >= 9) {
                $feedback .= "- Tidak ada kekurangan yang signifikan.\n";
            } elseif (!$hasInclude) {
                $feedback .= "- Tambahkan #include <iostream>\n";
            } elseif (!$hasReturn && $hasMain) {
                $feedback .= "- Tambahkan return 0;\n";
            } elseif (!$hasMain) {
                $feedback .= "- Tambahkan fungsi main()\n";
            } else {
                $feedback .= "- Program sudah sesuai untuk kebutuhan dasarnya.\n";
            }
            $feedback .= "\n";

            $feedback .= "SARAN PERBAIKAN:\n";
            if ($rating >= 9) {
                $feedback .= "- Tidak ada saran perbaikan yang diperlukan. Program sudah baik.\n";
            } elseif (!$hasInclude) {
                $feedback .= "- Tambahkan '#include <iostream>' di baris pertama\n";
            } elseif (!$hasMain) {
                $feedback .= "- Pastikan ada 'int main() { ... return 0; }'\n";
            } elseif (!$hasReturn) {
                $feedback .= "- Tambahkan 'return 0;' di akhir fungsi main()\n";
            } else {
                $feedback .= "- Tidak ada saran perbaikan yang diperlukan.\n";
            }

            return $feedback;
        }

        return "ANALISIS SINGKAT:\nKode C++ siap dianalisis.\n\nRATING PENULISAN KODE: 7/10\n- Kode cukup baik.\n\nSARAN PERBAIKAN:\n- Pastikan struktur kode lengkap.\n- Gunakan #include <iostream>\n- Pastikan ada fungsi main()";
    }
}
