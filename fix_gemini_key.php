<?php

echo "=== Quick Gemini API Key Fix ===\n\n";

echo "This script will help you quickly configure the Gemini API key.\n\n";

echo "Step 1: Get your Gemini API key\n";
echo "--------------------------------\n";
echo "1. Go to: https://makersuite.google.com/app/apikey\n";
echo "2. Sign in with your Google account\n";
echo "3. Click 'Create API key'\n";
echo "4. Copy the generated API key\n\n";

echo "Step 2: Edit your .env file\n";
echo "---------------------------\n";
echo "Open your .env file and find the line:\n";
echo "GEMINI_API_KEY=your_gemini_api_key_here\n\n";
echo "Replace 'your_gemini_api_key_here' with your actual API key.\n\n";

echo "Step 3: Clear Laravel cache\n";
echo "---------------------------\n";
echo "Run this command: php artisan config:cache\n\n";

echo "Step 4: Test the configuration\n";
echo "-------------------------------\n";
echo "Run this command: php test_analyze_endpoint.php\n\n";

echo "Example .env entry:\n";
echo "GEMINI_API_KEY=AIzaSyD1234567890abcdefghijklmnopqrstuvw\n\n";

echo "After configuring, your Analyze Code feature should work!\n\n";

echo 'Press Enter to continue...';
readline();

echo "\nDone! Please follow the steps above.\n";
