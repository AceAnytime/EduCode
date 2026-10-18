<?php

require_once 'vendor/autoload.php';

use App\Http\Controllers\PraktikController;

$controller = new PraktikController;

// Test simple C++ code
$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World" << endl;
    return 0;
}';

$result = $controller->executeCode($testCode);

echo "Test Result:\n";
echo 'Success: '.($result['success'] ? 'true' : 'false')."\n";
if (isset($result['output'])) {
    echo 'Output: '.$result['output']."\n";
}
if (isset($result['error'])) {
    echo 'Error: '.$result['error']."\n";
}
