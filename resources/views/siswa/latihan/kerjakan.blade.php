<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengerjakan Latihan – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
    :root {
        --primary: #10b981;
        --primary-light: #d1fae5;
        --primary-mid: #34d399;
        --primary-dark: #059669;
        --primary-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);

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
        --r-md: 12px;
        --r-lg: 18px;
        --r-xl: 24px;
        --r-full: 999px;
        --shadow-sm: 0 2px 8px rgba(16, 185, 129, .08);
        --shadow-md: 0 6px 24px rgba(16, 185, 129, .12);
        --font: 'Nunito', sans-serif;
        --mono: 'JetBrains Mono', monospace;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: var(--font);
        background: var(--base);
        color: var(--ink);
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        padding-bottom: 40px;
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
        height: 60px;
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
        background: var(--primary-gradient);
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
        color: var(--primary);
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
        color: var(--primary);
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
        cursor: pointer;
        text-decoration: none;
        font-family: inherit;
    }

    .nav-back:hover {
        background: var(--primary-light);
        border-color: #a7f3d0;
        color: var(--primary);
    }

    .nav-back svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .tabswitch-badge {
        position: fixed;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 500;
        background: var(--surface);
        border: 1.5px solid var(--amber);
        color: var(--amber);
        border-radius: var(--r-full);
        padding: 7px 16px;
        display: none;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow: var(--shadow-md);
        animation: slideDown 0.3s ease;
    }

    .tabswitch-badge.show {
        display: flex;
    }

    .tabswitch-badge i {
        font-size: 15px;
    }

    .tabswitch-badge .ts-count {
        background: var(--amber);
        color: #fff;
        border-radius: var(--r-full);
        min-width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-family: var(--mono);
    }

    .tes-wrap {
        max-width: 900px;
        margin: 0 auto;
        padding: 16px 24px 80px;
    }

    .tes-header {
        background: var(--primary-gradient);
        border-radius: var(--r-xl);
        padding: 22px 24px;
        margin-bottom: 14px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .tes-header::before {
        content: '';
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        top: -60px;
        right: -40px;
        background: rgba(255, 255, 255, .06);
        pointer-events: none;
    }

    .th-inner {
        position: relative;
        z-index: 1;
    }

    .th-eyebrow {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        opacity: .65;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .th-eyebrow::before {
        content: '';
        width: 16px;
        height: 2px;
        background: rgba(255, 255, 255, .7);
        border-radius: 1px;
    }

    .th-title {
        font-size: 1.25rem;
        font-weight: 900;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .th-title .badge-latihan {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        background: rgba(255, 255, 255, .2);
        padding: 2px 12px;
        border-radius: var(--r-full);
        margin-left: 8px;
        vertical-align: middle;
        letter-spacing: 0.5px;
    }

    .th-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .th-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, .13);
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: var(--r-full);
        padding: 5px 12px;
        font-size: 11.5px;
        font-weight: 700;
        backdrop-filter: blur(4px);
    }

    .th-pill i {
        font-size: 14px;
        opacity: .85;
    }

    /* ============================================
       PROGRESS BAR - FLOATING
       ============================================ */
    .progress-top {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 12px 16px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .progress-float {
        position: fixed;
        top: 72px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--surface);
        border: 1.5px solid var(--primary-mid);
        border-radius: var(--r-full);
        padding: 6px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 20px rgba(16, 185, 129, .15);
        z-index: 100;
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
        pointer-events: none;
        font-size: 13px;
    }

    .progress-float.show {
        opacity: 1;
        pointer-events: auto;
    }

    .progress-float .pt-label {
        font-size: 11px;
        color: var(--ink-3);
        font-weight: 700;
    }

    .progress-float .pt-count {
        font-size: 11px;
        font-weight: 800;
        color: var(--ink-2);
        font-family: var(--mono);
        min-width: 30px;
    }

    .progress-float .pt-track {
        width: 100px;
        height: 5px;
        border-radius: var(--r-full);
        background: var(--line);
        overflow: hidden;
    }

    .progress-float .pt-fill {
        height: 100%;
        border-radius: var(--r-full);
        background: var(--primary-gradient);
        width: 0%;
        transition: width .3s;
    }

    .pt-label {
        font-size: 12px;
        color: var(--ink-3);
        font-weight: 700;
        flex-shrink: 0;
    }

    .pt-track {
        flex: 1;
        height: 7px;
        border-radius: var(--r-full);
        background: var(--line);
        overflow: hidden;
    }

    .pt-fill {
        height: 100%;
        border-radius: var(--r-full);
        background: var(--primary-gradient);
        width: 0%;
        transition: width .3s;
        position: relative;
        overflow: hidden;
    }

    .pt-fill::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .35), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        from {
            transform: translateX(-100%)
        }

        to {
            transform: translateX(100%)
        }
    }

    .pt-count {
        font-size: 12px;
        font-weight: 800;
        color: var(--ink-2);
        font-family: var(--mono);
        flex-shrink: 0;
        min-width: 42px;
        text-align: right;
    }

    /* ============================================
       TIMER BAR
       ============================================ */
    .timer-bar {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 10px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .tb-left {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        color: var(--ink-3);
        font-weight: 700;
    }

    .tb-left i {
        font-size: 17px;
        color: var(--primary);
    }

    .tb-time {
        font-size: 1.2rem;
        font-weight: 900;
        color: var(--ink);
        font-family: var(--mono);
        letter-spacing: .5px;
        transition: color .2s;
    }

    .tb-time.warn {
        color: var(--red);
        animation: timerPulse 1s infinite;
    }

    @keyframes timerPulse {

        0%,
        100% {
            opacity: 1
        }

        50% {
            opacity: .5
        }
    }

    .tb-auto {
        font-size: 11px;
        color: var(--ink-3);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .tb-auto i {
        font-size: 13px;
        color: var(--primary);
    }

    /* ============================================
       FLOATING TIMER
       ============================================ */
    .timer-float {
        position: fixed;
        top: 80px;
        right: 20px;
        background: var(--primary-gradient);
        color: #fff;
        border-radius: var(--r-full);
        padding: 8px 16px;
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 13.5px;
        font-weight: 900;
        font-family: var(--mono);
        box-shadow: 0 4px 18px rgba(16, 185, 129, .38);
        opacity: 0;
        transform: translateY(-12px) scale(.92);
        transition: opacity .25s ease, transform .25s ease;
        z-index: 400;
        pointer-events: none;
    }

    .timer-float.show {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .timer-float i {
        font-size: 15px;
        opacity: .9;
    }

    .timer-float.warn {
        background: linear-gradient(135deg, var(--red) 0%, #dc2626 100%);
        animation: timerPulse 1s infinite;
    }

    .soal-card {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        overflow: hidden;
        margin-bottom: 12px;
        transition: border-color .2s;
    }

    .soal-card.is-answered {
        border-color: #c7e8da;
    }

    .soal-card-head {
        padding: 12px 16px;
        border-bottom: 1.5px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .soal-num {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--primary);
    }

    .soal-num-badge {
        width: 26px;
        height: 26px;
        border-radius: var(--r-sm);
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: var(--primary-dark);
        font-family: var(--mono);
    }

    .soal-tipe {
        font-size: 11px;
        color: var(--ink-3);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .soal-tipe i {
        font-size: 14px;
    }

    .soal-status-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--line);
        flex-shrink: 0;
        transition: background .2s;
    }

    .soal-status-dot.answered {
        background: var(--primary);
    }

    .soal-card-body {
        padding: 16px;
    }

    .soal-pertanyaan {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--ink);
        margin-bottom: 14px;
    }

    .soal-pertanyaan code {
        background: var(--base);
        padding: 2px 6px;
        border-radius: 5px;
        font-family: var(--mono);
        font-size: 13px;
        color: var(--primary-dark);
    }

    .soal-gambar {
        max-width: 100%;
        height: auto;
        border-radius: var(--r-md);
        margin: 12px 0;
        border: 1.5px solid var(--line);
    }

    .opsi-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .opsi-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 14px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        cursor: pointer;
        transition: border-color .15s, background .15s;
        user-select: none;
    }

    .opsi-item:hover {
        border-color: var(--primary-mid);
        background: var(--primary-light);
    }

    .opsi-item.selected {
        border-color: var(--primary);
        background: var(--primary-light);
    }

    .opsi-item.selected .opsi-key {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .opsi-key {
        width: 28px;
        height: 28px;
        border-radius: var(--r-sm);
        flex-shrink: 0;
        border: 1.5px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        font-weight: 800;
        font-family: var(--mono);
        color: var(--ink-3);
        transition: all .15s;
    }

    .opsi-text {
        font-size: 13.5px;
        line-height: 1.55;
        padding-top: 3px;
        color: var(--ink);
    }

    .opsi-radio {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        pointer-events: none;
    }

    .jawaban-esai {
        width: 100%;
        min-height: 120px;
        padding: 12px 14px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 13.5px;
        color: var(--ink);
        background: var(--surface);
        resize: vertical;
        outline: none;
        transition: border-color .15s;
    }

    .jawaban-esai:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, .10);
    }

    .jawaban-esai::placeholder {
        color: var(--ink-3);
    }

    .toast-alert {
        display: none;
        position: fixed;
        top: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2000;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
        padding: 16px 28px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(245, 158, 11, 0.4);
        font-weight: 700;
        font-size: 14px;
        text-align: center;
        animation: slideDown 0.4s ease;
        max-width: 90%;
        align-items: center;
        gap: 12px;
    }

    .toast-alert.show {
        display: flex;
    }

    .toast-alert .icon {
        font-size: 24px;
    }

    .toast-alert .close-toast {
        background: none;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        opacity: 0.8;
        padding: 0 4px;
    }

    .toast-alert .close-toast:hover {
        opacity: 1;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    .submit-area {
        padding: 8px 0 4px;
        text-align: center;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--primary-gradient);
        color: #fff;
        border: none;
        padding: 13px 36px;
        border-radius: var(--r-full);
        font-size: 14.5px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(16, 185, 129, .32);
        transition: opacity .15s, transform .15s, box-shadow .15s;
    }

    .btn-submit:hover {
        opacity: .92;
        transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(16, 185, 129, .42);
    }

    .btn-submit i {
        font-size: 17px;
    }

    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(26, 26, 46, 0.6);
        backdrop-filter: blur(8px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .modal-backdrop.show {
        display: flex;
    }

    .modal-box {
        background: var(--surface);
        border-radius: 24px;
        width: 100%;
        max-width: 420px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalPop 0.3s cubic-bezier(.34, 1.56, .64, 1);
    }

    @keyframes modalPop {
        from {
            opacity: 0;
            transform: scale(.9) translateY(20px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .modal-head {
        background: var(--primary-gradient);
        padding: 24px;
        color: #fff;
        text-align: center;
    }

    .modal-head .icon {
        font-size: 48px;
        margin-bottom: 8px;
    }

    .modal-head h3 {
        font-size: 18px;
        font-weight: 900;
        margin: 0;
    }

    .modal-body {
        padding: 24px;
        text-align: center;
        background: white;
    }

    .modal-body .main-msg {
        font-size: 15px;
        color: var(--ink);
        font-weight: 700;
        line-height: 1.6;
        margin-bottom: 8px;
    }

    .modal-body .sub-msg {
        font-size: 13.5px;
        color: var(--ink-3);
        font-weight: 500;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .modal-body .progress-box {
        background: #fef3c7;
        border-radius: 12px;
        padding: 12px 16px;
        border-left: 4px solid var(--amber);
    }

    .modal-body .progress-box p {
        font-size: 13px;
        color: #92400e;
        font-weight: 600;
        margin: 0;
    }

    .modal-foot {
        padding: 16px 24px 24px;
        border-top: 1.5px solid var(--line);
        display: flex;
        gap: 12px;
        justify-content: center;
        background: white;
        border-radius: 0 0 24px 24px;
    }

    .modal-foot .btn-cancel {
        flex: 1;
        padding: 12px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        border: 1.5px solid var(--line);
        background: none;
        color: var(--ink-3);
        cursor: pointer;
        transition: all .15s;
    }

    .modal-foot .btn-cancel:hover {
        background: var(--base);
    }

    .modal-foot .btn-confirm {
        flex: 1;
        padding: 12px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        border: none;
        background: var(--primary-gradient);
        color: #fff;
        cursor: pointer;
        transition: all .15s;
    }

    .modal-foot .btn-confirm:hover {
        opacity: .9;
        transform: translateY(-1px);
    }

    .modal-foot .btn-danger {
        flex: 1;
        padding: 12px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        border: none;
        background: linear-gradient(135deg, var(--red) 0%, #dc2626 100%);
        color: #fff;
        cursor: pointer;
        transition: all .15s;
    }

    .modal-foot .btn-danger:hover {
        opacity: .9;
        transform: translateY(-1px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .topnav {
            padding: 0 12px;
            gap: 8px;
            height: 54px;
        }

        .brand {
            font-size: 15px;
        }

        .brand-mark {
            width: 28px;
            height: 28px;
            font-size: 8px;
        }

        .topnav-breadcrumb {
            font-size: 11px;
            margin-left: 8px;
        }

        .topnav-breadcrumb .sep {
            font-size: 12px;
        }

        .nav-back {
            font-size: 11px;
            padding: 4px 10px;
        }

        .nav-back span {
            display: none;
        }

        .nav-back svg {
            width: 18px;
            height: 18px;
        }

        .tes-wrap {
            padding: 12px 12px 60px;
        }

        .tes-header {
            padding: 16px 16px;
            border-radius: var(--r-lg);
        }

        .th-eyebrow {
            font-size: 9px;
        }

        .th-title {
            font-size: 1.05rem;
            margin-bottom: 8px;
        }

        .th-pill {
            font-size: 10px;
            padding: 4px 10px;
        }

        .th-pill i {
            font-size: 12px;
        }

        .progress-top {
            padding: 10px 12px;
            border-radius: var(--r-md);
            gap: 8px;
        }

        .pt-label {
            font-size: 10px;
            display: none;
        }

        .pt-count {
            font-size: 10px;
            min-width: 35px;
        }

        .pt-track {
            height: 5px;
        }

        .timer-bar {
            padding: 8px 12px;
            border-radius: var(--r-md);
            flex-wrap: wrap;
            gap: 4px;
        }

        .tb-left {
            font-size: 11px;
        }

        .tb-left i {
            font-size: 14px;
        }

        .tb-time {
            font-size: 1rem;
        }

        .timer-float {
            top: 70px;
            right: 10px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .progress-float {
            top: 66px;
            padding: 4px 14px;
            font-size: 11px;
        }

        .progress-float .pt-track {
            width: 60px;
        }

        .soal-card {
            border-radius: var(--r-md);
            margin-bottom: 10px;
        }

        .soal-card-head {
            padding: 10px 12px;
            flex-wrap: wrap;
            gap: 4px;
        }

        .soal-num {
            font-size: 11px;
        }

        .soal-num-badge {
            width: 22px;
            height: 22px;
            font-size: 10px;
        }

        .soal-tipe {
            font-size: 10px;
        }

        .soal-tipe i {
            font-size: 12px;
        }

        .soal-status-dot {
            width: 7px;
            height: 7px;
        }

        .soal-card-body {
            padding: 12px;
        }

        .soal-pertanyaan {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .opsi-item {
            padding: 10px 12px;
            gap: 10px;
            border-radius: var(--r-sm);
        }

        .opsi-key {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }

        .opsi-text {
            font-size: 12.5px;
        }

        .jawaban-esai {
            min-height: 80px;
            padding: 10px 12px;
            font-size: 12.5px;
        }

        .btn-submit {
            padding: 11px 24px;
            font-size: 13px;
            width: 100%;
            justify-content: center;
        }

        .btn-submit i {
            font-size: 15px;
        }

        .toast-alert {
            top: 70px;
            padding: 12px 16px;
            font-size: 12px;
            max-width: 95%;
            border-radius: 10px;
        }

        .toast-alert .icon {
            font-size: 18px;
        }

        .modal-box {
            max-width: 95%;
            border-radius: 18px;
        }

        .modal-head {
            padding: 18px;
        }

        .modal-head .icon {
            font-size: 36px;
        }

        .modal-head h3 {
            font-size: 16px;
        }

        .modal-body {
            padding: 18px;
        }

        .modal-body .main-msg {
            font-size: 13.5px;
        }

        .modal-body .sub-msg {
            font-size: 12px;
        }

        .modal-body .progress-box {
            padding: 10px 12px;
        }

        .modal-body .progress-box p {
            font-size: 12px;
        }

        .modal-foot {
            padding: 12px 16px 16px;
            gap: 8px;
            flex-wrap: wrap;
        }

        .modal-foot .btn-cancel,
        .modal-foot .btn-confirm,
        .modal-foot .btn-danger {
            padding: 10px;
            font-size: 12px;
            min-width: 80px;
        }

        .tabswitch-badge {
            top: 10px;
            padding: 5px 12px;
            font-size: 11px;
        }

        .tabswitch-badge .ts-count {
            min-width: 18px;
            height: 18px;
            font-size: 10px;
        }
    }

    @media (max-width: 480px) {
        .topnav {
            height: 48px;
            padding: 0 8px;
        }

        .brand {
            font-size: 13px;
        }

        .brand-mark {
            width: 24px;
            height: 24px;
            font-size: 7px;
        }

        .topnav-breadcrumb {
            font-size: 10px;
        }

        .tes-wrap {
            padding: 8px 8px 50px;
        }

        .tes-header {
            padding: 12px 14px;
        }

        .th-title {
            font-size: 0.95rem;
        }

        .th-pill {
            font-size: 9px;
            padding: 3px 8px;
        }

        .timer-float {
            top: 60px;
            right: 8px;
            padding: 5px 10px;
            font-size: 11px;
        }

        .progress-float {
            top: 58px;
            padding: 3px 10px;
            font-size: 10px;
        }

        .progress-float .pt-track {
            width: 40px;
        }

        .soal-pertanyaan {
            font-size: 12px;
        }

        .opsi-item {
            padding: 8px 10px;
        }

        .opsi-key {
            width: 20px;
            height: 20px;
            font-size: 10px;
        }

        .opsi-text {
            font-size: 11.5px;
        }

        .jawaban-esai {
            min-height: 60px;
            font-size: 11.5px;
        }

        .btn-submit {
            padding: 10px 16px;
            font-size: 12px;
        }
    }
    </style>
</head>

<body>

    <div class="tabswitch-badge" id="tabswitchBadge">
        <i class="ti ti-alert-triangle"></i>
        Pindah tab terdeteksi
        <span class="ts-count" id="tabswitchCount">0</span>
    </div>

    <div id="toastAlert" class="toast-alert">
        <span class="icon"></span>
        <span id="toastMessage">Selesaikan semua soal terlebih dahulu!</span>
        <button class="close-toast" onclick="closeToast()">×</button>
    </div>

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
            <span class="cur">Mengerjakan</span>
        </div>
        <div class="nav-spacer"></div>
        <button type="button" id="btnKembali" onclick="confirmKembali()" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 3L5 8l5 5" />
            </svg>
            <span>Kembali</span>
        </button>
    </nav>

    <!-- FLOATING PROGRESS BAR -->
    <div class="progress-float" id="progressFloat">
        <span class="pt-label">Dijawab</span>
        <div class="pt-track">
            <div class="pt-fill" id="progressFloatFill"></div>
        </div>
        <span class="pt-count" id="progressFloatCount">0 / 0</span>
    </div>

    <!-- FLOATING TIMER -->
    <div class="timer-float" id="timerFloat">
        <i class="ti ti-clock"></i>
        <span id="timerFloatText">60:00</span>
    </div>

    <div class="tes-wrap" data-total-soal="{{ $soalTerurut->count() }}">
        @php
        $soalList = $soalTerurut;
        $totalSoal = $soalList->count();
        $soalPg = $soalList->filter(fn($item) => $item->tipe === 'pg');
        $soalEsai = $soalList->filter(fn($item) => $item->tipe === 'esai');
        $nomor = 1;
        @endphp

        <div class="tes-header">
            <div class="th-inner">
                <div class="th-eyebrow">Siswa · EduCode</div>
                <div class="th-title">
                    Latihan Materi {{ $tes->materi_urutan }}
                    <span class="badge-latihan">LATIHAN</span>
                </div>
                <div class="th-meta">
                    <span class="th-pill"><i class="ti ti-file-description"></i>{{ $totalSoal }} soal</span>
                    <span class="th-pill"><i class="ti ti-clock"></i>60 menit</span>
                    <span class="th-pill"><i class="ti ti-star"></i>Target ≥ 70%</span>
                </div>
            </div>
        </div>

        <!-- PROGRESS BAR -->
        <div class="progress-top" id="progressTop">
            <span class="pt-label">Dijawab</span>
            <div class="pt-track">
                <div class="pt-fill" id="progressFill"></div>
            </div>
            <span class="pt-count" id="progressCount">0 / {{ $totalSoal }}</span>
        </div>

        <div class="timer-bar" id="timerBar">
            <div class="tb-left"><i class="ti ti-clock"></i>Waktu tersisa</div>
            <div class="tb-time" id="timer">60:00</div>
            <div class="tb-auto">
                <i class="ti ti-refresh"></i>
                Auto-submit
            </div>
        </div>

        <form method="POST" action="{{ route('siswa.latihan.submit') }}" id="tesForm">
            @csrf
            <input type="hidden" name="soal_ids" value="{{ $soalTerurut->pluck('id')->join(',') }}">
            <input type="hidden" name="tes_id" value="{{ $tes->id }}">

            @if($soalPg->count() > 0)
            <div style="margin-bottom:12px;">
                <p
                    style="font-size:12px;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:1px;padding:8px 0;">
                    A. Pilihan Ganda ({{ $soalPg->count() }} soal)
                </p>
            </div>

            @foreach($soalPg as $soal)
            @php $no = $nomor++; @endphp
            <div class="soal-card" id="soal-{{ $soal->id }}">
                <div class="soal-card-head">
                    <div class="soal-num">
                        <div class="soal-num-badge">{{ $no }}</div>
                        Soal {{ $no }}
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="soal-tipe"><i class="ti ti-list"></i>Pilihan Ganda</span>
                        <div class="soal-status-dot" id="status-{{ $soal->id }}"></div>
                    </div>
                </div>
                <div class="soal-card-body">
                    <div class="soal-pertanyaan">{!! nl2br(e($soal->pertanyaan)) !!}</div>
                    @if($soal->gambar)
                    <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar soal" class="soal-gambar">
                    @endif
                    <div class="opsi-list">
                        @foreach(['A','B','C','D'] as $opt)
                        @php $opsiVal = $soal->{'opsi_'.strtolower($opt)}; @endphp
                        @if($opsiVal)
                        <label class="opsi-item" onclick="pilihOpsi(this, '{{ $soal->id }}')">
                            <input type="radio" class="opsi-radio" name="jawaban[{{ $soal->id }}]" value="{{ $opt }}">
                            <div class="opsi-key">{{ $opt }}</div>
                            <div class="opsi-text">{{ $opsiVal }}</div>
                        </label>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
            @endif

            @if($soalEsai->count() > 0)
            <div style="margin:20px 0 12px;">
                <p
                    style="font-size:12px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:1px;padding:8px 0;border-top:2px solid var(--line);padding-top:16px;">
                    B. Esai ({{ $soalEsai->count() }} soal)
                </p>
            </div>

            @foreach($soalEsai as $soal)
            @php $no = $nomor++; @endphp
            <div class="soal-card" id="soal-{{ $soal->id }}">
                <div class="soal-card-head">
                    <div class="soal-num">
                        <div class="soal-num-badge">{{ $no }}</div>
                        Soal {{ $no }}
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="soal-tipe"><i class="ti ti-writing"></i>Esai</span>
                        <div class="soal-status-dot" id="status-{{ $soal->id }}"></div>
                    </div>
                </div>
                <div class="soal-card-body">
                    <div class="soal-pertanyaan">{!! nl2br(e($soal->pertanyaan)) !!}</div>
                    @if($soal->gambar)
                    <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar soal" class="soal-gambar">
                    @endif
                    <textarea class="jawaban-esai" name="jawaban[{{ $soal->id }}]"
                        placeholder="Tulis jawaban kamu di sini..."
                        oninput="isiEsai(this, '{{ $soal->id }}')"></textarea>
                </div>
            </div>
            @endforeach
            @endif

            <div class="submit-area">
                <button type="button" class="btn-submit" onclick="handleSubmit()">
                    <i class="ti ti-send"></i> Kirim Jawaban
                </button>
            </div>
        </form>
    </div>

    <div id="confirmModal" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <div class="icon"></div>
                <h3>Konfirmasi Pengiriman</h3>
            </div>
            <div class="modal-body">
                <p class="main-msg">Pastikan semua jawaban sudah benar sebelum mengirim.</p>
                <p class="sub-msg">Jawaban tidak dapat diubah setelah dikirim.</p>
                <p class="modal-info" id="modalInfo"></p>
            </div>
            <div class="modal-foot">
                <button class="btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-confirm" onclick="submitForm()">Ya, Kirim</button>
            </div>
        </div>
    </div>

    <div id="exitModal" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <div class="icon"></div>
                <h3>Tinggalkan Latihan?</h3>
            </div>
            <div class="modal-body">
                <p class="main-msg" id="exitModalMessage">
                    Kamu sudah menjawab <strong>0</strong> dari <strong>0</strong> soal.
                </p>
                <p class="sub-msg" id="exitModalSubMessage">
                    Yakin ingin kembali? Jawaban yang belum dikirim akan hilang.
                </p>
                <div class="progress-box">
                    <p id="exitModalInfo">Progres saat ini: 0 dari 0 soal terjawab.</p>
                </div>
            </div>
            <div class="modal-foot">
                <button class="btn-cancel" onclick="closeExitModal()">Batal</button>
                <button class="btn-danger" onclick="confirmExit()">Ya, Tinggalkan</button>
            </div>
        </div>
    </div>

    <script>
    window.confirmKembali = function() {
        var done = window.answeredSet ? window.answeredSet.size : 0;
        var total = window.totalSoal || 0;

        if (done > 0) {
            var modal = document.getElementById('exitModal');
            if (modal) {
                document.getElementById('exitModalMessage').innerHTML =
                    'Kamu sudah menjawab <strong>' + done +
                    '</strong> dari <strong>' + total + '</strong> soal.';
                document.getElementById('exitModalSubMessage').textContent =
                    'Yakin ingin kembali? Jawaban yang belum dikirim akan hilang.';
                document.getElementById('exitModalInfo').textContent =
                    'Progres saat ini: ' + done + ' dari ' + total + ' soal terjawab.';
                modal.classList.add('show');
            } else {
                if (confirm('Kamu sudah menjawab ' + done + ' dari ' + total +
                        ' soal. Yakin ingin kembali?')) {
                    window.location.href = '{{ route("siswa.latihan.index") }}';
                }
            }
        } else {
            window.location.href = '{{ route("siswa.latihan.index") }}';
        }
    };

    var wrap = document.querySelector('.tes-wrap');
    var totalSoal = wrap ? parseInt(wrap.dataset.totalSoal) : 0;
    window.totalSoal = totalSoal;

    var answeredSet = new Set();
    window.answeredSet = answeredSet;

    var timeLeft = 60 * 60;
    var timerInterval = null;
    var allowLeave = false;
    var isSubmitting = false;
    var tabSwitchCount = 0;

    // FLOATING TIMER
    var timerBar = document.getElementById('timerBar');
    var timerFloat = document.getElementById('timerFloat');

    if (timerBar && timerFloat) {
        function checkTimerFloat() {
            var rect = timerBar.getBoundingClientRect();
            if (rect.bottom < 0) {
                timerFloat.classList.add('show');
            } else {
                timerFloat.classList.remove('show');
            }
        }
        window.addEventListener('scroll', checkTimerFloat, {
            passive: true
        });
        window.addEventListener('resize', checkTimerFloat);
        checkTimerFloat();
    }

    // FLOATING PROGRESS
    var progressTop = document.getElementById('progressTop');
    var progressFloat = document.getElementById('progressFloat');

    if (progressTop && progressFloat) {
        function checkProgressFloat() {
            var rect = progressTop.getBoundingClientRect();
            if (rect.bottom < 0) {
                progressFloat.classList.add('show');
            } else {
                progressFloat.classList.remove('show');
            }
        }
        window.addEventListener('scroll', checkProgressFloat, {
            passive: true
        });
        window.addEventListener('resize', checkProgressFloat);
        checkProgressFloat();
    }

    function showToast(message) {
        var toast = document.getElementById('toastAlert');
        var msg = document.getElementById('toastMessage');
        msg.textContent = message;
        toast.classList.add('show');
        toast.style.display = 'flex';

        clearTimeout(toast._timer);
        toast._timer = setTimeout(function() {
            closeToast();
        }, 5000);
    }

    function closeToast() {
        var toast = document.getElementById('toastAlert');
        toast.classList.remove('show');
        toast.style.display = 'none';
    }

    var tabswitchBadge = document.getElementById('tabswitchBadge');
    var tabswitchCountEl = document.getElementById('tabswitchCount');

    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'hidden') {
            tabSwitchCount++;
            if (tabswitchCountEl) tabswitchCountEl.textContent = tabSwitchCount;
            if (tabswitchBadge) tabswitchBadge.classList.add('show');
            showToast('Pindah tab terdeteksi! (' + tabSwitchCount + 'x)');
        }
    });

    function handleSubmit() {
        var done = answeredSet.size;

        if (done < totalSoal) {
            var left = totalSoal - done;
            showToast('Masih ada ' + left + ' soal yang belum dijawab! Selesaikan semua soal terlebih dahulu.');
            return;
        }

        showConfirmModal();
    }

    function pilihOpsi(label, soalId) {
        if (!label) return;

        var list = label.closest('.opsi-list');
        if (!list) return;

        var items = list.querySelectorAll('.opsi-item');
        for (var i = 0; i < items.length; i++) {
            items[i].classList.remove('selected');
        }
        label.classList.add('selected');

        var radio = label.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;

        answeredSet.add(soalId);

        var dot = document.getElementById('status-' + soalId);
        if (dot) dot.classList.add('answered');

        var card = document.getElementById('soal-' + soalId);
        if (card) card.classList.add('is-answered');

        updateProgress();

        if (answeredSet.size === totalSoal) {
            closeToast();
        }
    }

    function isiEsai(textarea, soalId) {
        if (!textarea) return;

        var dot = document.getElementById('status-' + soalId);
        var card = document.getElementById('soal-' + soalId);

        if (textarea.value.trim().length > 0) {
            answeredSet.add(soalId);
            if (dot) dot.classList.add('answered');
            if (card) card.classList.add('is-answered');
        } else {
            answeredSet.delete(soalId);
            if (dot) dot.classList.remove('answered');
            if (card) card.classList.remove('is-answered');
        }
        updateProgress();

        if (answeredSet.size === totalSoal) {
            closeToast();
        }
    }

    function updateProgress() {
        var done = answeredSet.size;
        var pct = totalSoal > 0 ? Math.round((done / totalSoal) * 100) : 0;

        var fill = document.getElementById('progressFill');
        var count = document.getElementById('progressCount');
        if (fill) fill.style.width = pct + '%';
        if (count) count.textContent = done + ' / ' + totalSoal;

        var fillFloat = document.getElementById('progressFloatFill');
        var countFloat = document.getElementById('progressFloatCount');
        if (fillFloat) fillFloat.style.width = pct + '%';
        if (countFloat) countFloat.textContent = done + ' / ' + totalSoal;
    }

    var timerElement = document.getElementById('timer');
    var timerFloatText = document.getElementById('timerFloatText');

    function renderTimer() {
        var minutes = Math.floor(timeLeft / 60);
        var seconds = timeLeft % 60;
        var display = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        if (timerElement) timerElement.textContent = display;
        if (timerFloatText) timerFloatText.textContent = display;

        if (timeLeft <= 300) {
            timerElement.classList.add('warn');
            if (timerFloat) timerFloat.classList.add('warn');
        }
    }

    function startTimer() {
        if (timerInterval) return;
        timerInterval = setInterval(function() {
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;
                showToast('Waktu habis! Jawaban akan dikirim otomatis.');
                document.getElementById('tesForm').submit();
                return;
            }
            timeLeft--;
            renderTimer();
        }, 1000);
    }

    renderTimer();
    startTimer();

    function showConfirmModal() {
        var info = document.getElementById('modalInfo');
        info.textContent = 'Semua ' + totalSoal + ' soal sudah dijawab.';
        document.getElementById('confirmModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('confirmModal').classList.remove('show');
    }

    function submitForm() {
        closeModal();
        isSubmitting = true;
        document.getElementById('tesForm').submit();
    }

    function closeExitModal() {
        document.getElementById('exitModal').classList.remove('show');
    }

    function confirmExit() {
        allowLeave = true;
        isSubmitting = true;
        window.location.href = '{{ route("siswa.latihan.index") }}';
    }

    window.addEventListener('beforeunload', function(e) {
        if (isSubmitting || allowLeave === true) {
            return;
        }
        e.preventDefault();
        e.returnValue = '';
        return '';
    });

    document.getElementById('tesForm').addEventListener('submit', function() {
        isSubmitting = true;
        allowLeave = true;
    });

    history.pushState({
        latihanPage: true
    }, '', location.href);

    window.addEventListener('popstate', function(e) {
        if (allowLeave === true || isSubmitting === true) {
            return;
        }

        if (e.state && e.state.latihanPage) {
            history.pushState({
                latihanPage: true
            }, '', location.href);
            confirmKembali();
        }
    });

    document.getElementById('confirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    document.getElementById('exitModal').addEventListener('click', function(e) {
        if (e.target === this) closeExitModal();
    });

    updateProgress();
    </script>

</body>

</html>
