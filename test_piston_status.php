<?php

// Test script to check Piston API status
function checkPistonStatus()
{
    // Check runtimes endpoint
    $ch = curl_init('https://emkc.org/api/v2/piston/runtimes');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    echo "Runtimes Endpoint:\n";
    echo "HTTP Code: $httpCode\n";
    echo "Curl Error: $curlError\n";
    if ($response) {
        echo 'Response: '.substr($response, 0, 200)."...\n\n";
    } else {
        echo "No response\n\n";
    }

    // Check execute endpoint with a simple request
    $requestData = [
        'language' => 'cpp',
        'version' => '*',
        'files' => [
            [
                'name' => 'main.cpp',
                'content' => '#include <iostream>
int main() {
    std::cout << "test";
    return 0;
}',
            ],
        ],
    ];

    $ch = curl_init('https://emkc.org/api/v2/piston/execute');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    echo "Execute Endpoint:\n";
    echo "HTTP Code: $httpCode\n";
    echo "Curl Error: $curlError\n";
    if ($response) {
        echo 'Response: '.substr($response, 0, 200)."...\n\n";
    } else {
        echo "No response\n\n";
    }
}

echo "Checking Piston API Status...\n";
echo "=============================\n\n";

checkPistonStatus();
