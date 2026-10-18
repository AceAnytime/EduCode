<?php

use App\Http\Controllers\DeviceApiController;
use App\Http\Controllers\PraktikController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});

// Praktik API Routes - memerlukan autentikasi (login)
//Route::middleware(['auth'])->group(function () {
    //Route::post('/praktik/compile', [PraktikController::class, 'compile']);
    //Route::post('/praktik/compile-interactive', [PraktikController::class, 'compileInteractive']);
    //Route::post('/praktik/analyze', [PraktikController::class, 'analyze']);
    //Route::get('/praktik/detail/{id}', [PraktikController::class, 'detailPraktik']);
//});

// Device API Routes - tidak memerlukan autentikasi (akses dari perangkat)
Route::post('/device/health', [DeviceApiController::class, 'health']);
Route::post('/device/status', [DeviceApiController::class, 'status']);
Route::post('/device/heartbeat', [DeviceApiController::class, 'heartbeat']);
