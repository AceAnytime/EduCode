<?php

// Test script for Compiler Explorer API
function testCompilerExplorerAPI()
{
    $code = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

    $requestData = [
        'source' => $code,
        'compiler' => 'g122', // GCC 12.2
        'options' => [
            'userArguments' => '',
            'executeParameters' => [
                'args' => '',
                'stdin' => '',
            ],
            'compilerOptions' => [
                'executorRequest' => true,
            ],
            'filters' => [
                'execute' => true,
            ],
            'tools' => [],
            'libraries' => [],
        ],
        'lang' => 'c++',
        'allowStoreCodeDebug' => true,
    ];

    $ch = curl_init('https://godbolt.org/api/compiler/g122/compile');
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
        $data = json_decode($response, true);
        if ($data) {
            echo "\nDecoded Response:\n";
            echo 'ExecResult: '.json_encode($data['execResult'] ?? [], JSON_PRETTY_PRINT)."\n";
        }
    }
}

echo "Testing Compiler Explorer API...\n";
echo "==================================\n\n";

testCompilerExplorerAPI();
