<?php

// Test the analyze endpoint using different URLs

$code = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

$postData = json_encode(['code' => $code]);

$urls = [
    'http://127.0.0.1:8000/api/praktik/analyze',
    'http://localhost/EduCode modded back 1/public/api/praktik/analyze',
    'http://localhost/public/api/praktik/analyze',
    'http://localhost/api/praktik/analyze',
];

foreach ($urls as $url) {
    echo "Testing: $url\n";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    echo "  HTTP Code: $httpCode\n";
    if ($curlError) {
        echo "  Error: $curlError\n";
    } else {
        echo "  Response: " . substr($response, 0, 200) . "\n";
    }
    echo "\n";
}