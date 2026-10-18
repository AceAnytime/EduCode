<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Preview: {{ $materi->judul }} – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <style>
        /* ============================================================
           SEMUA CSS SAMA PERSIS SEPERTI SEBELUMNYA
        ============================================================ */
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

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        /* =============================================
           NAV
        ============================================= */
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
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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

        /* =============================================
           PAGE
        ============================================= */
        .page {
            max-width: 860px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }

        /* =============================================
           PAGE HEADER
        ============================================= */
        .page-header {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            border-radius: var(--r-xl);
            padding: 28px 36px;
            margin-bottom: 16px;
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
            font-size: 1.55rem;
            font-weight: 900;
            letter-spacing: -0.3px;
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .header-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: var(--r-full);
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .meta-pill svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        /* =============================================
           CONTENT CARD
        ============================================= */
        .content-card {
            background: var(--surface);
            border: 1.5px solid var(--line);
            border-radius: var(--r-xl);
            overflow: hidden;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
        }

        /* PDF */
        .pdf-wrap {
            position: relative;
            width: 100%;
            background: #1a1a2e;
            border-radius: var(--r-xl) var(--r-xl) 0 0;
        }

        .pdf-scroll {
            width: 100%;
            max-height: 72vh;
            overflow: auto;
            padding: 20px;
        }

        #pdf-canvas {
            display: block;
            margin: 0 auto;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .35);
            border-radius: var(--r-md);
            max-width: 100%;
            height: auto;
        }

        .pdf-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 20px;
            background: var(--surface);
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
        }

        .pdf-btn {
            display: flex;
            align-items: center;
            gap: 5px;
            background: var(--blue-light);
            color: var(--blue);
            border: 1.5px solid #c7d2fe;
            padding: 7px 14px;
            border-radius: var(--r-full);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
        }

        .pdf-btn:hover {
            background: var(--blue);
            color: #fff;
            border-color: var(--blue);
        }

        .pdf-btn.green {
            background: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .pdf-btn.green:hover {
            background: var(--green);
            color: #fff;
            border-color: var(--green);
        }

        .pdf-btn svg {
            width: 13px;
            height: 13px;
        }

        #page-info {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink-2);
            padding: 0 4px;
        }

        .content-card video {
            width: 100%;
            display: block;
            max-height: 70vh;
            border-radius: var(--r-xl);
        }

        .audio-wrap {
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .audio-icon {
            width: 64px;
            height: 64px;
            border-radius: var(--r-lg);
            background: var(--blue-light);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .audio-icon svg {
            width: 28px;
            height: 28px;
        }

        .audio-wrap audio {
            width: 100%;
            max-width: 480px;
        }

        .content-card img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            height: auto;
            max-height: 70vh;
            border-radius: var(--r-xl);
        }

        .unsupported {
            padding: 48px 24px;
            text-align: center;
        }

        .unsupported p {
            font-size: 14px;
            color: var(--ink-3);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--blue-light);
            color: var(--blue);
            border: 1.5px solid #c7d2fe;
            padding: 10px 20px;
            border-radius: var(--r-full);
            font-size: 13.5px;
            font-weight: 800;
            transition: all .15s;
        }

        .btn-download:hover {
            background: var(--blue);
            color: #fff;
            border-color: var(--blue);
        }

        .btn-download svg {
            width: 15px;
            height: 15px;
        }

        .selesai-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }

        .btn-selesai {
            display: flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--green) 0%, #059669 100%);
            color: #fff;
            border: none;
            padding: 13px 32px;
            border-radius: var(--r-full);
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(16, 185, 129, .3);
        }

        .btn-selesai:hover {
            opacity: .9;
            box-shadow: 0 6px 22px rgba(16, 185, 129, .4);
        }

        .btn-selesai:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .btn-selesai svg {
            width: 17px;
            height: 17px;
        }

        /* =============================================
           MODAL DETAIL
        ============================================= */
        .modal-detail {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(26, 26, 46, .55);
            backdrop-filter: blur(4px);
            z-index: 1100;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-detail.show {
            display: flex;
        }

        .modal-detail-box {
            background: var(--surface);
            border-radius: var(--r-xl);
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
            animation: modalPop .3s cubic-bezier(.34, 1.56, .64, 1);
        }

        .modal-detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            color: #fff;
            border-radius: var(--r-xl) var(--r-xl) 0 0;
            flex-shrink: 0;
        }

        .modal-detail-header h2 {
            font-size: 16px;
            font-weight: 800;
            margin: 0;
            word-break: break-word;
        }

        .modal-detail-close {
            background: rgba(255, 255, 255, .2);
            border: none;
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s;
            font-size: 18px;
            line-height: 1;
            flex-shrink: 0;
        }

        .modal-detail-close:hover {
            background: rgba(255, 255, 255, .35);
        }

        .modal-detail-body {
            padding: 20px 24px;
        }

        .detail-item {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
            font-size: 14px;
            line-height: 1.5;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 700;
            color: var(--ink-3);
            flex: 0 0 35%;
            padding-right: 12px;
            word-break: break-word;
        }

        .detail-value {
            flex: 1;
            color: var(--ink);
            word-break: break-word;
        }

        .detail-value code {
            background: var(--blue-light);
            padding: 1px 6px;
            border-radius: 4px;
            font-family: var(--mono);
            font-size: 12.5px;
        }

        .detail-value img {
            max-width: 100%;
            height: auto;
            border-radius: var(--r-sm);
        }

        /* ============================================================
           RAPIKAN MATERI ANALOGI (IKON + TEKS)
        ============================================================ */
        .materi-analogi {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            background: var(--blue-light);
            border-left: 4px solid var(--blue);
            border-radius: 0 var(--r-md) var(--r-md) 0;
            padding: 16px 20px;
            margin: 16px 0;
        }

        .materi-analogi .analogi-icon,
        .materi-analogi > i,
        .materi-analogi > span:first-child,
        .materi-analogi > svg:first-child {
            flex-shrink: 0;
            font-size: 28px;
            line-height: 1.4;
            color: var(--blue);
            width: 36px;
            text-align: center;
            margin-top: 2px;
        }

        .materi-analogi .analogi-teks,
        .materi-analogi > p,
        .materi-analogi > div:last-child {
            flex: 1;
            min-width: 0;
        }

        .materi-analogi p {
            margin: 0 0 6px 0;
            text-align: justify;
            line-height: 1.7;
        }

        .materi-analogi p:last-child {
            margin-bottom: 0;
        }

        .materi-analogi img {
            flex-shrink: 0;
            max-width: 48px;
            height: auto;
            border-radius: var(--r-sm);
        }

        /* ============================================================
           RESPONSIVE — TOMBOL DETAIL HANYA DI MOBILE
        ============================================================ */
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
                padding: 22px 20px;
            }

            .page-header h1 {
                font-size: 1.25rem;
            }

            .pdf-controls {
                gap: 6px;
                padding: 12px;
            }

            .pdf-btn {
                padding: 6px 11px;
                font-size: 12px;
            }

            .modal-foot {
                flex-direction: column;
            }

            .btn-modal {
                justify-content: center;
            }

            /* ---------------------------------------------------------
               KONTEN HTML (tanpa file) — hilangkan card & padding
               --------------------------------------------------------- */
            .content-card.konten-html {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: visible !important;
            }

            .content-card.konten-html .konten-badge {
                margin: 0 0 12px 0;
            }

            .content-card.konten-html .konten-html-wrapper {
                padding: 0 !important;
                margin: 0 !important;
            }

            .content-card>div:not(.pdf-wrap):not(.audio-wrap):not(.unsupported):not(.konten-html-wrapper) {
                padding: 12px 16px !important;
            }

            .content-card:not(.konten-html) {
                background: var(--surface);
                border: 1.5px solid var(--line);
                border-radius: var(--r-xl);
                box-shadow: var(--shadow-sm);
            }

            /* ---------------------------------------------------------
               SEMUA TABEL → daftar card + tombol (hanya di mobile)
               --------------------------------------------------------- */
            .content-card table {
                display: block;
                width: 100%;
            }

            .content-card thead {
                display: none;
            }

            .content-card tbody {
                display: block;
                width: 100%;
            }

            .content-card tr {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 10px 14px;
                margin-bottom: 8px;
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: var(--r-sm);
                box-shadow: var(--shadow-sm);
            }

            .content-card td {
                display: block;
                border: none;
                padding: 0;
                font-size: 13px;
                color: var(--ink);
                background: transparent;
            }

            .content-card td:first-child {
                font-weight: 700;
                color: var(--ink);
                flex: 1;
                padding-right: 8px;
                word-break: break-word;
            }

            .content-card td:not(:first-child) {
                display: none;
            }

            /* --- TOMBOL DETAIL: muncul di mobile dengan spesifitas tinggi --- */
            .content-card .btn-detail-row {
                display: inline-flex !important;
                align-items: center;
                gap: 6px;
                background: var(--blue-light);
                color: var(--blue);
                border: 1.5px solid #c7d2fe;
                padding: 5px 12px;
                border-radius: var(--r-full);
                font-size: 12px;
                font-weight: 700;
                cursor: pointer;
                transition: all .15s;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .content-card .btn-detail-row:hover {
                background: var(--blue);
                color: #fff;
                border-color: var(--blue);
            }

            .content-card .btn-detail-row svg {
                width: 13px;
                height: 13px;
                flex-shrink: 0;
            }

            /* ---------------------------------------------------------
               MATERI ANALOGI DI MOBILE — ikon di atas teks
               --------------------------------------------------------- */
            .materi-analogi {
                flex-direction: column;
                align-items: stretch;
                padding: 14px 16px;
                gap: 10px;
            }

            .materi-analogi .analogi-icon,
            .materi-analogi > i,
            .materi-analogi > span:first-child,
            .materi-analogi > svg:first-child {
                width: auto;
                text-align: left;
                font-size: 32px;
                margin-top: 0;
            }

            .materi-analogi img {
                max-width: 100%;
                max-height: 120px;
                object-fit: contain;
            }

            /* Aturan umum untuk elemen lain */
            .content-card pre,
            .content-card code {
                font-size: 12px;
                white-space: pre-wrap;
                word-break: break-word;
            }

            .content-card .materi-card-konten {
                padding: 12px 14px;
            }

            .content-card .materi-card-konten h3 {
                font-size: 14px;
            }

            .content-card .materi-card-konten p {
                font-size: 13px;
            }

            .content-card .materi-code {
                font-size: 11px;
                padding: 0.8rem 0.8rem;
            }

            .content-card .materi-tip {
                font-size: 13px;
                padding: 10px 12px;
            }

            .content-card img {
                max-width: 100%;
                height: auto;
                border-radius: var(--r-md);
            }

            .content-card ul,
            .content-card ol {
                padding-left: 20px;
            }
        }

        /* ===== DEFAULT: tombol detail HANYA tampil di mobile ===== */
        .btn-detail-row {
            display: none !important;
        }

        /* ── Materi konten wrapper ── */
        .materi-section {
            padding: 8px 0;
        }

        .materi-card-konten {
            background: var(--base);
            border: 1.5px solid var(--line);
            border-radius: var(--r-lg);
            padding: 20px 22px;
            margin-bottom: 14px;
        }

        .materi-card-konten h3 {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 10px;
        }

        .materi-card-konten p {
            font-size: 14.5px;
            color: var(--ink-2);
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .materi-table {
            width: 100%;
            font-size: 13.5px;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .materi-table th {
            text-align: left;
            color: var(--ink-3);
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            padding: 7px 10px;
            border-bottom: 1.5px solid var(--line);
        }

        .materi-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--line);
            color: var(--ink);
            vertical-align: top;
        }

        .materi-table tr:last-child td {
            border-bottom: none;
        }

        .materi-table code,
        .materi-card-konten code {
            background: var(--blue-light);
            color: var(--blue);
            padding: 1px 6px;
            border-radius: 5px;
            font-family: var(--mono);
            font-size: 12.5px;
        }

        .materi-code-wrap {
            position: relative;
            margin: 12px 0;
        }

        .materi-code {
            background: #1a1a2e;
            border-radius: var(--r-md);
            padding: 1.1rem 1rem;
            overflow-x: auto;
            font-family: var(--mono);
            font-size: 13px;
            color: #c9c7d4;
            line-height: 1.65;
            white-space: pre;
            margin: 0;
        }

        .materi-copy-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #3C3489;
            color: #CECBF6;
            border: none;
            border-radius: 6px;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            font-family: var(--font);
            z-index: 1;
        }

        .materi-copy-btn:hover {
            background: var(--purple);
        }

        .materi-code .kw {
            color: #AFA9EC;
        }

        .materi-code .fn {
            color: #5DCAA5;
        }

        .materi-code .str {
            color: #FAC775;
        }

        .materi-code .cmt {
            color: #6b6980;
            font-style: italic;
        }

        .materi-code .num {
            color: #F0997B;
        }

        .materi-tip {
            border-left: 3px solid var(--blue);
            background: var(--blue-light);
            border-radius: 0 var(--r-sm) var(--r-sm) 0;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--ink-2);
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .materi-tip code {
            background: rgba(67, 97, 238, .12);
            color: var(--blue);
            padding: 1px 6px;
            border-radius: 4px;
            font-family: var(--mono);
            font-size: 12.5px;
        }

        .konten-empty {
            padding: 40px 24px;
            text-align: center;
            color: var(--ink-3);
            font-size: 14px;
            font-weight: 600;
        }

        .konten-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--blue-light);
            color: var(--blue);
            border: 1px solid #c7d2fe;
            border-radius: var(--r-full);
            padding: 5px 13px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.3px;
            margin: 22px 28px 0;
        }

        .konten-badge svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .preview-banner {
            background: linear-gradient(135deg, var(--amber) 0%, #f97316 100%);
            color: #fff;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
        }

        .preview-banner svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .konten-html-wrapper {
            padding: 16px 28px 24px;
        }
    </style>
</head>

<body>

    <!-- =============================================
     PREVIEW BANNER
============================================= -->
    <div class="preview-banner">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
            <circle cx="8" cy="8" r="2" />
        </svg>
        Mode Preview Guru — tampilan ini hanya untuk pratinjau, bukan tampilan siswa sesungguhnya
    </div>

    <!-- =============================================
     NAV
============================================= -->
    <nav class="topnav">
        <a href="/guru/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>

        <div class="topnav-breadcrumb">
            <a href="/guru/dashboard">Dashboard</a>
            <span class="sep">›</span>
            <a href="/guru/materi">Manajemen Materi</a>
            <span class="sep">›</span>
            <span class="cur">{{ $materi->judul }}</span>
        </div>

        <div class="nav-spacer"></div>

        <a href="/guru/materi" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            <span class="back-label">Kembali ke Materi</span>
        </a>

        <button class="nav-ham" id="hamBtn" aria-label="Menu">
            <span class="ham-icon"><span></span><span></span><span></span></span>
        </button>
    </nav>

    <div class="mobile-drawer" id="mobileDrawer">
        <a href="/guru/materi" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali ke Manajemen Materi
        </a>
    </div>

    <!-- =============================================
     MAIN
============================================= -->
    <main class="page">

        <div class="page-header">
            <div class="page-header-inner">
                <div class="page-eyebrow">Preview Materi</div>
                <h1>{{ $materi->judul }}</h1>
                <div class="header-meta">
                    <span class="meta-pill">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="8" cy="6" r="3" />
                            <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                        </svg>
                        Materi {{ $materi->urutan }}
                    </span>
                    <span class="meta-pill">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M2 4h12M4 8h8M6 12h4" />
                        </svg>
                        @php
                        $ext = !empty($materi->file)
                        ? strtolower(pathinfo($materi->file, PATHINFO_EXTENSION))
                        : '';
                        $tipeLabel = $materi->konten
                        ? 'Materi Interaktif'
                        : match(true) {
                        in_array($ext, ['pdf']) => 'Dokumen PDF',
                        in_array($ext, ['jpg','png']) => 'Gambar',
                        in_array($ext, ['mp4']) => 'Video',
                        in_array($ext, ['mp3','wav']) => 'Audio',
                        default => $ext !== '' ? strtoupper($ext) : 'Materi',
                        };
                        @endphp
                        {{ $tipeLabel }}
                    </span>
                </div>
            </div>
        </div>

        @php
        $isKontenHtml = $materi->konten && empty($materi->file);
        @endphp

        <div class="content-card {{ $isKontenHtml ? 'konten-html' : '' }}">
            @if($materi->konten)
            <div class="konten-badge">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M2 8a6 6 0 1112 0 6 6 0 01-12 0z" />
                    <path d="M8 5v3l2 1.5" />
                </svg>
                Materi Interaktif
            </div>
            <div class="konten-html-wrapper">
                {!! $materi->konten !!}
            </div>

            @elseif($materi->file)
            @if($ext === 'pdf')
            <div class="pdf-wrap">
                <div class="pdf-scroll"><canvas id="pdf-canvas"></canvas></div>
            </div>
            <div class="pdf-controls">
                <button id="prev-page" class="pdf-btn">← Prev</button>
                <span id="page-info">Hal 1 dari 1</span>
                <button id="next-page" class="pdf-btn">Lanjut →</button>
                <button id="zoom-in" class="pdf-btn green">Perbesar</button>
                <button id="zoom-out" class="pdf-btn green">Perkecil</button>
            </div>

            @elseif(in_array($ext, ['jpg','png']))
            <img src="{{ asset('storage/'.$materi->file) }}" alt="{{ $materi->judul }}">

            @elseif($ext === 'mp4')
            <video controls>
                <source src="{{ asset('storage/'.$materi->file) }}" type="video/mp4">
            </video>

            @elseif(in_array($ext, ['mp3','wav']))
            <div class="audio-wrap">
                <audio controls>
                    <source src="{{ asset('storage/'.$materi->file) }}"
                        type="audio/{{ $ext === 'mp3' ? 'mpeg' : 'wav' }}">
                </audio>
            </div>

            @else
            <div class="unsupported">
                <p>File tidak dapat ditampilkan langsung di browser.</p>
                <a href="{{ asset('storage/'.$materi->file) }}" download class="btn-download">Unduh File</a>
            </div>
            @endif

            @else
            <div class="konten-empty">
                <p>Konten materi belum tersedia.<br>Silakan tambahkan konten atau file.</p>
            </div>
            @endif
        </div>

    </main>

    <!-- =============================================
     MODAL DETAIL
============================================= -->
    <div class="modal-detail" id="modalDetail">
        <div class="modal-detail-box">
            <div class="modal-detail-header">
                <h2 id="modalDetailTitle">Detail Data</h2>
                <button class="modal-detail-close" id="modalDetailClose" aria-label="Tutup">✕</button>
            </div>
            <div class="modal-detail-body" id="modalDetailBody">
                <!-- Isi akan diisi oleh JavaScript -->
            </div>
        </div>
    </div>

    <script>
        /* =============================================
           PDF.js
        ============================================= */
        @if($ext === 'pdf')
        let pdfDoc = null,
            pageNum = 1,
            pageRendering = false,
            pageNumPending = null,
            scale = 1.5;
        const canvas = document.getElementById('pdf-canvas');
        const ctx = canvas.getContext('2d');

        pdfjsLib.getDocument('{{ asset("storage/".$materi->file) }}').promise.then(doc => {
            pdfDoc = doc;
            updatePageInfo();
            renderPage(pageNum);
        });

        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(page => {
                const vp = page.getViewport({ scale });
                canvas.height = vp.height;
                canvas.width = vp.width;
                page.render({ canvasContext: ctx, viewport: vp }).promise.then(() => {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });
            updatePageInfo();
        }

        function queueRender(num) {
            pageRendering ? pageNumPending = num : renderPage(num);
        }

        function updatePageInfo() {
            if (pdfDoc) document.getElementById('page-info').textContent = `Hal ${pageNum} dari ${pdfDoc.numPages}`;
        }

        document.getElementById('prev-page').addEventListener('click', () => {
            if (pageNum > 1) { pageNum--; queueRender(pageNum); }
        });
        document.getElementById('next-page').addEventListener('click', () => {
            if (pdfDoc && pageNum < pdfDoc.numPages) { pageNum++; queueRender(pageNum); }
        });
        document.getElementById('zoom-in').addEventListener('click', () => {
            scale += 0.25;
            renderPage(pageNum);
        });
        document.getElementById('zoom-out').addEventListener('click', () => {
            if (scale > 0.5) { scale -= 0.25; renderPage(pageNum); }
        });
        @endif

        /* =============================================
           MODAL DETAIL — TOMBOL HANYA DI MOBILE
        ============================================= */
        (function() {
            'use strict';

            var modal = document.getElementById('modalDetail');
            var modalBody = document.getElementById('modalDetailBody');
            var modalTitle = document.getElementById('modalDetailTitle');
            var closeBtn = document.getElementById('modalDetailClose');

            function closeModal() {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }

            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeModal();
            });

            window.showRowDetail = function(rowIndex, tableElement) {
                if (!tableElement) return;

                var headers = [];
                var thead = tableElement.querySelector('thead');
                if (thead) {
                    var headerRow = thead.querySelector('tr');
                    if (headerRow) {
                        var ths = headerRow.querySelectorAll('th');
                        ths.forEach(function(th) {
                            var label = th.textContent.trim();
                            if (!label) label = 'Kolom';
                            headers.push(label);
                        });
                    }
                }

                if (headers.length === 0) {
                    var firstRow = tableElement.querySelector('tbody tr:first-child');
                    if (firstRow) {
                        var tds = firstRow.querySelectorAll('td');
                        tds.forEach(function(td, idx) {
                            headers.push('Kolom ' + (idx + 1));
                        });
                    }
                }

                if (headers.length === 0) {
                    headers.push('Data');
                }

                var tbody = tableElement.querySelector('tbody');
                if (!tbody) return;
                var rows = tbody.querySelectorAll('tr');
                if (rowIndex < 0 || rowIndex >= rows.length) return;
                var row = rows[rowIndex];
                var cells = row.querySelectorAll('td');

                var title = 'Detail Data';
                if (cells.length > 0) {
                    var cloneTitle = cells[0].cloneNode(true);
                    var btnsTitle = cloneTitle.querySelectorAll('.btn-detail-row');
                    btnsTitle.forEach(function(btn) { btn.remove(); });
                    var firstVal = cloneTitle.textContent.trim();
                    if (firstVal && firstVal !== 'Lihat Detail') {
                        title = firstVal;
                    }
                }
                modalTitle.textContent = title;

                var html = '';
                cells.forEach(function(td, idx) {
                    var label = headers[idx] || 'Kolom ' + (idx + 1);
                    var clone = td.cloneNode(true);
                    var btns = clone.querySelectorAll('.btn-detail-row');
                    btns.forEach(function(btn) { btn.remove(); });
                    var value = clone.innerHTML;
                    if (!value.trim()) value = '&mdash;';
                    html +=
                        '<div class="detail-item"><span class="detail-label">' + label +
                        '</span><span class="detail-value">' + value + '</span></div>';
                });
                modalBody.innerHTML = html;

                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            };

            // === Inisialisasi tombol untuk semua tabel ===
            function initDetailButtons() {
                var cards = document.querySelectorAll('.content-card');
                cards.forEach(function(card) {
                    var tables = card.querySelectorAll('table');
                    tables.forEach(function(table) {
                        var existingBtns = table.querySelectorAll('.btn-detail-row');
                        existingBtns.forEach(function(btn) { btn.remove(); });

                        var tbody = table.querySelector('tbody');
                        if (!tbody) return;

                        var rows = tbody.querySelectorAll('tr');
                        rows.forEach(function(row, index) {
                            var btn = document.createElement('button');
                            btn.className = 'btn-detail-row';
                            btn.innerHTML =
                                '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" /><circle cx="8" cy="8" r="2" /></svg> Lihat Detail';
                            btn.setAttribute('data-row', index);

                            btn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                var idx = parseInt(this.getAttribute('data-row'));
                                var parentTable = this.closest('table');
                                if (parentTable) {
                                    showRowDetail(idx, parentTable);
                                }
                            });

                            var firstCell = row.querySelector('td:first-child');
                            if (firstCell) {
                                var container = document.createElement('div');
                                container.style.display = 'flex';
                                container.style.alignItems = 'center';
                                container.style.justifyContent = 'space-between';
                                container.style.width = '100%';
                                container.style.gap = '8px';

                                while (firstCell.firstChild) {
                                    container.appendChild(firstCell.firstChild);
                                }
                                container.appendChild(btn);

                                firstCell.innerHTML = '';
                                firstCell.appendChild(container);
                            }
                        });
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    initDetailButtons();
                });
            } else {
                initDetailButtons();
            }

            window.addEventListener('load', function() {
                var existing = document.querySelectorAll('.btn-detail-row');
                existing.forEach(function(btn) { btn.remove(); });
                initDetailButtons();
            });

            window.rebuildDetailButtons = function() {
                var existing = document.querySelectorAll('.btn-detail-row');
                existing.forEach(function(btn) { btn.remove(); });
                initDetailButtons();
            };

        })();

        /* =============================================
           Hamburger
        ============================================= */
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

        function materiCopyCode(btn) {
            var pre = btn.nextElementSibling;
            navigator.clipboard.writeText(pre.innerText).then(function() {
                btn.textContent = '✓ Disalin';
                setTimeout(function() { btn.textContent = 'Salin'; }, 1800);
            });
        }
    </script>

</body>

</html>
