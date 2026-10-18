<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Pembelajaran – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
    :root {
        --blue: #4361ee;
        --blue-light: #eef0fd;
        --blue-mid: #7b8ff7;
        --purple: #7c3aed;
        --green: #10b981;
        --amber: #f59e0b;
        --red: #ef4444;
        --ink: #1a1a2e;
        --ink-2: #3d3d5c;
        --ink-3: #7b7b9e;
        --surface: #ffffff;
        --base: #f4f5fb;
        --line: #e8e9f5;
        --r-sm: 8px;
        --r-md: 16px;
        --r-lg: 24px;
        --r-xl: 32px;
        --r-full: 999px;
        --shadow-sm: 0 2px 8px rgba(67, 97, 238, .08);
        --shadow-md: 0 6px 24px rgba(67, 97, 238, .12);
        --shadow-lg: 0 16px 48px rgba(67, 97, 238, .16);
        --nav-h: 60px;
        --font: 'Nunito', sans-serif;
        --mono: 'JetBrains Mono', monospace;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: var(--font);
        background: var(--base);
        color: var(--ink);
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
    }

    body.no-scroll {
        overflow: hidden;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    button {
        font-family: inherit;
        cursor: pointer;
    }

    .topnav {
        position: sticky;
        top: 0;
        z-index: 300;
        height: var(--nav-h);
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        padding: 0 24px;
        gap: 12px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 900;
        font-size: 17px;
        color: var(--ink);
        letter-spacing: -0.4px;
        flex-shrink: 0;
    }

    .brand-mark {
        width: 32px;
        height: 32px;
        border-radius: var(--r-sm);
        background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--mono);
        font-weight: 700;
        font-size: 10px;
        color: #fff;
        letter-spacing: -0.5px;
    }

    .brand-name span {
        color: var(--blue);
    }

    .topnav-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-left: 16px;
        font-size: 13px;
        color: var(--ink-3);
    }

    .topnav-breadcrumb .sep {
        color: var(--line);
        font-size: 14px;
    }

    .topnav-breadcrumb a {
        color: var(--ink-3);
        font-weight: 600;
        transition: color .15s;
    }

    .topnav-breadcrumb a:hover {
        color: var(--blue);
    }

    .topnav-breadcrumb .cur {
        color: var(--ink);
        font-weight: 800;
    }

    .nav-spacer {
        flex: 1;
    }

    .nav-back {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--ink-3);
        font-size: 13px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: var(--r-sm);
        border: 1.5px solid var(--line);
        background: none;
        transition: all .15s;
        white-space: nowrap;
    }

    .nav-back:hover {
        background: var(--blue-light);
        border-color: #c7d2fe;
        color: var(--blue);
    }

    .nav-back svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        transition: transform .18s;
    }

    .nav-back:hover svg {
        transform: translateX(-3px);
    }

    .nav-ham {
        display: none;
        background: none;
        border: 1.5px solid var(--line);
        border-radius: var(--r-sm);
        padding: 6px 10px;
        color: var(--ink-2);
        cursor: pointer;
        line-height: 1;
    }

    .ham-icon {
        display: block;
        width: 18px;
        height: 14px;
        position: relative;
    }

    .ham-icon span {
        display: block;
        position: absolute;
        height: 2px;
        width: 100%;
        background: var(--ink-2);
        border-radius: 2px;
        transition: all .2s;
    }

    .ham-icon span:nth-child(1) {
        top: 0;
    }

    .ham-icon span:nth-child(2) {
        top: 6px;
    }

    .ham-icon span:nth-child(3) {
        top: 12px;
    }

    .nav-ham.open .ham-icon span:nth-child(1) {
        top: 6px;
        transform: rotate(45deg);
    }

    .nav-ham.open .ham-icon span:nth-child(2) {
        opacity: 0;
    }

    .nav-ham.open .ham-icon span:nth-child(3) {
        top: 6px;
        transform: rotate(-45deg);
    }

    .mobile-drawer {
        display: none;
        position: fixed;
        top: var(--nav-h);
        left: 0;
        right: 0;
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        box-shadow: var(--shadow-md);
        z-index: 490;
        padding: 12px 20px 18px;
        flex-direction: column;
        gap: 8px;
        animation: drawerIn .2s ease-out;
    }

    .mobile-drawer.open {
        display: flex;
    }

    @keyframes drawerIn {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .mobile-drawer .nav-back {
        width: 100%;
        justify-content: center;
        padding: 10px;
        font-size: 14px;
    }

    .page {
        max-width: 900px;
        margin: 0 auto;
        padding: 28px 20px 64px;
    }

    .page-header {
        background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
        border-radius: var(--r-xl);
        padding: 32px 36px;
        margin-bottom: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        right: -30px;
        top: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
    }

    .page-header-inner {
        position: relative;
        z-index: 1;
    }

    .page-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        opacity: .65;
        margin-bottom: 5px;
    }

    .page-header h1 {
        font-size: 1.7rem;
        font-weight: 900;
        letter-spacing: -0.3px;
        margin-bottom: 4px;
    }

    .page-header p {
        font-size: 14px;
        opacity: .8;
        font-weight: 500;
    }

    .section-head {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--ink-3);
        margin-bottom: 12px;
    }

    .latihan-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 12px;
    }

    .latihan-card {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: box-shadow .2s, transform .2s, border-color .2s;
        box-shadow: var(--shadow-sm);
        position: relative;
    }

    .latihan-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        border-color: #c7d2fe;
    }

    .card-accent {
        height: 4px;
        flex-shrink: 0;
        background: var(--green);
    }

    .card-body {
        padding: 20px 22px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .latihan-num {
        width: 36px;
        height: 36px;
        border-radius: var(--r-sm);
        background: var(--blue-light);
        color: var(--blue);
        font-family: var(--mono);
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: var(--r-full);
        letter-spacing: 0.3px;
    }

    .status-pill::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .status-pill.available {
        background: var(--blue-light);
        color: var(--blue);
    }

    .status-pill.available::before {
        background: var(--blue);
    }

    .card-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--ink);
    }

    .card-meta {
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .card-meta svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    .card-footer {
        padding: 12px 22px 16px;
        border-top: 1px solid var(--line);
    }

    .btn-latihan {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        border: none;
        padding: 10px;
        border-radius: var(--r-md);
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity .15s, box-shadow .15s;
        text-decoration: none;
    }

    .btn-latihan svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .btn-latihan.start {
        background: linear-gradient(135deg, var(--green) 0%, #059669 100%);
        color: #fff;
        box-shadow: 0 2px 8px rgba(16, 185, 129, .25);
    }

    .btn-latihan.start:hover {
        opacity: .9;
        box-shadow: 0 4px 14px rgba(16, 185, 129, .35);
    }

    .empty-state {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 56px 24px;
        text-align: center;
        color: var(--ink-3);
        box-shadow: var(--shadow-sm);
        grid-column: 1 / -1;
    }

    .empty-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--r-md);
        background: var(--base);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
    }

    .empty-icon svg {
        width: 24px;
        height: 24px;
    }

    .empty-state h3 {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 6px;
        color: var(--ink-2);
    }

    .empty-state p {
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.6;
    }

    .progress-bar {
        margin: 0 0 18px;
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .progress-bar .label {
        font-size: 12px;
        color: var(--ink-3);
        font-weight: 700;
    }

    .progress-bar .count {
        font-family: var(--mono);
        font-weight: 900;
        color: var(--ink-2);
        font-size: 12px;
        margin-top: 2px;
    }

    .progress-bar .track {
        flex: 1;
        height: 8px;
        border-radius: var(--r-full);
        background: var(--line);
        overflow: hidden;
    }

    .progress-bar .fill {
        height: 100%;
        background: linear-gradient(90deg, var(--blue), var(--purple));
        transition: width .3s;
    }

    /* ============================================
       POP-UP INSTRUKSI
    ============================================ */
    .popup-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(26, 26, 46, .55);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .popup-overlay.show {
        display: flex;
    }

    .popup-box {
        background: var(--surface);
        border-radius: var(--r-xl);
        max-width: 500px;
        width: 100%;
        padding: 32px 36px 28px;
        box-shadow: var(--shadow-lg);
        animation: popIn .4s cubic-bezier(.34, 1.56, .64, 1);
        border: 1px solid var(--line);
        max-height: 90vh;
        overflow-y: auto;
    }

    @keyframes popIn {
        from {
            opacity: 0;
            transform: scale(.92) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .popup-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        box-shadow: 0 8px 24px rgba(67, 97, 238, .3);
    }

    .popup-icon svg {
        width: 28px;
        height: 28px;
        stroke: #fff;
        stroke-width: 2.2;
        fill: none;
    }

    .popup-box h2 {
        font-size: 20px;
        font-weight: 900;
        text-align: center;
        color: var(--ink);
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }

    .popup-box .subtitle {
        font-size: 13.5px;
        color: var(--ink-2);
        text-align: center;
        font-weight: 600;
        margin-bottom: 16px;
        line-height: 1.5;
    }

    .popup-rules {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 22px;
    }

    .popup-rule {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 13px;
        color: var(--ink-2);
        font-weight: 600;
        line-height: 1.5;
        padding: 10px 14px;
        background: var(--base);
        border-radius: var(--r-md);
        border-left: 3px solid var(--blue);
    }

    .popup-rule .rule-icon {
        flex-shrink: 0;
        margin-top: 1px;
    }

    .popup-rule .rule-icon svg {
        width: 18px;
        height: 18px;
        stroke: var(--blue);
        stroke-width: 2.2;
        fill: none;
    }

    .popup-rule strong {
        color: var(--ink);
    }

    .popup-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
        color: #fff;
        border: none;
        padding: 12px;
        border-radius: var(--r-full);
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity .15s, box-shadow .15s;
        box-shadow: 0 4px 16px rgba(67, 97, 238, .3);
    }

    .popup-btn:hover {
        opacity: .9;
        box-shadow: 0 6px 24px rgba(67, 97, 238, .4);
    }

    .popup-btn svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        stroke-width: 2.5;
        fill: none;
    }

    @media (max-width: 640px) {
        .topnav {
            padding: 0 16px;
        }

        .topnav-breadcrumb {
            display: none;
        }

        .nav-back .back-label {
            display: none;
        }

        .nav-ham {
            display: block;
        }

        .page {
            padding: 20px 14px 56px;
        }

        .page-header {
            padding: 24px 22px;
        }

        .page-header h1 {
            font-size: 1.4rem;
        }

        .latihan-grid {
            grid-template-columns: 1fr;
        }

        .progress-bar {
            flex-wrap: wrap;
            gap: 8px;
        }

        .progress-bar .track {
            min-width: 100px;
        }

        .popup-box {
            padding: 24px 20px 20px;
            max-width: 100%;
        }

        .popup-box h2 {
            font-size: 18px;
        }

        .popup-rule {
            font-size: 12px;
            padding: 8px 12px;
        }

        .popup-rule .rule-icon svg {
            width: 16px;
            height: 16px;
        }

        .popup-btn {
            font-size: 14px;
            padding: 10px;
        }
    }
    </style>
</head>

<body>

    <nav class="topnav">
        <a href="/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>

        <div class="topnav-breadcrumb">
            <a href="/dashboard">Dashboard</a>
            <span class="sep">›</span>
            <span class="cur">Latihan</span>
        </div>

        <div class="nav-spacer"></div>

        <a href="/dashboard" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            <span class="back-label">Kembali</span>
        </a>

        <button class="nav-ham" id="hamBtn" aria-label="Menu">
            <span class="ham-icon"><span></span><span></span><span></span></span>
        </button>
    </nav>

    <div class="mobile-drawer" id="mobileDrawer">
        <a href="/dashboard" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <main class="page">

        <div class="page-header">
            <div class="page-header-inner">
                <div class="page-eyebrow">Siswa</div>
                <h1>Latihan Soal</h1>
                <p>Asah pemahaman kamu dengan mengerjakan latihan soal setiap materi</p>
            </div>
        </div>

        <p class="section-head">Daftar Latihan</p>

        @php
        $latihanCount = $latihan->count();
        $doneLatihan = isset($user) ? $user->materi_selesai : 0;
        $pctLatihan = $latihanCount > 0 ? round(($doneLatihan / $latihanCount) * 100) : 0;
        @endphp

        @if($latihan->count() > 0)
        <div class="latihan-grid">
            @foreach($latihan as $key => $listLatihan)
            <div class="latihan-card">
                <div class="card-accent"></div>

                <div class="card-body">
                    <div class="card-top">
                        <div class="latihan-num">{{ $key }}</div>
                        <span class="status-pill available">Terbuka</span>
                    </div>

                    <div class="card-title">Latihan Materi {{ $key }}</div>

                    <div class="card-meta">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6L9 2z" />
                            <path d="M5 8h6M5 11h4" />
                        </svg>
                        @php
                        $tesPertama = $listLatihan->first();
                        $pgCount = $tesPertama ? $tesPertama->soal->where('tipe', 'pg')->count() : 0;
                        $esaiCount = $tesPertama ? $tesPertama->soal->where('tipe', 'esai')->count() : 0;
                        $soalCount = min($pgCount + $esaiCount, 20);
                        @endphp
                        {{ $soalCount }} soal
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('siswa.latihan.kerjakan', $key) }}" class="btn-latihan start">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="5,2 14,8 5,14" fill="currentColor" stroke="none" />
                        </svg>
                        Mulai Latihan
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <div class="latihan-grid">
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3>Belum Ada Latihan Tersedia</h3>
                <p>Belum ada latihan yang tersedia saat ini.</p>
            </div>
        </div>
        @endif

    </main>

    <!-- ============================================
    POP-UP INSTRUKSI — MUNCUL SAAT PERTAMA KALI
    ============================================ -->
    <div class="popup-overlay" id="instructionPopup">
        <div class="popup-box">
            <div class="popup-icon">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
            </div>
            <h2>Tentang Latihan</h2>
            <p class="subtitle">Berikut hal-hal yang perlu kamu ketahui sebelum mengerjakan latihan.</p>
            <div class="popup-rules">
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4M12 22v-4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M22 12h-4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                        </svg>
                    </span>
                    <span><strong>Tujuan latihan</strong> — Latihan soal bertujuan untuk mengasah pemahaman kamu terhadap materi yang telah dipelajari.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </span>
                    <span><strong>Hasil tidak mempengaruhi penilaian</strong> — Nilai dari latihan ini tidak akan masuk ke dalam penilaian akhir. Kamu bebas mengulang kapan saja.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                    <span><strong>Gunakan untuk persiapan</strong> — Manfaatkan latihan ini untuk mempersiapkan diri sebelum mengikuti tes sesungguhnya.</span>
                </div>
            </div>
            <button class="popup-btn" id="closePopup">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                Saya Mengerti, Mulai!
            </button>
        </div>
    </div>

    <script>
    var hamBtn = document.getElementById('hamBtn');
    var drawer = document.getElementById('mobileDrawer');

    hamBtn.addEventListener('click', function() {
        var open = drawer.classList.toggle('open');
        hamBtn.classList.toggle('open', open);
    });

    document.addEventListener('click', function(e) {
        if (!drawer.contains(e.target) && !hamBtn.contains(e.target)) {
            drawer.classList.remove('open');
            hamBtn.classList.remove('open');
        }
    });

    // ============================================
    // POP-UP INSTRUKSI — HANYA MUNCUL SEKALI
    // ============================================
    (function() {
        var popup = document.getElementById('instructionPopup');
        var closeBtn = document.getElementById('closePopup');
        var storageKey = 'latihan_popup_seen';

        if (localStorage.getItem(storageKey) !== 'true') {
            setTimeout(function() {
                popup.classList.add('show');
                document.body.classList.add('no-scroll');
            }, 600);
        }

        function closePopup() {
            popup.classList.remove('show');
            document.body.classList.remove('no-scroll');
            localStorage.setItem(storageKey, 'true');
        }

        closeBtn.addEventListener('click', closePopup);

        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                closePopup();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && popup.classList.contains('show')) {
                closePopup();
            }
        });
    })();
    </script>

</body>

</html>
