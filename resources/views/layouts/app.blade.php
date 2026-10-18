<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('Educode.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="flex flex-col min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>

        <!-- Tombol Bantuan -->
        <button class="btn-help" id="helpButton" title="Butuh Bantuan?">Bantuan</button>

        <!-- Modal Overlay Panduan -->
        <div class="tour-overlay" id="tourOverlay">
            <div class="tour-card">
                <!-- Indikator Langkah -->
                <div class="step-indicators" id="stepDots">
                    <span class="step-dot active"></span>
                    <span class="step-dot"></span>
                    <span class="step-dot"></span>
                    <span class="step-dot"></span>
                    <span class="step-dot"></span>
                </div>

                <!-- Konten Dinamis -->
                <div class="tour-content" id="tourContent">
                    <div class="icon" id="tourIcon">Dashboard</div>
                    <h2 id="tourTitle">Halaman Dashboard</h2>
                    <p id="tourDesc">Ini adalah beranda utama EduCode. Kamu bisa melihat persentase materi yang sudah diselesaikan, total materi, dan sisa materi. Dari sini kamu juga bisa langsung memilih menu Materi, Latihan, Tugas, atau Praktik.</p>
                </div>

                <!-- Tombol Aksi -->
                <div class="tour-actions">
                    <button class="btn-text" id="skipBtn">Lewati</button>
                    <div>
                        <button class="btn-primary outline" id="prevBtn" style="display: none;">Kembali</button>
                        <button class="btn-primary" id="nextBtn">Lanjut</button>
                    </div>
                </div>
            </div>
        </div>

    </body>
</html>
