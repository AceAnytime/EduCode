<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PraktikController;
use Illuminate\Http\Request;

echo "Testing CIN Functionality\n";
echo "=========================\n\n";

// Test code with cin
$testCode = '#include <iostream>
using namespace std;

int main() {
    string nama;
    cout << "Masukkan nama: ";
    cin >> nama;
    cout << "Halo " << nama << "!" << endl;
    return 0;
}';

echo "Test Code:\n";
echo $testCode."\n\n";

$request = new Request;
$request->merge(['code' => $testCode]);

$controller = new PraktikController;
$result = $controller->compile($request);

echo "Result:\n";
echo 'Success: '.($result->getData()->success ? 'Yes' : 'No')."\n";
if ($result->getData()->success) {
    echo 'Compilation: '.json_encode($result->getData()->compilation)."\n";
    echo "Output: '".($result->getData()->output ?? 'No output')."'\n";
    echo "Input Info: '".($result->getData()->input_info ?? 'No input info')."'\n";
    echo 'Requires Input: '.(isset($result->getData()->requires_input) ? 'Yes' : 'No')."\n";
} else {
    echo 'Error: '.($result->getData()->error ?? 'Unknown error')."\n";
}

echo "\nTest completed!\n";
