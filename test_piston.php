<?php
$code = '#include<iostream>
using namespace std;
int main(){cout<<"Hello World";return 0;}';

$requestData = array(
    "language" => "cpp",
    "version" => "10.2.0",
    "files" => array(
        array("name" => "main.cpp", "content" => $code)
    )
);

$ch = curl_init("https://emkc.org/api/v2/piston/execute");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP: " . $httpCode . PHP_EOL;
echo "Error: " . $error . PHP_EOL;
echo "Response: " . $response . PHP_EOL;