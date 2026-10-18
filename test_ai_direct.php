<?php

require_once 'vendor/autoload.php';

use App\Http\Controllers\AiController;

echo "Testing AI Controller directly...\n";
echo "==================================\n\n";

$ai = new AiController;

$code = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

$output = 'Hello World!';

echo "Code:\n$code\n\n";
echo "Output: $output\n\n";

$result = $ai->feedbackCpp($code, $output);

echo "AI Feedback Result:\n";
echo json_encode($result, JSON_PRETTY_PRINT)."\n";

echo "\nTest completed.\n";
