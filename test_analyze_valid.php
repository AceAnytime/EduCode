<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\AiController;

echo "Testing Valid Code Analysis\n";
echo "==========================\n\n";

// Test valid code
$validCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

echo "Valid Code:\n";
echo $validCode."\n\n";

// Create AI controller instance
$aiController = new AiController;

// Test analysis
echo "Testing analysis...\n";
$result = $aiController->analyzeCpp($validCode);

echo "Analysis Result:\n";
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n";

echo 'Status: '.($result['status'] === 'benar' ? 'PASS - Correctly detected as valid' : 'FAIL - Should be benar')."\n";

echo "\nTest completed!\n";
