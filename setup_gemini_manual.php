<?php

echo "=== Manual Gemini API Setup for EduCode ===\n\n";

echo "Since the interactive setup is not working, let's do this manually.\n\n";

echo "Step 1: Get your Gemini API key\n";
echo "--------------------------------\n";
echo "1. Go to: https://makersuite.google.com/app/apikey\n";
echo "2. Sign in with your Google account\n";
echo "3. Click 'Create API key'\n";
echo "4. Copy the generated API key\n\n";

$apiKey = readline('Step 2: Paste your Gemini API key here: ');

if (empty($apiKey)) {
    echo "\n❌ No API key provided. Setup cancelled.\n";
    exit(1);
}

// Validate API key format (should start with AIza)
if (! preg_match('/^AIza[0-9A-Za-z-_]{35}$/', $apiKey)) {
    echo "\n⚠️  Warning: API key format looks unusual. Gemini API keys typically start with 'AIza'.\n";
    $confirm = readline('Continue anyway? (y/N): ');
    if (strtolower($confirm) !== 'y' && strtolower($confirm) !== 'yes') {
        echo "\nSetup cancelled.\n";
        exit(1);
    }
}

echo "\nStep 3: Updating .env file...\n";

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

    echo "Step 4: Clearing Laravel cache...\n";
    echo "----------------------------------\n";

    // Clear Laravel config cache
    $output = shell_exec('php artisan config:cache 2>&1');
    if ($output !== null) {
        echo "✅ Laravel config cache cleared\n";
    } else {
        echo "⚠️  Could not clear Laravel cache automatically\n";
        echo "   Please run: php artisan config:cache\n";
    }

    echo "\nStep 5: Testing the setup...\n";
    echo "-----------------------------\n";

    // Test the API key
    require_once 'vendor/autoload.php';

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)->get(
            'https://generativelanguage.googleapis.com/v1/models?key='.$apiKey
        );

        if ($response->successful()) {
            echo "✅ API key is valid and working!\n\n";

            // Test AI analysis
            echo "Testing AI analysis functionality...\n";

            $aiController = new \App\Http\Controllers\AiController;
            $testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

            $analysis = $aiController->analyzeCpp($testCode);

            if (isset($analysis['status']) && $analysis['status'] !== 'error') {
                echo "✅ AI analysis is working!\n";
                echo 'Sample analysis: '.substr($analysis['feedback'], 0, 100)."...\n";
            } else {
                echo "⚠️  AI analysis returned error status. Check API key permissions.\n";
                echo 'Error: '.($analysis['feedback'] ?? 'Unknown error')."\n";
            }

        } else {
            echo "❌ API key validation failed. Please check your key.\n";
            echo 'Response: '.$response->status().' - '.substr($response->body(), 0, 200)."\n";
        }

    } catch (Exception $e) {
        echo '❌ Error testing API key: '.$e->getMessage()."\n";
    }

    echo "\n=== Setup Complete ===\n";
    echo "🎉 Your EduCode compiler now has AI-powered code analysis!\n\n";

    echo "Next steps:\n";
    echo "1. Start your Laravel server: php artisan serve\n";
    echo "2. Visit the praktik page and try the 'Analyze Code' button\n";
    echo "3. You should now see detailed AI analysis with code quality ratings\n\n";

} else {
    echo "❌ Failed to update .env file. Check file permissions.\n";
    exit(1);
}
