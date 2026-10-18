<?php

echo "=== EduCode Gemini API Setup ===\n\n";

if ($argc < 2) {
    echo "Usage: php setup_gemini_simple.php YOUR_API_KEY_HERE\n\n";
    echo "Example: php setup_gemini_simple.php AIzaSyD1234567890abcdefghijklmnopqrstuvw\n\n";
    echo "Get your API key from: https://makersuite.google.com/app/apikey\n";
    exit(1);
}

$apiKey = $argv[1];

if (empty($apiKey)) {
    echo "❌ No API key provided.\n";
    exit(1);
}

// Validate API key format (should start with AIza)
if (! preg_match('/^AIza[0-9A-Za-z-_]{35}$/', $apiKey)) {
    echo "⚠️  Warning: API key format looks unusual. Gemini API keys typically start with 'AIza'.\n";
    echo "Continue anyway? This may not work.\n";
}

echo "Setting up Gemini API key...\n";

// Read current .env file
$envFile = __DIR__.'/.env';
if (! file_exists($envFile)) {
    echo '❌ .env file not found in '.__DIR__."\n";
    exit(1);
}

$envContent = file_get_contents($envFile);

// Check if GEMINI_API_KEY already exists
if (preg_match('/^GEMINI_API_KEY=/m', $envContent)) {
    // Replace existing key
    $envContent = preg_replace('/^GEMINI_API_KEY=.*/m', "GEMINI_API_KEY=$apiKey", $envContent);
    echo "✅ Updated existing GEMINI_API_KEY\n";
} else {
    // Add new key
    $envContent .= "\n# Gemini API for AI Features\nGEMINI_API_KEY=$apiKey\n";
    echo "✅ Added new GEMINI_API_KEY\n";
}

// Write back to .env file
if (file_put_contents($envFile, $envContent)) {
    echo "✅ .env file updated successfully\n\n";

    echo "Clearing Laravel cache...\n";
    // Clear Laravel config cache
    $output = shell_exec('php artisan config:cache 2>&1');
    if ($output !== null) {
        echo "✅ Laravel config cache cleared\n";
    } else {
        echo "⚠️  Could not clear Laravel cache automatically\n";
    }

    echo "\nTesting the setup...\n";

    // Test the API key
    require_once 'vendor/autoload.php';

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)->get(
            'https://generativelanguage.googleapis.com/v1/models?key='.$apiKey
        );

        if ($response->successful()) {
            echo "✅ API key is valid and working!\n\n";

            // Test AI feedback
            echo "Testing AI feedback functionality...\n";

            $aiController = new \App\Http\Controllers\AiController;
            $testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

            $feedback = $aiController->feedbackCpp($testCode, 'Hello World!');

            if (isset($feedback['status']) && $feedback['status'] !== 'error') {
                echo "✅ AI feedback is working!\n";
                echo 'Sample feedback: '.substr($feedback['feedback'], 0, 100)."...\n\n";
                echo "🎉 Setup Complete! Your EduCode compiler now has AI-powered code feedback!\n\n";
            } else {
                echo "⚠️  AI feedback returned error status. Check API key permissions.\n";
                echo "The API key may work for basic requests but not for the feedback feature.\n\n";
            }

        } else {
            echo "❌ API key validation failed. Please check your key.\n";
            echo 'Response: '.$response->status().' - '.substr($response->body(), 0, 200)."\n";
        }

    } catch (Exception $e) {
        echo '❌ Error testing API key: '.$e->getMessage()."\n";
    }

} else {
    echo "❌ Failed to update .env file. Check file permissions.\n";
    exit(1);
}
