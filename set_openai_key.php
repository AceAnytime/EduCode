<?php

$apiKey = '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';

$envFile = __DIR__.'/.env';

if (! file_exists($envFile)) {
    echo "❌ .env file not found.\n";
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

    echo "Clearing Laravel cache...\n";

    // Clear Laravel config cache
    $output = shell_exec('php artisan config:cache 2>&1');
    if ($output !== null) {
        echo "✅ Laravel config cache cleared\n";
    } else {
        echo "⚠️  Could not clear Laravel cache automatically\n";
    }

    echo "\n=== Setup Complete ===\n";
    echo "🎉 OpenAI API key configured!\n\n";

} else {
    echo "❌ Failed to update .env file. Check file permissions.\n";
    exit(1);
}
