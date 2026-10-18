<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Materi – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- TinyMCE — editor visual untuk konten materi --}}
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>

    <style>
    :root {
        --indigo: #4f46e5;
        --indigo-dark: #3730a3;
        --indigo-mid: #6366f1;
        --indigo-soft: #eef2ff;
        --violet: #7c3aed;

        --green: #10b981;
        --amber: #f59e0b;
        --red: #ef4444;

        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-700: #374151;
        --gray-900: #111827;

        --radius-sm: 6px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;

        --shadow-sm: 0 1px 3px rgba(0, 0, 0, .07), 0 1px 2px rgba(0, 0, 0, .05);
        --shadow-md: 0 4px 16px rgba(0, 0, 0, .09), 0 2px 6px rgba(0, 0, 0, .05);
        --shadow-lg: 0 12px 40px rgba(0, 0, 0, .11), 0 4px 12px rgba(0, 0, 0, .05);

        --nav-h: 62px;
        --font: 'Plus Jakarta Sans', sans-serif;
        --font-mono: 'JetBrains Mono', monospace;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: var(--font);
        background: var(--gray-50);
        color: var(--gray-900);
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

    /* ── Nav ── */
    .topnav {
        position: sticky;
        top: 0;
        z-index: 500;
        height: var(--nav-h);
        background: #fff;
        border-bottom: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        padding: 0 32px;
        gap: 16px;
    }

    .topnav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .brand-icon {
        width: 34px;
        height: 34px;
        border-radius: var(--radius-sm);
        background: linear-gradient(135deg, var(--indigo), var(--violet));
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-mono);
        font-weight: 600;
        font-size: 11px;
        color: #fff;
    }

    .brand-name {
        font-size: 16px;
        font-weight: 800;
        color: var(--gray-900);
        letter-spacing: -0.4px;
    }

    .brand-name span {
        color: var(--indigo);
    }

    .topnav-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-left: 20px;
        font-size: 13px;
        color: var(--gray-500);
    }

    .topnav-breadcrumb .bc-sep {
        color: var(--gray-300);
        font-size: 14px;
    }

    .topnav-breadcrumb a {
        color: var(--gray-500);
        font-weight: 500;
        transition: color .15s;
    }

    .topnav-breadcrumb a:hover {
        color: var(--indigo);
    }

    .topnav-breadcrumb .bc-current {
        color: var(--gray-900);
        font-weight: 700;
    }

    .topnav-spacer {
        flex: 1;
    }

    .topnav-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .nav-back-link {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--gray-500);
        font-size: 13px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--gray-200);
        background: none;
        transition: background .15s, border-color .15s, color .15s;
        white-space: nowrap;
    }

    .nav-back-link:hover {
        background: var(--indigo-soft);
        border-color: #c7d2fe;
        color: var(--indigo);
    }

    .nav-back-link svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        transition: transform .18s;
    }

    .nav-back-link:hover svg {
        transform: translateX(-3px);
    }

    .nav-hamburger {
        display: none;
        background: none;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-sm);
        padding: 6px 10px;
        color: var(--gray-700);
        cursor: pointer;
        line-height: 1;
    }

    .hamburger-icon {
        display: block;
        width: 18px;
        height: 14px;
        position: relative;
    }

    .hamburger-icon span {
        display: block;
        position: absolute;
        height: 2px;
        width: 100%;
        background: var(--gray-700);
        border-radius: 2px;
        transition: all .2s ease;
    }

    .hamburger-icon span:nth-child(1) {
        top: 0;
    }

    .hamburger-icon span:nth-child(2) {
        top: 6px;
    }

    .hamburger-icon span:nth-child(3) {
        top: 12px;
    }

    .nav-hamburger.open .hamburger-icon span:nth-child(1) {
        top: 6px;
        transform: rotate(45deg);
    }

    .nav-hamburger.open .hamburger-icon span:nth-child(2) {
        opacity: 0;
    }

    .nav-hamburger.open .hamburger-icon span:nth-child(3) {
        top: 6px;
        transform: rotate(-45deg);
    }

    .mobile-nav-drawer {
        display: none;
        position: fixed;
        top: var(--nav-h);
        left: 0;
        right: 0;
        background: #fff;
        border-bottom: 1px solid var(--gray-200);
        box-shadow: var(--shadow-md);
        z-index: 490;
        padding: 12px 20px 18px;
        flex-direction: column;
        gap: 8px;
        animation: drawerSlide .2s ease-out;
    }

    .mobile-nav-drawer.open {
        display: flex;
    }

    @keyframes drawerSlide {
        from {
            opacity: 0;
            transform: translateY(-6px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
        }
    }

    .mobile-nav-drawer .nav-back-link {
        width: 100%;
        justify-content: center;
        padding: 10px 14px;
        font-size: 14px;
    }

    /* ── Page wrapper ── */
    .page-wrapper {
        max-width: 860px;
        margin: 0 auto;
        padding: 32px 28px 72px;
    }

    /* ── Page header ── */
    .page-header {
        background: linear-gradient(135deg, var(--indigo), var(--violet));
        border-radius: var(--radius-xl);
        padding: 32px 40px;
        margin-bottom: 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        right: -30px;
        top: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
    }

    .page-header-inner {
        position: relative;
        z-index: 1;
    }

    .page-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        opacity: .65;
        margin-bottom: 6px;
    }

    .page-header h1 {
        margin: 0 0 5px;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .page-header p {
        margin: 0;
        opacity: .8;
        font-size: 14px;
    }

    /* ── Form card ── */
    .form-card {
        background: #fff;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .form-card-bar {
        height: 4px;
        background: linear-gradient(90deg, var(--indigo), var(--violet));
    }

    .form-card-body {
        padding: 28px 30px;
    }

    /* ── Form elements ── */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 7px;
        font-weight: 600;
        color: var(--gray-700);
        font-size: 13px;
    }

    .form-group label svg {
        width: 14px;
        height: 14px;
        color: var(--indigo);
        flex-shrink: 0;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group select {
        width: 100%;
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        border: 1.5px solid var(--gray-200);
        font-family: var(--font);
        font-size: 13.5px;
        color: var(--gray-900);
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
    }

    .form-group input[type="number"] {
        max-width: 140px;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    .field-hint {
        font-size: 11.5px;
        color: var(--gray-500);
        margin-top: 5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .field-hint svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }

    .form-divider {
        height: 1px;
        background: var(--gray-100);
        margin: 24px 0;
    }

    /* ── File upload ── */
    .file-upload-zone {
        position: relative;
        border: 1.5px dashed var(--gray-300);
        border-radius: var(--radius-md);
        background: var(--gray-50);
        padding: 28px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background .2s, box-shadow .2s;
        overflow: hidden;
    }

    .file-upload-zone:hover {
        border-color: var(--indigo);
        background: var(--indigo-soft);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .08);
    }

    .file-upload-zone.dragover {
        border-color: var(--green);
        background: #ecfdf5;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .file-upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .file-upload-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        transition: background .2s;
    }

    .file-upload-icon svg {
        width: 22px;
        height: 22px;
        color: var(--gray-400);
        transition: color .2s;
    }

    .file-upload-zone:hover .file-upload-icon {
        background: var(--indigo-soft);
    }

    .file-upload-zone:hover .file-upload-icon svg {
        color: var(--indigo);
    }

    .file-upload-zone.has-file .file-upload-icon {
        background: #d1fae5;
    }

    .file-upload-zone.has-file .file-upload-icon svg {
        color: var(--green);
    }

    .file-upload-label {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 3px;
        pointer-events: none;
    }

    .file-upload-sub {
        font-size: 12px;
        color: var(--gray-500);
        pointer-events: none;
    }

    .btn-clear-file {
        display: none;
        align-items: center;
        gap: 5px;
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, color .15s;
        margin: 8px auto 0;
        position: relative;
        z-index: 1;
    }

    .btn-clear-file.visible {
        display: inline-flex;
    }

    .btn-clear-file:hover {
        background: var(--red);
        color: #fff;
        border-color: var(--red);
    }

    .btn-clear-file svg {
        width: 11px;
        height: 11px;
    }

    .existing-file {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-sm);
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 6px;
        font-family: var(--font-mono);
    }

    .existing-file svg {
        width: 12px;
        height: 12px;
        color: var(--gray-500);
        flex-shrink: 0;
    }

    /* ══════════════════════════════════════════
       Konten Materi
    ══════════════════════════════════════════ */

    .section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 28px 0 16px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--gray-400);
    }

    .section-label::before,
    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--gray-100);
    }

    .editor-mode-toggle {
        display: inline-flex;
        background: var(--gray-100);
        border-radius: var(--radius-sm);
        padding: 3px;
        margin-bottom: 10px;
        gap: 3px;
    }

    .mode-btn {
        padding: 5px 16px;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 700;
        border: none;
        background: none;
        color: var(--gray-500);
        cursor: pointer;
        transition: all .15s;
    }

    .mode-btn.active {
        background: #fff;
        color: var(--indigo);
        box-shadow: var(--shadow-sm);
    }

    .snippet-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
    }

    .snippet-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--indigo-soft);
        color: var(--indigo);
        border: 1.5px solid #c7d2fe;
        border-radius: var(--radius-sm);
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        font-family: var(--font);
        transition: all .15s;
    }

    .snippet-btn:hover {
        background: var(--indigo);
        color: #fff;
        border-color: var(--indigo);
    }

    .tinymce-wrap {
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-sm);
        overflow: hidden;
        transition: border-color .15s;
    }

    .tinymce-wrap:focus-within {
        border-color: var(--indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    .tinymce-wrap.hidden {
        display: none;
    }

    .html-textarea {
        display: none;
        width: 100%;
        min-height: 420px;
        font-family: var(--font-mono);
        font-size: 12.5px;
        line-height: 1.65;
        padding: 14px;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-sm);
        background: #1e1e2e;
        color: #cdd6f4;
        resize: vertical;
        outline: none;
        transition: border-color .15s;
    }

    .html-textarea.visible {
        display: block;
    }

    .html-textarea:focus {
        border-color: var(--indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    .konten-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        font-size: 12.5px;
        color: #92400e;
        font-weight: 500;
        margin-bottom: 12px;
        line-height: 1.6;
    }

    .konten-info svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        margin-top: 2px;
        stroke: #d97706;
    }

    .konten-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .konten-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .konten-status.has {
        background: #d1fae5;
        color: #065f46;
    }

    .konten-status.empty {
        background: var(--gray-100);
        color: var(--gray-500);
    }

    /* ── Save button ── */
    .btn-save {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, var(--green), #059669);
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity .15s, box-shadow .15s;
        box-shadow: 0 2px 8px rgba(16, 185, 129, .3);
        margin-top: 24px;
    }

    .btn-save:hover {
        opacity: .9;
        box-shadow: 0 4px 16px rgba(16, 185, 129, .4);
    }

    .btn-save svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* SweetAlert2 overrides */
    .swal2-popup {
        border-radius: var(--radius-xl) !important;
        font-family: var(--font) !important;
    }

    .swal2-confirm {
        border-radius: var(--radius-md) !important;
        font-weight: 700 !important;
        font-family: var(--font) !important;
    }

    @media (max-width: 720px) {
        .topnav {
            padding: 0 16px;
        }

        .topnav-breadcrumb {
            display: none;
        }

        .topnav-right .nav-back-link .back-label {
            display: none;
        }

        .nav-hamburger {
            display: block;
        }

        .page-wrapper {
            padding: 20px 16px 60px;
        }

        .page-header {
            padding: 24px 22px;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .form-card-body {
            padding: 20px 18px;
        }

        .snippet-row {
            gap: 5px;
        }

        .snippet-btn {
            font-size: 11.5px;
            padding: 4px 10px;
        }
    }
    </style>
</head>

<body>

    <nav class="topnav">
        <a href="/guru/dashboard" class="topnav-brand">
            <div class="brand-icon">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>
        <div class="topnav-breadcrumb">
            <a href="/guru/dashboard">Dashboard</a>
            <span class="bc-sep">›</span>
            <a href="/guru/materi">Materi</a>
            <span class="bc-sep">›</span>
            <span class="bc-current">Edit Materi</span>
        </div>
        <div class="topnav-spacer"></div>
        <div class="topnav-right">
            <a href="/guru/materi" class="nav-back-link">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 3L5 8l5 5" />
                </svg>
                <span class="back-label">Kembali ke Materi</span>
            </a>
        </div>
        <button class="nav-hamburger" id="hamburgerBtn" aria-label="Buka menu">
            <span class="hamburger-icon"><span></span><span></span><span></span></span>
        </button>
    </nav>

    <div class="mobile-nav-drawer" id="mobileDrawer">
        <a href="/guru/materi" class="nav-back-link">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali ke Materi
        </a>
    </div>

    <main class="page-wrapper">

        <div class="page-header">
            <div class="page-header-inner">
                <div class="page-eyebrow">Manajemen Materi</div>
                <h1>Edit Materi</h1>
                <p>Perbarui konten materi pembelajaran untuk siswa</p>
            </div>
        </div>

        <div class="form-card">
            <div class="form-card-bar"></div>
            <div class="form-card-body">

                <form action="{{ route('guru.materi.update', $materi->id) }}" method="POST"
                    enctype="multipart/form-data" id="editForm">
                    @csrf
                    @method('PUT')

                    {{-- ── Judul ── --}}
                    <div class="form-group">
                        <label for="judul">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2 4h12M4 8h8M6 12h4" />
                            </svg>
                            Judul Materi
                        </label>
                        <input type="text" id="judul" name="judul" placeholder="Contoh: Percabangan IF ELSE"
                            value="{{ $materi->judul }}" required>
                    </div>

                    {{-- ── Urutan ── --}}
                    <div class="form-group">
                        <label for="urutan">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="2" y="2" width="5" height="5" rx="1" />
                                <rect x="9" y="2" width="5" height="5" rx="1" />
                                <rect x="2" y="9" width="5" height="5" rx="1" />
                                <rect x="9" y="9" width="5" height="5" rx="1" />
                            </svg>
                            Materi Ke
                        </label>
                        <input type="number" id="urutan" name="urutan" min="1" placeholder="1"
                            value="{{ $materi->urutan }}" required>
                    </div>

                    {{-- ── GAYA BELAJAR DIHAPUS ── --}}

                    <div class="form-divider"></div>

                    {{-- ══════════════════════════════════════
                     Konten Materi (HTML Editor)
                ══════════════════════════════════════ --}}

                    <div class="section-label">Konten Materi</div>

                    {{-- Info --}}
                    <div class="konten-info">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="8" cy="8" r="6.5" />
                            <path d="M8 7v4M8 5.5v.5" />
                        </svg>
                        <span>
                            Jika konten diisi, materi akan ditampilkan langsung ke siswa dari teks ini.
                            Jika dikosongkan, sistem akan menampilkan file yang diunggah di bawah.
                        </span>
                    </div>

                    {{-- Status konten saat ini --}}
                    @if($materi->konten)
                    <div class="konten-status has">Konten HTML sudah tersedia</div>
                    @else
                    <div class="konten-status empty">Belum ada konten — menggunakan file</div>
                    @endif

                    {{-- Mode toggle --}}
                    <div class="editor-mode-toggle">
                        <button type="button" class="mode-btn active" id="btnVisual" onclick="setMode('visual')">✏️
                            Visual</button>
                        <button type="button" class="mode-btn" id="btnHtml" onclick="setMode('html')">&#60;/&#62;
                            HTML</button>
                    </div>

                    {{-- Snippet cepat --}}
                    <div class="snippet-row">
                        <button type="button" class="snippet-btn" onclick="insertSnippet('card')">📦 Card</button>
                        <button type="button" class="snippet-btn" onclick="insertSnippet('code')">💻 Blok Kode</button>
                        <button type="button" class="snippet-btn" onclick="insertSnippet('table')">📋 Tabel</button>
                        <button type="button" class="snippet-btn" onclick="insertSnippet('tip')">💡 Tip Box</button>
                    </div>

                    {{-- TinyMCE (mode visual) --}}
                    <div class="tinymce-wrap" id="tinymceWrap">
                        <textarea id="kontenEditor" name="konten">{{ old('konten', $materi->konten) }}</textarea>
                    </div>

                    {{-- Raw HTML textarea (mode html) --}}
                    <textarea class="html-textarea" id="htmlTextarea"
                        placeholder="Tulis HTML konten materi di sini...&#10;Contoh: &lt;div class=&quot;materi-card-konten&quot;&gt;...&lt;/div&gt;">{{ old('konten', $materi->konten) }}</textarea>

                    {{-- ── File Upload ── --}}
                    <div class="section-label" style="margin-top:28px;">File Materi (Opsional)</div>

                    <div class="form-group">
                        <label>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6L9 2z" />
                                <path d="M9 2v4h4" />
                            </svg>
                            File Materi
                            <span style="color:var(--gray-400);font-weight:400;font-size:12px;">(opsional)</span>
                        </label>

                        <div class="file-upload-zone" id="dropZone">
                            <input type="file" id="fileInput" name="file" onchange="onFileSelected(this)">
                            <div class="file-upload-icon" id="uploadIcon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M12 16V8m0 0l-3 3m3-3l3 3" />
                                    <path d="M20 16.7A5 5 0 0018 7h-1.3A7 7 0 104 15.7" />
                                </svg>
                            </div>
                            <div class="file-upload-label" id="uploadLabel">Pilih atau seret file baru</div>
                            <div class="file-upload-sub" id="uploadSub">Biarkan kosong jika tidak ingin mengubah file
                            </div>
                        </div>

                        <button type="button" class="btn-clear-file" id="clearFileBtn" onclick="clearFile()">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3l10 10M13 3L3 13" />
                            </svg>
                            Batal pilih file
                        </button>

                        @if($materi->file)
                        <div style="margin-top:8px;">
                            <span style="font-size:12px;color:var(--gray-500);font-weight:500;">File saat ini:</span>
                            <div class="existing-file">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6L9 2z" />
                                    <path d="M9 2v4h4" />
                                </svg>
                                {{ basename($materi->file) }}
                            </div>
                        </div>
                        @endif

                        <div class="field-hint"
                            style="margin-top:10px;flex-direction:column;align-items:flex-start;gap:2px;">
                            <div style="display:flex;align-items:center;gap:5px;">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="8" cy="8" r="6.5" />
                                    <path d="M8 7v4M8 5.5v.5" />
                                </svg>
                                <span style="font-weight:700;color:var(--gray-700);">Format yang diizinkan:</span>
                            </div>
                            <div style="padding-left:17px;line-height:1.8;font-size:11.5px;color:var(--gray-500);">
                                pdf, ppt, pptx, mp4, mp3, wav, jpg, png, zip &nbsp;·&nbsp;
                                Maks. 50 MB
                            </div>
                        </div>
                    </div>

                    {{-- ── Submit ── --}}
                    <button type="submit" class="btn-save" id="saveBtn">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M2 2.5A.5.5 0 012.5 2h8l3.5 3.5V13.5a.5.5 0 01-.5.5h-11a.5.5 0 01-.5-.5v-11z" />
                            <path d="M5 2v3.5h6V2M5 14v-4.5h6V14" />
                        </svg>
                        Perbarui Materi
                    </button>

                </form>
            </div>
        </div>

    </main>

    <script>
    /* ═══════════════════════════════════════
       TinyMCE — Editor Visual
    ═══════════════════════════════════════ */
    tinymce.init({
        selector: '#kontenEditor',
        height: 460,
        menubar: false,
        plugins: 'lists link table codesample',
        toolbar: 'undo redo | bold italic underline | ' +
            'bullist numlist | table | codesample | link',
        codesample_languages: [{
                text: 'C++',
                value: 'cpp'
            },
            {
                text: 'HTML',
                value: 'html'
            },
        ],
        content_style: `
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px; color: #111827;
            line-height: 1.7; padding: 12px 16px;
        }
        table { border-collapse: collapse; width: 100%; margin: 8px 0; }
        td, th { border: 1px solid #e5e7eb; padding: 8px 10px; }
        th { background: #f9fafb; font-weight: 700; font-size: 12px; }
        code { background: #eef2ff; color: #4f46e5; padding: 1px 6px; border-radius: 4px; font-family: 'JetBrains Mono', monospace; font-size: 12px; }
        pre  { background: #1e1e2e; color: #cdd6f4; padding: 14px; border-radius: 10px; overflow-x: auto; font-family: 'JetBrains Mono', monospace; font-size: 13px; }
        .materi-tip { border-left: 3px solid #4f46e5; background: #eef2ff; padding: 10px 14px; border-radius: 0 6px 6px 0; margin: 10px 0; font-size: 14px; }
        .materi-card-konten { background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 18px 20px; margin-bottom: 12px; }
    `,
    });

    /* ═══════════════════════════════════════
       Mode toggle: Visual ↔ HTML
    ═══════════════════════════════════════ */
    let mode = 'visual';

    function setMode(m) {
        mode = m;
        const wrap = document.getElementById('tinymceWrap');
        const raw = document.getElementById('htmlTextarea');
        const bV = document.getElementById('btnVisual');
        const bH = document.getElementById('btnHtml');

        if (m === 'visual') {
            if (tinymce.get('kontenEditor')) {
                tinymce.get('kontenEditor').setContent(raw.value);
            }
            wrap.classList.remove('hidden');
            raw.classList.remove('visible');
            bV.classList.add('active');
            bH.classList.remove('active');
        } else {
            if (tinymce.get('kontenEditor')) {
                raw.value = tinymce.get('kontenEditor').getContent();
            }
            wrap.classList.add('hidden');
            raw.classList.add('visible');
            bV.classList.remove('active');
            bH.classList.add('active');
        }
    }

    /* ═══════════════════════════════════════
       Snippet inserter
    ═══════════════════════════════════════ */
    const snippets = {
        card: `<div class="materi-card-konten">\n    <h3>Judul Bagian</h3>\n    <p>Isi penjelasan di sini...</p>\n</div>`,
        code: `<div class="materi-code-wrap">\n    <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>\n    <pre class="materi-code">// Tulis kode C++ di sini\n#include &lt;iostream&gt;\nusing namespace std;\n\nint main() {\n    cout &lt;&lt; "Hello!" &lt;&lt; endl;\n    return 0;\n}</pre>\n</div>`,
        table: `<table class="materi-table">\n    <thead><tr><th>Kolom 1</th><th>Kolom 2</th></tr></thead>\n    <tbody>\n        <tr><td>Isi 1</td><td>Isi 2</td></tr>\n        <tr><td>Isi 3</td><td>Isi 4</td></tr>\n    </tbody>\n</table>`,
        tip: `<div class="materi-tip">\n    💡 <strong>Tips:</strong> Isi catatan penting di sini.\n</div>`,
    };

    function insertSnippet(type) {
        if (mode === 'visual' && tinymce.get('kontenEditor')) {
            tinymce.get('kontenEditor').insertContent(snippets[type]);
        } else {
            const ta = document.getElementById('htmlTextarea');
            const start = ta.selectionStart;
            ta.value = ta.value.slice(0, start) + '\n' + snippets[type] + '\n' + ta.value.slice(ta.selectionEnd);
            ta.selectionStart = ta.selectionEnd = start + snippets[type].length + 2;
            ta.focus();
        }
    }

    /* ═══════════════════════════════════════
       Sync konten ke field name="konten" sebelum submit
    ═══════════════════════════════════════ */
    document.getElementById('editForm').addEventListener('submit', function() {
        if (mode === 'visual' && tinymce.get('kontenEditor')) {
            tinymce.triggerSave();
        } else {
            document.getElementById('kontenEditor').value = document.getElementById('htmlTextarea').value;
        }
    });

    /* ═══════════════════════════════════════
       File upload
    ═══════════════════════════════════════ */
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const uploadLabel = document.getElementById('uploadLabel');
    const uploadSub = document.getElementById('uploadSub');
    const clearBtn = document.getElementById('clearFileBtn');

    function onFileSelected(input) {
        if (input.files && input.files[0]) {
            dropZone.classList.add('has-file');
            uploadLabel.textContent = input.files[0].name;
            uploadSub.textContent = 'File berhasil dipilih';
            clearBtn.classList.add('visible');
        }
    }

    function clearFile() {
        fileInput.value = '';
        dropZone.classList.remove('has-file');
        uploadLabel.textContent = 'Pilih atau seret file baru';
        uploadSub.textContent = 'Biarkan kosong jika tidak ingin mengubah file';
        clearBtn.classList.remove('visible');
    }

    dropZone.addEventListener('dragover', e => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
    dropZone.addEventListener('dragleave', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
    });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            onFileSelected(fileInput);
        }
    });

    /* ═══════════════════════════════════════
       Hamburger
    ═══════════════════════════════════════ */
    const hamburger = document.getElementById('hamburgerBtn');
    const drawer = document.getElementById('mobileDrawer');
    hamburger.addEventListener('click', () => {
        const open = drawer.classList.toggle('open');
        hamburger.classList.toggle('open', open);
    });
    document.addEventListener('click', e => {
        if (!drawer.contains(e.target) && !hamburger.contains(e.target)) {
            drawer.classList.remove('open');
            hamburger.classList.remove('open');
        }
    });
    </script>

    {{-- SweetAlert2 — Validation errors --}}
    @if($errors->any())
    <script>
    (function() {
        const messages = @json($errors -> all());
        const listHtml = messages.map(m => `<li style="margin-bottom:4px;">${m}</li>`).join('');
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memperbarui Materi',
            html: `<ul style="text-align:left;padding-left:18px;color:#374151;line-height:1.7;font-size:14px;">${listHtml}</ul>`,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Mengerti',
            customClass: {
                popup: 'swal2-popup',
                confirmButton: 'swal2-confirm'
            }
        });
    })();
    </script>
    @endif

    @if(session('error'))
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal Update',
        text: '{{ session("error") }}',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Mengerti',
        customClass: {
            popup: 'swal2-popup',
            confirmButton: 'swal2-confirm'
        }
    });
    </script>
    @endif

    @if(session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session("success") }}',
        confirmButtonColor: '#4f46e5',
        confirmButtonText: 'Oke',
        customClass: {
            popup: 'swal2-popup',
            confirmButton: 'swal2-confirm'
        }
    });
    </script>
    @endif

</body>

</html>
