<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('EduCod.png') }}">
    <title>Manajemen Latihan – EduCode</title>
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
            --blue: #3b82f6;
            --amber: #f59e0b;
            --red: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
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
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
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
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mobile-nav-drawer .nav-back-link {
            width: 100%;
            justify-content: center;
            padding: 10px 14px;
            font-size: 14px;
        }

        /* =============================================
           PAGE WRAPPER
        ============================================= */
        .page-wrapper {
            max-width: 960px;
            margin: 0 auto;
            padding: 32px 28px 72px;
        }

        /* =============================================
           PAGE HEADER
        ============================================= */
        .page-header {
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
            border-radius: var(--radius-xl);
            padding: 36px 44px;
            margin-bottom: 28px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            right: -30px;
            top: -50px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
        }

        .page-header::after {
            content: '';
            position: absolute;
            right: 90px;
            bottom: -60px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
        }

        .page-header-text {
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

        .page-header-text h1 {
            margin: 0 0 5px;
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -0.4px;
            line-height: 1.2;
        }

        .page-header-text p {
            margin: 0;
            opacity: .8;
            font-size: 14px;
        }

        .page-header-stat {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: var(--radius-lg);
            padding: 18px 26px;
            text-align: center;
            backdrop-filter: blur(8px);
            flex-shrink: 0;
        }

        .page-header-stat .hs-num {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1;
            font-family: var(--font-mono);
            letter-spacing: -1px;
        }

        .page-header-stat .hs-label {
            font-size: 11px;
            opacity: .75;
            margin-top: 5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* =============================================
           FLASH MESSAGES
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
            animation: slideIn .3s ease;
        }

        .flash-success::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
        }

        .flash-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn .3s ease;
        }

        .flash-error::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--red);
            flex-shrink: 0;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =============================================
           TOOLBAR
        ============================================= */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--gray-500);
            margin: 0;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(79, 70, 229, .25);
            white-space: nowrap;
        }

        .btn-add:hover {
            opacity: .9;
            box-shadow: 0 4px 16px rgba(79, 70, 229, .35);
        }

        .btn-add svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* =============================================
           GRID CARDS
        ============================================= */
        .latihan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
        }

        .latihan-card {
            background: #fff;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all .25s cubic-bezier(.34, 1.56, .64, 1);
            display: flex;
            flex-direction: column;
        }

        .latihan-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-4px) scale(1.005);
            border-color: #c7d2fe;
        }

        .latihan-card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--indigo) 0%, var(--violet) 100%);
            flex-shrink: 0;
            transition: height .2s;
        }

        .latihan-card:hover .latihan-card-accent {
            height: 5px;
        }

        .latihan-card-body {
            padding: 20px 22px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .latihan-num-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .latihan-num {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: var(--indigo-soft);
            color: var(--indigo);
            font-family: var(--font-mono);
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .soal-count {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--gray-500);
            background: var(--gray-100);
            border-radius: 20px;
            padding: 3px 10px;
            font-family: var(--font-mono);
        }

        .latihan-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -0.3px;
            margin: 0;
        }

        .latihan-stats {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .latihan-stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--gray-500);
            font-weight: 500;
        }

        .latihan-stat-item svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .latihan-stat-item strong {
            color: var(--gray-900);
            font-weight: 700;
        }

        /* Badge status */
        .badge-status {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 2px 9px;
            border-radius: 20px;
            margin-top: 2px;
        }

        .badge-status.has-custom {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-status.default-only {
            background: var(--gray-100);
            color: var(--gray-500);
        }

        .latihan-card-footer {
            padding: 12px 22px 16px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }


        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--indigo-soft);
            color: var(--indigo);
            border: 1px solid #c7d2fe;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s, color .15s;
            white-space: nowrap;
        }

        .btn-view:hover {
            background: var(--indigo);
            color: #fff;
            border-color: var(--indigo);
        }

        .btn-view svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s, color .15s;
            white-space: nowrap;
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
            padding: 64px 24px;
            text-align: center;
            color: var(--gray-500);
            box-shadow: var(--shadow-sm);
            grid-column: 1 / -1;
        }

        .empty-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-md);
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }

        .empty-icon svg {
            width: 24px;
            height: 24px;
            color: var(--gray-400);
        }

        .empty-state p {
            margin: 0 0 18px;
            font-size: 14px;
            font-weight: 500;
        }

        .empty-state .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
            color: #fff;
            border: none;
            padding: 9px 20px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(79, 70, 229, .25);
        }

        .empty-state .btn-add:hover {
            opacity: .9;
            box-shadow: 0 4px 16px rgba(79, 70, 229, .35);
        }

        .empty-state .btn-add svg {
            width: 15px;
            height: 15px;
        }

        /* =============================================
           MODAL
        ============================================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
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
            max-width: 440px;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
            transform: scale(.92) translateY(16px);
            transition: transform .3s cubic-bezier(.34, 1.56, .64, 1);
            overflow: hidden;
        }

        .modal-overlay.active .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--red) 0%, #dc2626 100%);
            padding: 18px 24px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .modal-close-btn {
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .15);
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s, transform .15s;
            flex-shrink: 0;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, .3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 22px 24px 16px;
        }

        .modal-body .modal-desc {
            margin: 0 0 4px;
            font-size: 13.5px;
            color: var(--gray-700);
            line-height: 1.6;
        }

        .delete-preview {
            background: var(--gray-50);
            border-left: 4px solid var(--red);
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
            padding: 10px 14px;
            margin: 10px 0 14px;
            font-size: 14px;
            font-weight: 700;
            color: var(--gray-900);
        }

        .delete-warning {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--red);
            margin-top: 6px;
            padding: 8px 12px;
            background: #fef2f2;
            border-radius: var(--radius-sm);
        }

        .delete-warning svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            stroke: var(--red);
        }

        .modal-footer {
            padding: 14px 24px 20px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: var(--gray-50);
            flex-shrink: 0;
        }

        .btn-cancel {
            background: #fff;
            color: var(--gray-700);
            border: 1.5px solid var(--gray-200);
            padding: 9px 20px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
            font-family: var(--font);
        }

        .btn-cancel:hover {
            background: var(--gray-100);
        }

        .btn-confirm-delete {
            background: var(--red);
            color: #fff;
            border: none;
            padding: 9px 22px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            font-family: var(--font);
            box-shadow: 0 2px 8px rgba(239, 68, 68, .25);
        }

        .btn-confirm-delete:hover {
            opacity: .88;
            box-shadow: 0 4px 14px rgba(239, 68, 68, .35);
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

            .nav-hamburger {
                display: block;
            }

            .page-wrapper {
                padding: 20px 16px 60px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px 22px;
            }

            .page-header-stat {
                align-self: flex-start;
                padding: 14px 20px;
            }

            .page-header-text h1 {
                font-size: 1.55rem;
            }

            .latihan-grid {
                grid-template-columns: 1fr;
            }

            .toolbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

            .modal-box {
                max-width: 100%;
                margin: 0 8px;
                border-radius: var(--radius-lg);
            }

            .modal-header {
                padding: 14px 18px;
            }

            .modal-body {
                padding: 18px 18px 12px;
            }

            .modal-footer {
                padding: 12px 18px 16px;
                flex-direction: column-reverse;
            }

            .btn-cancel,
            .btn-confirm-delete {
                width: 100%;
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .topnav-right .nav-back-link {
                padding: 6px 10px;
            }

            .page-header-stat .hs-num {
                font-size: 1.8rem;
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
            <span class="bc-current">Manajemen Latihan</span>
        </div>

        <div class="topnav-spacer"></div>

        <div class="topnav-right">
            <a href="/guru/dashboard" class="nav-back-link">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 3L5 8l5 5" />
                </svg>
                <span class="back-label">Kembali ke Dashboard</span>
            </a>
        </div>

        <button class="nav-hamburger" id="hamburgerBtn" aria-label="Buka menu">
            <span class="hamburger-icon">
                <span></span><span></span><span></span>
            </span>
        </button>
    </nav>

    <!-- Mobile Drawer -->
    <div class="mobile-nav-drawer" id="mobileDrawer">
        <a href="/guru/dashboard" class="nav-back-link">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- =============================================
     MAIN
    ============================================= -->
    <main class="page-wrapper">

        <!-- Hero Header -->
        <div class="page-header">
            <div class="page-header-text">
                <div class="page-eyebrow">Guru</div>
                <h1>Manajemen Latihan</h1>
                <p>Kelola soal latihan per materi untuk siswa</p>
            </div>
            <div class="page-header-stat">
                @php $totalLatihan = collect($latihan ?? [])->count(); @endphp
                <div class="hs-num">{{ $totalLatihan }}</div>
                <div class="hs-label">Total Materi</div>
            </div>
        </div>

        @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="flash-error">{{ session('error') }}</div>
        @endif

        <!-- Toolbar -->
        <div class="toolbar">
            <p class="section-label">Daftar Latihan</p>
        </div>

        <!-- Grid -->
        <div class="latihan-grid">
            @forelse($latihan ?? [] as $materiKe => $latihanGroup)

            @php
            $totalSoal = $latihanGroup->sum(fn($l) => $l->soal->count());
            // Cek apakah ada soal custom (non-default)
            $hasCustom = false;
            foreach ($latihanGroup as $t) {
                foreach ($t->soal as $soal) {
                    if (!isset($soal->is_default) || !$soal->is_default) {
                        $hasCustom = true;
                        break 2;
                    }
                }
            }
            @endphp

            <div class="latihan-card">
                <div class="latihan-card-accent"></div>
                <div class="latihan-card-body">
                    <div class="latihan-num-row">
                        <div class="latihan-num">{{ $materiKe }}</div>
                        <span class="soal-count">{{ $totalSoal }} soal</span>
                    </div>
                    <p class="latihan-title">Materi Ke-{{ $materiKe }}</p>
                    <div class="latihan-stats">
                        <div class="latihan-stat-item">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="2" y="2" width="12" height="12" rx="2" />
                                <path d="M5 8h6M5 5.5h6M5 10.5h4" />
                            </svg>
                            <span><strong>{{ $latihanGroup->count() }}</strong> latihan</span>
                        </div>
                        <div class="latihan-stat-item">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                <circle cx="8" cy="8" r="6.5" />
                                <path d="M8 5v3.5l2.5 1.5" />
                            </svg>
                            <span>Materi ke-<strong>{{ $materiKe }}</strong></span>
                        </div>
                    </div>
                    <div>
                        <span class="badge-status {{ $hasCustom ? 'has-custom' : 'default-only' }}">
                            {{ $hasCustom ? 'Ada soal custom' : 'Hanya Default' }}
                        </span>
                    </div>
                </div>
                <div class="latihan-card-footer">
                    <a href="/guru/latihan/materi/{{ $materiKe }}" class="btn-view">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                            <circle cx="8" cy="8" r="2" />
                        </svg>
                        Lihat Soal
                    </a>
                    <button type="button" class="btn-delete" onclick="showDeleteModal({{ $materiKe }})">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M2.5 4.5h11M6 4.5V3h4v1.5M6.5 7v5M9.5 7v5M3.5 4.5l.8 8.5a1 1 0 001 .9h5.4a1 1 0 001-.9l.8-8.5" />
                        </svg>
                        Hapus Semua
                    </button>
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
                <p>Belum ada latihan yang dibuat.</p>
                <a href="/guru/latihan/create" class="btn-add">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M8 2v12M2 8h12" />
                    </svg>
                    Buat Latihan Pertama
                </a>
            </div>
            @endforelse
        </div>

    </main>

    <!-- =============================================
     MODAL HAPUS
    ============================================= -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Konfirmasi Hapus Latihan</h2>
                <button class="modal-close-btn" onclick="tutupDeleteModal()" aria-label="Tutup">
                    <span style="font-size:22px; line-height:1; font-weight:400;">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="modal-desc">Semua soal latihan pada materi berikut akan dihapus secara permanen:</p>
                <div class="delete-preview" id="deletePreview">Materi Ke-1</div>
                <div class="delete-warning">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M8 1.5L14.5 13H1.5L8 1.5z" />
                        <path d="M8 6v3.5M8 11v.5" />
                    </svg>
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="tutupDeleteModal()">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-confirm-delete">Hapus Semua</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ============================================================
        // DELETE MODAL
        // ============================================================
        function showDeleteModal(materiKe) {
            document.getElementById('deletePreview').textContent = 'Materi Ke-' + materiKe;
            document.getElementById('deleteForm').action = '/guru/latihan/materi/' + materiKe + '/hapus';
            document.getElementById('deleteModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function tutupDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // ============================================================
        // CLOSE ON OVERLAY & ESCAPE
        // ============================================================
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                tutupDeleteModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupDeleteModal();
            }
        });

        // ============================================================
        // MOBILE HAMBURGER
        // ============================================================
        const hamburger = document.getElementById('hamburgerBtn');
        const drawer = document.getElementById('mobileDrawer');

        hamburger.addEventListener('click', function() {
            const open = drawer.classList.toggle('open');
            hamburger.classList.toggle('open', open);
        });

        document.addEventListener('click', function(e) {
            if (!drawer.contains(e.target) && !hamburger.contains(e.target)) {
                drawer.classList.remove('open');
                hamburger.classList.remove('open');
            }
        });
    </script>

</body>

</html>
