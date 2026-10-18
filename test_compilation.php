<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PraktikController;
use Illuminate\Http\Request;

echo "Testing Compilation Functionality\n";
echo "=================================\n\n";

// Test code
$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello EduCode!" << endl;
    return 0;
}';

echo "Test Code:\n";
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
    echo 'Feedback: '.json_encode($result->getData()->feedback)."\n";
} else {
    echo 'Error: '.($result->getData()->error ?? 'Unknown error')."\n";
}

echo "\nTest completed!\n";
