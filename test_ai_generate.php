<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Simulate authentication as guru
$user = \App\Models\User::where('role', 'guru')->first();
if (! $user) {
    echo "ERROR: No guru user found. Please create a guru user first.\n";
    exit(1);
}

Auth::login($user);
echo "✓ Logged in as guru: {$user->name}\n";

// Test the route
echo "Testing AI generate route...\n";

try {
    // Create a test request
    $request = Request::create('/guru/tes/ai-generate', 'POST', [
        'topik' => 'Test Topic C++',
        'jumlah' => 1,
        'jenis' => 'pg',
    ]);

    $request->headers->set('Content-Type', 'application/json');
    $request->headers->set('Accept', 'application/json');
    $request->headers->set('X-Requested-With', 'XMLHttpRequest');

    // Get the route
    $routes = Route::getRoutes();
    $route = null;
    foreach ($routes as $r) {
        if ($r->uri() === 'guru/tes/ai-generate' && in_array('POST', $r->methods())) {
            $route = $r;
            break;
        }
    }

    if (! $route) {
        echo "ERROR: Route not found!\n";
        exit(1);
    }

    echo "✓ Route found: {$route->uri()}\n";

    // Try to dispatch the request
    $response = app()->handle($request);
    $statusCode = $response->getStatusCode();
    $content = $response->getContent();

    echo "✓ Response status: {$statusCode}\n";

    if ($statusCode === 200) {
        $data = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "✓ Valid JSON response\n";
            if (isset($data['error'])) {
                echo "⚠ API Error: {$data['error']}\n";
            } else {
                echo "✓ AI generation successful!\n";
                echo 'Generated '.count($data)." questions\n";
            }
        } else {
            echo "⚠ Invalid JSON response\n";
        }
    } else {
        echo "⚠ Unexpected status code: {$statusCode}\n";
        echo 'Response: '.substr($content, 0, 200)."...\n";
    }

} catch (\Exception $e) {
    echo 'ERROR: Exception occurred: '.$e->getMessage()."\n";
    echo 'Stack trace: '.$e->getTraceAsString()."\n";
}
