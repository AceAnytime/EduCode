<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\Guru\GuruMateriController;
use App\Http\Controllers\Guru\GuruSiswaController;
use App\Http\Controllers\Guru\GuruHasilController;
use App\Http\Controllers\Guru\GuruTesController;
use App\Http\Controllers\LatihanGuruController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PraktikController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TesController;
use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================
//  AUTHENTICATION ROUTES
// =========================================================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', function () {
    return redirect('/login');
})->name('logout.get.fallback');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================
//  LANDING PAGE — DENGAN DETEKSI DEVICE
// =========================================================
Route::get('/landing', function () {
    $agent = new Agent();

    if ($agent->isMobile()) {
        return view('auth-mobile');
    }

    return view('auth');
})->name('landing');

// =========================================================
//  ROOT REDIRECT — UBAH
// =========================================================
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }

    $agent = new Agent();
    $isMobile = $agent->isMobile() || $agent->isTablet();

    if ($isMobile) {
        return view('auth-mobile');
    }

    return view('auth');
});

// =========================================================
//  AUTH MOBILE (opsional, kalo mau akses manual)
// =========================================================
Route::get('/auth-mobile', function () {
    return view('auth-mobile');
})->name('auth.mobile');

// =========================================================
//  PROTECTED ROUTES (Require Authentication)
// =========================================================
Route::middleware('auth')->group(function () {

    // =========================================================
    //  API USER (untuk debugging)
    // =========================================================
    Route::get('/api/user', function () {
        if (auth()->check()) {
            return response()->json([
                'id' => auth()->id(),
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'role' => auth()->user()->role,
            ]);
        }
        return response()->json(['message' => 'Unauthenticated'], 401);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // =========================================================
    //  GURU ROUTES
    // =========================================================
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

        // =========================================================
        //  GURU - MATERI
        // =========================================================
        Route::prefix('materi')->name('materi.')->group(function () {
            Route::get('/', [GuruMateriController::class, 'index'])->name('index');
            Route::get('/create', [GuruMateriController::class, 'create'])->name('create');
            Route::post('/', [GuruMateriController::class, 'store'])->name('store');
            Route::get('/{materi}/edit', [GuruMateriController::class, 'edit'])->name('edit');
            Route::put('/{materi}', [GuruMateriController::class, 'update'])->name('update');
            Route::delete('/{materi}', [GuruMateriController::class, 'destroy'])->name('destroy');
            Route::delete('/urutan/{urutan}', [GuruMateriController::class, 'destroyByUrutan'])->name('destroyByUrutan');
            Route::get('/preview/{id}', [GuruMateriController::class, 'preview'])->name('preview');
        });

        // =========================================================
        //  GURU - TES (Menggunakan GuruTesController)
        // =========================================================
        Route::prefix('tes')->name('tes.')->group(function () {
            Route::get('/', [GuruTesController::class, 'index'])->name('index');
            Route::get('/create/{materiUrutan?}/{tipe?}', [GuruTesController::class, 'create'])->name('create');
            Route::post('/', [GuruTesController::class, 'store'])->name('store');
            Route::get('/materi/{materiUrutan}', [GuruTesController::class, 'materi'])->name('materi');
            Route::get('/detail/{materiUrutan}/{tipe}', [GuruTesController::class, 'detail'])->name('detail');
            Route::get('/show/{materiUrutan}', [GuruTesController::class, 'materi'])->name('show');
            Route::get('/edit/{id}', [GuruTesController::class, 'edit'])->name('edit');
            Route::put('/{id}', [GuruTesController::class, 'update'])->name('update');
            Route::delete('/soal/{id}', [GuruTesController::class, 'destroy'])->name('destroy');
            Route::delete('/hapus/{materiUrutan}/{tipe}', [GuruTesController::class, 'hapusTes'])->name('hapus');

            // 🔥 TAMBAHKAN ROUTE INI UNTUK MENYIMPAN & UPDATE SATU SOAL
            Route::post('/soal', [GuruTesController::class, 'storeSoal'])->name('storeSoal');
            Route::put('/soal/{id}', [GuruTesController::class, 'updateSoal'])->name('updateSoal');
        });

        // =========================================================
        //  GURU - LATIHAN
        // =========================================================
        Route::prefix('latihan')->name('latihan.')->group(function () {
            Route::get('/', [LatihanGuruController::class, 'index'])->name('index');
            Route::get('/create', [LatihanGuruController::class, 'create'])->name('create');
            Route::post('/', [LatihanGuruController::class, 'store'])->name('store');
            Route::get('/materi/{urutan}', [LatihanGuruController::class, 'showSoal'])->name('show');
            Route::put('/soal/{id}', [LatihanGuruController::class, 'updateSoal'])->name('updateSoal');
            Route::delete('/soal/{id}', [LatihanGuruController::class, 'hapusSoal'])->name('hapusSoal');
            Route::delete('/materi/{urutan}', [LatihanGuruController::class, 'hapusPerMateri'])->name('hapusPerMateri');
            Route::post('/generate-ai', [LatihanGuruController::class, 'generateAI'])->name('generateAI');
            Route::post('/soal', [LatihanGuruController::class, 'storeSoal'])->name('storeSoal'); // sudah ada
        });

        // =========================================================
        //  GURU - SISWA
        // =========================================================
        Route::prefix('siswa')->name('siswa.')->group(function () {
            Route::get('/', [GuruSiswaController::class, 'index'])->name('index');
            Route::get('/{id}/detail', [GuruSiswaController::class, 'show'])->name('show');
            Route::get('/{id}/latihan', [GuruSiswaController::class, 'latihan'])->name('latihan');
            Route::get('/{id}/tes', [GuruSiswaController::class, 'tes'])->name('tes');
        });

        // =========================================================
        //  GURU - HASIL
        // =========================================================
        Route::prefix('hasil')->name('hasil.')->group(function () {
            Route::get('/', [GuruHasilController::class, 'index'])->name('index');
            Route::get('/{id}', [GuruHasilController::class, 'show'])->name('show');
        });
    });

    // =========================================================
    //  SISWA ROUTES
    // =========================================================
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', function () {
            return redirect('/dashboard');
        })->name('dashboard');

        Route::prefix('materi')->name('materi.')->group(function () {
            Route::get('/', [MateriController::class, 'indexSiswa'])->name('index');
            Route::get('/{step}', [MateriController::class, 'showSiswa'])->name('show');
            Route::post('/selesai/{urutan}', [MateriController::class, 'selesai'])->name('selesai');
        });

        Route::prefix('tes')->name('tes.')->group(function () {
            Route::get('/', [TesController::class, 'indexSiswa'])->name('index');
            Route::get('/{materiUrutan}', [TesController::class, 'kerjakan'])->name('kerjakan');
            Route::post('/submit', [TesController::class, 'submit'])->name('submit');
            Route::get('/hasil/{id}', [TesController::class, 'hasil'])->name('hasil');
            Route::get('/riwayat', [TesController::class, 'riwayat'])->name('riwayat');
        });

        Route::prefix('latihan')->name('latihan.')->group(function () {
            Route::get('/', [TesController::class, 'indexLatihan'])->name('index');
            Route::get('/{materiUrutan}', [TesController::class, 'kerjakanLatihan'])->name('kerjakan');
            Route::post('/submit', [TesController::class, 'submitLatihan'])->name('submit');
            Route::get('/hasil/{id}', [TesController::class, 'hasilLatihan'])->name('hasil');
        });
    });

    // =========================================================
    //  DASHBOARD
    // =========================================================
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'guru') {
            return redirect('/guru/dashboard');
        }
        return view('siswa.dashboard');
    })->name('dashboard');

    // =========================================================
    //  AI ROUTES — DENGAN THROTTLE
    // =========================================================
    Route::post('/ai/feedback-cpp', [AiController::class, 'feedbackCpp'])
        ->middleware(['throttle:5,1']) // 5 request per menit per user
        ->name('ai.feedbackCpp');

    // =========================================================
    //  PRAKTIK ROUTES (HANYA INI YANG DIPERLUKAN)
    // =========================================================
    Route::get('/praktik', [PraktikController::class, 'show'])->name('praktik');
    Route::post('/praktik/compile', [PraktikController::class, 'compile'])->name('praktik.compile');
    Route::post('/praktik/compile-interactive', [PraktikController::class, 'compileInteractive'])->name('praktik.compileInteractive');
    Route::get('/praktik/detail/{id}', [PraktikController::class, 'detailPraktik'])->name('praktik.detail');

    // =========================================================
    //  ROUTE UNTUK MENGHAPUS SESSION WELCOME (MODAL SAMBUTAN)
    // =========================================================
    Route::post('/clear-welcome', function () {
        session()->forget('welcome');
        return response()->json(['success' => true]);
    })->name('clear.welcome');
});

// Route untuk mengakses file (download atau tampil)
Route::get('/file/materi/{path}', [FileController::class, 'show'])
    ->where('path', '.*')
    ->name('file.materi');

// Jika ingin menampilkan inline (misal untuk PDF di browser)
Route::get('/file/view/{path}', [FileController::class, 'view'])
    ->where('path', '.*')
    ->name('file.view');
