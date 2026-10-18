<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pembelajaran – EduCode</title>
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
            transform: translateY(-6px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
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

    .page-header::after {
        content: '';
        position: absolute;
        left: 30%;
        bottom: -50px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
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
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-eyebrow::before {
        content: '';
        width: 16px;
        height: 2px;
        background: rgba(255, 255, 255, .7);
        border-radius: 1px;
    }

    .page-header h1 {
        font-size: 1.7rem;
        font-weight: 900;
        letter-spacing: -0.3px;
        margin-bottom: 5px;
    }

    .page-header p {
        font-size: 14px;
        opacity: .8;
        font-weight: 500;
    }

    /* ============================================
       ALUR BOX (INSTRUKSI VISUAL)
    ============================================ */
    .alur-box {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 16px 20px 18px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }

    .alur-box .alur-head {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 800;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .alur-box .alur-head svg {
        width: 20px;
        height: 20px;
        stroke: var(--blue);
        stroke-width: 2.2;
        flex-shrink: 0;
    }

    .alur-steps {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .alur-step {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink-2);
        background: var(--base);
        padding: 6px 14px 6px 10px;
        border-radius: var(--r-full);
        border: 1.5px solid var(--line);
        transition: all .2s;
    }

    .alur-step .step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--line);
        color: var(--ink-3);
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .alur-step.active {
        border-color: var(--blue);
        background: var(--blue-light);
    }

    .alur-step.active .step-num {
        background: var(--blue);
        color: #fff;
    }

    .alur-step.done {
        border-color: var(--green);
        background: #d1fae5;
    }

    .alur-step.done .step-num {
        background: var(--green);
        color: #fff;
    }

    .alur-step.locked {
        opacity: .5;
        border-color: var(--line);
        background: var(--base);
    }

    .alur-arrow {
        color: var(--line);
        font-size: 18px;
        font-weight: 300;
        flex-shrink: 0;
    }

    .alur-keterangan {
        margin-top: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 14px 24px;
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 600;
        border-top: 1px solid var(--line);
        padding-top: 12px;
    }

    .alur-keterangan .legenda {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .alur-keterangan .legenda .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .dot-blue {
        background: var(--blue);
    }
    .dot-green {
        background: var(--green);
    }
    .dot-gray {
        background: var(--ink-3);
    }

    .progress-banner {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 18px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .progress-bar-wrap {
        flex: 1;
    }

    .progress-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .progress-meta span {
        font-size: 13px;
        font-weight: 700;
        color: var(--ink-2);
    }

    .progress-meta strong {
        font-size: 13px;
        font-weight: 900;
        color: var(--blue);
        font-family: var(--mono);
    }

    .progress-track {
        height: 8px;
        border-radius: var(--r-full);
        background: var(--line);
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: var(--r-full);
        background: linear-gradient(90deg, var(--blue) 0%, var(--purple) 100%);
        transition: width 1s ease;
        position: relative;
        overflow: hidden;
    }

    .progress-fill::after {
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

    .pct-badge {
        background: var(--blue-light);
        color: var(--blue);
        border-radius: var(--r-md);
        padding: 10px 16px;
        font-size: 1.4rem;
        font-weight: 900;
        font-family: var(--mono);
        letter-spacing: -1px;
        flex-shrink: 0;
        text-align: center;
        line-height: 1;
    }

    .pct-badge small {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        opacity: .7;
        font-family: var(--font);
        margin-top: 3px;
    }

    .section-head {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--ink-3);
        margin-bottom: 12px;
    }

    .materi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 12px;
    }

    .materi-card {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        overflow: hidden;
        transition: box-shadow .2s, transform .2s, border-color .2s;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .materi-card.available:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        border-color: #c7d2fe;
    }

    .materi-card.done-card:hover {
        box-shadow: 0 6px 20px rgba(16, 185, 129, .12);
        transform: translateY(-2px);
    }

    .materi-card.locked-card {
        opacity: .6;
        background: var(--base);
    }

    .card-strip {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        border-radius: var(--r-lg) 0 0 var(--r-lg);
    }

    .available .card-strip {
        background: linear-gradient(180deg, var(--blue), var(--purple));
    }

    .done-card .card-strip {
        background: linear-gradient(180deg, var(--green), #059669);
    }

    .locked-card .card-strip {
        background: var(--line);
    }

    .card-body {
        padding: 20px 22px 10px 26px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .card-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .materi-num {
        width: 36px;
        height: 36px;
        border-radius: var(--r-sm);
        font-family: var(--mono);
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .available .materi-num {
        background: var(--blue-light);
        color: var(--blue);
    }

    .done-card .materi-num {
        background: #d1fae5;
        color: #065f46;
    }

    .locked-card .materi-num {
        background: var(--line);
        color: var(--ink-3);
    }

    .card-badge-row {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: var(--r-full);
    }

    .status-pill::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .pill-done {
        background: #d1fae5;
        color: #065f46;
    }

    .pill-done::before {
        background: var(--green);
    }

    .pill-open {
        background: #dbeafe;
        color: #1e40af;
    }

    .pill-open::before {
        background: #3b82f6;
    }

    .pill-locked {
        background: var(--line);
        color: var(--ink-3);
    }

    .pill-locked::before {
        background: var(--ink-3);
    }

    .score-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fef3c7;
        color: #92400e;
        border-radius: var(--r-full);
        padding: 3px 9px;
        font-size: 10.5px;
        font-weight: 800;
    }

    .score-badge svg {
        width: 10px;
        height: 10px;
        flex-shrink: 0;
    }

    .card-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.35;
    }

    .card-meta {
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .card-meta svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    .card-footer {
        padding: 10px 22px 16px 26px;
        border-top: 1px solid var(--line);
        margin-top: 4px;
    }

    .btn-open {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        background: linear-gradient(135deg, var(--green) 0%, #059669 100%);
        color: #fff;
        border: none;
        padding: 10px;
        border-radius: var(--r-md);
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(16, 185, 129, .25);
        transition: opacity .15s, box-shadow .15s;
    }

    .btn-open:hover {
        opacity: .9;
        box-shadow: 0 4px 14px rgba(16, 185, 129, .35);
    }

    .btn-open svg {
        width: 14px;
        height: 14px;
    }

    .btn-review {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        background: var(--blue-light);
        color: var(--blue);
        border: none;
        padding: 10px;
        border-radius: var(--r-md);
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity .15s;
    }

    .btn-review:hover {
        opacity: .85;
    }

    .btn-review svg {
        width: 14px;
        height: 14px;
    }

    .btn-locked {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        background: var(--line);
        color: var(--ink-3);
        border: none;
        padding: 10px;
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 700;
        cursor: not-allowed;
    }

    .btn-locked svg {
        width: 14px;
        height: 14px;
    }

    .unlock-hint {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--amber);
        line-height: 1.4;
    }

    .unlock-hint svg {
        width: 13px;
        height: 13px;
        stroke: var(--amber);
        stroke-width: 2;
        fill: none;
        flex-shrink: 0;
    }

    .empty-state {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: var(--r-lg);
        padding: 56px 24px;
        text-align: center;
        color: var(--ink-3);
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

    .empty-state p {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
    }

    /* ============================================
       POP-UP INSTRUKSI
    ============================================ */
    .popup-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .6);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 10000;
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
        max-width: 480px;
        width: 100%;
        padding: 32px 36px 28px;
        box-shadow: 0 24px 64px rgba(0, 0, 0, .2);
        animation: popIn .4s cubic-bezier(.34, 1.56, .64, 1);
        position: relative;
        border: 1px solid var(--line);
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
        margin-bottom: 10px;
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
        line-height: 1.4;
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
            padding: 16px 12px 56px;
        }

        .page-header {
            border-radius: 20px;
            padding: 22px 20px 24px;
            margin-bottom: 14px;
        }

        .page-header h1 {
            font-size: 1.3rem;
        }

        .page-header>.page-header-inner>p {
            margin-bottom: 14px;
        }

        .progress-banner {
            display: none;
        }

        .ph-progress-inline {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, .12);
            border-radius: 12px;
            padding: 10px 14px;
            margin-top: 14px;
        }

        .ph-pct-inline {
            font-size: 1.35rem;
            font-weight: 900;
            font-family: var(--mono);
            line-height: 1;
            color: #fff;
            flex-shrink: 0;
        }

        .ph-pct-inline small {
            display: block;
            font-size: 9px;
            opacity: .65;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-top: 2px;
            font-family: var(--font);
        }

        .ph-bar-wrap {
            flex: 1;
        }

        .ph-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, .75);
            margin-bottom: 6px;
        }

        .ph-bar-track {
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .2);
            overflow: hidden;
        }

        .ph-bar-fill {
            height: 100%;
            border-radius: 999px;
            background: rgba(255, 255, 255, .85);
            transition: width 1s ease;
        }

        .materi-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .materi-card {
            border-radius: 16px;
        }

        .card-body {
            padding: 14px 16px 10px 20px;
            gap: 8px;
        }

        .card-footer {
            padding: 8px 16px 14px 20px;
        }

        .materi-num {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 15px;
        }

        .card-title {
            font-size: 14.5px;
        }

        .btn-open,
        .btn-review,
        .btn-locked {
            padding: 10px;
            font-size: 13px;
            border-radius: 10px;
        }

        .unlock-hint {
            font-size: 11px;
        }

        .alur-steps {
            gap: 4px;
        }

        .alur-step {
            font-size: 11px;
            padding: 4px 10px 4px 6px;
        }

        .alur-step .step-num {
            width: 18px;
            height: 18px;
            font-size: 9px;
        }

        .alur-arrow {
            font-size: 14px;
        }

        .alur-keterangan {
            font-size: 11px;
            gap: 8px 16px;
        }

        .popup-box {
            padding: 24px 20px 20px;
        }

        .popup-box h2 {
            font-size: 18px;
        }

        .popup-rule {
            font-size: 12px;
            padding: 8px 12px;
        }
    }

    @media (max-width: 400px) {
        .page-header h1 {
            font-size: 1.15rem;
        }

        .brand-name {
            display: none;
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
            <span class="cur">Materi</span>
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

        @php
        $selesai = $user->materi_selesai;
        $total = $materi->count();
        $pct = $total > 0 ? round(($selesai / $total) * 100) : 0;

        $nilaiLulus = app(\App\Models\Tes::class)->pluck('nilai_lulus', 'materi_urutan');

        $nilaiTes = app(\App\Models\HasilTes::class)
        ->where('hasil_tes.user_id', auth()->id())
        ->join('tes', 'tes.id', '=', 'hasil_tes.tes_id')
        ->pluck('hasil_tes.skor', 'tes.materi_urutan');

        // Ambil daftar materi yang sudah selesai (nilai tes >= nilai lulus)
        $materiSelesaiIds = app(\App\Models\HasilTes::class)
        ->where('user_id', auth()->id())
        ->join('tes', 'tes.id', '=', 'hasil_tes.tes_id')
        ->whereRaw('hasil_tes.skor >= tes.nilai_lulus')
        ->pluck('tes.materi_urutan')
        ->toArray();
        @endphp

        <div class="page-header">
            <div class="page-header-inner">
                <div class="page-eyebrow">Siswa</div>
                <h1>Materi Pembelajaran</h1>
                <p>Pilih materi yang ingin kamu pelajari hari ini</p>

                <div class="ph-progress-inline">
                    <div class="ph-pct-inline">
                        {{ $pct }}%
                        <small>Selesai</small>
                    </div>
                    <div class="ph-bar-wrap">
                        <div class="ph-bar-label">
                            <span>Progress Belajar</span>
                            <span>{{ $selesai }} / {{ $total }} materi</span>
                        </div>
                        <div class="ph-bar-track">
                            <div class="ph-bar-fill" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================
        ALUR PEMBELAJARAN (INSTRUKSI VISUAL)
        ============================================ -->
        <div class="alur-box">
            <div class="alur-head">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
                Alur Pembelajaran Bertahap
            </div>
            <div class="alur-steps">
                @foreach($materi as $i => $m)
                    @php
                        $stepStatus = 'locked';
                        // Cek apakah materi ini sudah selesai
                        if (in_array($m->urutan, $materiSelesaiIds)) {
                            $stepStatus = 'done';
                        } else {
                            // Cek apakah terbuka (materi pertama atau tes sebelumnya lulus)
                            if ($m->urutan === 1) {
                                $stepStatus = 'active';
                            } else {
                                $urutanSebelumnya = $m->urutan - 1;
                                $nilaiTesPrev = $nilaiTes->get($urutanSebelumnya, null);
                                $nilaiMinPrev = $nilaiLulus->get($urutanSebelumnya, 70);
                                if ($nilaiTesPrev !== null && $nilaiTesPrev >= $nilaiMinPrev) {
                                    $stepStatus = 'active';
                                }
                            }
                        }
                    @endphp
                    <span class="alur-step {{ $stepStatus }}">
                        <span class="step-num">{{ $i + 1 }}</span>
                        Materi {{ $m->urutan }}
                    </span>
                    @if(!$loop->last)
                        <span class="alur-arrow">→</span>
                    @endif
                @endforeach
            </div>
            <div class="alur-keterangan">
                <span class="legenda">
                    <span class="dot dot-blue"></span>
                    Terbuka (bisa dipelajari)
                </span>
                <span class="legenda">
                    <span class="dot dot-green"></span>
                    Selesai (sudah lulus tes)
                </span>
                <span class="legenda">
                    <span class="dot dot-gray"></span>
                    Terkunci (selesaikan tes sebelumnya)
                </span>
            </div>
        </div>

        <div class="progress-banner">
            <div class="pct-badge">
                {{ $pct }}%
                <small>Selesai</small>
            </div>
            <div class="progress-bar-wrap">
                <div class="progress-meta">
                    <span>Progress Belajar</span>
                    <strong>{{ $selesai }} / {{ $total }} materi</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width:{{ $pct }}%"></div>
                </div>
            </div>
        </div>

        <p class="section-head">Daftar Materi</p>

        @if($materi->count() > 0)
        <div class="materi-grid">
            @foreach($materi as $m)
            @php
            $urutanSebelumnya = $m->urutan - 1;
            $nilaiTesPrev = null;

            if ($urutanSebelumnya > 0) {
            $nilaiTesPrev = $nilaiTes->get($urutanSebelumnya, null);
            }

            $nilaiMinPrev = 70;
            if ($urutanSebelumnya > 0) {
            $nilaiMinPrev = $nilaiLulus->get($urutanSebelumnya, 70);
            }

            if ($m->urutan === 1) {
            $lulusTesPrev = true;
            } else {
            $lulusTesPrev = ($nilaiTesPrev !== null && $nilaiTesPrev >= $nilaiMinPrev);
            }

            // Cek apakah materi ini SUDAH SELESAI (dari daftar materiSelesaiIds)
            $isDone = in_array($m->urutan, $materiSelesaiIds);

            // Cek apakah materi ini TERBUKA (belum selesai TAPI syarat terpenuhi)
            $isOpen = (!$isDone && $lulusTesPrev);

            // Cek apakah materi ini TERKUNCI
            $isLocked = (!$isDone && !$lulusTesPrev);

            $nilaiBadge = null;
            if ($nilaiTes->has($m->urutan)) {
            $nilaiBadge = $nilaiTes->get($m->urutan);
            }
            @endphp

            <div class="materi-card {{ $isDone ? 'done-card' : ($isLocked ? 'locked-card' : 'available') }}">
                <div class="card-strip"></div>

                <div class="card-body">
                    <div class="card-top-row">
                        <div class="materi-num">{{ $m->urutan }}</div>

                        <div class="card-badge-row">
                            @if($isDone)
                            <span class="status-pill pill-done">Selesai</span>
                            @if($nilaiBadge !== null)
                            <span class="score-badge">
                                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M2 6l3 3 5-5" />
                                </svg>
                                Tes: {{ $nilaiBadge }}
                            </span>
                            @endif
                            @elseif($isOpen)
                            <span class="status-pill pill-open">Terbuka</span>
                            @else
                            <span class="status-pill pill-locked">Terkunci</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-title">{{ $m->judul }}</div>

                    <div class="card-meta">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="8" cy="6" r="3" />
                            <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                        </svg>
                        {{ ucfirst($m->gaya_belajar) }}
                    </div>
                </div>

                <div class="card-footer">
                    @if($isDone)
                    <a href="{{ route('siswa.materi.show', $m->urutan) }}" class="btn-review">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                            <circle cx="8" cy="8" r="2" />
                        </svg>
                        Pelajari Lagi
                    </a>
                    @elseif($isOpen)
                    <a href="{{ route('siswa.materi.show', $m->urutan) }}" class="btn-open">
                        <svg viewBox="0 0 16 16" fill="currentColor">
                            <polygon points="4,2 14,8 4,14" />
                        </svg>
                        Buka Materi
                    </a>
                    @else
                    <button class="btn-locked" disabled>
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="7" width="10" height="8" rx="2" />
                            <path d="M5 7V5a3 3 0 016 0v2" />
                        </svg>
                        Terkunci
                    </button>

                    <div class="unlock-hint">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="8" cy="8" r="6" />
                            <path d="M8 5v3M8 11v.5" />
                        </svg>
                        @if($nilaiTesPrev === null)
                        Selesaikan tes Materi {{ $m->urutan - 1 }} terlebih dahulu
                        @else
                        Nilai tes Materi {{ $m->urutan - 1 }} kamu {{ $nilaiTesPrev }}
                        — butuh ≥ {{ $nilaiMinPrev }} untuk membuka materi ini
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @else
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path
                        d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
            <p>Belum ada materi yang tersedia.<br>Silakan hubungi guru untuk informasi lebih lanjut.</p>
        </div>
        @endif

    </main>

    <!-- ============================================
    POP-UP INSTRUKSI (muncul sekali)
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
            <h2>Cara Belajar di Sini</h2>
            <p class="subtitle">
                Ikuti alur bertahap agar kamu bisa membuka semua materi dengan lancar.
            </p>
            <div class="popup-rules">
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4M12 22v-4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M22 12h-4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                        </svg>
                    </span>
                    <span><strong>1. Pelajari materi</strong> — setiap materi terbuka setelah kamu lulus tes sebelumnya.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <span><strong>2. Kerjakan tes</strong> — setelah mempelajari materi, kerjakan tes untuk membuka materi berikutnya.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                    <span><strong>3. Pantau progress</strong> — lihat status setiap materi (terkunci, terbuka, atau selesai) di bagian atas halaman.</span>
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

    (function() {
        var el = document.querySelector('.ph-progress-inline');
        if (!el) return;

        function sync() {
            el.style.display = window.innerWidth <= 640 ? 'flex' : 'none';
        }
        sync();
        window.addEventListener('resize', sync);
    })();

    // ============================================
    // POP-UP INSTRUKSI
    // ============================================
    (function() {
        var popup = document.getElementById('instructionPopup');
        var closeBtn = document.getElementById('closePopup');

        var hasSeen = localStorage.getItem('materi_instruction_seen');

        if (!hasSeen) {
            setTimeout(function() {
                popup.classList.add('show');
            }, 800);
        }

        function closePopup() {
            popup.classList.remove('show');
            localStorage.setItem('materi_instruction_seen', 'true');
        }

        closeBtn.addEventListener('click', closePopup);
        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                closePopup();
            }
        });
    })();
    </script>

</body>

</html>
