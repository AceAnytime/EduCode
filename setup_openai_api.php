<?php

echo "=== EduCode OpenAI API Setup ===\n\n";

echo "This script will help you configure the OpenAI API key for AI feedback.\n\n";

echo "Step 1: Get your OpenAI API key\n";
echo "--------------------------------\n";
echo "1. Go to: https://platform.openai.com/api-keys\n";
echo "2. Sign in with your OpenAI account\n";
echo "3. Click 'Create new secret key'\n";
echo "4. Copy the generated API key\n\n";

$apiKey = readline('Step 2: Paste your OpenAI API key here: ');

if (empty($apiKey)) {
    echo "\n❌ No API key provided. Setup cancelled.\n";
    exit(1);
}

// Validate API key format (should start with sk-)
if (! preg_match('/^sk-[a-zA-Z0-9]{48}$/', $apiKey)) {
    echo "\n⚠️  Warning: API key format looks unusual. OpenAI API keys typically start with 'sk-'.\n";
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

// Check if OPENAI_API_KEY already exists
if (preg_match('/^OPENAI_API_KEY=/m', $envContent)) {
    // Replace existing key
    $envContent = preg_replace('/^OPENAI_API_KEY=.*/m', "OPENAI_API_KEY=$apiKey", $envContent);
    echo "✅ Updated existing OPENAI_API_KEY\n";
} else {
    // Add new key
    $envContent .= "\n# OpenAI API for AI Features\nOPENAI_API_KEY=$apiKey\n";
    echo "✅ Added new OPENAI_API_KEY\n";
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
        $response = \Illuminate\Support\Facades\Http::timeout(10)->withHeaders([
            'Authorization' => 'Bearer '.$apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'user', 'content' => 'Say "Hello World!"'],
            ],
            'max_tokens' => 10,
        ]);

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

            $feedback = $aiController->analyzeCpp($testCode);

            if (isset($feedback['status']) && $feedback['status'] !== 'error') {
                echo "✅ AI feedback is working!\n";
                echo 'Sample feedback: '.substr($feedback['feedback'], 0, 100)."...\n";
            } else {
                echo "⚠️  AI feedback returned error status. Check API key permissions.\n";
            }

        } else {
            echo "❌ API key validation failed. Please check your key.\n";
            echo 'Response: '.$response->status().' - '.$response->body()."\n";
        }

    } catch (Exception $e) {
        echo '❌ Error testing API key: '.$e->getMessage()."\n";
    }

    echo "\n=== Setup Complete ===\n";
    echo "🎉 Your EduCode compiler now has OpenAI-powered code feedback!\n\n";

    echo "Next steps:\n";
    echo "1. Start your Laravel server: php artisan serve\n";
    echo "2. Visit the praktik page and try compiling some code\n";
    echo "3. You should now see detailed AI feedback with code quality ratings\n\n";

} else {
    echo "❌ Failed to update .env file. Check file permissions.\n";
    exit(1);
}
