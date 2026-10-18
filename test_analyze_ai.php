<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\AiController;

$controller = new AiController;

$testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

$result = $controller->analyzeCpp($testCode);

echo "Analyze Result:\n";
echo json_encode($result, JSON_PRETTY_PRINT)."\n";
