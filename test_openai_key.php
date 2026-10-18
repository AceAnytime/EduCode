<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$apiKey = env('OPENAI_API_KEY');

echo 'OPENAI_API_KEY is '.($apiKey ? 'set' : 'not set')."\n";

if ($apiKey) {
    echo 'Key starts with: '.substr($apiKey, 0, 10)."...\n";
} else {
    echo "Please configure OPENAI_API_KEY in .env file\n";
}
