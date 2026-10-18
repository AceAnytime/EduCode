<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\AiController;

echo "Testing Invalid Code Analysis\n";
echo "=============================\n\n";

// Test invalid code (missing semicolon)
$invalidCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World" << endl
    return 0;
}';

echo "Invalid Code (missing semicolon):\n";
echo $invalidCode."\n\n";

// Create AI controller instance
$aiController = new AiController;

// Test analysis
echo "Testing analysis...\n";
$result = $aiController->analyzeCpp($invalidCode);

echo "Analysis Result:\n";
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n";

echo 'Status: '.($result['status'] === 'perlu_perbaikan' ? 'PASS - Correctly detected as invalid' : 'FAIL - Should be perlu_perbaikan')."\n";

echo "\nTest completed!\n";
