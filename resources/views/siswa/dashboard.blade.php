<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
        /* ============================================
           ROOT VARIABLES
        ============================================ */
        :root {
            --blue: #4361ee;
            --blue-light: #eef0fd;
            --blue-mid: #7b8ff7;
            --purple: #7c3aed;
            --cyan: #06b6d4;
            --green: #10b981;
            --amber: #f59e0b;
            --red: #ef4444;
            --ink: #0f172a;
            --ink-2: #334155;
            --ink-3: #94a3b8;
            --surface: #ffffff;
            --base: #f8fafc;
            --line: #e2e8f0;
            --r-sm: 8px;
            --r-md: 12px;
            --r-lg: 16px;
            --r-xl: 20px;
            --r-2xl: 24px;
            --r-full: 999px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, .08);
            --shadow-lg: 0 12px 40px rgba(0, 0, 0, .12);
            --nav-h: 60px;
            --font: 'Nunito', sans-serif;
            --mono: 'JetBrains Mono', monospace;
            --gap: 12px;
            --transition: all .2s cubic-bezier(.4, 0, .2, 1);
            --tap: 40px;
        }

        /* ============================================
           RESET & BASE
        ============================================ */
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
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            cursor: pointer;
            border: none;
            background: none;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
            border-radius: 6px;
        }

        @media (hover: hover) and (pointer: fine) {
            .hoverable:hover {
                box-shadow: var(--shadow-md);
                transform: translateY(-2px);
                border-color: transparent;
            }
        }

        .hoverable:active {
            transform: scale(.98);
        }

        /* ============================================
           NAVBAR
        ============================================ */
        .topnav {
            position: sticky;
            top: 0;
            z-index: 300;
            height: var(--nav-h);
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 10px;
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
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            font-size: 10px;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .brand-name {
            color: var(--ink);
        }
        .brand-name span {
            color: var(--blue);
        }

        .nav-spacer {
            flex: 1;
        }

        .nav-greeting {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink-2);
            display: flex;
            align-items: center;
            gap: 6px;
            max-width: 200px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .nav-greeting .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .18);
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%,
            100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            background: none;
            border: 1.5px solid var(--line);
            color: var(--ink-3);
            padding: 6px 14px;
            border-radius: var(--r-sm);
            font-size: 13px;
            font-weight: 700;
            transition: var(--transition);
            min-height: var(--tap);
            flex-shrink: 0;
        }

        @media (hover: hover) and (pointer: fine) {
            .logout-btn:hover {
                background: #fee2e2;
                border-color: #fca5a5;
                color: var(--red);
            }
        }

        .logout-btn:active {
            background: #fee2e2;
            border-color: #fca5a5;
            color: var(--red);
        }

        .logout-btn i {
            font-size: 16px;
        }

        /* ============================================
           PAGE
        ============================================ */
        .page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 18px 16px 40px;
        }

        /* ============================================
           HERO
        ============================================ */
        .hero {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            border-radius: var(--r-xl);
            padding: 22px 28px;
            margin-bottom: var(--gap);
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(67, 97, 238, .25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            top: -120px;
            right: -80px;
            background: rgba(255, 255, 255, .06);
            pointer-events: none;
        }

        .hero-left {
            position: relative;
            z-index: 1;
            flex: 1;
            min-width: 180px;
        }

        .hero-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            opacity: .6;
            margin-bottom: 2px;
        }

        .hero h1 {
            font-size: 1.45rem;
            font-weight: 900;
            line-height: 1.2;
            letter-spacing: -0.4px;
            margin-bottom: 3px;
        }

        .hero p {
            font-size: 13px;
            opacity: .8;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .hero-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: var(--r-full);
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .hero-pill i {
            font-size: 13px;
            opacity: .85;
        }

        .hero-right {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .hero-ring {
            width: 78px;
            height: 78px;
            position: relative;
            flex-shrink: 0;
        }

        .hero-ring svg {
            transform: rotate(-90deg);
            width: 78px;
            height: 78px;
        }

        .hero-ring .bg {
            fill: none;
            stroke: rgba(255, 255, 255, .14);
            stroke-width: 6;
        }

        .hero-ring .fill {
            fill: none;
            stroke: rgba(255, 255, 255, .95);
            stroke-width: 6;
            stroke-linecap: round;
            stroke-dasharray: 215.9;
            stroke-dashoffset: calc(215.9 - (215.9 * var(--pct, 0)) / 100);
            transition: stroke-dashoffset 1.2s cubic-bezier(.34, 1.56, .64, 1);
            filter: drop-shadow(0 0 6px rgba(255, 255, 255, .3));
        }

        .hero-ring .inner {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .hero-ring .num {
            font-size: 1.15rem;
            font-weight: 900;
            font-family: 'JetBrains Mono', monospace;
            line-height: 1;
        }

        .hero-ring .lbl {
            font-size: 7.5px;
            opacity: .65;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* ============================================
           STATS
        ============================================ */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--gap);
            margin-bottom: var(--gap);
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, .06);
            min-width: 0;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
            color: #fff;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #6d8bff 0%, var(--blue) 100%);
            box-shadow: 0 6px 14px -4px rgba(67, 97, 238, .55);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #34d399 0%, var(--green) 100%);
            box-shadow: 0 6px 14px -4px rgba(16, 185, 129, .5);
        }

        .stat-icon.amber {
            background: linear-gradient(135deg, #fbbf24 0%, var(--amber) 100%);
            box-shadow: 0 6px 14px -4px rgba(245, 158, 11, .5);
        }

        .stat-body {
            min-width: 0;
        }

        .stat-body .num {
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1;
            font-family: 'JetBrains Mono', monospace;
            color: var(--ink);
            letter-spacing: -0.5px;
        }

        .stat-body .lbl {
            font-size: 11.5px;
            color: var(--ink-3);
            font-weight: 600;
            margin-top: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ============================================
           SECTION HEAD
        ============================================ */
        .section-head {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-bottom: 10px;
            margin-top: 4px;
        }

        /* ============================================
           MENU GRID
        ============================================ */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--gap);
            margin-bottom: var(--gap);
        }

        .menu-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            transition: var(--transition);
            position: relative;
            box-shadow: var(--shadow-sm);
            min-height: 96px;
            justify-content: center;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: var(--r-lg) var(--r-lg) 0 0;
            opacity: 0;
            transition: var(--transition);
        }

        .menu-card.c-blue::before {
            background: var(--blue);
        }
        .menu-card.c-red::before {
            background: var(--red);
        }
        .menu-card.c-cyan::before {
            background: var(--cyan);
        }
        .menu-card.c-green::before {
            background: var(--green);
        }

        @media (hover: hover) and (pointer: fine) {
            .menu-card:hover::before {
                opacity: 1;
            }
        }

        .menu-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 20px;
            color: #fff;
        }

        .menu-icon.blue {
            background: linear-gradient(135deg, #6d8bff 0%, var(--blue) 100%);
            box-shadow: 0 6px 14px -4px rgba(67, 97, 238, .5);
        }
        .menu-icon.red {
            background: linear-gradient(135deg, #f87171 0%, var(--red) 100%);
            box-shadow: 0 6px 14px -4px rgba(239, 68, 68, .45);
        }
        .menu-icon.cyan {
            background: linear-gradient(135deg, #22d3ee 0%, var(--cyan) 100%);
            box-shadow: 0 6px 14px -4px rgba(6, 182, 212, .45);
        }
        .menu-icon.green {
            background: linear-gradient(135deg, #34d399 0%, var(--green) 100%);
            box-shadow: 0 6px 14px -4px rgba(16, 185, 129, .45);
        }

        .menu-text h4 {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 1px;
        }

        .menu-text p {
            font-size: 11px;
            color: var(--ink-3);
            font-weight: 500;
            line-height: 1.3;
        }

        .menu-arrow {
            display: none;
        }

        /* ============================================
           QUOTE CARD
        ============================================ */
        .quote-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 18px 24px;
            position: relative;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .quote-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, var(--blue) 0%, var(--purple) 100%);
            border-radius: var(--r-lg) 0 0 var(--r-lg);
        }

        .quote-left {
            flex: 1;
            min-width: 200px;
            padding-left: 4px;
        }

        .quote-tag {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quote-tag::before {
            content: '';
            width: 14px;
            height: 2px;
            background: var(--blue);
            border-radius: 2px;
            flex-shrink: 0;
        }

        .quote-container {
            position: relative;
            min-height: 58px;
        }

        .quote-item {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: translateY(6px);
            transition: opacity .6s ease, transform .6s ease;
            pointer-events: none;
        }

        .quote-item.active {
            position: relative;
            inset: auto;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .quote-en {
            font-size: 14px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.4;
            font-style: italic;
        }

        .quote-id {
            font-size: 12px;
            color: var(--ink-3);
            font-weight: 500;
            line-height: 1.35;
            margin-top: 3px;
        }

        .quote-author {
            font-size: 12px;
            font-weight: 800;
            color: var(--blue);
            margin-top: 5px;
            display: block;
        }

        .quote-right {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .quote-dots {
            display: flex;
            gap: 6px;
        }

        .qdot {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
        }

        .qdot::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--line);
            transition: var(--transition);
            display: block;
        }

        .qdot.active::before {
            background: var(--blue);
            width: 18px;
            border-radius: 3px;
        }

        /* ============================================
           MODAL
        ============================================ */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .5);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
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
            border-radius: var(--r-xl);
            width: 100%;
            max-width: 380px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            animation: modalPop .3s cubic-bezier(.34, 1.56, .64, 1);
            border: 1px solid var(--line);
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(.94) translateY(12px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-head {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            padding: 22px 20px;
            text-align: center;
            color: #fff;
        }

        .modal-head h2 {
            font-size: 16px;
            font-weight: 900;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .modal-head i {
            font-size: 20px;
        }

        .modal-body {
            padding: 24px 20px 18px;
            text-align: center;
        }

        .modal-body p {
            font-size: 13px;
            color: var(--ink-3);
            font-weight: 500;
        }

        .score-num {
            font-size: 3.5rem;
            font-weight: 900;
            font-family: 'JetBrains Mono', monospace;
            color: var(--blue);
            letter-spacing: -2px;
            line-height: 1;
            margin: 8px 0 2px;
        }

        .modal-foot {
            padding: 12px 20px 18px;
            border-top: 1px solid var(--line);
            text-align: center;
        }

        .btn-modal-ok {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            color: #fff;
            border: none;
            padding: 11px 28px;
            border-radius: var(--r-full);
            font-size: 13.5px;
            font-weight: 800;
            transition: var(--transition);
            box-shadow: 0 4px 16px rgba(67, 97, 238, .35);
            min-height: var(--tap);
            width: 100%;
        }

        @media (hover: hover) and (pointer: fine) {
            .btn-modal-ok:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 28px rgba(67, 97, 238, .45);
            }
        }

        .btn-modal-ok:active {
            transform: scale(.97);
        }

        .btn-modal-ok i {
            font-size: 16px;
        }

        /* ============================================
           WELCOME MODAL - tema disesuaikan & font lebih besar
        ============================================ */
        .welcome-modal .modal-box {
            max-width: 420px;
        }
        .welcome-modal .modal-body p:first-of-type {
            font-size: 20px;
            font-weight: 700;
            color: var(--ink);
        }
        .welcome-modal .modal-body p {
            font-size: 16px;
            color: var(--ink-2);
            margin-bottom: 6px;
        }
        .welcome-modal .modal-body p:last-of-type {
            font-size: 13px;
            color: var(--ink-3);
            margin-top: 4px;
        }
        .welcome-feature-grid {
            margin: 16px 0;
            text-align: left;
            background: var(--base);
            padding: 16px 18px;
            border-radius: 12px;
            font-size: 15px;
            color: var(--ink-2);
        }
        .welcome-feature-grid .item {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 10px;
        }
        .welcome-feature-grid .item:last-child {
            margin-bottom: 0;
        }
        .welcome-feature-grid .item i {
            font-size: 20px;
            flex-shrink: 0;
        }
        .welcome-feature-grid .item span {
            line-height: 1.3;
        }

        /* ============================================
           PANDUAN MODERN
        ============================================ */
        .tour-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 9998;
            display: none;
            pointer-events: none;
        }

        .tour-overlay.active {
            display: block;
            pointer-events: auto;
        }

        .tour-highlight {
            position: fixed;
            z-index: 9999;
            border-radius: 12px;
            box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.55), 0 0 0 3px rgba(67, 97, 238, 0.9), 0 0 40px rgba(67, 97, 238, 0.4);
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: none;
            background: transparent;
            opacity: 0;
            transform: scale(0.95);
        }

        .tour-highlight.show {
            opacity: 1;
            transform: scale(1);
        }

        .tour-tooltip {
            position: fixed;
            z-index: 10001;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(8px);
            border-radius: 16px;
            padding: 22px 26px;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: auto;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .tour-tooltip.show {
            opacity: 1;
            transform: translateY(0);
        }

        .tour-tooltip .step-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 4px;
        }

        .tour-tooltip h3 {
            font-size: 20px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .tour-tooltip p {
            font-size: 14px;
            color: var(--ink-2);
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .tour-tooltip .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tour-tooltip .btn-skip {
            background: none;
            border: none;
            color: var(--ink-3);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            padding: 6px 10px;
            transition: color 0.2s;
        }

        .tour-tooltip .btn-skip:hover {
            color: var(--ink);
        }

        .tour-tooltip .btn-nav {
            background: var(--blue);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
            min-width: 80px;
        }

        .tour-tooltip .btn-nav:hover {
            background: #4338CA;
        }

        .tour-tooltip .btn-nav:active {
            transform: scale(0.96);
        }

        .tour-tooltip .btn-nav.outline {
            background: transparent;
            color: var(--blue);
            border: 2px solid var(--blue);
            min-width: 60px;
            padding: 6px 14px;
        }

        .tour-tooltip .btn-nav.outline:hover {
            background: var(--blue-light);
        }

        .tour-tooltip .dots {
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: center;
            margin-top: 12px;
        }

        .tour-tooltip .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--line);
            transition: background 0.3s, transform 0.3s;
            cursor: pointer;
        }

        .tour-tooltip .dot.active {
            background: var(--blue);
            transform: scale(1.3);
        }

        /* ============================================
           FLOATING HELP BUTTON
        ============================================ */
        .help-fab {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9997;
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            color: #fff;
            border: none;
            padding: 12px 22px;
            border-radius: 50px;
            box-shadow: 0 4px 24px rgba(67, 97, 238, .45);
            transition: var(--transition);
            cursor: pointer;
            font-family: var(--font);
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        .help-fab:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 36px rgba(67, 97, 238, .6);
        }

        .help-fab:active {
            transform: scale(0.95);
        }

        .help-fab .icon {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            line-height: 1;
            font-family: 'Nunito', sans-serif;
        }

        .help-fab .label {
            font-size: 15px;
            font-weight: 700;
        }

        .help-fab .help-tooltip {
            position: absolute;
            bottom: calc(100% + 12px);
            right: 0;
            background: rgba(0, 0, 0, .8);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 10px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease, transform .25s ease;
            transform: translateY(6px);
            font-family: var(--font);
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
        }

        .help-fab .help-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            right: 24px;
            border: 6px solid transparent;
            border-top-color: rgba(0, 0, 0, .8);
        }

        .help-fab:hover .help-tooltip,
        .help-fab:focus .help-tooltip {
            opacity: 1;
            transform: translateY(0);
        }

        .help-fab:active .help-tooltip {
            opacity: 1;
            transform: translateY(0);
        }

        /* ============================================
           RESPONSIVE - MOBILE
        ============================================ */
        @media (max-width: 820px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .hero {
                padding: 20px 22px;
            }
        }

        @media (max-width: 640px) {
            .topnav {
                padding: 0 14px;
                height: 56px;
                gap: 6px;
            }
            .brand {
                font-size: 15px;
                gap: 6px;
            }
            .brand-mark {
                width: 28px;
                height: 28px;
                font-size: 9px;
            }
            .nav-greeting {
                display: none;
            }

            .logout-btn {
                padding: 6px 10px;
                font-size: 0;
                width: var(--tap);
                min-width: var(--tap);
            }
            .logout-btn i {
                font-size: 18px;
            }

            .page {
                padding: 12px 10px 30px;
            }

            .hero {
                padding: 16px 16px;
                border-radius: var(--r-lg);
                gap: 12px;
                flex-wrap: nowrap;
                align-items: center;
            }
            .hero::before {
                display: none;
            }
            .hero h1 {
                font-size: 1.1rem;
            }
            .hero p {
                font-size: 12px;
                margin-bottom: 6px;
            }
            .hero-pills {
                display: none;
            }
            .hero-right {
                flex-shrink: 0;
            }
            .hero-ring {
                width: 56px;
                height: 56px;
            }
            .hero-ring svg {
                width: 56px;
                height: 56px;
            }
            .hero-ring .num {
                font-size: 0.85rem;
            }
            .hero-ring .lbl {
                font-size: 6px;
            }

            .stats-row {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .stats-row .stat-card:nth-child(3) {
                grid-column: 1 / -1;
            }
            .stat-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 14px;
                gap: 8px;
                border-radius: var(--r-md);
                box-shadow: 0 2px 8px -2px rgba(15, 23, 42, .06);
            }
            .stats-row .stat-card:nth-child(3) {
                flex-direction: row;
                align-items: center;
            }
            .stat-body {
                display: flex;
                flex-direction: column;
                gap: 0;
            }
            .stats-row .stat-card:nth-child(3) .stat-body {
                flex-direction: row;
                align-items: baseline;
                gap: 6px;
            }
            .stat-icon {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }
            .stat-body .num {
                font-size: 1.2rem;
            }
            .stat-body .lbl {
                font-size: 10.5px;
                margin-top: 1px;
            }

            .section-head {
                font-size: 10px;
                margin-bottom: 8px;
                margin-top: 10px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 0;
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: var(--r-lg);
                overflow: hidden;
                box-shadow: var(--shadow-sm);
            }
            .menu-card {
                flex-direction: row;
                text-align: left;
                justify-content: flex-start;
                border: none;
                border-radius: 0;
                border-bottom: 1px solid var(--line);
                box-shadow: none;
                padding: 12px 14px;
                min-height: 52px;
                gap: 10px;
            }
            .menu-card:last-child {
                border-bottom: none;
            }
            .menu-card::before {
                top: 0;
                bottom: 0;
                left: 0;
                right: auto;
                width: 3px;
                height: auto;
                border-radius: 0;
            }
            .menu-icon {
                width: 36px;
                height: 36px;
                font-size: 16px;
                flex-shrink: 0;
            }
            .menu-text {
                flex: 1;
                min-width: 0;
            }
            .menu-text h4 {
                font-size: 13px;
            }
            .menu-text p {
                font-size: 11px;
            }
            .menu-arrow {
                display: inline-flex;
                color: var(--line);
                font-size: 16px;
            }

            .quote-card {
                padding: 14px 16px;
                flex-direction: column;
                gap: 8px;
                border-radius: var(--r-lg);
            }
            .quote-left {
                min-width: unset;
                width: 100%;
                padding-left: 0;
            }
            .quote-container {
                min-height: 52px;
            }
            .quote-en {
                font-size: 13px;
            }
            .quote-id {
                font-size: 11px;
            }
            .quote-author {
                font-size: 11px;
            }
            .quote-right {
                width: 100%;
                flex-direction: row;
                justify-content: center;
            }

            .modal-box {
                max-width: 100%;
                margin: 0 8px;
                border-radius: var(--r-lg);
            }
            .modal-head {
                padding: 16px 14px;
            }
            .modal-body {
                padding: 18px 14px 14px;
            }
            .score-num {
                font-size: 2.8rem;
            }
            .modal-foot {
                padding: 10px 14px 14px;
            }

            .help-fab {
                bottom: 16px;
                right: 16px;
                padding: 10px 16px;
                font-size: 13px;
                gap: 8px;
                border-radius: 40px;
            }
            .help-fab .icon {
                font-size: 17px;
            }
            .help-fab .label {
                font-size: 13px;
            }
            .help-fab .help-tooltip {
                font-size: 11px;
                padding: 5px 10px;
                white-space: normal;
                max-width: 140px;
                right: -8px;
            }
            .help-fab .help-tooltip::after {
                right: 16px;
            }

            .tour-tooltip {
                max-width: 300px;
                width: 90%;
                padding: 16px 18px;
                border-radius: 20px;
                max-height: 80vh;
                overflow-y: auto;
            }
            .tour-tooltip h3 {
                font-size: 17px;
            }
            .tour-tooltip p {
                font-size: 13px;
            }
            .tour-tooltip .actions {
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px;
            }
            .tour-tooltip .btn-nav {
                padding: 6px 16px;
                font-size: 13px;
                min-width: 70px;
            }
            .tour-tooltip .btn-nav.outline {
                padding: 4px 12px;
                min-width: 50px;
            }
            .tour-tooltip .btn-skip {
                font-size: 13px;
            }
            .tour-highlight {
                border-radius: 8px;
                box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.6), 0 0 0 2px rgba(67, 97, 238, 0.9), 0 0 30px rgba(67, 97, 238, 0.4);
            }

            .welcome-modal .modal-box {
                max-width: 100%;
            }
            .welcome-modal .modal-body p:first-of-type {
                font-size: 18px;
            }
            .welcome-modal .modal-body p {
                font-size: 15px;
            }
            .welcome-feature-grid {
                font-size: 14px;
                padding: 14px 16px;
            }
            .welcome-feature-grid .item i {
                font-size: 18px;
            }
        }

        @media (max-width: 380px) {
            .hero h1 {
                font-size: 1rem;
            }
            .brand-name {
                display: none;
            }
            .hero-ring {
                width: 48px;
                height: 48px;
            }
            .hero-ring svg {
                width: 48px;
                height: 48px;
            }
            .hero-ring .num {
                font-size: 0.75rem;
            }
            .hero-ring .lbl {
                font-size: 5.5px;
            }
            .stat-body .num {
                font-size: 1.1rem;
            }
            .menu-card {
                padding: 10px 12px;
                min-height: 48px;
            }
            .menu-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
            .menu-text h4 {
                font-size: 12px;
            }
            .menu-text p {
                font-size: 10px;
            }
            .quote-en {
                font-size: 12px;
            }
            .quote-id {
                font-size: 10px;
            }
            .tour-tooltip {
                padding: 14px 16px;
                max-width: 280px;
                max-height: 85vh;
            }
            .tour-tooltip h3 {
                font-size: 16px;
            }
            .tour-tooltip p {
                font-size: 12px;
            }
            .help-fab {
                bottom: 12px;
                right: 12px;
                padding: 8px 14px;
                font-size: 12px;
                gap: 6px;
            }
            .help-fab .icon {
                font-size: 15px;
            }
            .help-fab .label {
                font-size: 12px;
            }
            .help-fab .help-tooltip {
                font-size: 10px;
                padding: 4px 8px;
                max-width: 120px;
            }
            .welcome-modal .modal-body p:first-of-type {
                font-size: 16px;
            }
            .welcome-modal .modal-body p {
                font-size: 14px;
            }
            .welcome-feature-grid {
                font-size: 13px;
                padding: 12px 14px;
            }
            .welcome-feature-grid .item i {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="topnav">
        <a href="/siswa/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>
        <div class="nav-spacer"></div>
        <div class="nav-greeting">
            <span class="dot"></span>
            {{ Auth::user()->name }}
        </div>

        <form action="/logout" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="ti ti-logout"></i>
                <span>Keluar</span>
            </button>
        </form>
    </nav>

    <!-- PAGE -->
    <main class="page">

        @php
        $totalMateri = \App\Models\Materi::distinct('urutan')->count('urutan');
        $materiSelesai = Auth::user()->materi_selesai;
        $materiTersisa = max(0, $totalMateri - $materiSelesai);
        $pct = $totalMateri > 0 ? round(($materiSelesai / $totalMateri) * 100) : 0;
        @endphp

        <!-- HERO -->
        <div class="hero">
            <div class="hero-left">
                <div class="hero-label">Dashboard Siswa</div>
                <h1>Halo, {{ Auth::user()->name }}!</h1>
                <p>Ayo lanjut belajar dan raih pencapaianmu.</p>
                <div class="hero-pills">
                    <span class="hero-pill">
                        <i class="ti ti-book"></i>
                        {{ $materiTersisa }} materi tersisa
                    </span>
                    <span class="hero-pill">
                        <i class="ti ti-check"></i>
                        {{ $materiSelesai }} selesai
                    </span>
                </div>
            </div>
            <div class="hero-right">
                <div class="hero-ring">
                    <svg viewBox="0 0 100 100">
                        <circle class="bg" cx="50" cy="50" r="34.5" />
                        <circle class="fill" cx="50" cy="50" r="34.5" style="--pct:{{ $pct }}" />
                    </svg>
                    <div class="inner">
                        <span class="num">{{ $pct }}%</span>
                        <span class="lbl">Progress</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-row">
            <div class="stat-card hoverable">
                <div class="stat-icon blue"><i class="ti ti-book"></i></div>
                <div class="stat-body">
                    <div class="num">{{ $materiSelesai }}</div>
                    <div class="lbl">Materi Selesai</div>
                </div>
            </div>
            <div class="stat-card hoverable">
                <div class="stat-icon green"><i class="ti ti-chart-pie"></i></div>
                <div class="stat-body">
                    <div class="num">{{ $pct }}%</div>
                    <div class="lbl">Progress Belajar</div>
                </div>
            </div>
            <div class="stat-card hoverable">
                <div class="stat-icon amber"><i class="ti ti-clock"></i></div>
                <div class="stat-body">
                    <div class="num">{{ $materiTersisa }}</div>
                    <div class="lbl">Materi Tersisa</div>
                </div>
            </div>
        </div>

        <!-- MENU -->
        <div class="section-head">Menu Pembelajaran</div>
        <div class="menu-grid" id="menuGrid">
            <a href="{{ route('siswa.materi.index') }}" class="menu-card hoverable c-blue" data-tour="0">
                <div class="menu-icon blue"><i class="ti ti-book"></i></div>
                <div class="menu-text">
                    <h4>Materi</h4>
                    <p>Pelajari materi interaktif</p>
                </div>
                <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
            </a>

            <a href="{{ route('siswa.tes.index') }}" class="menu-card hoverable c-red" data-tour="1">
                <div class="menu-icon red"><i class="ti ti-file-text"></i></div>
                <div class="menu-text">
                    <h4>Tes</h4>
                    <p>Uji pemahamanmu</p>
                </div>
                <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
            </a>

            <a href="{{ route('siswa.latihan.index') }}" class="menu-card hoverable c-cyan" data-tour="2">
                <div class="menu-icon cyan"><i class="ti ti-notes"></i></div>
                <div class="menu-text">
                    <h4>Latihan</h4>
                    <p>Latihan soal pemantapan</p>
                </div>
                <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
            </a>

            <a href="{{ route('praktik') }}" class="menu-card hoverable c-green" data-tour="3">
                <div class="menu-icon green"><i class="ti ti-code"></i></div>
                <div class="menu-text">
                    <h4>Praktik</h4>
                    <p>Tulis kode C++ langsung</p>
                </div>
                <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
            </a>
        </div>

        <!-- QUOTE -->
        <div class="section-head">Kata-kata Motivasi</div>
        <div class="quote-card">
            <div class="quote-left">
                <div class="quote-tag">Quote of the day</div>
                <div class="quote-container">
                    <div class="quote-item active">
                        <div class="quote-en">"Programming isn't about what you know; it's about what you can figure
                            out."
                        </div>
                        <div class="quote-id">"Programming bukan tentang apa yang kamu tahu, tapi tentang apa yang bisa
                            kamu cari tahu."</div>
                        <span class="quote-author">— Chris Pine</span>
                    </div>
                    <div class="quote-item">
                        <div class="quote-en">"The best way to learn programming is by doing."</div>
                        <div class="quote-id">"Cara terbaik belajar programming adalah dengan langsung mencoba."</div>
                        <span class="quote-author">— Anonymous</span>
                    </div>
                    <div class="quote-item">
                        <div class="quote-en">"First, solve the problem. Then, write the code."</div>
                        <div class="quote-id">"Pertama, selesaikan masalahnya. Kemudian, baru tulis kodenya."</div>
                        <span class="quote-author">— John Johnson</span>
                    </div>
                    <div class="quote-item">
                        <div class="quote-en">"Programming is thinking, not typing."</div>
                        <div class="quote-id">"Programming adalah tentang berpikir, bukan sekadar mengetik."</div>
                        <span class="quote-author">— Casey Patton</span>
                    </div>
                    <div class="quote-item">
                        <div class="quote-en">"Every expert was once a beginner."</div>
                        <div class="quote-id">"Setiap ahli pernah menjadi pemula."</div>
                        <span class="quote-author">— Helen Hayes</span>
                    </div>
                </div>
            </div>
            <div class="quote-right">
                <div class="quote-dots" id="quoteDots">
                    <button class="qdot active" data-i="0" aria-label="Quote 1"></button>
                    <button class="qdot" data-i="1" aria-label="Quote 2"></button>
                    <button class="qdot" data-i="2" aria-label="Quote 3"></button>
                    <button class="qdot" data-i="3" aria-label="Quote 4"></button>
                    <button class="qdot" data-i="4" aria-label="Quote 5"></button>
                </div>
            </div>
        </div>

    </main>

    <!-- MODALS -->
    @php
    $showTestModal = false; $testScore = null;
    $showLatihanModal = false; $latihanScore = null;
    if (session()->has('test_score')) { $testScore = session('test_score'); $showTestModal = true;
    session()->forget('test_score'); }
    if (session()->has('latihan_score')) { $latihanScore = session('latihan_score'); $showLatihanModal = true;
    session()->forget('latihan_score'); }
    @endphp

    @if($showTestModal)
    <div id="testModal" class="modal-backdrop show">
        <div class="modal-box">
            <div class="modal-head">
                <h2><i class="ti ti-file-text"></i> Hasil Tes</h2>
            </div>
            <div class="modal-body">
                <p>Selamat! Kamu telah menyelesaikan tes.</p>
                <div class="score-num">{{ $testScore }}%</div>
                <p>Skormu sudah tersimpan.</p>
            </div>
            <div class="modal-foot">
                <button class="btn-modal-ok" onclick="closeModal('testModal')">
                    <i class="ti ti-arrow-right"></i> Lanjut Belajar
                </button>
            </div>
        </div>
    </div>
    @endif

    @if($showLatihanModal)
    <div id="latihanModal" class="modal-backdrop show">
        <div class="modal-box">
            <div class="modal-head">
                <h2><i class="ti ti-notes"></i> Hasil Latihan</h2>
            </div>
            <div class="modal-body">
                <p>Selamat! Kamu telah menyelesaikan latihan.</p>
                <div class="score-num">{{ $latihanScore ?? 0 }}%</div>
                <p>Skormu sudah tersimpan.</p>
            </div>
            <div class="modal-foot">
                <button class="btn-modal-ok" onclick="closeModal('latihanModal')">
                    <i class="ti ti-arrow-right"></i> Lanjut Belajar
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- ========== WELCOME MODAL (untuk siswa baru) ========== -->
    @if(session('welcome'))
    <div id="welcomeModal" class="modal-backdrop show welcome-modal">
        <div class="modal-box">
            <div class="modal-head" style="background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);">
                <h2><i class="ti ti-celebration"></i> Selamat Datang!</h2>
            </div>
            <div class="modal-body">
                <p>Halo <strong>{{ Auth::user()->name }}</strong>!</p>
                <p>Kami sangat senang kamu bergabung di <strong>EduCode</strong>.</p>
                <p>Mulai petualangan belajarmu dengan menjelajahi menu di bawah ini.</p>
                <div class="welcome-feature-grid">
                    <div class="item">
                        <i class="ti ti-book" style="color: var(--blue);"></i>
                        <span>Pelajari materi interaktif</span>
                    </div>
                    <div class="item">
                        <i class="ti ti-file-text" style="color: var(--red);"></i>
                        <span>Ikuti tes untuk menguji pemahaman</span>
                    </div>
                    <div class="item">
                        <i class="ti ti-notes" style="color: var(--cyan);"></i>
                        <span>Kerjakan latihan soal</span>
                    </div>
                    <div class="item">
                        <i class="ti ti-code" style="color: var(--green);"></i>
                        <span>Praktikkan kode C++ langsung</span>
                    </div>
                </div>
                <p>Jangan ragu untuk bertanya jika ada yang membingungkan.</p>
            </div>
            <div class="modal-foot">
                <button id="welcomeStartBtn" class="btn-modal-ok" style="background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%); box-shadow: 0 4px 16px rgba(67, 97, 238, .35);">
                    <i class="ti ti-arrow-right"></i> Mulai Belajar
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- ========== PANDUAN MODERN ========== -->
    <!-- Overlay transparan -->
    <div class="tour-overlay" id="tourOverlay"></div>

    <!-- Highlight -->
    <div class="tour-highlight" id="tourHighlight"></div>

    <!-- Tooltip -->
    <div class="tour-tooltip" id="tourTooltip">
        <div class="step-label" id="tourStepLabel">Langkah 1 dari 4</div>
        <h3 id="tourTitle">Menu Materi</h3>
        <p id="tourDesc">Klik di sini untuk mengakses semua materi pembelajaran.</p>
        <div class="actions">
            <button class="btn-skip" id="skipBtn">Lewati</button>
            <div style="display:flex; align-items:center; gap:8px;">
                <button class="btn-nav outline" id="prevBtn" style="display:none;">Kembali</button>
                <button class="btn-nav" id="nextBtn">Lanjut</button>
            </div>
        </div>
        <div class="dots" id="tourDots"></div>
    </div>

    <!-- Floating Help Button -->
    <button class="help-fab" id="helpButton" aria-label="Bantuan panduan">
        <span class="icon">?</span>
        <span class="label">Bantuan</span>
        <span class="help-tooltip">Klik untuk panduan</span>
    </button>

    <script>
        // ============================================
        // MODAL (untuk tes & latihan)
        // ============================================
        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('show');
            if (id === 'testModal') {
                fetch('/clear-test-score', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
            }
        }

        document.querySelectorAll('.modal-backdrop').forEach(function(el) {
            el.addEventListener('click', function(e) {
                if (e.target === el) el.classList.remove('show');
            });
        });

        // ============================================
        // WELCOME MODAL - close & clear session + buka tour
        // ============================================
        function closeWelcomeModal() {
            const modal = document.getElementById('welcomeModal');
            if (modal) modal.classList.remove('show');
            // Hapus session welcome via AJAX
            fetch('/clear-welcome', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).catch(() => {});

            // Buka tour jika belum pernah
            if (!localStorage.getItem('app_tour_completed')) {
                setTimeout(function() {
                    if (typeof window.openTour === 'function') {
                        window.openTour();
                    } else {
                        // fallback: coba lagi nanti
                        setTimeout(function() {
                            if (typeof window.openTour === 'function') {
                                window.openTour();
                            }
                        }, 500);
                    }
                }, 300);
            }
        }

        // Event listener untuk tombol "Mulai Belajar" di welcome modal
        document.addEventListener('DOMContentLoaded', function() {
            const startBtn = document.getElementById('welcomeStartBtn');
            if (startBtn) {
                startBtn.addEventListener('click', closeWelcomeModal);
            }

            // Event listener untuk backdrop welcome modal (klik di luar)
            const welcomeModal = document.getElementById('welcomeModal');
            if (welcomeModal) {
                welcomeModal.addEventListener('click', function(e) {
                    if (e.target === this) closeWelcomeModal();
                });
            }
        });

        // ============================================
        // QUOTE ROTATOR
        // ============================================
        var quoteItems = document.querySelectorAll('.quote-item');
        var quoteDots = document.querySelectorAll('.qdot');
        var current = 0;
        var timer;

        function showQuote(i) {
            quoteItems[current].classList.remove('active');
            quoteDots[current].classList.remove('active');
            current = i;
            quoteItems[current].classList.add('active');
            quoteDots[current].classList.add('active');
        }

        function nextQuote() {
            showQuote((current + 1) % quoteItems.length);
        }

        function startTimer() {
            timer = setInterval(nextQuote, 5000);
        }

        function resetTimer() {
            clearInterval(timer);
            startTimer();
        }

        quoteDots.forEach(function(dot) {
            dot.addEventListener('click', function() {
                showQuote(parseInt(this.dataset.i));
                resetTimer();
            });
        });

        startTimer();

        // ============================================
        // PANDUAN MODERN
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            const steps = [
                { target: '.menu-card[data-tour="0"]', title: 'Menu Materi', desc: 'Klik di sini untuk mengakses semua materi pembelajaran. Materi tersedia dalam bentuk teks dan video. Kamu bisa belajar sesuai kecepatanmu sendiri.' },
                { target: '.menu-card[data-tour="1"]', title: 'Menu Tes', desc: 'Ini adalah halaman untuk mengerjakan soal pilihan ganda sebagai penilaian. Waktu pengerjaan dibatasi 1 jam, jadi pastikan kamu sudah siap.' },
                { target: '.menu-card[data-tour="2"]', title: 'Menu Latihan', desc: 'Berlatih soal pilihan ganda tanpa batas waktu. Cocok untuk menguji pemahaman sebelum mengikuti tes sebenarnya. Kamu bisa mengulang kapan saja.' },
                { target: '.menu-card[data-tour="3"]', title: 'Menu Praktik', desc: 'Halaman compiler interaktif untuk menulis kode C++. Setelah dicompile, kamu akan mendapat feedback dari AI berupa skor, kelebihan, kekurangan, dan saran perbaikan.' }
            ];

            const overlay = document.getElementById('tourOverlay');
            const highlight = document.getElementById('tourHighlight');
            const tooltip = document.getElementById('tourTooltip');
            const stepLabel = document.getElementById('tourStepLabel');
            const titleEl = document.getElementById('tourTitle');
            const descEl = document.getElementById('tourDesc');
            const nextBtn = document.getElementById('nextBtn');
            const prevBtn = document.getElementById('prevBtn');
            const skipBtn = document.getElementById('skipBtn');
            const helpBtn = document.getElementById('helpButton');
            const dotsContainer = document.getElementById('tourDots');

            // Validasi elemen penting ada
            if (!overlay || !highlight || !tooltip || !stepLabel || !titleEl || !descEl || !nextBtn || !prevBtn || !skipBtn || !helpBtn || !dotsContainer) {
                console.warn('Tour elements missing, tour disabled');
                return;
            }

            let currentStep = 0;
            let isOpen = false;

            // Buat dots
            steps.forEach((_, i) => {
                const dot = document.createElement('span');
                dot.className = 'dot' + (i === 0 ? ' active' : '');
                dot.dataset.index = i;
                dot.style.cursor = 'pointer';
                dot.addEventListener('click', function() {
                    goTo(parseInt(this.dataset.index));
                });
                dotsContainer.appendChild(dot);
            });

            function updateDots(index) {
                const dots = dotsContainer.querySelectorAll('.dot');
                dots.forEach((d, i) => {
                    d.classList.toggle('active', i === index);
                });
            }

            function positionTooltip(targetRect) {
                const tw = tooltip.offsetWidth || 340;
                const th = tooltip.offsetHeight || 280;
                const margin = 16;
                const scrollX = window.scrollX || window.pageXOffset;
                const scrollY = window.scrollY || window.pageYOffset;

                let top = targetRect.top + scrollY - th - margin;
                let left = targetRect.left + scrollX + (targetRect.width / 2) - (tw / 2);

                if (top < scrollY + 10) {
                    top = targetRect.bottom + scrollY + margin;
                }

                const minLeft = 10 + scrollX;
                const maxLeft = window.innerWidth + scrollX - tw - 10;
                left = Math.max(minLeft, Math.min(left, maxLeft));

                if (top < scrollY + 10) {
                    top = scrollY + 10;
                }
                if (top + th > window.innerHeight + scrollY - 10) {
                    top = window.innerHeight + scrollY - th - 10;
                }

                tooltip.style.left = left + 'px';
                tooltip.style.top = top + 'px';
                tooltip.style.transform = '';
            }

            function updateStep(index) {
                const step = steps[index];
                if (!step) return;

                stepLabel.textContent = 'Langkah ' + (index + 1) + ' dari ' + steps.length;
                titleEl.textContent = step.title;
                descEl.textContent = step.desc;

                prevBtn.style.display = index === 0 ? 'none' : 'inline-block';
                nextBtn.textContent = index === steps.length - 1 ? 'Selesai' : 'Lanjut';

                const targetEl = document.querySelector(step.target);
                if (targetEl) {
                    const rect = targetEl.getBoundingClientRect();
                    const scrollX = window.scrollX || window.pageXOffset;
                    const scrollY = window.scrollY || window.pageYOffset;

                    highlight.style.left = (rect.left + scrollX) + 'px';
                    highlight.style.top = (rect.top + scrollY) + 'px';
                    highlight.style.width = rect.width + 'px';
                    highlight.style.height = rect.height + 'px';
                    highlight.classList.add('show');

                    positionTooltip(rect);
                    tooltip.classList.add('show');
                } else {
                    highlight.classList.remove('show');
                    tooltip.style.left = '50%';
                    tooltip.style.top = '50%';
                    tooltip.style.transform = 'translate(-50%, -50%)';
                    tooltip.classList.add('show');
                    console.warn('Target element not found:', step.target);
                }

                updateDots(index);
                currentStep = index;
            }

            function goTo(index) {
                if (index < 0) index = 0;
                if (index >= steps.length) index = steps.length - 1;
                updateStep(index);
            }

            function openTour() {
                if (isOpen) return;
                isOpen = true;
                overlay.classList.add('active');
                highlight.classList.add('show');
                tooltip.classList.add('show');
                document.body.style.overflow = 'hidden';
                updateStep(0);
                console.log('Tour opened');
            }

            // Expose ke global agar bisa dipanggil dari welcome modal
            window.openTour = openTour;

            function closeTour() {
                if (!isOpen) return;
                isOpen = false;
                overlay.classList.remove('active');
                highlight.classList.remove('show');
                tooltip.classList.remove('show');
                document.body.style.overflow = 'auto';
                localStorage.setItem('app_tour_completed', 'true');
                console.log('Tour closed');
            }

            // Event listeners
            nextBtn.addEventListener('click', function() {
                if (currentStep === steps.length - 1) {
                    closeTour();
                } else {
                    goTo(currentStep + 1);
                }
            });

            prevBtn.addEventListener('click', function() {
                if (currentStep > 0) goTo(currentStep - 1);
            });

            skipBtn.addEventListener('click', closeTour);

            // Event listener untuk tombol bantuan floating
            helpBtn.addEventListener('click', function() {
                if (isOpen) {
                    closeTour();
                    setTimeout(openTour, 300);
                } else {
                    openTour();
                }
            });

            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) closeTour();
            });

            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (isOpen) updateStep(currentStep);
                }, 200);
            });

            window.addEventListener('scroll', function() {
                if (isOpen) updateStep(currentStep);
            });

            // ============================================
            // AUTO TOUR - jika tidak ada welcome modal
            // ============================================
            const completed = localStorage.getItem('app_tour_completed');
            const welcomeModalEl = document.getElementById('welcomeModal');
            const isWelcomeVisible = welcomeModalEl && welcomeModalEl.classList.contains('show');

            if (!completed && !isWelcomeVisible) {
                setTimeout(function() {
                    const allTargetsExist = steps.every(step => document.querySelector(step.target));
                    if (allTargetsExist) {
                        openTour();
                    } else {
                        setTimeout(function() {
                            const retryExist = steps.every(step => document.querySelector(step.target));
                            if (retryExist) openTour();
                        }, 1000);
                    }
                }, 800);
            } else if (!completed && isWelcomeVisible) {
                console.log('Welcome modal aktif, tour ditunda.');
            }
        });
    </script>

</body>

</html>
