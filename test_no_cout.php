<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PraktikController;
use Illuminate\Http\Request;

echo "Testing Code Without Cout\n";
echo "=========================\n\n";

// Test code without cout
$testCode = '#include <iostream>
using namespace std;

int main() {
    int a = 5;
    int b = 10;
    int sum = a + b;
    return 0;
}';

echo "Test Code (no cout):\n";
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
if ($result->getData()->success) {
    echo 'Compilation: '.json_encode($result->getData()->compilation)."\n";
    echo 'Output: '.($result->getData()->output ?? 'No output')."\n";
} else {
    echo 'Error: '.($result->getData()->error ?? 'Unknown error')."\n";
}

echo "\nTest completed!\n";
