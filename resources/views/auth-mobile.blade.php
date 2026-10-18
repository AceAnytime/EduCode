<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>EduCode – Belajar C++</title>
    <link rel="icon" type="image/png" href="{{ asset('Educode.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        --green: #16a34a;
        --red: #e23b3b;
        --r-sm: 10px;
        --r-md: 14px;
        --r-lg: 20px;
        --r-xl: 28px;
        --r-full: 999px;
        --font: 'Plus Jakarta Sans', sans-serif;
        --mono: 'Fira Code', monospace;
        --code-bg: #0B0E1E;
        --code-bg-2: #131729;
        --code-bg-3: #1A1F38;
        --code-comment: #5A628A;
        --code-kw: #818CF8;
        --code-str: #6EE7B7;
        --code-fn: #67E8F9;
        --code-text: #C7D2FE;
        --code-num: #FCA5A5;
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
        min-height: 100svh;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
        background-image:
            radial-gradient(ellipse 80% 50% at 90% -10%, rgba(91, 95, 240, .13) 0%, transparent 60%),
            radial-gradient(ellipse 60% 70% at -10% 110%, rgba(124, 108, 240, .09) 0%, transparent 60%);
    }

    /* ============================================================
       LANDING PAGE
    ============================================================ */
    .landing {
        min-height: 100svh;
        display: flex;
        flex-direction: column;
        padding: 0 0 120px;
    }

    /* --- NAV --- */
    .nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 20px;
        position: sticky;
        top: 0;
        z-index: 10;
        background: rgba(240, 241, 255, .85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(91, 95, 240, .06);
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .nav-logo {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: linear-gradient(135deg, var(--accent-2), var(--accent-3));
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--mono);
        font-weight: 600;
        font-size: 11px;
        color: #fff;
        letter-spacing: -1px;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(91, 95, 240, .35);
    }

    .nav-name {
        font-size: 16px;
        font-weight: 800;
        color: var(--ink);
    }

    .nav-name span {
        color: var(--accent);
    }

    .nav-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        border: none;
        border-radius: var(--r-full);
        font-family: var(--font);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(91, 95, 240, .35);
        transition: filter .16s, transform .16s;
    }

    .nav-btn:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }

    .nav-btn svg {
        width: 13px;
        height: 13px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
    }

    /* --- HERO --- */
    .hero {
        padding: 28px 20px 20px;
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .hero-badges {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .hero-badge.free {
        background: rgba(22, 163, 74, .12);
        color: #16a34a;
    }

    .hero-badge.sma {
        background: rgba(91, 95, 240, .12);
        color: var(--accent);
    }

    .hero-badge.ai {
        background: rgba(139, 92, 246, .12);
        color: #8B5CF6;
    }

    .hero-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--accent);
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
    }

    .hero-eyebrow::before {
        content: '';
        width: 16px;
        height: 2.5px;
        background: linear-gradient(90deg, var(--accent), var(--accent-2));
        border-radius: 2px;
    }

    .hero-title {
        font-size: 30px;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.8px;
        line-height: 1.12;
        margin-bottom: 6px;
    }

    .hero-title em {
        font-style: normal;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-title-sub {
        font-size: 20px;
        font-weight: 700;
        color: var(--ink-2);
        letter-spacing: -0.5px;
        display: block;
        margin-top: 2px;
    }

    .hero-desc {
        font-size: 13px;
        color: var(--ink-3);
        font-weight: 500;
        line-height: 1.65;
        margin-bottom: 22px;
        margin-top: 8px;
    }

    .hero-actions {
        display: flex;
        gap: 8px;
        margin-bottom: 28px;
    }

    .btn-hero-primary {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 13px 20px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: var(--font);
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(91, 95, 240, .4);
        transition: filter .16s, transform .16s;
        position: relative;
        overflow: hidden;
    }

    .btn-hero-primary::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, .14) 0%, transparent 50%);
    }

    .btn-hero-primary svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
        position: relative;
    }

    .btn-hero-primary:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }

    .btn-hero-secondary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 13px 18px;
        background: var(--surface);
        color: var(--ink-2);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        font-family: var(--font);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .16s, border-color .16s, color .16s;
    }

    .btn-hero-secondary svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        stroke-width: 2.2;
        fill: none;
    }

    .btn-hero-secondary:hover {
        background: var(--base-2);
        border-color: rgba(91, 95, 240, .3);
        color: var(--accent);
    }

    /* --- CODE EDITOR PREVIEW --- */
    .hero-editor {
        background: var(--code-bg-3);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 16px 40px -8px rgba(0, 0, 0, .35);
        margin-bottom: 28px;
    }

    .editor-chrome {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        background: rgba(255, 255, 255, .03);
        border-bottom: 1px solid rgba(255, 255, 255, .06);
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
    }

    .editor-body {
        padding: 12px 14px;
        font-family: var(--mono);
        font-size: 11px;
        line-height: 1.9;
    }

    .code-line {
        display: flex;
        gap: 10px;
        opacity: 0;
        transform: translateY(3px);
        transition: opacity .22s, transform .22s;
    }

    .code-line.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .ln {
        color: rgba(91, 95, 240, .3);
        font-size: 9px;
        min-width: 12px;
        text-align: right;
        user-select: none;
        flex-shrink: 0;
        padding-top: 1px;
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
        height: .9em;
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

    /* --- STATS --- */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 28px;
        padding: 0 20px;
    }

    .stat-card {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        padding: 12px 10px;
        text-align: center;
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .stat-card:hover {
        border-color: rgba(91, 95, 240, .25);
        box-shadow: 0 4px 14px rgba(91, 95, 240, .1);
        transform: translateY(-2px);
    }

    .stat-num {
        font-size: 20px;
        font-weight: 800;
        color: var(--accent);
        line-height: 1;
        margin-bottom: 3px;
        letter-spacing: -0.5px;
    }

    .stat-lbl {
        font-size: 9.5px;
        font-weight: 600;
        color: var(--ink-3);
    }

    /* --- TOPIC CHIPS --- */
    .section-label {
        padding: 0 20px;
        font-size: 10px;
        font-weight: 800;
        color: var(--ink-3);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .chips-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 0 20px;
        margin-bottom: 28px;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--surface);
        border-radius: var(--r-full);
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 700;
        color: var(--ink-2);
        border: 1.5px solid var(--line);
        transition: all .18s ease;
    }

    .chip:hover {
        border-color: var(--accent);
        background: rgba(91, 95, 240, .06);
        color: var(--accent);
    }

    .cdot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* --- FEATURES --- */
    .features-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding: 0 20px;
        margin-bottom: 28px;
    }

    .feature-card {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: 14px;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .feature-card:hover {
        border-color: rgba(91, 95, 240, .25);
        box-shadow: 0 4px 14px rgba(91, 95, 240, .08);
        transform: translateY(-1px);
    }

    .feature-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .feature-icon svg {
        width: 17px;
        height: 17px;
        stroke-width: 1.8;
        fill: none;
    }

    .feature-title {
        font-size: 12px;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.2;
    }

    .feature-desc {
        font-size: 10px;
        color: var(--ink-3);
        font-weight: 500;
        line-height: 1.5;
    }

    .feature-badge {
        display: inline-flex;
        align-items: center;
        font-size: 9px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 20px;
        width: fit-content;
        margin-top: 1px;
    }

    /* --- BONUS --- */
    .bonus-section {
        padding: 0 20px;
        margin-bottom: 28px;
    }

    .bonus-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .bonus-item {
        background: var(--surface);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: border-color .2s, box-shadow .2s;
    }

    .bonus-item:hover {
        border-color: rgba(91, 95, 240, .25);
        box-shadow: 0 4px 14px rgba(91, 95, 240, .08);
    }

    .bonus-text {
        font-size: 11px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.3;
    }

    .bonus-text small {
        display: block;
        font-weight: 500;
        font-size: 9.5px;
        color: var(--ink-3);
        margin-top: 1px;
    }

    /* --- CTA BOTTOM --- */
    .cta-bottom {
        margin: 0 20px;
        padding: 20px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 10px 28px rgba(91, 95, 240, .35);
        position: relative;
        overflow: hidden;
    }

    .cta-bottom::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, .1) 0%, transparent 50%);
    }

    .cta-bottom-text {
        position: relative;
    }

    .cta-bottom-title {
        font-size: 14px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 2px;
    }

    .cta-bottom-sub {
        font-size: 11px;
        color: rgba(255, 255, 255, .75);
        font-weight: 500;
    }

    .cta-bottom-btn {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 10px 16px;
        background: #fff;
        color: var(--accent);
        border: none;
        border-radius: var(--r-full);
        font-family: var(--font);
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
        flex-shrink: 0;
        transition: transform .16s;
        position: relative;
    }

    .cta-bottom-btn svg {
        width: 12px;
        height: 12px;
        stroke: var(--accent);
        stroke-width: 2.2;
        fill: none;
    }

    .cta-bottom-btn:hover {
        transform: scale(1.03);
    }

    /* ============================================================
       AUTH BOTTOM SHEET - DINAMIS DENGAN SLIDE ANIMATION
    ============================================================ */
    .auth-overlay {
        position: fixed;
        inset: 0;
        z-index: 100;
        background: rgba(10, 12, 24, .45);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: none;
        align-items: flex-end;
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

    .auth-sheet {
        width: 100%;
        background: var(--surface);
        border-radius: 24px 24px 0 0;
        overflow: hidden;
        animation: sheetUp .35s cubic-bezier(.22, 1, .36, 1);
        max-height: 96svh;
        display: flex;
        flex-direction: column;
    }

    @keyframes sheetUp {
        from {
            transform: translateY(100%);
            opacity: .6;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .sheet-handle {
        display: flex;
        justify-content: center;
        padding: 10px 0 4px;
        flex-shrink: 0;
    }

    .sheet-handle-bar {
        width: 36px;
        height: 4px;
        background: var(--line);
        border-radius: var(--r-full);
    }

    .sheet-accent {
        height: 3px;
        background: linear-gradient(90deg, var(--accent), var(--accent-2));
        flex-shrink: 0;
    }

    .sheet-inner {
        padding: 16px 20px 32px;
        overflow-y: auto;
        flex: 1;
    }

    .sheet-inner::-webkit-scrollbar {
        width: 3px;
    }

    .sheet-inner::-webkit-scrollbar-thumb {
        background: var(--line);
        border-radius: 4px;
    }

    .sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .sheet-brand {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sheet-logo {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--accent-2), var(--accent-3));
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--mono);
        font-size: 10px;
        font-weight: 600;
        color: #fff;
        letter-spacing: -1px;
        box-shadow: 0 3px 10px rgba(91, 95, 240, .35);
    }

    .sheet-brand-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--ink);
    }

    .sheet-brand-name span {
        color: var(--accent);
    }

    .sheet-close {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--base);
        border: 1.5px solid var(--line);
        border-radius: 8px;
        cursor: pointer;
        color: var(--ink-3);
        font-size: 14px;
        transition: all .15s;
        flex-shrink: 0;
    }

    .sheet-close:hover {
        background: #FEE2E2;
        border-color: #FECACA;
        color: var(--red);
    }

    .auth-tabs {
        display: flex;
        background: var(--base);
        border-radius: 12px;
        padding: 3px;
        margin-bottom: 20px;
        border: 1.5px solid var(--line);
        gap: 2px;
    }

    .auth-tab {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 10px;
        font-family: var(--font);
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink-3);
        background: transparent;
        cursor: pointer;
        transition: all .2s ease;
        position: relative;
    }

    .auth-tab.active {
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        box-shadow: 0 4px 14px rgba(91, 95, 240, .35);
    }

    .auth-tab:hover:not(.active) {
        color: var(--ink);
    }

    /* ==========================================
       FORM CONTAINER - SLIDE ANIMATION DENGAN EASING
    ========================================== */
    .auth-form-container {
        position: relative;
        overflow: hidden;
        min-height: 420px;
        border-radius: 12px;
    }

    .auth-form-wrapper {
        display: flex;
        width: 200%;
        transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        will-change: transform;
    }

    .auth-form-wrapper.slide-login {
        transform: translateX(0%);
    }

    .auth-form-wrapper.slide-register {
        transform: translateX(-50%);
    }

    .auth-form {
        flex: 0 0 50%;
        padding: 0 4px;
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    /* Fade in effect untuk konten form saat slide */
    .auth-form .form-title,
    .auth-form .form-sub,
    .auth-form .form-group,
    .auth-form .forgot-link,
    .auth-form .btn-submit,
    .auth-form .divider,
    .auth-form .switch-link {
        opacity: 0;
        transform: translateY(12px);
        transition: opacity 0.4s ease, transform 0.4s ease;
        transition-delay: 0.15s;
    }

    .auth-form-wrapper.slide-login .auth-form:first-child .form-title,
    .auth-form-wrapper.slide-login .auth-form:first-child .form-sub,
    .auth-form-wrapper.slide-login .auth-form:first-child .form-group,
    .auth-form-wrapper.slide-login .auth-form:first-child .forgot-link,
    .auth-form-wrapper.slide-login .auth-form:first-child .btn-submit,
    .auth-form-wrapper.slide-login .auth-form:first-child .divider,
    .auth-form-wrapper.slide-login .auth-form:first-child .switch-link {
        opacity: 1;
        transform: translateY(0);
    }

    .auth-form-wrapper.slide-register .auth-form:last-child .form-title,
    .auth-form-wrapper.slide-register .auth-form:last-child .form-sub,
    .auth-form-wrapper.slide-register .auth-form:last-child .form-group,
    .auth-form-wrapper.slide-register .auth-form:last-child .forgot-link,
    .auth-form-wrapper.slide-register .auth-form:last-child .btn-submit,
    .auth-form-wrapper.slide-register .auth-form:last-child .divider,
    .auth-form-wrapper.slide-register .auth-form:last-child .switch-link {
        opacity: 1;
        transform: translateY(0);
    }

    /* Stagger delay untuk setiap elemen */
    .auth-form .form-title {
        transition-delay: 0.1s;
    }

    .auth-form .form-sub {
        transition-delay: 0.15s;
    }

    .auth-form .form-group:nth-child(1) {
        transition-delay: 0.2s;
    }

    .auth-form .form-group:nth-child(2) {
        transition-delay: 0.25s;
    }

    .auth-form .form-group:nth-child(3) {
        transition-delay: 0.3s;
    }

    .auth-form .form-group:nth-child(4) {
        transition-delay: 0.35s;
    }

    .auth-form .forgot-link {
        transition-delay: 0.3s;
    }

    .auth-form .btn-submit {
        transition-delay: 0.35s;
    }

    .auth-form .divider {
        transition-delay: 0.4s;
    }

    .auth-form .switch-link {
        transition-delay: 0.45s;
    }

    .auth-form .form-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.4px;
        margin-bottom: 2px;
    }

    .auth-form .form-sub {
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 500;
        margin-bottom: 18px;
        line-height: 1.55;
    }

    .form-group {
        margin-bottom: 13px;
    }

    .form-group label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--ink-2);
        margin-bottom: 5px;
        letter-spacing: .15px;
    }

    .input-wrap {
        position: relative;
    }

    .input-wrap .ico {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-3);
        pointer-events: none;
        display: flex;
    }

    .input-wrap .ico svg {
        width: 15px;
        height: 15px;
    }

    .input-wrap input {
        width: 100%;
        padding: 13px 42px;
        border: 1.5px solid var(--line);
        border-radius: 11px;
        font-family: var(--font);
        font-size: 16px;
        color: var(--ink);
        background: var(--base);
        outline: none;
        transition: border-color .18s, box-shadow .18s, background .18s;
        -webkit-appearance: none;
    }

    .input-wrap input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 4px rgba(91, 95, 240, .1);
        background: #fff;
    }

    .input-wrap input.err {
        border-color: var(--red) !important;
        box-shadow: 0 0 0 4px rgba(226, 59, 59, .08) !important;
    }

    .input-wrap input.ok {
        border-color: var(--green) !important;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, .08) !important;
    }

    .toggle-pw {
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

    .toggle-pw svg {
        width: 15px;
        height: 15px;
    }

    .toggle-pw:hover {
        color: var(--accent);
    }

    .field-msg {
        display: none;
        font-size: 10.5px;
        font-weight: 700;
        margin-top: 4px;
        padding-left: 2px;
        align-items: center;
        gap: 4px;
    }

    .field-msg.show {
        display: flex;
    }

    .field-msg.err {
        color: var(--red);
    }

    .field-msg.ok {
        color: var(--green);
    }

    .field-msg svg {
        width: 10px;
        height: 10px;
    }

    .forgot-link {
        text-align: right;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        display: block;
        margin-top: -4px;
        margin-bottom: 13px;
        transition: color .14s;
    }

    .forgot-link:hover {
        color: var(--accent-3);
        text-decoration: underline;
    }

    .btn-submit {
        width: 100%;
        margin-top: 8px;
        padding: 14px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: var(--font);
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(91, 95, 240, .4);
        transition: filter .16s, transform .16s, box-shadow .16s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        letter-spacing: .3px;
        position: relative;
        overflow: hidden;
    }

    .btn-submit::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, .14) 0%, transparent 50%);
    }

    .btn-submit svg {
        width: 15px;
        height: 15px;
        position: relative;
    }

    .btn-submit:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(91, 95, 240, .45);
    }

    .btn-submit:active {
        transform: scale(.98);
    }

    .divider {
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

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    .switch-link {
        text-align: center;
        font-size: 12.5px;
        color: var(--ink-3);
        font-weight: 600;
    }

    .switch-link button {
        background: none;
        border: none;
        color: var(--accent);
        font-weight: 800;
        font-size: 12.5px;
        font-family: var(--font);
        cursor: pointer;
        padding: 0;
        transition: color .14s;
    }

    .switch-link button:hover {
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
        transition: width .3s, background .3s;
        width: 0%;
    }

    .strength-label {
        font-size: 9.5px;
        font-weight: 700;
        color: var(--ink-3);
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

    /* ==========================================
       RESPONSIVE - BONUS GRID
    ========================================== */
    @media (max-width: 640px) {
        .bonus-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    </style>
</head>

<body>

    <!-- ============================================================
       LANDING PAGE
    ============================================================ -->
    <div class="landing" id="landingPage">

        <!-- NAV -->
        <nav class="nav">
            <div class="nav-brand">
                <div class="nav-logo">{ }</div>
                <div class="nav-name">Edu<span>Code</span></div>
            </div>
            <button class="nav-btn" onclick="handleAuthClick('login')">
                <svg viewBox="0 0 16 16">
                    <rect x="3" y="7" width="10" height="8" rx="1.5" />
                    <path d="M5 7V5a3 3 0 016 0v2" />
                </svg>
                Masuk
            </button>
        </nav>

        <!-- HERO -->
        <div class="hero">
            <div class="hero-badges">
                <span class="hero-badge free">Gratis Selamanya</span>
                <span class="hero-badge sma">Khusus SMA</span>
                <span class="hero-badge ai">Feedback AI</span>
            </div>

            <div class="hero-eyebrow">Platform C++ SMA</div>
            <h1 class="hero-title">
                Kuasai <em>C++</em><br>
                <span class="hero-title-sub">Tanpa Ribet, Tanpa Biaya</span>
            </h1>
            <p class="hero-desc">Platform belajar C++ interaktif dengan materi terstruktur, latihan langsung, dan feedback AI
                yang membantu kamu berkembang lebih cepat.</p>

            <div class="hero-editor">
                <div class="editor-chrome">
                    <span class="chrome-dot" style="background:#FF5F57"></span>
                    <span class="chrome-dot" style="background:#FEBC2E"></span>
                    <span class="chrome-dot" style="background:#28C840"></span>
                    <span class="editor-tab">main.cpp</span>
                </div>
                <div class="editor-body">
                    <div class="code-line" id="cl1"><span class="ln">1</span><span class="t-com">// mulai belajar C++ dengan
                            EduCode</span></div>
                    <div class="code-line" id="cl2"><span class="ln">2</span><span><span class="t-kw">#include</span>
                            <span class="t-fn">&lt;iostream&gt;</span></span></div>
                    <div class="code-line" id="cl3"><span class="ln">3</span><span><span class="t-kw">using
                                namespace</span> <span class="t-txt">std;</span></span></div>
                    <div class="code-line" id="cl4"><span class="ln">4</span><span></span></div>
                    <div class="code-line" id="cl5"><span class="ln">5</span><span><span class="t-kw">int</span> <span
                                class="t-fn">main</span><span class="t-txt">() {</span></span></div>
                    <div class="code-line" id="cl6"><span class="ln">6</span><span><span class="t-txt">&nbsp;&nbsp;cout
                                &lt;&lt; </span><span class="t-str">"Halo, EduCode!"</span><span
                                class="t-txt">;</span></span></div>
                    <div class="code-line" id="cl7"><span class="ln">7</span><span><span
                                class="t-kw">&nbsp;&nbsp;return</span> <span class="t-num">0</span><span
                                class="t-txt">;</span></span></div>
                    <div class="code-line" id="cl8"><span class="ln">8</span><span><span class="t-txt">}</span><span
                                class="cursor"></span></span></div>
                </div>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-num">6</div>
                <div class="stat-lbl">Modul Materi</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">50+</div>
                <div class="stat-lbl">Latihan Soal</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">100%</div>
                <div class="stat-lbl">Gratis</div>
            </div>
        </div>

        <!-- TOPIC CHIPS -->
        <div class="section-label">Materi yang Dipelajari</div>
        <div class="chips-wrap">
            <span class="chip"><span class="cdot" style="background:#3B82F6"></span>Pengenalan C++</span>
            <span class="chip"><span class="cdot" style="background:#10B981"></span>Variabel &amp; Tipe Data</span>
            <span class="chip"><span class="cdot" style="background:#F59E0B"></span>Percabangan (if/else)</span>
            <span class="chip"><span class="cdot" style="background:#8B5CF6"></span>Perulangan (for/while)</span>
            <span class="chip"><span class="cdot" style="background:#14B8A6"></span>Fungsi</span>
        </div>

        <!-- FEATURES -->
        <div class="section-label">Fitur Unggulan</div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(91,95,240,.1);">
                    <svg viewBox="0 0 20 20" stroke="var(--accent)">
                        <path d="M4 5h12M4 9h8M4 13h10" />
                        <rect x="2" y="2" width="16" height="16" rx="3" />
                    </svg>
                </div>
                <div>
                    <div class="feature-title">Materi Terstruktur</div>
                    <div class="feature-desc">6 modul dari sintaks dasar hingga fungsi</div>
                    <span class="feature-badge" style="background:rgba(91,95,240,.1);color:var(--accent);">6
                        Modul</span>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(16,185,129,.1);">
                    <svg viewBox="0 0 20 20" stroke="#10B981">
                        <circle cx="10" cy="10" r="8" />
                        <path d="M7 10l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <div class="feature-title">Latihan &amp; Kuis</div>
                    <div class="feature-desc">50+ soal dengan editor langsung di browser</div>
                    <span class="feature-badge" style="background:rgba(16,185,129,.1);color:#10B981;">50+ Soal</span>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(245,158,11,.1);">
                    <svg viewBox="0 0 20 20" stroke="#F59E0B">
                        <path d="M3 17l4-5 3 3 3-4 4-5" />
                    </svg>
                </div>
                <div>
                    <div class="feature-title">Progress Realtime</div>
                    <div class="feature-desc">Perkembangan belajarmu dipantau tiap saat</div>
                    <span class="feature-badge" style="background:rgba(245,158,11,.1);color:#F59E0B;">Live
                        Tracking</span>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(139,92,246,.1);">
                    <svg viewBox="0 0 20 20" stroke="#8B5CF6">
                        <path
                            d="M10 2a6 6 0 016 6c0 2.5-1.5 4.7-3.7 5.7L10 18l-2.3-4.3A6.02 6.02 0 014 8a6 6 0 016-6z" />
                        <circle cx="10" cy="8" r="2" />
                    </svg>
                </div>
                <div>
                    <div class="feature-title">Feedback AI</div>
                    <div class="feature-desc">Analisis kode otomatis saat compile error</div>
                    <span class="feature-badge" style="background:rgba(139,92,246,.1);color:#8B5CF6;">DeepSeek AI</span>
                </div>
            </div>
        </div>

        <!-- BONUS - Sertifikat dihapus, hanya 3 item -->
        <div class="section-label">Keunggulan Lainnya</div>
        <div class="bonus-section">
            <div class="bonus-grid">
                <div class="bonus-item">
                    <div class="bonus-text">
                        Akses di HP & PC
                        <small>Belajar kapan saja, di mana saja</small>
                    </div>
                </div>
                <div class="bonus-item">
                    <div class="bonus-text">
                        Tanpa Install
                        <small>Langsung pakai di browser</small>
                    </div>
                </div>
                <div class="bonus-item">
                    <div class="bonus-text">
                        Cocok untuk Pemula
                        <small>Materi dari dasar, mudah dipahami</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA BOTTOM -->
        <div class="cta-bottom">
            <div class="cta-bottom-text">
                <div class="cta-bottom-title">Siap mulai belajar?</div>
                <div class="cta-bottom-sub">Gratis selamanya. Tanpa install apapun.</div>
            </div>
            <button class="cta-bottom-btn" onclick="handleAuthClick('register')">
                <svg viewBox="0 0 16 16">
                    <path d="M6 3l5 5-5 5" />
                </svg>
                Mulai
            </button>
        </div>

    </div>
    <!-- END LANDING -->


    <!-- ============================================================
       AUTH BOTTOM SHEET - DINAMIS DENGAN SLIDE ANIMATION
    ============================================================ -->
    <div class="auth-overlay" id="authOverlay">
        <div class="auth-sheet" id="authSheet">

            <div class="sheet-accent"></div>

            <div class="sheet-handle">
                <div class="sheet-handle-bar"></div>
            </div>

            <div class="sheet-inner">

                <!-- Sheet Header -->
                <div class="sheet-header">
                    <div class="sheet-brand">
                        <div class="sheet-logo">{ }</div>
                        <div class="sheet-brand-name">Edu<span>Code</span></div>
                    </div>
                    <button class="sheet-close" onclick="closeSheet()">&#x2715;</button>
                </div>

                <!-- Tabs -->
                <div class="auth-tabs">
                    <button class="auth-tab active" data-tab="login" onclick="switchTab('login')">Masuk</button>
                    <button class="auth-tab" data-tab="register" onclick="switchTab('register')">Daftar</button>
                </div>

                <!-- ==========================================
                     FORM DINAMIS DENGAN SLIDE ANIMATION
                     ========================================== -->
                <div class="auth-form-container">
                    <div class="auth-form-wrapper slide-login" id="formWrapper">

                        <!-- LOGIN FORM -->
                        <div class="auth-form" id="loginForm">
                            <form method="POST" action="{{ route('login') }}" novalidate>
                                @csrf

                                <div class="form-title">Selamat Datang Kembali</div>
                                <div class="form-sub">Masuk ke akunmu dan lanjutkan belajar.</div>

                                <div class="form-group">
                                    <label for="l_email">Email</label>
                                    <div class="input-wrap">
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <rect x="1.5" y="3.5" width="13" height="9" rx="2" />
                                                <path d="M1.5 5.5l6.5 4 6.5-4" />
                                            </svg>
                                        </span>
                                        <input type="email" id="l_email" name="email" placeholder="nama@email.com"
                                            value="{{ old('email') }}" required autocomplete="email">
                                    </div>
                                    <div class="field-msg" id="msg-l-email"></div>
                                </div>

                                <div class="form-group">
                                    <label for="l_password">Password</label>
                                    <div class="input-wrap">
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                                <path d="M5 7V5a3 3 0 016 0v2" />
                                            </svg>
                                        </span>
                                        <input type="password" id="l_password" name="password"
                                            placeholder="Masukkan password" required autocomplete="current-password">
                                        <button type="button" class="toggle-pw" onclick="togglePw('l_password', this)">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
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

                                <div class="divider">atau</div>

                                <div class="switch-link">
                                    Belum punya akun? <button type="button" onclick="switchTab('register')">Daftar
                                        sekarang</button>
                                </div>
                            </form>
                        </div>

                        <!-- REGISTER FORM -->
                        <div class="auth-form" id="registerForm">
                            <form method="POST" action="{{ route('register') }}" novalidate>
                                @csrf
                                <input type="hidden" name="_form" value="register">

                                <div class="form-title">Buat Akun Baru</div>
                                <div class="form-sub">Daftar gratis dan mulai belajar C++ sekarang.</div>

                                <div class="form-group">
                                    <label for="r_name">Nama Lengkap</label>
                                    <div class="input-wrap">
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <circle cx="8" cy="5.5" r="3" />
                                                <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                            </svg>
                                        </span>
                                        <input type="text" id="r_name" name="name" placeholder="Nama lengkap kamu"
                                            value="{{ old('name') }}" required autocomplete="name">
                                    </div>
                                    <div class="field-msg" id="msg-r-name"></div>
                                </div>

                                <div class="form-group">
                                    <label for="r_email">Email</label>
                                    <div class="input-wrap">
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <rect x="1.5" y="3.5" width="13" height="9" rx="2" />
                                                <path d="M1.5 5.5l6.5 4 6.5-4" />
                                            </svg>
                                        </span>
                                        <input type="email" id="r_email" name="email" placeholder="nama@email.com"
                                            value="{{ old('email') }}" required autocomplete="email">
                                    </div>
                                    <div class="field-msg" id="msg-r-email"></div>
                                </div>

                                <div class="form-group">
                                    <label for="r_password">Password</label>
                                    <div class="input-wrap">
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                                <path d="M5 7V5a3 3 0 016 0v2" />
                                            </svg>
                                        </span>
                                        <input type="password" id="r_password" name="password"
                                            placeholder="Min. 8 karakter" required autocomplete="new-password">
                                        <button type="button" class="toggle-pw" onclick="togglePw('r_password', this)">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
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
                                        <span class="ico">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                                <path d="M5 7V5a3 3 0 016 0v2" />
                                                <path d="M6 11l1.5 1.5L10 9" />
                                            </svg>
                                        </span>
                                        <input type="password" id="r_confirm" name="password_confirmation"
                                            placeholder="Ulangi password" required autocomplete="new-password">
                                        <button type="button" class="toggle-pw" onclick="togglePw('r_confirm', this)">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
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

                                <div class="divider">atau</div>

                                <div class="switch-link">
                                    Sudah punya akun? <button type="button" onclick="switchTab('login')">Masuk di
                                        sini</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
                <!-- end auth-form-container -->

            </div>
            <!-- end sheet-inner -->

        </div>
    </div>
    <!-- END AUTH SHEET -->


    <!-- ============================================================
       SWEETALERT BLADE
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
        handleAuthClick('login');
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
        handleAuthClick('register');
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
        handleAuthClick('login');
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
       JAVASCRIPT - FULL FIXED
    ============================================================ -->
    <script>
    // ============================================
    // HANDLE AUTH CLICK — SMART DETECTION
    // ============================================
    function handleAuthClick(mode) {
        var isMobile = window.innerWidth <= 520;
        var currentDevice = '{{ session('device_type', 'mobile') }}';

        console.log('🔑 Auth click:', { mode, isMobile, currentDevice });

        // Kalau desktop → redirect ke desktop auth
        if (!isMobile || currentDevice === 'desktop') {
            console.log('🔄 Redirecting to desktop auth...');
            window.location.href = '/?mode=' + mode;
            return;
        }

        // Kalau mobile → buka bottom sheet
        console.log('📱 Opening bottom sheet...');
        openSheet(mode);
    }

    // ============================================
    // REDIRECT KE DESKTOP KALAU LAYAR > 520px
    // ============================================
    (function() {
        var isMobile = window.innerWidth <= 520;

        // Kalau layar > 520px → redirect ke desktop
        if (!isMobile) {
            console.log('🔄 Switching to desktop...');
            // Update session dulu via fetch, baru redirect
            fetch('/switch-device/desktop', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(function() {
                window.location.href = '/';
            }).catch(function() {
                window.location.href = '/';
            });
            return;
        }

        // Kalau masih mobile, update session ke mobile
        var currentDevice = '{{ session('device_type', 'desktop') }}';
        if (isMobile && currentDevice === 'desktop') {
            console.log('🔄 Updating session to mobile...');
            fetch('/switch-device/mobile', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
        }
    })();

    // ============================================
    // RESIZE HANDLER
    // ============================================
    (function() {
        var lastWidth = window.innerWidth;
        var resizeTimer;

        function checkDeviceChange() {
            var newWidth = window.innerWidth;
            var isMobile = newWidth <= 520;

            if (Math.abs(newWidth - lastWidth) > 30) {
                var currentDevice = '{{ session('device_type', 'mobile') }}';
                var shouldBe = isMobile ? 'mobile' : 'desktop';

                if (currentDevice !== shouldBe) {
                    console.log('🔄 Resize: switching to', shouldBe);
                    fetch('/switch-device/' + shouldBe, {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(function() {
                        window.location.reload();
                    });
                }
                lastWidth = newWidth;
            }
        }

        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(checkDeviceChange, 300);
        });
    })();

    // ============================================
    // CODE LINE REVEAL
    // ============================================
    (function() {
        var lines = document.querySelectorAll('.code-line');
        var delays = [0, 160, 300, 420, 540, 700, 860, 1000];
        lines.forEach(function(l, i) {
            setTimeout(function() {
                l.classList.add('visible');
            }, delays[i] || i * 150);
        });
    })();

    // ============================================
    // SHEET OPEN / CLOSE
    // ============================================
    var overlay = document.getElementById('authOverlay');

    function openSheet(mode) {
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';

        var wrapper = document.getElementById('formWrapper');
        wrapper.style.transition = 'none';

        if (mode === 'login') {
            wrapper.classList.remove('slide-register');
            wrapper.classList.add('slide-login');
        } else {
            wrapper.classList.remove('slide-login');
            wrapper.classList.add('slide-register');
        }

        wrapper.offsetHeight;
        wrapper.style.transition = '';

        var tabs = document.querySelectorAll('.auth-tab');
        tabs.forEach(function(t) {
            t.classList.toggle('active', t.dataset.tab === mode);
        });

        currentTab = mode;

        if (history.pushState) history.replaceState(null, '', location.pathname + '?mode=' + mode);
    }

    function closeSheet() {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
        var url = new URL(window.location);
        url.searchParams.delete('mode');
        window.history.replaceState({}, '', url);
        if (history.pushState) history.replaceState(null, '', location.pathname);
    }

    overlay.addEventListener('click', function(e) {
        if (e.target === this) closeSheet();
    });

    // ============================================
    // TAB SWITCH - SLIDE ANIMATION
    // ============================================
    var currentTab = 'login';
    var formWrapper = document.getElementById('formWrapper');
    var isAnimating = false;

    function switchTab(tab) {
        if (tab === currentTab || isAnimating) return;

        isAnimating = true;

        var tabs = document.querySelectorAll('.auth-tab');

        tabs.forEach(function(t) {
            t.classList.toggle('active', t.dataset.tab === tab);
        });

        if (tab === 'login') {
            formWrapper.classList.remove('slide-register');
            formWrapper.classList.add('slide-login');
        } else {
            formWrapper.classList.remove('slide-login');
            formWrapper.classList.add('slide-register');
        }

        currentTab = tab;

        setTimeout(function() {
            isAnimating = false;
        }, 650);

        if (history.pushState) {
            history.replaceState(null, '', location.pathname + '?mode=' + tab);
        }
    }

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
    // AUTO-OPEN FROM URL - MOBILE
    // ============================================
    (function() {
        var mode = new URLSearchParams(location.search).get('mode');

        if (mode === 'login' || mode === 'register') {
            console.log('🔓 Mode detected in URL:', mode);
            setTimeout(function() {
                openSheet(mode);
            }, 400);
            return;
        }

        var hasOpened = sessionStorage.getItem('auth_sheet_opened');
        if (hasOpened) {
            console.log('⏭️ Auth sheet already opened, skipping...');
            return;
        }

        var hasError = document.querySelector('.swal2-popup') !== null;
        if (hasError) {
            console.log('⚠️ Error detected, opening sheet...');
            setTimeout(function() {
                openSheet('login');
                sessionStorage.setItem('auth_sheet_opened', 'true');
            }, 500);
            return;
        }

        console.log('✅ No auto-open needed');
    })();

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

    document.querySelector('#loginForm form').addEventListener('submit', function(e) {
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

    document.querySelector('#registerForm form').addEventListener('submit', function(e) {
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
    // RESET FUNCTION (for testing)
    // ============================================
    function resetAuthState() {
        sessionStorage.removeItem('auth_sheet_opened');
        sessionStorage.removeItem('deviceMode');
        localStorage.removeItem('showAuth');
        var url = new URL(window.location);
        url.searchParams.delete('mode');
        window.history.replaceState({}, '', url);
        window.location.reload();
    }

    // Tambahkan reset button (hidden)
    document.addEventListener('DOMContentLoaded', function() {
        var resetBtn = document.createElement('button');
        resetBtn.textContent = '🔄';
        resetBtn.style.cssText =
            'position:fixed;bottom:10px;right:10px;font-size:16px;padding:4px 8px;background:rgba(0,0,0,0.05);border:1px solid #ddd;border-radius:50%;z-index:9999;opacity:0.3;cursor:pointer;width:32px;height:32px;display:flex;align-items:center;justify-content:center;';
        resetBtn.title = 'Reset Auth State';
        resetBtn.onclick = resetAuthState;
        document.body.appendChild(resetBtn);
    });

    console.log('EduCode Mobile Landing loaded');
    console.log('🔧 Device type:', '{{ session('device_type', 'mobile') }}');
    console.log('📱 Window width:', window.innerWidth);
    </script>

</body>

</html>
