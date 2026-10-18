<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>EduCode – Belajar C++</title>
    <link rel="icon" type="image/png" href="{{ asset('Educode.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ============================================
       AUTO DETECT MOBILE — REDIRECT KE AUTH-MOBILE
    ============================================ -->
    <script>
    (function() {
        var isMobile = window.innerWidth <= 768;
        var isMobileUA = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        if (isMobile || isMobileUA) {
            window.location.href = '/auth-mobile';
        }
    })();

    // ============================================
    // AUTO RELOAD SAAT RESIZE — kalo mode berubah
    // ============================================
    (function() {
        var isMobile = window.innerWidth <= 768;
        var currentMode = isMobile ? 'mobile' : 'desktop';
        var storedMode = sessionStorage.getItem('deviceMode');

        if (!storedMode) {
            sessionStorage.setItem('deviceMode', currentMode);
        } else if (storedMode !== currentMode) {
            sessionStorage.setItem('deviceMode', currentMode);
            window.location.reload();
        }

        var resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                var newIsMobile = window.innerWidth <= 768;
                var newMode = newIsMobile ? 'mobile' : 'desktop';
                var oldMode = sessionStorage.getItem('deviceMode');

                if (oldMode && oldMode !== newMode) {
                    sessionStorage.setItem('deviceMode', newMode);
                    window.location.reload();
                }
            }, 300);
        });
    })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    </script>

    <style>
    /* ============================================================
           ROOT
        ============================================================ */
    :root {
        --ink: #0E1120;
        --ink-2: #3D4260;
        --ink-3: #7B82A8;
        --surface: #FFFFFF;
        --base: #F0F1FF;
        --base-2: #E4E6FA;
        --line: #DDDFF5;
        --accent: #5B5FF0;
        --accent-2: #7C6CF0;
        --accent-3: #4348C4;
        --accent-bg: rgba(91, 95, 240, .08);
        --green: #16a34a;
        --red: #e23b3b;
        --code-bg: #0B0E1E;
        --code-bg-2: #131729;
        --code-bg-3: #1A1F38;
        --code-comment: #5A628A;
        --code-kw: #818CF8;
        --code-str: #6EE7B7;
        --code-fn: #67E8F9;
        --code-text: #C7D2FE;
        --code-num: #FCA5A5;
        --r-sm: 10px;
        --r-md: 14px;
        --r-lg: 20px;
        --r-xl: 28px;
        --r-2xl: 36px;
        --r-full: 999px;
        --font: 'Plus Jakarta Sans', sans-serif;
        --mono: 'Fira Code', monospace;
        --shadow-card: 0 20px 60px -12px rgba(14, 17, 32, .14), 0 4px 16px rgba(14, 17, 32, .06);
        --shadow-btn: 0 8px 24px -4px rgba(91, 95, 240, .45);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: var(--font);
        background: var(--base);
        color: var(--ink);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        -webkit-font-smoothing: antialiased;
        background-image:
            radial-gradient(ellipse 70% 55% at 85% -5%, rgba(91, 95, 240, .11) 0%, transparent 60%),
            radial-gradient(ellipse 55% 65% at -5% 105%, rgba(124, 108, 240, .08) 0%, transparent 60%),
            radial-gradient(ellipse 40% 40% at 50% 50%, rgba(91, 95, 240, .03) 0%, transparent 70%);
    }

    /* ============================================================
           WRAPPER
        ============================================================ */
    .landing-wrapper {
        width: 100%;
        max-width: 1100px;
        animation: fadeUp .55s cubic-bezier(.22, 1, .36, 1) both;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(28px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ============================================================
           MAIN CARD
        ============================================================ */
    .landing-card {
        display: flex;
        background: var(--surface);
        border-radius: var(--r-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        border: 1px solid rgba(91, 95, 240, .08);
        min-height: 560px;
        max-height: 88vh;
    }

    /* ============================================================
           LEFT — DARK PANEL
        ============================================================ */
    .brand-panel {
        width: 44%;
        flex-shrink: 0;
        background:
            radial-gradient(circle at 80% 10%, rgba(124, 108, 240, .22), transparent 50%),
            radial-gradient(circle at 10% 90%, rgba(67, 72, 196, .18), transparent 50%),
            linear-gradient(170deg, #0A0D1C 0%, var(--code-bg) 50%, var(--code-bg-2) 100%);
        display: flex;
        flex-direction: column;
        padding: 32px 28px 28px;
        gap: 18px;
        position: relative;
        overflow: hidden;
    }

    .brand-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
        background-size: 28px 28px;
        pointer-events: none;
        mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 40%, transparent 100%);
    }

    .brand-panel::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(91, 95, 240, .15) 0%, transparent 70%);
        top: -60px;
        right: -60px;
        pointer-events: none;
    }

    .brand-top {
        display: flex;
        align-items: center;
        gap: 11px;
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .brand-logo {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, var(--accent-2), var(--accent-3));
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--mono);
        font-weight: 600;
        font-size: 13px;
        color: #fff;
        flex-shrink: 0;
        box-shadow: 0 6px 20px rgba(91, 95, 240, .4), 0 0 0 1px rgba(255, 255, 255, .08) inset;
        letter-spacing: -1px;
    }

    .brand-name-wrap {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .brand-title {
        font-family: var(--font);
        font-size: 17px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
        line-height: 1;
    }

    .brand-title span {
        color: #818CF8;
    }

    .brand-sub {
        font-size: 10px;
        color: rgba(255, 255, 255, .38);
        font-weight: 500;
        margin-top: 2px;
        letter-spacing: .3px;
    }

    /* ============================================================
           EDITOR — UKURAN PROPORSIONAL
        ============================================================ */
    .brand-editor {
        position: relative;
        z-index: 1;
        background: var(--code-bg-3);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: var(--r-md);
        overflow: hidden;
        box-shadow:
            0 20px 40px -12px rgba(0, 0, 0, .5),
            0 0 0 1px rgba(255, 255, 255, .04) inset;
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .editor-chrome {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        background: rgba(255, 255, 255, .025);
        border-bottom: 1px solid rgba(255, 255, 255, .06);
        flex-shrink: 0;
    }

    .chrome-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .editor-tab {
        margin-left: 6px;
        font-family: var(--mono);
        font-size: 9px;
        color: var(--code-comment);
        background: rgba(255, 255, 255, .05);
        padding: 2px 8px;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, .06);
        font-weight: 500;
    }

    .editor-body {
        padding: 10px 12px 12px;
        font-family: var(--mono);
        font-size: 10.5px;
        line-height: 1.7;
        overflow: hidden;
        flex: 1;
        position: relative;
    }

    .code-line {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .ln {
        color: rgba(91, 95, 240, .35);
        font-size: 9px;
        min-width: 14px;
        text-align: right;
        user-select: none;
        flex-shrink: 0;
    }

    .code-content {
        flex: 1;
        white-space: pre;
        font-size: 10.5px;
    }

    .t-com {
        color: var(--code-comment);
    }

    .t-kw {
        color: var(--code-kw);
    }

    .t-fn {
        color: var(--code-fn);
    }

    .t-str {
        color: var(--code-str);
    }

    .t-txt {
        color: var(--code-text);
    }

    .t-num {
        color: var(--code-num);
    }

    .cursor {
        display: inline-block;
        width: 2px;
        height: 1em;
        background: var(--accent);
        vertical-align: text-bottom;
        animation: blink 1.1s step-end infinite;
        border-radius: 1px;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    .code-line {
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .25s, transform .25s;
    }

    .code-line.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ============================================================
           BRAND BOTTOM
        ============================================================ */
    .brand-bottom {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .brand-tagline {
        font-size: 11.5px;
        color: rgba(255, 255, 255, .55);
        font-weight: 500;
        line-height: 1.65;
        margin-bottom: 10px;
    }

    .brand-tagline strong {
        color: rgba(255, 255, 255, .85);
    }

    .brand-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .brand-badge {
        display: flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: var(--r-full);
        padding: 4px 11px;
        font-size: 10px;
        color: rgba(255, 255, 255, .8);
        font-weight: 700;
        letter-spacing: .1px;
        transition: background .2s;
    }

    .brand-badge:hover {
        background: rgba(255, 255, 255, .1);
    }

    .bdot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ============================================================
           RIGHT — CTA PANEL
        ============================================================ */
    .cta-panel {
        flex: 1;
        padding: 36px 40px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 0;
        overflow-y: auto;
        min-width: 0;
    }

    .cta-panel::-webkit-scrollbar {
        width: 3px;
    }

    .cta-panel::-webkit-scrollbar-thumb {
        background: var(--line);
        border-radius: 4px;
    }

    .eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--accent);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .eyebrow::before {
        content: '';
        width: 18px;
        height: 2.5px;
        background: linear-gradient(90deg, var(--accent), var(--accent-2));
        border-radius: 2px;
    }

    .cta-title {
        font-size: 30px;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.8px;
        line-height: 1.12;
        margin-bottom: 10px;
    }

    .cta-title em {
        font-style: normal;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .cta-desc {
        font-size: 13px;
        color: var(--ink-3);
        font-weight: 500;
        line-height: 1.65;
        margin-bottom: 22px;
        max-width: 400px;
    }

    /* ============================================================
           BUTTONS
        ============================================================ */
    .cta-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 26px;
        border: none;
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
        transition: all .18s cubic-bezier(.22, 1, .36, 1);
        position: relative;
        overflow: hidden;
    }

    .btn svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
        flex-shrink: 0;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        box-shadow: var(--shadow-btn);
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, .14) 0%, transparent 50%);
        border-radius: inherit;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px -4px rgba(91, 95, 240, .55);
    }

    .btn-secondary {
        background: var(--base);
        color: var(--ink-2);
        border: 1.5px solid var(--line);
    }

    .btn-secondary:hover {
        background: var(--base-2);
        border-color: rgba(91, 95, 240, .35);
        color: var(--accent);
        transform: translateY(-1px);
    }

    .btn:active {
        transform: scale(.97);
    }

    /* ============================================================
           STATS ROW
        ============================================================ */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 18px;
    }

    .stat-card {
        background: var(--base);
        border-radius: var(--r-md);
        padding: 12px 14px;
        border: 1.5px solid transparent;
        transition: all .2s ease;
        cursor: default;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        opacity: 0;
        transition: opacity .2s;
    }

    .stat-card:hover {
        border-color: rgba(91, 95, 240, .25);
        box-shadow: 0 4px 16px rgba(91, 95, 240, .1);
        transform: translateY(-2px);
    }

    .stat-card:hover::before {
        opacity: .04;
    }

    .stat-card .s-num {
        font-size: 22px;
        font-weight: 800;
        color: var(--accent);
        line-height: 1;
        margin-bottom: 2px;
        letter-spacing: -0.5px;
        position: relative;
    }

    .stat-card .s-lbl {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--ink-3);
        position: relative;
    }

    /* ============================================================
           TOPIC CHIPS
        ============================================================ */
    .topics-label {
        font-size: 10px;
        font-weight: 800;
        color: var(--ink-3);
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
    }

    .chips-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--base);
        border-radius: var(--r-full);
        padding: 5px 13px;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--ink-2);
        border: 1.5px solid var(--line);
        cursor: default;
        transition: all .18s ease;
    }

    .chip:hover {
        border-color: var(--accent);
        background: var(--accent-bg);
        color: var(--accent);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(91, 95, 240, .12);
    }

    .cdot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ============================================================
           AUTH MODAL
        ============================================================ */
    .auth-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(10, 12, 24, .5);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: overlayIn .25s ease;
    }

    .auth-overlay.open {
        display: flex;
    }

    @keyframes overlayIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .auth-modal {
        background: var(--surface);
        border-radius: var(--r-xl);
        max-width: 420px;
        width: 100%;
        max-height: 92vh;
        overflow-y: auto;
        padding: 36px 32px 30px;
        box-shadow: 0 32px 80px -16px rgba(0, 0, 0, .28), 0 0 0 1px rgba(91, 95, 240, .08);
        animation: modalPop .32s cubic-bezier(.34, 1.5, .64, 1);
    }

    .auth-modal::-webkit-scrollbar {
        width: 3px;
    }

    .auth-modal::-webkit-scrollbar-thumb {
        background: var(--line);
        border-radius: 4px;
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

    .auth-modal .modal-accent {
        height: 4px;
        background: linear-gradient(90deg, var(--accent), var(--accent-2));
        border-radius: var(--r-full);
        margin-bottom: 20px;
    }

    .auth-modal .modal-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2px;
    }

    .auth-modal .close-btn {
        background: var(--base);
        border: 1.5px solid var(--line);
        font-size: 16px;
        color: var(--ink-3);
        cursor: pointer;
        line-height: 1;
        padding: 6px 9px;
        border-radius: 9px;
        transition: all .15s;
        flex-shrink: 0;
        margin-top: -2px;
    }

    .auth-modal .close-btn:hover {
        background: #FEE2E2;
        border-color: #FECACA;
        color: var(--red);
    }

    .auth-modal .m-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.4px;
        margin-bottom: 4px;
    }

    .auth-modal .m-sub {
        font-size: 13px;
        color: var(--ink-3);
        font-weight: 500;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .auth-modal .form-group {
        margin-bottom: 14px;
    }

    .auth-modal .form-group label {
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        color: var(--ink-2);
        margin-bottom: 5px;
        letter-spacing: .2px;
    }

    .auth-modal .input-wrap {
        position: relative;
    }

    .auth-modal .input-wrap .ico {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-3);
        pointer-events: none;
        display: flex;
    }

    .auth-modal .input-wrap .ico svg {
        width: 15px;
        height: 15px;
    }

    .auth-modal .input-wrap input {
        width: 100%;
        padding: 11px 38px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 13.5px;
        color: var(--ink);
        background: var(--base);
        outline: none;
        transition: border-color .16s, box-shadow .16s, background .16s;
        -webkit-appearance: none;
    }

    .auth-modal .input-wrap input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 4px rgba(91, 95, 240, .1);
        background: #fff;
    }

    .auth-modal .input-wrap input.err {
        border-color: var(--red) !important;
        box-shadow: 0 0 0 4px rgba(226, 59, 59, .08) !important;
    }

    .auth-modal .input-wrap input.ok {
        border-color: var(--green) !important;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, .08) !important;
    }

    .auth-modal .toggle-pw {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--ink-3);
        padding: 4px;
        display: flex;
        border-radius: 6px;
        transition: color .14s;
    }

    .auth-modal .toggle-pw svg {
        width: 15px;
        height: 15px;
    }

    .auth-modal .toggle-pw:hover {
        color: var(--accent);
    }

    .auth-modal .field-msg {
        display: none;
        font-size: 10.5px;
        font-weight: 700;
        margin-top: 4px;
        padding-left: 2px;
        align-items: center;
        gap: 4px;
    }

    .auth-modal .field-msg.show {
        display: flex;
    }

    .auth-modal .field-msg.err {
        color: var(--red);
    }

    .auth-modal .field-msg.ok {
        color: var(--green);
    }

    .auth-modal .field-msg svg {
        width: 10px;
        height: 10px;
    }

    .auth-modal .btn-submit {
        width: 100%;
        margin-top: 6px;
        padding: 12px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        border: none;
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: var(--shadow-btn);
        transition: filter .16s, transform .16s, box-shadow .16s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        overflow: hidden;
    }

    .auth-modal .btn-submit::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, .14) 0%, transparent 50%);
    }

    .auth-modal .btn-submit svg {
        width: 15px;
        height: 15px;
        position: relative;
    }

    .auth-modal .btn-submit:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 12px 32px -4px rgba(91, 95, 240, .5);
    }

    .auth-modal .btn-submit:active {
        transform: scale(.98);
    }

    .auth-modal .divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 16px 0;
        font-size: 10px;
        font-weight: 700;
        color: var(--ink-3);
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .auth-modal .divider::before,
    .auth-modal .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    .auth-modal .switch-link {
        text-align: center;
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 600;
    }

    .auth-modal .switch-link button {
        background: none;
        border: none;
        color: var(--accent);
        font-weight: 900;
        font-size: 12.5px;
        font-family: var(--font);
        cursor: pointer;
        padding: 0;
        transition: color .14s;
    }

    .auth-modal .switch-link button:hover {
        color: var(--accent-3);
    }

    .auth-modal .forgot-link {
        text-align: right;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        display: block;
        margin-top: -4px;
        margin-bottom: 12px;
        transition: color .14s;
    }

    .auth-modal .forgot-link:hover {
        color: var(--accent-3);
    }

    .strength-wrap {
        display: none;
        margin-top: 6px;
        flex-direction: column;
        gap: 4px;
    }

    .strength-wrap.show {
        display: flex;
    }

    .strength-track {
        height: 4px;
        background: var(--line);
        border-radius: var(--r-full);
        overflow: hidden;
    }

    .strength-fill {
        height: 100%;
        border-radius: var(--r-full);
        transition: width .3s ease, background .3s ease;
        width: 0%;
    }

    .strength-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--ink-3);
    }

    /* ============================================================
           RESPONSIVE — TABLET (≤820px)
        ============================================================ */
    @media (max-width: 820px) {
        body {
            padding: 0;
            align-items: flex-start;
        }

        .landing-wrapper {
            max-width: 100%;
        }

        .landing-card {
            flex-direction: column !important;
            max-height: none;
            border-radius: 0;
            border: none;
            box-shadow: none;
            min-height: 100svh;
        }

        .brand-panel {
            width: 100%;
            padding: 20px 20px 16px;
            gap: 14px;
        }

        .brand-editor {
            min-height: 160px;
            max-height: 190px;
        }

        .editor-body {
            font-size: 10px;
        }

        .cta-panel {
            padding: 24px 20px 28px;
        }

        .cta-title {
            font-size: 26px;
        }

        .stats-row {
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .stat-card .s-num {
            font-size: 19px;
        }

        .auth-overlay {
            align-items: center;
            padding: 20px;
        }

        .auth-modal {
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
            border-radius: var(--r-xl);
            position: relative;
            bottom: auto;
            left: auto;
            right: auto;
            max-height: 92vh;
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
    }

    /* ============================================================
           RESPONSIVE — MOBILE (≤520px)
           LANDING DISEMBUNYIKAN — PAKAI AUTH-MOBILE (tapi JS udah redirect)
        ============================================================ */
    @media (max-width: 520px) {
        .landing-wrapper {
            display: none !important;
        }

        body {
            background: #F0F1FF;
            padding: 0;
        }
    }

    .swal2-popup {
        font-family: var(--font) !important;
        border-radius: 20px !important;
    }

    .swal2-confirm {
        border-radius: 10px !important;
        font-weight: 800 !important;
        font-family: var(--font) !important;
    }
    </style>
</head>

<body>

    <!-- ============================================================
       LANDING
    ============================================================ -->
    <div class="landing-wrapper">
        <div class="landing-card">

            <!-- LEFT DARK PANEL -->
            <div class="brand-panel">

                <div class="brand-top">
                    <div class="brand-logo">{ }</div>
                    <div class="brand-name-wrap">
                        <div class="brand-title">Edu<span>Code</span></div>
                        <div class="brand-sub">C++ Learning Platform</div>
                    </div>
                </div>

                <div class="brand-editor">
                    <div class="editor-chrome">
                        <span class="chrome-dot" style="background:#FF5F57"></span>
                        <span class="chrome-dot" style="background:#FEBC2E"></span>
                        <span class="chrome-dot" style="background:#28C840"></span>
                        <span class="editor-tab">main.cpp</span>
                    </div>
                    <div class="editor-body" id="editorBody">
                        <div class="code-line" id="cl1">
                            <span class="ln">1</span>
                            <span class="code-content t-com">// mulai belajar C++ dengan EduCode</span>
                        </div>
                        <div class="code-line" id="cl2">
                            <span class="ln">2</span>
                            <span class="code-content"><span class="t-kw">#include</span> <span
                                    class="t-fn">&lt;iostream&gt;</span></span>
                        </div>
                        <div class="code-line" id="cl3">
                            <span class="ln">3</span>
                            <span class="code-content"><span class="t-kw">using namespace</span> <span
                                    class="t-txt">std;</span></span>
                        </div>
                        <div class="code-line" id="cl4">
                            <span class="ln">4</span>
                            <span class="code-content"></span>
                        </div>
                        <div class="code-line" id="cl5">
                            <span class="ln">5</span>
                            <span class="code-content"><span class="t-kw">int</span> <span class="t-fn">main</span><span
                                    class="t-txt">() {</span></span>
                        </div>
                        <div class="code-line" id="cl6">
                            <span class="ln">6</span>
                            <span class="code-content"><span class="t-txt"> cout &lt;&lt; </span><span
                                    class="t-str">"Halo, EduCode!"</span><span class="t-txt">;</span></span>
                        </div>
                        <div class="code-line" id="cl7">
                            <span class="ln">7</span>
                            <span class="code-content"><span class="t-kw"> return</span> <span
                                    class="t-num">0</span><span class="t-txt">;</span></span>
                        </div>
                        <div class="code-line" id="cl8">
                            <span class="ln">8</span>
                            <span class="code-content"><span class="t-txt">}</span><span class="cursor"></span></span>
                        </div>
                    </div>
                </div>

                <div class="brand-bottom">
                    <p class="brand-tagline">
                        <strong>Tulis, jalankan, pahami</strong> — belajar C++ langsung dari browser, tanpa install
                        apapun.
                    </p>
                    <div class="brand-badges">
                        <span class="brand-badge"><span class="bdot" style="background:#93C5FD"></span>Materi
                            Terstruktur</span>
                        <span class="brand-badge"><span class="bdot" style="background:#6EE7B7"></span>Tes &amp;
                            Latihan</span>
                        <span class="brand-badge"><span class="bdot" style="background:#FDE68A"></span>Progres
                            Realtime</span>
                    </div>
                </div>

            </div>

            <!-- RIGHT CTA PANEL -->
            <div class="cta-panel">

                <div class="eyebrow">EduCode</div>

                <h1 class="cta-title">Kuasai <em>C++</em><br>dari Nol</h1>

                <p class="cta-desc">
                    Platform belajar C++ interaktif khusus siswa SMA dengan materi terstruktur, latihan langsung, dan
                    feedback AI yang membantu kamu berkembang lebih cepat.
                </p>

                <div class="cta-actions">
                    <button class="btn btn-primary" onclick="openAuth('register')">
                        <svg viewBox="0 0 16 16">
                            <circle cx="8" cy="5.5" r="3" />
                            <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                        </svg>
                        Daftar Gratis
                    </button>
                    <button class="btn btn-secondary" onclick="openAuth('login')">
                        <svg viewBox="0 0 16 16">
                            <rect x="3" y="7" width="10" height="8" rx="1.5" />
                            <path d="M5 7V5a3 3 0 016 0v2" />
                        </svg>
                        Sudah Punya Akun
                    </button>
                </div>

                <div class="stats-row">
                    <div class="stat-card">
                        <div class="s-num">6</div>
                        <div class="s-lbl">Modul Materi</div>
                    </div>
                    <div class="stat-card">
                        <div class="s-num">50+</div>
                        <div class="s-lbl">Latihan Soal</div>
                    </div>
                    <div class="stat-card">
                        <div class="s-num">100%</div>
                        <div class="s-lbl">Gratis</div>
                    </div>
                    <div class="stat-card">
                        <div class="s-num">24/7</div>
                        <div class="s-lbl">Akses Kapanpun</div>
                    </div>
                    <div class="stat-card">
                        <div class="s-num">6</div>
                        <div class="s-lbl">Konsep Dasar</div>
                    </div>
                </div>

                <div class="topics-label" style="margin-top:16px">Materi yang dipelajari</div>
                <div class="chips-wrap">
                    <span class="chip"><span class="cdot" style="background:#3B82F6"></span>Pengenalan C++</span>
                    <span class="chip"><span class="cdot" style="background:#10B981"></span>Variabel &amp; Tipe
                        Data</span>
                    <span class="chip"><span class="cdot" style="background:#F59E0B"></span>Percabangan (if/else)</span>
                    <span class="chip"><span class="cdot" style="background:#8B5CF6"></span>Perulangan
                        (for/while)</span>
                    <span class="chip"><span class="cdot" style="background:#14B8A6"></span>Fungsi</span>
                </div>

            </div>

        </div>
    </div>

    <!-- ============================================================
       AUTH MODAL
    ============================================================ -->
    <div class="auth-overlay" id="authOverlay">
        <div class="auth-modal" id="authModal">

            <!-- LOGIN -->
            <div id="loginFormContainer">
                <div class="modal-accent"></div>
                <div class="modal-header-row">
                    <div class="m-title">Selamat Datang Kembali</div>
                    <button class="close-btn" onclick="closeAuth()">✕</button>
                </div>
                <div class="m-sub">Masuk untuk melanjutkan belajar.</div>
                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="l_email">Email</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="1.5" y="3.5" width="13" height="9" rx="2" />
                                    <path d="M1.5 5.5l6.5 4 6.5-4" />
                                </svg></span>
                            <input type="email" id="l_email" name="email" placeholder="nama@email.com"
                                value="{{ old('email') }}" required autocomplete="email">
                        </div>
                        <div class="field-msg" id="msg-l-email"></div>
                    </div>
                    <div class="form-group">
                        <label for="l_password">Password</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                    <path d="M5 7V5a3 3 0 016 0v2" />
                                </svg></span>
                            <input type="password" id="l_password" name="password" placeholder="Password" required
                                autocomplete="current-password">
                            <button type="button" class="toggle-pw" onclick="togglePw('l_password', this)">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                                    <circle cx="8" cy="8" r="2" />
                                </svg>
                            </button>
                        </div>
                        <div class="field-msg" id="msg-l-pass"></div>
                    </div>
                    <a href="#" class="forgot-link">Lupa password?</a>
                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 3l5 5-5 5M3 8h8" />
                        </svg>
                        Masuk
                    </button>
                </form>
                <div class="divider">atau</div>
                <div class="switch-link">Belum punya akun? <button onclick="switchAuth('register')">Daftar
                        sekarang</button></div>
            </div>

            <!-- REGISTER -->
            <div id="registerFormContainer" style="display:none;">
                <div class="modal-accent"></div>
                <div class="modal-header-row">
                    <div class="m-title">Buat Akun Baru</div>
                    <button class="close-btn" onclick="closeAuth()">✕</button>
                </div>
                <div class="m-sub">Daftar gratis dan mulai belajar C++ sekarang.</div>
                <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
                    @csrf
                    <input type="hidden" name="_form" value="register">
                    <div class="form-group">
                        <label for="r_name">Nama Lengkap</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <circle cx="8" cy="5.5" r="3" />
                                    <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                </svg></span>
                            <input type="text" id="r_name" name="name" placeholder="Nama kamu" value="{{ old('name') }}"
                                required autocomplete="name">
                        </div>
                        <div class="field-msg" id="msg-r-name"></div>
                    </div>
                    <div class="form-group">
                        <label for="r_email">Email</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="1.5" y="3.5" width="13" height="9" rx="2" />
                                    <path d="M1.5 5.5l6.5 4 6.5-4" />
                                </svg></span>
                            <input type="email" id="r_email" name="email" placeholder="nama@email.com"
                                value="{{ old('email') }}" required autocomplete="email">
                        </div>
                        <div class="field-msg" id="msg-r-email"></div>
                    </div>
                    <div class="form-group">
                        <label for="r_password">Password</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                    <path d="M5 7V5a3 3 0 016 0v2" />
                                </svg></span>
                            <input type="password" id="r_password" name="password" placeholder="Min. 8 karakter"
                                required autocomplete="new-password">
                            <button type="button" class="toggle-pw" onclick="togglePw('r_password', this)">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                                    <circle cx="8" cy="8" r="2" />
                                </svg>
                            </button>
                        </div>
                        <div class="strength-wrap" id="strengthWrap">
                            <div class="strength-track">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-label" id="strengthLabel">Kekuatan password</span>
                        </div>
                        <div class="field-msg" id="msg-r-pass"></div>
                    </div>
                    <div class="form-group">
                        <label for="r_confirm">Konfirmasi Password</label>
                        <div class="input-wrap">
                            <span class="ico"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                    <path d="M5 7V5a3 3 0 016 0v2" />
                                    <path d="M6 11l1.5 1.5L10 9" />
                                </svg></span>
                            <input type="password" id="r_confirm" name="password_confirmation"
                                placeholder="Ulangi password" required autocomplete="new-password">
                            <button type="button" class="toggle-pw" onclick="togglePw('r_confirm', this)">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                                    <circle cx="8" cy="8" r="2" />
                                </svg>
                            </button>
                        </div>
                        <div class="field-msg" id="msg-r-confirm"></div>
                    </div>
                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="8" cy="5.5" r="3" />
                            <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                        </svg>
                        Daftar Sekarang
                    </button>
                </form>
                <div class="divider">atau</div>
                <div class="switch-link">Sudah punya akun? <button onclick="switchAuth('login')">Masuk di sini</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
       SWEETALERT
    ============================================================ -->
    @if(session('login_error'))
    @php $e = session('login_error'); @endphp
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ $e }}',
            confirmButtonColor: '#e23b3b',
            confirmButtonText: 'Coba Lagi',
            customClass: {
                popup: 'swal2-popup',
                confirmButton: 'swal2-confirm'
            }
        });
        openAuth('login');
    });
    </script>
    @endif

    @if(session('success'))
    @php $s = session('success'); @endphp
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ $s }}',
            confirmButtonColor: '#5b5ff0',
            confirmButtonText: 'Lanjut',
            customClass: {
                popup: 'swal2-popup',
                confirmButton: 'swal2-confirm'
            }
        });
    });
    </script>
    @endif

    @if($errors->any() && old('_form') === 'register')
    @php $e = $errors->first(); @endphp
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        openAuth('register');
        Swal.fire({
            icon: 'error',
            title: 'Registrasi Gagal',
            text: '{{ $e }}',
            confirmButtonColor: '#e23b3b',
            confirmButtonText: 'Coba Lagi',
            customClass: {
                popup: 'swal2-popup',
                confirmButton: 'swal2-confirm'
            }
        });
    });
    </script>
    @elseif($errors->any())
    @php $e = $errors->first(); @endphp
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        openAuth('login');
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ $e }}',
            confirmButtonColor: '#e23b3b',
            confirmButtonText: 'Coba Lagi',
            customClass: {
                popup: 'swal2-popup',
                confirmButton: 'swal2-confirm'
            }
        });
    });
    </script>
    @endif

    <!-- ============================================================
       JAVASCRIPT
    ============================================================ -->
    <script>
    // ============================================
    // TYPING / LINE REVEAL ANIMATION
    // ============================================
    (function() {
        var lines = document.querySelectorAll('.code-line');
        var delays = [0, 150, 300, 450, 600, 780, 960, 1120];
        lines.forEach(function(line, i) {
            setTimeout(function() {
                line.classList.add('visible');
            }, delays[i] || i * 150);
        });
    })();

    // ============================================
    // AUTH MODAL
    // ============================================
    function openAuth(mode) {
        var overlay = document.getElementById('authOverlay');
        var login = document.getElementById('loginFormContainer');
        var register = document.getElementById('registerFormContainer');
        login.style.display = mode === 'register' ? 'none' : 'block';
        register.style.display = mode === 'register' ? 'block' : 'none';
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
        if (history.pushState) history.replaceState(null, '', location.pathname + '?mode=' + mode);
    }

    function closeAuth() {
        document.getElementById('authOverlay').classList.remove('open');
        document.body.style.overflow = '';
        if (history.pushState) history.replaceState(null, '', location.pathname);
    }

    function switchAuth(mode) {
        openAuth(mode);
    }

    document.getElementById('authOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeAuth();
    });

    // ============================================
    // PASSWORD TOGGLE
    // ============================================
    function togglePw(inputId, btn) {
        var input = document.getElementById(inputId);
        if (!input) return;
        var isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        var svg = btn.querySelector('svg');
        if (svg) {
            svg.innerHTML = isPass ?
                '<path d="M2 2l12 12M6.5 6.6A2 2 0 0010 10M4.5 4.6C3 5.7 1.5 8 1.5 8s2.5 5 6.5 5c1.4 0 2.7-.5 3.7-1.3M7 3.1c.3-.1.7-.1 1-.1 4 0 6.5 5 6.5 5s-.5 1.1-1.5 2.2"/>' :
                '<path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z"/><circle cx="8" cy="8" r="2"/>';
        }
    }

    // ============================================
    // VALIDATION
    // ============================================
    var OK_SVG =
        '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 6l3 3 5-5"/></svg>';
    var ERR_SVG =
        '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 2l8 8M10 2l-8 8"/></svg>';
    var isEmail = function(v) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    };

    function setOk(inp, msg) {
        if (!inp || !msg) return;
        inp.classList.add('ok');
        inp.classList.remove('err');
        msg.className = 'field-msg show ok';
        msg.innerHTML = OK_SVG + '<span>Terlihat baik</span>';
    }

    function setErr(inp, msg, txt) {
        if (!inp || !msg) return;
        inp.classList.add('err');
        inp.classList.remove('ok');
        msg.className = 'field-msg show err';
        msg.innerHTML = ERR_SVG + '<span>' + txt + '</span>';
    }

    function clearState(inp, msg) {
        if (!inp || !msg) return;
        inp.classList.remove('ok', 'err');
        msg.className = 'field-msg';
        msg.innerHTML = '';
    }

    var lEmail = document.getElementById('l_email');
    var lPass = document.getElementById('l_password');
    var mLE = document.getElementById('msg-l-email');
    var mLP = document.getElementById('msg-l-pass');

    if (lEmail) lEmail.addEventListener('blur', function() {
        var v = lEmail.value.trim();
        if (!v) return clearState(lEmail, mLE);
        isEmail(v) ? setOk(lEmail, mLE) : setErr(lEmail, mLE, 'Format email tidak valid');
    });
    if (lPass) lPass.addEventListener('blur', function() {
        var v = lPass.value;
        if (!v) return clearState(lPass, mLP);
        v.length >= 8 ? setOk(lPass, mLP) : setErr(lPass, mLP, 'Password minimal 8 karakter');
    });

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        var ok = true;
        if (!isEmail((lEmail || {
                value: ''
            }).value.trim())) {
            setErr(lEmail, mLE, 'Masukkan email yang valid');
            ok = false;
        }
        if ((lPass || {
                value: ''
            }).value.length < 8) {
            setErr(lPass, mLP, 'Password minimal 8 karakter');
            ok = false;
        }
        if (!ok) e.preventDefault();
    });

    var rName = document.getElementById('r_name');
    var rEmail = document.getElementById('r_email');
    var rPass = document.getElementById('r_password');
    var rConfirm = document.getElementById('r_confirm');
    var mRN = document.getElementById('msg-r-name');
    var mRE = document.getElementById('msg-r-email');
    var mRP = document.getElementById('msg-r-pass');
    var mRC = document.getElementById('msg-r-confirm');
    var sWrap = document.getElementById('strengthWrap');
    var sFill = document.getElementById('strengthFill');
    var sLabel = document.getElementById('strengthLabel');

    if (rName) rName.addEventListener('input', function() {
        var v = rName.value.trim();
        if (!v) return clearState(rName, mRN);
        v.length >= 2 ? setOk(rName, mRN) : setErr(rName, mRN, 'Nama minimal 2 karakter');
    });
    if (rEmail) rEmail.addEventListener('input', function() {
        var v = rEmail.value.trim();
        if (!v) return clearState(rEmail, mRE);
        isEmail(v) ? setOk(rEmail, mRE) : setErr(rEmail, mRE, 'Format email tidak valid');
    });
    if (rPass) rPass.addEventListener('input', function() {
        var v = rPass.value;
        if (!v) {
            clearState(rPass, mRP);
            if (sWrap) sWrap.classList.remove('show');
            return;
        }
        if (sWrap) sWrap.classList.add('show');
        var s = 0;
        if (v.length >= 8) s++;
        if (v.length >= 12) s++;
        if (/[A-Z]/.test(v)) s++;
        if (/[0-9]/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v)) s++;
        var lv = [{
                w: '20%',
                bg: '#e23b3b',
                lb: 'Sangat Lemah'
            },
            {
                w: '40%',
                bg: '#d97706',
                lb: 'Lemah'
            },
            {
                w: '60%',
                bg: '#d9a406',
                lb: 'Cukup'
            },
            {
                w: '80%',
                bg: '#16a34a',
                lb: 'Kuat'
            },
            {
                w: '100%',
                bg: '#0f8a3d',
                lb: 'Sangat Kuat'
            }
        ];
        var lvl = lv[Math.min(s - 1, 4)] || lv[0];
        if (sFill) {
            sFill.style.width = lvl.w;
            sFill.style.background = lvl.bg;
        }
        if (sLabel) {
            sLabel.textContent = lvl.lb;
            sLabel.style.color = lvl.bg;
        }
        v.length < 8 ? setErr(rPass, mRP, 'Password minimal 8 karakter') : setOk(rPass, mRP);
        if (rConfirm && rConfirm.value) rConfirm.dispatchEvent(new Event('input'));
    });
    if (rConfirm) rConfirm.addEventListener('input', function() {
        var v = rConfirm.value;
        if (!v) return clearState(rConfirm, mRC);
        v === (rPass || {
            value: ''
        }).value ? setOk(rConfirm, mRC) : setErr(rConfirm, mRC, 'Password tidak cocok');
    });

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        var ok = true;
        if ((rName || {
                value: ''
            }).value.trim().length < 2) {
            setErr(rName, mRN, 'Nama minimal 2 karakter');
            ok = false;
        }
        if (!isEmail((rEmail || {
                value: ''
            }).value.trim())) {
            setErr(rEmail, mRE, 'Masukkan email yang valid');
            ok = false;
        }
        if ((rPass || {
                value: ''
            }).value.length < 8) {
            setErr(rPass, mRP, 'Password minimal 8 karakter');
            ok = false;
        }
        if ((rConfirm || {
                value: ''
            }).value !== (rPass || {
                value: ''
            }).value) {
            setErr(rConfirm, mRC, 'Password tidak cocok');
            ok = false;
        }
        if (!ok) e.preventDefault();
    });

    // ============================================
    // AUTO-OPEN FROM URL
    // ============================================
    (function() {
        var mode = new URLSearchParams(location.search).get('mode');
        if (mode === 'login' || mode === 'register') setTimeout(function() {
            openAuth(mode);
        }, 300);
    })();

    console.log('✅ EduCode Landing loaded');
    </script>

</body>

</html>
