<?php

echo "=== EduCode Gemini API Configuration ===\n\n";

echo "This script will help you configure the Gemini API key for the Analyze Code feature.\n\n";

echo "Step 1: Get your Gemini API key\n";
echo "--------------------------------\n";
echo "1. Go to: https://makersuite.google.com/app/apikey\n";
echo "2. Sign in with your Google account\n";
echo "3. Click 'Create API key'\n";
echo "4. Copy the generated API key (it should start with 'AIza')\n\n";

$apiKey = readline('Step 2: Paste your Gemini API key here: ');

if (empty($apiKey)) {
    echo "\n❌ No API key provided. Setup cancelled.\n";
    echo "You can also manually edit your .env file and set GEMINI_API_KEY=your_actual_key\n";
    exit(1);
}

// Validate API key format (should start with AIza)
if (! preg_match('/^AIza[0-9A-Za-z-_]{35}$/', $apiKey)) {
    echo "\n⚠️  Warning: API key format looks unusual. Gemini API keys typically start with 'AIza'.\n";
    echo "Expected format: AIzaXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX\n";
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

    echo "\nStep 5: Testing the configuration...\n";
    echo "-------------------------------------\n";

    // Test the API key with a simple curl request
    $testUrl = 'https://generativelanguage.googleapis.com/v1/models?key='.$apiKey;

    $ch = curl_init($testUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        echo "✅ API key is valid and working!\n\n";

        echo "Step 6: Testing Analyze Code functionality...\n";
        echo "----------------------------------------------\n";

        // Test the analyze endpoint
        $testCode = '#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}';

        $ch = curl_init('http://127.0.0.1:8000/api/praktik/analyze');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['code' => $testCode]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            if ($data && isset($data['success']) && $data['success'] && isset($data['feedback'])) {
                $feedback = $data['feedback'];
                if (isset($feedback['status']) && $feedback['status'] !== 'error') {
                    echo "✅ Analyze Code is working perfectly!\n";
                    echo 'Sample feedback: '.substr($feedback['feedback'], 0, 100)."...\n";
                } else {
                    echo "⚠️  Analyze Code endpoint responded but AI service returned error\n";
                    echo 'This might be due to API quota or permissions. Check the feedback: '.($feedback['feedback'] ?? 'Unknown error')."\n";
                }
            } else {
                echo "⚠️  Analyze Code endpoint responded but returned unexpected format\n";
            }
        } else {
            echo "❌ Analyze Code endpoint failed (HTTP $httpCode)\n";
            echo "Make sure your Laravel server is running: php artisan serve\n";
        }

    } else {
        echo "❌ API key validation failed (HTTP $httpCode)\n";
        echo "Please check your API key and try again.\n";
        echo 'Response: '.substr($response, 0, 200)."\n";
    }

    echo "\n=== Setup Complete ===\n";
    echo "🎉 Your EduCode Analyze Code feature should now be working!\n\n";

    echo "Next steps:\n";
    echo "1. Visit http://127.0.0.1:8000/praktik\n";
    echo "2. Write some C++ code\n";
    echo "3. Click the '🔍 Analyze Code' button\n";
    echo "4. You should see detailed AI analysis and feedback\n\n";

} else {
    echo "❌ Failed to update .env file. Check file permissions.\n";
    exit(1);
}
