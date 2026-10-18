<?php

// Test interactive compilation with cin statements
$ch = curl_init('http://127.0.0.1:8000/api/praktik/compile-interactive');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'code' => '#include <iostream>
using namespace std;

int main() {
    int a, b;
    cout << "Masukkan angka pertama: ";
    cin >> a;
    cout << "Masukkan angka kedua: ";
    cin >> b;
    cout << "Hasil penjumlahan: " << (a + b) << endl;
    return 0;
}',
    'inputs' => ['10', '20'],
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo 'HTTP Code: '.$httpCode.PHP_EOL;
echo 'Response: '.$response.PHP_EOL;
