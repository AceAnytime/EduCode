<?php

require_once 'vendor/autoload.php';

use App\Http\Controllers\AiController;
use App\Http\Controllers\PraktikController;

echo "=== EduCode Compiler & AI Feedback System Test ===\n\n";

echo "1. Testing Compilation System...\n";
echo "---------------------------------\n";

$praktikController = new PraktikController;

$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

echo "Code to compile:\n$testCode\n\n";

$result = $praktikController->executeCode($testCode);

echo "Compilation Result:\n";
echo 'Success: '.($result['success'] ? 'YES' : 'NO')."\n";
echo 'Output: '.($result['output'] ?? 'N/A')."\n";
echo 'Error: '.($result['error'] ?? 'N/A')."\n\n";

echo "2. Testing AI Feedback System...\n";
echo "----------------------------------\n";

$aiController = new AiController;

$aiResult = $aiController->feedbackCpp($testCode, $result['output'] ?? '');

echo 'AI Feedback Status: '.($aiResult['status'] ?? 'N/A')."\n";
echo 'Feedback: '.($aiResult['feedback'] ?? 'N/A')."\n";
echo 'Suggestions: '.($aiResult['saran'] ?? 'N/A')."\n\n";

echo "3. System Status Summary\n";
echo "------------------------\n";

$compilationWorking = isset($result['success']) && $result['success'];
$aiWorking = isset($aiResult['status']) && $aiResult['status'] !== 'error';

echo '✅ Compilation System: '.($compilationWorking ? 'WORKING' : 'NOT WORKING')."\n";
echo '🤖 AI Feedback System: '.($aiWorking ? 'WORKING' : 'NOT WORKING')."\n\n";

if (! $aiWorking) {
    echo "⚠️  AI Feedback Issue: GEMINI_API_KEY is not configured\n";
    echo "   Please add your Gemini API key to the .env file:\n";
    echo "   GEMINI_API_KEY=your_api_key_here\n";
    echo "   Get your key from: https://makersuite.google.com/app/apikey\n\n";
}

echo "4. API Endpoint Test\n";
echo "--------------------\n";

$apiUrl = 'http://127.0.0.1:8000/api/praktik/compile';
$apiData = json_encode(['code' => $testCode]);

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $apiData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-CSRF-TOKEN: dummy-token',
]);

$apiResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "API Endpoint: $apiUrl\n";
echo "HTTP Status: $httpCode\n";
echo 'Response: '.substr($apiResponse, 0, 200)."...\n\n";

echo "=== Test Completed ===\n";
