<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$apiKey = env('OPENAI_API_KEY');
echo 'OPENAI_API_KEY is '.($apiKey ? 'set' : 'not set')."\n";

if ($apiKey) {
    echo 'Key starts with: '.substr($apiKey, 0, 10)."...\n\n";

    echo "Testing direct OpenAI API call...\n";

    $response = Http::timeout(30)->withHeaders([
        'Authorization' => 'Bearer '.$apiKey,
        'Content-Type' => 'application/json',
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'user', 'content' => 'Say "Hello World!"'],
        ],
        'max_tokens' => 10,
    ]);

    echo 'Status: '.$response->status()."\n";
    if ($response->successful()) {
        echo 'Response: '.json_encode($response->json(), JSON_PRETTY_PRINT)."\n";
    } else {
        echo 'Error: '.$response->body()."\n";
    }
} else {
    echo "No API key available.\n";
}
