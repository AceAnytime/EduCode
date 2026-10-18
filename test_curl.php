<?php
$ch = curl_init('https://emkc.org/api/v2/piston/runtimes');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$error = curl_error($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $code . "\n";
echo "Error: " . $error . "\n";
echo "Response: " . substr($response, 0, 200) . "\n";