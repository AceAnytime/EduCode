<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal Tes Materi {{ $urutan }}</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <style>
        /* =============================================
           DESIGN TOKENS
        ============================================= */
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

        /* =============================================
           TOP NAV
        ============================================= */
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
            background: linear-gradient(135deg, var(--indigo) 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-mono);
            font-weight: 600;
            font-size: 11px;
            color: #fff;
            flex-shrink: 0;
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
            line-height: 1;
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
            transition: transform .18s ease;
        }
        .nav-back-link:hover svg {
            transform: translateX(-3px);
        }

        .nav-dashboard-btn {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
            border: none;
            transition: opacity .15s, box-shadow .15s;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(79, 70, 229, .25);
        }
        .nav-dashboard-btn:hover {
            opacity: .9;
            box-shadow: 0 4px 14px rgba(79, 70, 229, .35);
        }
        .nav-dashboard-btn svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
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
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .mobile-nav-drawer .nav-back-link,
        .mobile-nav-drawer .nav-dashboard-btn {
            width: 100%;
            justify-content: center;
            padding: 10px 14px;
            font-size: 14px;
        }

        /* =============================================
           PAGE WRAPPER
        ============================================= */
        .page-wrapper {
            max-width: 860px;
            margin: 0 auto;
            padding: 32px 28px 72px;
        }

        /* =============================================
           PAGE HEADER
        ============================================= */
        .page-header {
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
            border-radius: var(--radius-xl);
            padding: 32px 40px;
            margin-bottom: 24px;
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
        .page-header::after {
            content: '';
            position: absolute;
            right: 80px;
            bottom: -60px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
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

        /* =============================================
           FLASH MESSAGE
        ============================================= */
        .flash-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .flash-success::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
        }

        /* =============================================
           FLASH ERROR (tambahan)
        ============================================= */
        .flash-error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .flash-error::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--red);
            flex-shrink: 0;
        }

        /* =============================================
           DELETE MODAL
        ============================================= */
        .delete-question-preview {
            background: var(--gray-50);
            border-left: 4px solid var(--red);
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin: 6px 0 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-900);
            word-break: break-word;
        }

        .delete-warning {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 10px 14px;
            background: #fef2f2;
            border-radius: var(--radius-sm);
            color: #b91c1c;
            font-size: 12.5px;
            font-weight: 600;
        }

        .delete-warning svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke: #b91c1c;
        }

        /* =============================================
           SECTION LABEL & TOMBOL TAMBAH
        ============================================= */
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .section-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--gray-500);
            margin: 0;
        }

        .btn-add-soal {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--indigo), var(--violet));
            color: #fff;
            border: none;
            box-shadow: 0 2px 8px rgba(79, 70, 229, .25);
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            text-decoration: none;
        }
        .btn-add-soal:hover {
            opacity: .9;
            box-shadow: 0 4px 14px rgba(79, 70, 229, .35);
        }
        .btn-add-soal svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        /* =============================================
           SOAL CARD
        ============================================= */
        .soal-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .soal-card {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: box-shadow .2s, transform .2s;
        }
        .soal-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .soal-card-header {
            padding: 18px 22px 0;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .soal-num {
            width: 30px;
            height: 30px;
            border-radius: var(--radius-sm);
            background: var(--indigo-soft);
            color: var(--indigo);
            font-size: 12px;
            font-weight: 800;
            font-family: var(--font-mono);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .soal-pertanyaan {
            flex: 1;
            font-size: 14.5px;
            font-weight: 600;
            color: var(--gray-900);
            line-height: 1.55;
            margin: 0;
        }
        .tipe-badge {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 3px 9px;
            border-radius: 20px;
            flex-shrink: 0;
        }
        .tipe-badge.pg {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .soal-card-body {
            padding: 14px 22px;
        }

        .opsi-list {
            list-style: none;
            margin: 0 0 12px;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .opsi-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13.5px;
            color: var(--gray-700);
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-100);
            background: var(--gray-50);
            line-height: 1.45;
        }
        .opsi-label {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--gray-200);
            color: var(--gray-700);
            font-size: 10.5px;
            font-weight: 800;
            font-family: var(--font-mono);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .jawaban-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 8px 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            color: #065f46;
        }
        .jawaban-row::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
        }

        .soal-gambar {
            max-width: 280px;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            margin-top: 12px;
            display: block;
        }

        .soal-card-footer {
            padding: 12px 22px 16px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s, color .15s;
        }
        .btn-edit:hover {
            background: var(--amber);
            color: #fff;
            border-color: var(--amber);
        }
        .btn-edit svg {
            width: 12px;
            height: 12px;
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s, color .15s;
        }
        .btn-delete:hover {
            background: var(--red);
            color: #fff;
            border-color: var(--red);
        }
        .btn-delete svg {
            width: 12px;
            height: 12px;
        }

        /* =============================================
           EMPTY STATE
        ============================================= */
        .empty-state {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 56px 24px;
            text-align: center;
            color: var(--gray-500);
            box-shadow: var(--shadow-sm);
        }
        .empty-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }
        .empty-icon svg {
            width: 22px;
            height: 22px;
            color: var(--gray-400);
        }
        .empty-state p {
            margin: 0;
            font-size: 13.5px;
            font-weight: 500;
        }

        /* =============================================
           MODAL (CREATE & EDIT) - HANYA PG
        ============================================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .42);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity .22s ease;
            padding: 16px;
        }
        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-box {
            background: #fff;
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 520px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
            transform: scale(.95) translateY(12px);
            transition: transform .22s ease;
            overflow: hidden;
        }
        .modal-box.wide {
            max-width: 680px;
        }
        .modal-overlay.active .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            padding: 20px 24px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .modal-header.amber {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        .modal-header.red {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
        .modal-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .modal-close-btn {
            background: rgba(255, 255, 255, .2);
            border: none;
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s;
            flex-shrink: 0;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
        }
        .modal-close-btn:hover {
            background: rgba(255, 255, 255, .35);
        }

        .modal-body {
            padding: 22px 24px;
            overflow-y: auto;
            flex: 1;
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--gray-700);
            font-size: 13px;
            letter-spacing: 0.1px;
        }
        .form-group input,
        .form-group textarea,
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
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--amber);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, .12);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .modal-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            flex-shrink: 0;
            background: var(--gray-50);
        }

        .btn-cancel {
            background: #fff;
            color: var(--gray-700);
            border: 1.5px solid var(--gray-200);
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
        }
        .btn-cancel:hover {
            background: var(--gray-100);
        }

        .btn-save {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(245, 158, 11, .3);
        }
        .btn-save:hover {
            opacity: .9;
            box-shadow: 0 4px 14px rgba(245, 158, 11, .4);
        }

        .btn-confirm-delete {
            background: var(--red);
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s;
        }
        .btn-confirm-delete:hover {
            opacity: .88;
        }

        /* =============================================
           RESPONSIVE
        ============================================= */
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
            .topnav-right .nav-dashboard-btn .dash-label {
                display: none;
            }
            .page-wrapper {
                padding: 20px 16px 60px;
            }
            .page-header {
                padding: 24px 22px;
            }
            .page-header h1 {
                font-size: 1.45rem;
            }
            .soal-card-header {
                padding: 14px 16px 0;
            }
            .soal-card-body {
                padding: 12px 16px;
            }
            .soal-card-footer {
                padding: 10px 16px 14px;
            }
            .modal-box.wide {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .topnav-right .nav-back-link,
            .topnav-right .nav-dashboard-btn {
                padding: 6px 10px;
            }
        }
    </style>
</head>

<body>

    <!-- =============================================
         TOP NAV
    ============================================= -->
    <nav class="topnav">
        <a href="/guru/dashboard" class="topnav-brand">
            <div class="brand-icon">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>

        <div class="topnav-breadcrumb">
            <a href="/guru/dashboard">Dashboard</a>
            <span class="bc-sep">›</span>
            <a href="/guru/tes">Tes</a>
            <span class="bc-sep">›</span>
            <span class="bc-current">Materi {{ $urutan }}</span>
        </div>

        <div class="topnav-spacer"></div>

        <div class="topnav-right">
            <a href="/guru/tes" class="nav-back-link">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 3L5 8l5 5" />
                </svg>
                <span class="back-label">Kembali ke Tes</span>
            </a>

            <a href="/guru/dashboard" class="nav-dashboard-btn">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M1.5 6L8 1.5 14.5 6V14H10V10H6v4H1.5V6z" />
                </svg>
                <span class="dash-label">Dashboard</span>
            </a>
        </div>

        <button class="nav-hamburger" id="hamburgerBtn" aria-label="Buka menu">
            <span class="hamburger-icon">
                <span></span><span></span><span></span>
            </span>
        </button>
    </nav>

    <div class="mobile-nav-drawer" id="mobileDrawer">
        <a href="/guru/tes" class="nav-back-link">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali ke Tes
        </a>
        <a href="/guru/dashboard" class="nav-dashboard-btn">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M1.5 6L8 1.5 14.5 6V14H10V10H6v4H1.5V6z" />
            </svg>
            Dashboard
        </a>
    </div>

    <!-- =============================================
         MAIN
    ============================================= -->
    <main class="page-wrapper">

        <div class="page-header">
            <div class="page-header-inner">
                <div class="page-eyebrow">Soal Tes</div>
                <h1>Materi Ke-{{ $urutan }}</h1>
                <p>Kelola soal tes untuk siswa</p>
            </div>
        </div>

        @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="flash-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
        <div class="flash-error">{{ $errors->first() }}</div>
        @endif

        <!-- Section head dengan tombol tambah -->
        <div class="section-head">
            <p class="section-label">Daftar Soal</p>
            <button type="button" class="btn-add-soal" onclick="showCreateModal()">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 3v10M3 8h10" />
                </svg>
                Tambah Soal
            </button>
        </div>

        @php $nomor = 1; @endphp

        <div class="soal-list">
            @forelse($tes as $t)
            @forelse($t->soal as $soal)
            <div class="soal-card">
                <div class="soal-card-header">
                    <div class="soal-num">{{ $nomor++ }}</div>
                    <p class="soal-pertanyaan">{{ $soal->pertanyaan }}</p>
                    <span class="tipe-badge {{ $soal->tipe === 'pg' ? 'pg' : '' }}">
                        {{ $soal->tipe === 'pg' ? 'Pilihan Ganda' : '' }}
                    </span>
                </div>

                <div class="soal-card-body">
                    @if($soal->tipe === 'pg')
                    <ul class="opsi-list">
                        @foreach(['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' =>
                        $soal->opsi_d] as $huruf => $teks)
                        <li class="opsi-item">
                            <span class="opsi-label">{{ $huruf }}</span>
                            <span>{{ $teks }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <div class="jawaban-row">
                        Jawaban: {{ strtoupper($soal->jawaban_pg) }}
                    </div>
                    @endif

                    @if($soal->gambar)
                    <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar Soal" class="soal-gambar">
                    @endif
                </div>

                <div class="soal-card-footer">
                    {{-- 🔥 PERBAIKAN: HANYA CEK `is_default` PADA SOAL, ABAIKAN TES --}}
                    @php $isDefaultSoal = isset($soal->is_default) && $soal->is_default; @endphp

                    <button type="button" class="btn-edit" onclick="confirmBeforeEdit(
        {{ $soal->id }},
        `{{ addslashes($soal->pertanyaan) }}`,
        `{{ $soal->tipe }}`,
        `{{ addslashes($soal->opsi_a ?? '') }}`,
        `{{ addslashes($soal->opsi_b ?? '') }}`,
        `{{ addslashes($soal->opsi_c ?? '') }}`,
        `{{ addslashes($soal->opsi_d ?? '') }}`,
        `{{ addslashes($soal->jawaban_pg ?? '') }}`,
        `{{ addslashes($soal->jawaban_esai ?? '') }}`
    )">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M11.5 2.5l2 2L5 13H3v-2L11.5 2.5z" />
                        </svg>
                        Edit
                    </button>

                    @if($isDefaultSoal)
                    <button type="button" class="btn-delete" disabled style="opacity:0.5;cursor:not-allowed;"
                        title="Soal default sistem tidak dapat dihapus">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M2.5 4.5h11M6 4.5V3h4v1.5M6.5 7v5M9.5 7v5M3.5 4.5l.8 8.5a1 1 0 001 .9h5.4a1 1 0 001-.9l.8-8.5" />
                        </svg>
                        Default
                    </button>
                    @else
                    <button type="button" class="btn-delete"
                        onclick="showDeleteModal({{ $soal->id }}, `{{ addslashes($soal->pertanyaan) }}`)">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M2.5 4.5h11M6 4.5V3h4v1.5M6.5 7v5M9.5 7v5M3.5 4.5l.8 8.5a1 1 0 001 .9h5.4a1 1 0 001-.9l.8-8.5" />
                        </svg>
                        Hapus
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p>Tidak ada soal untuk tes ini.</p>
            </div>
            @endforelse
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p>Tidak ada soal untuk materi ini.</p>
            </div>
            @endforelse
        </div>

    </main>

    <!-- =============================================
         MODAL KONFIRMASI EDIT
    ============================================= -->
    <div id="confirmEditModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header amber">
                <h2>Edit Soal Ini?</h2>
                <button class="modal-close-btn" onclick="hideConfirmEditModal()" aria-label="Tutup">
                    <span style="font-size:20px; line-height:1;">×</span>
                </button>
            </div>

            <div class="modal-body">
                <p style="margin:0 0 4px;font-size:13.5px;color:var(--gray-700);">
                    Kamu akan mengedit soal berikut:
                </p>
                <div class="delete-question-preview" id="confirmEditPreview" style="border-left-color: var(--amber);">
                </div>
                <p style="margin:10px 0 0;font-size:12.5px;color:var(--gray-500);">
                    Pastikan ini soal yang ingin kamu ubah sebelum melanjutkan.
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="hideConfirmEditModal()">Batal</button>
                <button type="button" class="btn-save" onclick="proceedToEdit()">Lanjutkan Edit</button>
            </div>
        </div>
    </div>

    <!-- =============================================
         MODAL CREATE / EDIT (UNIFIED) - HANYA PG
    ============================================= -->
    <div id="soalModal" class="modal-overlay">
        <div class="modal-box wide">
            <div class="modal-header amber">
                <h2 id="modalTitle">Tambah Soal Tes</h2>
                <button class="modal-close-btn" onclick="hideModal()" aria-label="Tutup">
                    <span style="font-size:20px; line-height:1;">×</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="soalForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="formMethod" name="_method" value="">

                    {{-- 🔥 TAMBAHKAN INI AGAR VALIDASI LOLOS --}}
                    <input type="hidden" name="materi_urutan" value="{{ $urutan }}">

                    <!-- Tipe soal: hanya PG -->
                    <input type="hidden" name="tipe" value="pg">

                    <div class="form-group">
                        <label>Pertanyaan</label>
                        <textarea id="formPertanyaan" name="pertanyaan" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*">
                    </div>

                    <div id="formPgSection">
                        @foreach(['A','B','C','D'] as $h)
                        <div class="form-group">
                            <label>Opsi {{ $h }}</label>
                            <input type="text" id="formOpsi{{ $h }}" name="opsi_{{ strtolower($h) }}">
                        </div>
                        @endforeach
                        <div class="form-group">
                            <label>Jawaban Benar</label>
                            <select id="formJawabanPg" name="jawaban_pg">
                                @foreach(['A','B','C','D'] as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="hideModal()">Batal</button>
                <button type="button" class="btn-save" onclick="submitForm()">Simpan</button>
            </div>
        </div>
    </div>

    <!-- =============================================
         MODAL DELETE
    ============================================= -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header red">
                <h2>Konfirmasi Hapus Soal</h2>
                <button class="modal-close-btn" onclick="hideDeleteModal()" aria-label="Tutup">
                    <span style="font-size:20px; line-height:1;">×</span>
                </button>
            </div>

            <div class="modal-body">
                <p style="margin:0 0 4px;font-size:13.5px;color:var(--gray-700);">
                    Soal berikut akan dihapus secara permanen:
                </p>
                <div class="delete-question-preview" id="questionPreview"></div>
                <div class="delete-warning">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" style="width:18px;height:18px;flex-shrink:0;">
                        <path d="M8 1.5L14.5 13H1.5L8 1.5z" />
                        <path d="M8 6v3.5M8 11v.5" />
                    </svg>
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="hideDeleteModal()">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-confirm-delete">Hapus Soal</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ============================================================
        // KONFIRMASI EDIT
        // ============================================================
        let pendingEditArgs = null;

        function confirmBeforeEdit(id, pertanyaan, tipe, a, b, c, d, jwPg, jwEsai) {
            pendingEditArgs = [id, pertanyaan, tipe, a, b, c, d, jwPg, jwEsai];
            document.getElementById('confirmEditPreview').textContent = pertanyaan;
            document.getElementById('confirmEditModal').classList.add('active');
        }

        function hideConfirmEditModal() {
            document.getElementById('confirmEditModal').classList.remove('active');
        }

        function proceedToEdit() {
            if (!pendingEditArgs) return;
            const args = pendingEditArgs;
            pendingEditArgs = null;
            hideConfirmEditModal();
            showEditModal(...args);
        }

        // ============================================================
        // SHOW CREATE MODAL
        // ============================================================
        function showCreateModal() {
            document.getElementById('soalForm').reset();
            document.getElementById('formPertanyaan').value = '';
            document.getElementById('formOpsiA').value = '';
            document.getElementById('formOpsiB').value = '';
            document.getElementById('formOpsiC').value = '';
            document.getElementById('formOpsiD').value = '';
            document.getElementById('formJawabanPg').value = 'A';

            document.getElementById('soalForm').action = '/guru/tes/soal';
            document.getElementById('formMethod').value = '';
            document.getElementById('modalTitle').textContent = 'Tambah Soal Tes';

            document.getElementById('formPgSection').style.display = 'block';

            document.getElementById('soalModal').classList.add('active');
        }

        // ============================================================
        // SHOW EDIT MODAL
        // ============================================================
        function showEditModal(id, pertanyaan, tipe, a, b, c, d, jwPg, jwEsai) {
            document.getElementById('formPertanyaan').value = pertanyaan;
            document.getElementById('formOpsiA').value = a || '';
            document.getElementById('formOpsiB').value = b || '';
            document.getElementById('formOpsiC').value = c || '';
            document.getElementById('formOpsiD').value = d || '';
            document.getElementById('formJawabanPg').value = jwPg || 'A';

            document.getElementById('soalForm').action = '/guru/tes/soal/' + id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('modalTitle').textContent = 'Edit Soal Tes';

            document.getElementById('formPgSection').style.display = 'block';

            document.getElementById('soalModal').classList.add('active');
        }

        // ============================================================
        // SUBMIT & HIDE MODAL
        // ============================================================
        function submitForm() {
            document.getElementById('soalForm').submit();
        }

        function hideModal() {
            document.getElementById('soalModal').classList.remove('active');
        }

        // ============================================================
        // DELETE MODAL
        // ============================================================
        function showDeleteModal(id, pertanyaan) {
            document.getElementById('questionPreview').textContent = pertanyaan;
            document.getElementById('deleteForm').action = '/guru/tes/soal/' + id;
            document.getElementById('deleteModal').classList.add('active');
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }

        // ============================================================
        // CLOSE ON OVERLAY & ESCAPE
        // ============================================================
        document.querySelectorAll('.modal-overlay').forEach(el => {
            el.addEventListener('click', e => {
                if (e.target === el) {
                    el.classList.remove('active');
                }
            });
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                hideConfirmEditModal();
                hideModal();
                hideDeleteModal();
            }
        });

        // ============================================================
        // MOBILE HAMBURGER
        // ============================================================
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
</body>
</html>
