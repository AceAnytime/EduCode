<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PraktikController;
use Illuminate\Http\Request;

echo "Testing Invalid Code\n";
echo "===================\n\n";

// Test invalid code (syntax error)
$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello" << endl
    return 0;
}';

echo "Test Code (invalid):\n";
echo $testCode."\n\n";

// Create a mock request
$request = new Request;
$request->merge(['code' => $testCode]);

// Create controller instance
$controller = new PraktikController;

// Test compilation
echo "Testing compilation...\n";
$result = $controller->compile($request);

echo "Result:\n";
echo 'Success: '.($result->getData()->success ? 'Yes' : 'No')."\n";
echo 'Full Response: '.json_encode($result->getData(), JSON_PRETTY_PRINT)."\n";
if ($result->getData()->success) {
    echo 'Compilation: '.json_encode($result->getData()->compilation)."\n";
    echo 'Output: '.($result->getData()->output ?? 'No output')."\n";
} else {
    echo 'Compilation Error: '.($result->getData()->compilation->error ?? 'No compilation error')."\n";
    if (isset($result->getData()->error_details) && $result->getData()->error_details) {
        echo "Error Details:\n";
        foreach ($result->getData()->error_details as $error) {
            echo "  - {$error->file}:{$error->line} - {$error->message}\n";
        }
    }
}

echo "\nTest completed!\n";
