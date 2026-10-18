<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\AiController;

$controller = new AiController;

// Test if API key is loaded
$apiKey = env('GEMINI_API_KEY');
echo 'GEMINI_API_KEY loaded: '.(! empty($apiKey) ? 'YES' : 'NO')."\n";
echo 'API Key length: '.strlen($apiKey ?? '')."\n\n";

// Test simple API call
echo "Testing simple API call...\n";
$result = $controller->testGeminiAPI();
echo 'Test result: '.json_encode($result, JSON_PRETTY_PRINT)."\n\n";

// Test feedback with simple code
echo "Testing AI feedback...\n";
$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World" << endl;
    return 0;
}';

$testOutput = 'Hello World';

$result = $controller->feedbackCpp($testCode, $testOutput);
echo 'Feedback result: '.json_encode($result, JSON_PRETTY_PRINT)."\n";
