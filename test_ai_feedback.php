<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\AiController;

$controller = new AiController;

// Test AI feedback
$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World" << endl;
    return 0;
}';

$testOutput = 'Hello World';

$result = $controller->feedbackCpp($testCode, $testOutput);

echo "AI Feedback Test Result:\n";
echo 'Status: '.($result['status'] ?? 'unknown')."\n";
echo 'Feedback: '.($result['feedback'] ?? 'none')."\n";
echo 'Saran: '.($result['saran'] ?? 'none')."\n";
echo 'Poin Positif: '.($result['poin_positif'] ?? 'none')."\n";
echo 'Poin Perbaikan: '.($result['poin_perbaikan'] ?? 'none')."\n";
