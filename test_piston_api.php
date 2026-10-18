<?php

// Simple test script to test Piston API integration without Laravel dependencies

function testPistonAPI($code, $stdin = null)
{
    try {
        // Basic validation - check if code contains main function
        if (strpos($code, 'int main') === false && strpos($code, 'void main') === false) {
            return [
                'success' => false,
                'error' => 'Code must contain a main function',
                'compilation_time' => null,
            ];
        }

        // Prepare request data for Piston API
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

        // Add stdin if provided
        if ($stdin !== null) {
            $requestData['stdin'] = $stdin;
        }

        // Make HTTP request to Piston API using curl
        $ch = curl_init('https://emkc.org/api/v2/piston/execute');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);

            $run = $data['run'] ?? [];
            $stdout = $run['stdout'] ?? '';
            $stderr = $run['stderr'] ?? '';
            $code = $run['code'] ?? null;

            // Check if execution was successful (exit code 0)
            $success = $code === 0;
            $error = $success ? '' : ($stderr ?: 'Execution failed');

            return [
                'success' => $success,
                'output' => $stdout,
                'error' => $error,
                'compilation_time' => 0.5, // Mock compilation time, Piston doesn't provide this
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Failed to connect to compiler service',
                'compilation_time' => null,
            ];
        }

    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => 'Internal server error: '.$e->getMessage(),
            'compilation_time' => null,
        ];
    }
}

// Test cases
echo "Testing Piston API Integration\n";
echo "==============================\n\n";

// Test 1: Valid C++ code
echo "Test 1: Valid C++ Hello World\n";
$validCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

$result = testPistonAPI($validCode);
echo 'Success: '.($result['success'] ? 'true' : 'false')."\n";
echo 'Output: '.$result['output']."\n";
echo 'Error: '.$result['error']."\n\n";

// Test 2: Code with compilation error
echo "Test 2: Code with compilation error\n";
$invalidCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;  // Missing return statement, but should still compile
    syntax_error_here;
    return 0;
}';

$result = testPistonAPI($invalidCode);
echo 'Success: '.($result['success'] ? 'true' : 'false')."\n";
echo 'Output: '.$result['output']."\n";
echo 'Error: '.$result['error']."\n\n";

// Test 3: Code with stdin input
echo "Test 3: Code with stdin input\n";
$inputCode = '#include <iostream>
using namespace std;

int main() {
    int a, b;
    cin >> a >> b;
    cout << "Sum: " << (a + b) << endl;
    return 0;
}';

$result = testPistonAPI($inputCode, "5\n3");
echo 'Success: '.($result['success'] ? 'true' : 'false')."\n";
echo 'Output: '.$result['output']."\n";
echo 'Error: '.$result['error']."\n\n";

// Test 4: Code without main function
echo "Test 4: Code without main function\n";
$noMainCode = '#include <iostream>
using namespace std;

void hello() {
    cout << "Hello!" << endl;
}';

$result = testPistonAPI($noMainCode);
echo 'Success: '.($result['success'] ? 'true' : 'false')."\n";
echo 'Output: '.$result['output']."\n";
echo 'Error: '.$result['error']."\n\n";

echo "Testing completed.\n";
