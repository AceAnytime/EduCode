<?php

// Direct test of Piston API
function testPistonAPI()
{
    $code = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

    $requestData = [
        'language' => 'cpp',
        'version' => '10.2.0',
        'files' => [
            [
                'name' => 'main.cpp',
                'content' => $code,
            ],
        ],
    ];

    $ch = curl_init('https://emkc.org/api/v2/piston/execute');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    echo "HTTP Code: $httpCode\n";
    echo "Curl Error: $curlError\n";
    echo "Response: $response\n";

    if ($response && $httpCode === 200) {
        $result = json_decode($response, true);
        if ($result) {
            echo "\nDecoded Response:\n";
            echo 'Run: '.json_encode($result['run'] ?? [], JSON_PRETTY_PRINT)."\n";
        }
    }
}

echo "Testing Piston API directly...\n";
echo "===============================\n\n";

testPistonAPI();
