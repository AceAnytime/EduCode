<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Latihan – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
    /* ============================================
           NAVBAR
           ============================================ */
    .topnav {
        position: sticky;
        top: 0;
        z-index: 300;
        height: 60px;
        background: #ffffff;
        border-bottom: 1px solid #e8e9f5;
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
        color: #1a1a2e;
        letter-spacing: -0.4px;
        flex-shrink: 0;
        text-decoration: none;
    }

    .brand-mark {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        font-size: 10px;
        color: #fff;
        letter-spacing: -0.5px;
    }

    .brand-name span {
        color: #10b981;
    }

    .topnav-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-left: 16px;
        font-size: 13px;
        color: #7b7b9e;
    }

    .topnav-breadcrumb .sep {
        color: #e8e9f5;
        font-size: 14px;
    }

    .topnav-breadcrumb a {
        color: #7b7b9e;
        font-weight: 600;
        transition: color .15s;
        text-decoration: none;
    }

    .topnav-breadcrumb a:hover {
        color: #10b981;
    }

    .topnav-breadcrumb .cur {
        color: #1a1a2e;
        font-weight: 800;
    }

    .nav-spacer {
        flex: 1;
    }

    .nav-back {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #7b7b9e;
        font-size: 13px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        border: 1.5px solid #e8e9f5;
        background: none;
        transition: all .15s;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        font-family: inherit;
    }

    .nav-back:hover {
        background: #d1fae5;
        border-color: #a7f3d0;
        color: #10b981;
    }

    .nav-back svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    /* ============================================
           CONTAINER & CARD
           ============================================ */
    .container {
        max-width: 640px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .hasil-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .hasil-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 16px 28px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hasil-badge {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.12);
        padding: 2px 14px;
        border-radius: 999px;
    }

    .hasil-title {
        font-size: 18px;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }

    .hasil-body {
        padding: 32px 32px 24px;
    }

    /* ============================================
           CIRCLE PROGRESS
           ============================================ */
    .circle-wrapper {
        display: flex;
        justify-content: center;
        padding: 0 0 16px;
        opacity: 0;
        animation: fadeIn 0.6s ease 0.3s forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .circle-container {
        position: relative;
        width: 160px;
        height: 160px;
    }

    .circle-svg {
        transform: rotate(-90deg);
        width: 100%;
        height: 100%;
    }

    .circle-bg {
        fill: none;
        stroke: #e8e9f5;
        stroke-width: 8;
    }

    .circle-progress {
        fill: none;
        stroke: #10b981;
        stroke-width: 8;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.1s ease;
    }

    .circle-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .circle-score {
        display: block;
        font-size: 36px;
        font-weight: 900;
        color: #1a1a2e;
        font-family: 'JetBrains Mono', monospace;
        transition: all 0.3s ease;
    }

    .circle-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #7b7b9e;
        margin-top: -2px;
    }

    /* ============================================
           STATUS POPUP
           ============================================ */
    .status-popup {
        text-align: center;
        padding: 8px 0 18px;
        opacity: 0;
        transform: scale(0.8);
        animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 2.5s forwards;
    }

    @keyframes popIn {
        0% {
            opacity: 0;
            transform: scale(0.8);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .popup-msg {
        font-size: 22px;
        font-weight: 800;
        margin: 0;
    }

    .popup-msg.lulus {
        color: #10b981;
    }

    .popup-msg.gagal {
        color: #f59e0b;
    }

    .popup-sub {
        font-size: 14px;
        color: #7b7b9e;
        font-weight: 500;
        margin: 2px 0 0;
    }

    /* ============================================
           STATS
           ============================================ */
    .hasil-stats {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        padding: 16px 0;
        border-top: 1.5px solid #f0f0f5;
        border-bottom: 1.5px solid #f0f0f5;
        opacity: 0;
        animation: fadeInUp 0.5s ease 2.8s forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stat-item {
        text-align: center;
        flex: 1;
    }

    .stat-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #7b7b9e;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 900;
        color: #1a1a2e;
    }

    .stat-badge {
        display: inline-block;
        padding: 4px 20px;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 800;
    }

    .stat-badge.badge-lulus {
        background: #d1fae5;
        color: #059669;
    }

    .stat-badge.badge-gagal {
        background: #fef3c7;
        color: #d97706;
    }

    .stat-divider {
        width: 1.5px;
        height: 36px;
        background: #f0f0f5;
        flex-shrink: 0;
    }

    /* ============================================
           ACTIONS
           ============================================ */
    .hasil-actions {
        display: flex;
        gap: 12px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1.5px solid #f0f0f5;
    }

    .btn-back,
    .btn-retry {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.15s;
        flex: 1;
        opacity: 0;
        animation: fadeInUp 0.5s ease 3.2s forwards;
    }

    .btn-back svg,
    .btn-retry svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .btn-back {
        background: #f0f0f5;
        color: #3d3d5c;
        border: none;
    }

    .btn-back:hover {
        background: #e8e9f5;
        transform: translateY(-1px);
    }

    .btn-retry {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        box-shadow: 0 2px 10px rgba(16, 185, 129, 0.25);
    }

    .btn-retry:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.35);
    }

    /* ============================================
           RESPONSIVE
           ============================================ */
    @media (max-width: 576px) {
        .container {
            margin: 16px auto;
            padding: 0 12px;
        }

        .hasil-body {
            padding: 20px 16px 16px;
        }

        .circle-container {
            width: 120px;
            height: 120px;
        }

        .circle-score {
            font-size: 28px;
        }

        .popup-msg {
            font-size: 18px;
        }

        .hasil-stats {
            gap: 10px;
            padding: 12px 0;
        }

        .stat-value {
            font-size: 16px;
        }

        .stat-badge {
            font-size: 13px;
            padding: 2px 14px;
        }

        .hasil-actions {
            flex-direction: column;
            gap: 8px;
        }

        .btn-back,
        .btn-retry {
            padding: 10px 16px;
            font-size: 13px;
        }

        .hasil-header {
            padding: 12px 16px;
        }

        .hasil-title {
            font-size: 15px;
        }
    }
    </style>
</head>

<body>

    <!-- ============================================
    NAVBAR
    ============================================ -->
    <nav class="topnav">
        <a href="/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>

        <div class="topnav-breadcrumb">
            <a href="/dashboard">Dashboard</a>
            <span class="sep">›</span>
            <a href="{{ route('siswa.latihan.index') }}">Latihan</a>
            <span class="sep">›</span>
            <span class="cur">Hasil</span>
        </div>

        <div class="nav-spacer"></div>

        <a href="{{ route('siswa.latihan.index') }}" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali
        </a>
    </nav>

    <!-- ============================================
    CONTENT
    ============================================ -->
    <div class="container">
        <div class="hasil-card">
            <!-- Header -->
            <div class="hasil-header">
                <span class="hasil-badge">LATIHAN</span>
                <h3 class="hasil-title">Hasil Latihan</h3>
            </div>

            <!-- Body -->
            <div class="hasil-body">
                <!-- Circle Progress -->
                <div class="circle-wrapper">
                    <div class="circle-container">
                        <svg class="circle-svg" viewBox="0 0 120 120">
                            <circle class="circle-bg" cx="60" cy="60" r="50" />
                            <circle class="circle-progress" cx="60" cy="60" r="50" stroke-dasharray="314.16"
                                stroke-dashoffset="314.16" id="circleProgress" />
                        </svg>
                        <div class="circle-center">
                            <span class="circle-score" id="scoreDisplay">0</span>
                            <span class="circle-label">Skor</span>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="status-popup" id="statusPopup">
                    @if($hasil->status == 'lulus')
                    <h4 class="popup-msg lulus">Selamat! Kamu Lulus</h4>
                    <p class="popup-sub">Nilai kamu sudah mencapai target kelulusan</p>
                    @else
                    <h4 class="popup-msg gagal">Belum Lulus, Coba Lagi!</h4>
                    <p class="popup-sub">Jangan menyerah, kamu pasti bisa!</p>
                    @endif
                </div>

                <!-- Stats -->
                <div class="hasil-stats">
                    <div class="stat-item">
                        <span class="stat-label">Status</span>
                        <span class="stat-badge {{ $hasil->status == 'lulus' ? 'badge-lulus' : 'badge-gagal' }}">
                            {{ ucfirst($hasil->status) }}
                        </span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-label">Target</span>
                        <span class="stat-value">70%</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="hasil-actions">
                    <a href="{{ route('siswa.latihan.index') }}" class="btn-back">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10 3L5 8l5 5" />
                        </svg>
                        Kembali
                    </a>
                    <a href="{{ route('siswa.latihan.kerjakan', $tes->materi_urutan) }}" class="btn-retry">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2v4h-4M13 6a6 6 0 11-1.5-3.5" />
                        </svg>
                        Coba Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var finalScore = parseInt('{{ $hasil->skor }}') || 0;
        var isLulus = '{{ $hasil->status }}' === 'lulus';

        var circle = document.getElementById('circleProgress');
        var scoreDisplay = document.getElementById('scoreDisplay');
        var circumference = 314.16;

        if (!circle) return;

        var circleColor = isLulus ? '#10b981' : '#f59e0b';
        circle.style.stroke = circleColor;

        var current = 0;
        var duration = 1500;
        var startTime = null;

        function animateCircle(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var currentScore = progress * finalScore;
            var rounded = Math.round(currentScore);

            var offset = circumference * (1 - currentScore / 100);
            circle.style.strokeDashoffset = offset;
            scoreDisplay.textContent = rounded;

            if (progress < 1) {
                requestAnimationFrame(animateCircle);
            } else {
                scoreDisplay.textContent = finalScore;
                scoreDisplay.style.color = isLulus ? '#10b981' : '#f59e0b';
                circle.style.strokeDashoffset = circumference * (1 - finalScore / 100);
            }
        }

        setTimeout(function() {
            requestAnimationFrame(animateCircle);
        }, 500);
    });
    </script>

</body>

</html>