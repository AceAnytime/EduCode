<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Materi – EduCode</title>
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

    /* Breadcrumb */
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

    /* Back / nav buttons */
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

    /* Mobile hamburger */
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

    /* Stat badge di hero */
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
       TOOLBAR (section label + add button)
    ============================================= */
    .toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .section-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--gray-500);
        margin: 0;
    }

    /* Add button */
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
       MATERI GRID
    ============================================= */
    .materi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }

    /* =============================================
       MATERI CARD
    ============================================= */
    .materi-card {
        background: #fff;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 0;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: box-shadow .2s, transform .2s, border-color .2s;
        display: flex;
        flex-direction: column;
    }

    .materi-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-3px);
        border-color: #c7d2fe;
    }

    /* Colored top accent bar */
    .materi-card-accent {
        height: 4px;
        background: linear-gradient(90deg, var(--indigo) 0%, var(--violet) 100%);
        flex-shrink: 0;
    }

    .materi-card-body {
        padding: 22px 22px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Nomor materi */
    .materi-num-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .materi-num {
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

    /* Count badge */
    .materi-count {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--gray-500);
        background: var(--gray-100);
        border-radius: 20px;
        padding: 3px 10px;
        font-family: var(--font-mono);
    }

    .materi-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--gray-900);
        letter-spacing: -0.3px;
        margin: 0;
    }

    .materi-sub {
        font-size: 13px;
        color: var(--gray-500);
        font-weight: 500;
        margin: 0;
        line-height: 1.4;
    }

    /* Badge kecil materi bawaan */
    .materi-default-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10.5px;
        font-weight: 700;
        color: var(--indigo);
        background: var(--indigo-soft);
        border-radius: 20px;
        padding: 2px 9px;
        margin-top: 2px;
        width: fit-content;
    }

    .materi-default-badge svg {
        width: 10px;
        height: 10px;
        flex-shrink: 0;
    }

    /* Card footer */
    .materi-card-footer {
        padding: 12px 22px 16px;
        border-top: 1px solid var(--gray-100);
        display: flex;
        gap: 8px;
        align-items: center;
    }

    /* Preview button */
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s, border-color .15s, color .15s;
        text-decoration: none;
    }

    .btn-view:hover {
        background: var(--green);
        color: #fff;
        border-color: var(--green);
    }

    .btn-view svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }

    /* Delete button */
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

    .btn-delete:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .btn-delete:disabled:hover {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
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
        color: var(--gray-400, #9ca3af);
    }

    .empty-state p {
        margin: 0 0 18px;
        font-size: 14px;
        font-weight: 500;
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

    .flash-error {
        background: #fef2f2;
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
       MODAL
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
        max-width: 460px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-lg);
        transform: scale(.95) translateY(12px);
        transition: transform .22s ease;
        overflow: hidden;
    }

    .modal-overlay.active .modal-box {
        transform: scale(1) translateY(0);
    }

    .modal-header {
        background: linear-gradient(135deg, var(--red) 0%, #dc2626 100%);
        padding: 20px 24px;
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
    }

    .modal-close-btn {
        background: rgba(255, 255, 255, .2);
        border: none;
        color: #fff;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background .15s;
        flex-shrink: 0;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, .35);
    }

    .modal-close-btn svg {
        width: 14px;
        height: 14px;
    }

    .modal-body {
        padding: 22px 24px;
    }

    .delete-preview {
        background: var(--gray-50);
        border-left: 3px solid var(--red);
        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
        padding: 10px 14px;
        margin: 10px 0;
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
        margin-top: 10px;
    }

    .delete-warning svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .modal-footer {
    display: flex !important;
    flex-direction: row !important; /* 🔥 PASTIKAN HORIZONTAL */
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    border-top: 1px solid var(--gray-200);
    background: var(--gray-50);
    flex-wrap: wrap;
}

.modal-footer .btn-cancel,
.modal-footer .btn-confirm-delete {
    padding: 10px 24px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    min-width: 100px;
    text-align: center;
    white-space: nowrap;
    flex-shrink: 0;
}

/* Hanya di HP tombol vertikal */
@media (max-width: 480px) {
    .modal-footer {
        flex-direction: column !important;
        gap: 8px;
    }
    .modal-footer .btn-cancel,
    .modal-footer .btn-confirm-delete {
        width: 100% !important;
        min-width: unset;
        padding: 12px;
        font-size: 14px;
        justify-content: center;
    }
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
        font-family: var(--font);
    }

    .btn-cancel:hover {
        background: var(--gray-100);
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
        font-family: var(--font);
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
        }

        .page-header-text h1 {
            font-size: 1.55rem;
        }

        .materi-grid {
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
    }

    @media (max-width: 480px) {
        .topnav-right .nav-back-link {
            padding: 6px 10px;
        }
    }

    /* Edit button */
    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, border-color .15s, color .15s;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: var(--amber);
        color: #fff;
        border-color: var(--amber);
    }

    .btn-edit svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }

    /* =============================================
   FIX: MATERI CARD FOOTER (DESKTOP)
============================================= */
.materi-card-footer {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    justify-content: flex-start; /* biar rata kiri */
    padding: 12px 22px 16px;
    border-top: 1px solid var(--gray-100);
}

/* Semua tombol di footer */
.materi-card-footer .btn-view,
.materi-card-footer .btn-edit,
.materi-card-footer .btn-delete {
    flex: 0 1 0; /* jangan memaksa lebar sama, tapi bisa mengecil */
    min-width: 75px; /* ukuran minimal agar proporsional */
    padding: 6px 14px;
    font-size: 12.5px;
    border-radius: 20px;
    text-align: center;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

/* Supaya tombol hapus yang disabled tetap rapi */
.materi-card-footer .btn-delete:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #f3f4f6 !important;
    color: #9ca3af !important;
    border-color: #e5e7eb !important;
}

.materi-card-footer .btn-delete:disabled:hover {
    background: #f3f4f6 !important;
    color: #9ca3af !important;
    border-color: #e5e7eb !important;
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

        <!-- Breadcrumb (desktop) -->
        <div class="topnav-breadcrumb">
            <a href="/guru/dashboard">Dashboard</a>
            <span class="bc-sep">›</span>
            <span class="bc-current">Manajemen Materi</span>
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
                <h1>Manajemen Materi</h1>
                <p>Tambah, edit, dan kelola materi pembelajaran C++</p>
            </div>
            <div class="page-header-stat">
                <div class="hs-num">{{ $materi->groupBy('urutan')->count() ?? 0 }}</div>
                <div class="hs-label">Total Materi</div>
            </div>
        </div>

        <!-- Flash -->
        @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="flash-error">{{ session('error') }}</div>
        @endif

        <!-- Toolbar -->
        <div class="toolbar">
            <p class="section-label">Daftar Materi</p>
        </div>

        <!-- Grid -->
        <div class="materi-grid">
            @forelse($materi->groupBy('urutan') as $urutan => $materiGroup)
            @php
            $firstMateri = $materiGroup->first();
            $hanyaDefault = $materiGroup->every(fn($m) => $m->is_default);
            @endphp
            <div class="materi-card">
                <div class="materi-card-accent"></div>
                <div class="materi-card-body">
                    <div class="materi-num-row">
                        <div class="materi-num">{{ $urutan }}</div>
                        <span class="materi-count">{{ $materiGroup->count() }} konten</span>
                    </div>
                    <p class="materi-title">Materi {{ $urutan }}</p>
                    <p class="materi-sub">{{ $firstMateri->judul ?? 'Klik Preview untuk melihat isi materi' }}</p>
                    @if($hanyaDefault)
                    <span class="materi-default-badge">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M2 8a6 6 0 1112 0 6 6 0 01-12 0z" />
                            <path d="M8 5v3l2 1.5" />
                        </svg>
                        Materi Bawaan
                    </span>
                    @endif
                </div>
                <div class="materi-card-footer">
                    <!-- PREVIEW -->
                    <a href="{{ route('guru.materi.preview', $firstMateri->id) }}" class="btn-view">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                            <circle cx="8" cy="8" r="2" />
                        </svg>
                        Preview
                    </a>

                    <!-- EDIT -->
                    <a href="{{ route('guru.materi.edit', $firstMateri->id) }}" class="btn-edit">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M11.5 2.5l2 2L5 13H3v-2L11.5 2.5z" />
                        </svg>
                        Edit
                    </a>

                    <!-- HAPUS -->
                    <button type="button" class="btn-delete" onclick="showDeleteModal({{ $urutan }})"
                        {{ $hanyaDefault ? 'disabled title="Materi bawaan tidak bisa dihapus"' : '' }}>
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M2.5 4.5h11M6 4.5V3h4v1.5M6.5 7v5M9.5 7v5M3.5 4.5l.8 8.5a1 1 0 001 .9h5.4a1 1 0 001-.9l.8-8.5" />
                        </svg>
                        Hapus
                    </button>
                </div>
            </div>

            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path
                            d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <p>Belum ada materi yang dibuat.</p>
                <a href="/guru/materi/create" class="btn-add" style="display:inline-flex;">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M8 2v12M2 8h12" />
                    </svg>
                    Buat Materi Pertama
                </a>
            </div>
            @endforelse
        </div>

    </main>

    <!-- =============================================
     MODAL DELETE
============================================= -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Konfirmasi Hapus Materi</h2>
                <button class="modal-close-btn" onclick="hideDeleteModal()" aria-label="Tutup">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                        <path d="M3 3l10 10M13 3L3 13" />
                    </svg>
                    <span style="font-size:16px;font-weight:700;line-height:1;">✕</span>
                </button>
            </div>
            <div class="modal-body">
                <p style="margin:0 0 6px;font-size:13.5px;color:var(--gray-700);">
                    Materi berikut akan dihapus secara permanen:
                </p>
                <div class="delete-preview" id="deletePreview"></div>
                <div class="delete-warning">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M8 1.5L14.5 13H1.5L8 1.5z" />
                        <path d="M8 6v3.5M8 11v.5" />
                    </svg>
                    Konten guru dalam materi ini akan ikut terhapus. Konten bawaan (jika ada) tidak akan terhapus.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="hideDeleteModal()">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-confirm-delete">Hapus Materi</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function showDeleteModal(urutan) {
        document.getElementById('deletePreview').textContent = 'Materi ' + urutan;
        document.getElementById('deleteForm').action = '/guru/materi/urutan/' + urutan;
        document.getElementById('deleteModal').classList.add('active');
    }

    function hideDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    document.querySelectorAll('.modal-overlay').forEach(el => {
        el.addEventListener('click', e => {
            if (e.target === el) el.classList.remove('active');
        });
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') hideDeleteModal();
    });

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
