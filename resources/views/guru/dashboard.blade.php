<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Guru – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
        /* ============================================
           VARIABLES
           ============================================ */
        :root {
            --blue: #4361ee;
            --blue-light: #eef0fd;
            --purple: #7c3aed;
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
            --r-full: 999px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, .08);
            --shadow-lg: 0 12px 40px rgba(0, 0, 0, .12);
            --nav-h: 60px;
            --font: 'Nunito', sans-serif;
            --mono: 'JetBrains Mono', monospace;
            --gap: 14px;
        }

        /* ============================================
           RESET & BASE
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html {
            -webkit-text-size-adjust: 100%;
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
        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
            border-radius: 6px;
        }

        /* ============================================
           NAVBAR
           ============================================ */
        .topnav {
            position: sticky;
            top: 0;
            z-index: 300;
            height: var(--nav-h);
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 8px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 900;
            font-size: 16px;
            color: var(--ink);
            letter-spacing: -0.4px;
            flex-shrink: 0;
        }
        .brand-mark {
            width: 30px;
            height: 30px;
            border-radius: var(--r-sm);
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--mono);
            font-weight: 700;
            font-size: 9px;
            color: #fff;
            letter-spacing: -0.5px;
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
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .nav-greeting .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .18);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            background: none;
            border: 1.5px solid var(--line);
            color: var(--ink-3);
            padding: 4px 12px;
            border-radius: var(--r-sm);
            font-size: 12px;
            font-weight: 700;
            transition: all .15s;
            min-height: 34px;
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
           PAGE & HERO
           ============================================ */
        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 16px 40px;
        }
        .hero {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            border-radius: var(--r-lg);
            padding: 20px 22px;
            margin-bottom: 16px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .hero::after {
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
        .hero-inner {
            position: relative;
            z-index: 1;
        }
        .hero-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            opacity: .6;
            margin-bottom: 2px;
        }
        .hero h1 {
            font-size: 1.4rem;
            font-weight: 900;
            line-height: 1.2;
            letter-spacing: -0.3px;
            margin-bottom: 2px;
        }
        .hero p {
            font-size: 13px;
            opacity: .8;
            font-weight: 500;
        }

        /* ============================================
           STATS
           ============================================ */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: var(--gap);
            margin-bottom: 16px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .2s;
            min-width: 0;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, .06);
            min-height: 85px;
        }
        @media (hover: hover) and (pointer: fine) {
            .stat-card:hover {
                box-shadow: var(--shadow-md);
                transform: translateY(-2px);
                border-color: transparent;
            }
        }
        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
            color: #fff;
        }
        .stat-icon.blue {
            background: linear-gradient(135deg, #6d8bff 0%, var(--blue) 100%);
            box-shadow: 0 4px 12px -3px rgba(67, 97, 238, .5);
        }
        .stat-icon.amber {
            background: linear-gradient(135deg, #fbbf24 0%, var(--amber) 100%);
            box-shadow: 0 4px 12px -3px rgba(245, 158, 11, .45);
        }
        .stat-icon.green {
            background: linear-gradient(135deg, #34d399 0%, var(--green) 100%);
            box-shadow: 0 4px 12px -3px rgba(16, 185, 129, .45);
        }
        .stat-icon.cyan {
            background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 100%);
            box-shadow: 0 4px 12px -3px rgba(6, 182, 212, .45);
        }
        .stat-icon.purple {
            background: linear-gradient(135deg, #a78bfa 0%, var(--purple) 100%);
            box-shadow: 0 4px 12px -3px rgba(124, 58, 237, .45);
        }
        .stat-body .num {
            font-size: 1.3rem;
            font-weight: 900;
            line-height: 1;
            font-family: var(--mono);
            color: var(--ink);
            letter-spacing: -0.5px;
        }
        .stat-body .lbl {
            font-size: 11px;
            color: var(--ink-3);
            font-weight: 600;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .stat-card.siswa-circle {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            border: none;
            justify-content: center;
            box-shadow: 0 6px 20px -4px rgba(67, 97, 238, .4);
            min-height: 85px;
        }
        .stat-card.siswa-circle .stat-icon {
            display: none;
        }
        .stat-card.siswa-circle .stat-body {
            text-align: center;
        }
        .stat-card.siswa-circle .stat-body .num {
            color: #fff;
            font-size: 1.8rem;
        }
        .stat-card.siswa-circle .stat-body .lbl {
            color: rgba(255, 255, 255, .85);
            font-size: 12px;
            letter-spacing: 0.3px;
        }

        /* ============================================
           STATS RESPONSIVE
           ============================================ */
        @media (min-width: 641px) and (max-width: 1024px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .stat-card.siswa-circle {
                grid-column: 1 / -1;
                min-height: 80px;
                justify-content: center;
            }
            .stat-card:not(.siswa-circle) {
                grid-column: span 1;
            }
            .stat-card {
                padding: 12px 14px;
                min-height: 75px;
            }
            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 15px;
            }
            .stat-body .num {
                font-size: 1.2rem;
            }
        }
        @media (max-width: 640px) {
            .stats-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                margin-bottom: 16px;
            }
            .stat-card {
                padding: 12px 10px;
                border-radius: var(--r-md);
                gap: 6px;
                min-height: 70px;
                flex-direction: column;
                text-align: center;
                justify-content: center;
            }
            .stat-card .stat-icon {
                width: 30px;
                height: 30px;
                font-size: 13px;
                border-radius: 50%;
            }
            .stat-card .stat-body .num {
                font-size: 1rem;
            }
            .stat-card .stat-body .lbl {
                font-size: 9px;
            }
            .stat-card.siswa-circle {
                grid-column: 1 / 3;
                min-height: 70px;
                flex-direction: row;
                padding: 12px 16px;
            }
            .stat-card.siswa-circle .stat-body .num {
                font-size: 1.6rem;
            }
            .stat-card.siswa-circle .stat-body .lbl {
                font-size: 11px;
            }
            .stat-card.materi-card .stat-body .num {
                color: var(--blue);
            }
            .stat-card.latihan-card .stat-body .num {
                color: var(--amber);
            }
            .stat-card.praktik-card .stat-body .num {
                color: #06b6d4;
            }
            .stat-card.tes-card .stat-body .num {
                color: var(--purple);
            }
            .stat-card.materi-card .stat-icon {
                background: linear-gradient(135deg, #6d8bff 0%, var(--blue) 100%);
            }
            .stat-card.latihan-card .stat-icon {
                background: linear-gradient(135deg, #fbbf24 0%, var(--amber) 100%);
            }
            .stat-card.praktik-card .stat-icon {
                background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 100%);
            }
            .stat-card.tes-card .stat-icon {
                background: linear-gradient(135deg, #a78bfa 0%, var(--purple) 100%);
            }
        }
        @media (max-width: 400px) {
            .stats-row {
                gap: 6px;
            }
            .stat-card {
                padding: 10px 8px;
                min-height: 60px;
            }
            .stat-card .stat-icon {
                width: 26px;
                height: 26px;
                font-size: 11px;
            }
            .stat-card .stat-body .num {
                font-size: 0.9rem;
            }
            .stat-card .stat-body .lbl {
                font-size: 8px;
            }
            .stat-card.siswa-circle {
                min-height: 60px;
                padding: 10px 12px;
            }
            .stat-card.siswa-circle .stat-body .num {
                font-size: 1.4rem;
            }
        }

        /* ============================================
           SECTION HEAD & MENU (2x2)
           ============================================ */
        .section-head {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-bottom: 10px;
            margin-top: 6px;
        }
        .menu-section {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 16px;
        }
        .menu-section-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
        }
        .menu-section-header .section-head {
            margin-bottom: 0;
            margin-top: 0;
        }
        .menu-section .menu-grid {
            padding: 12px 14px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 0;
        }
        .menu-section .menu-card {
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .2s;
            background: var(--base);
            min-width: 0;
        }
        @media (hover: hover) and (pointer: fine) {
            .menu-section .menu-card:hover {
                box-shadow: var(--shadow-md);
                transform: translateY(-2px);
                border-color: transparent;
            }
        }
        .menu-section .menu-card:active {
            transform: scale(.98);
        }
        .menu-section .menu-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
            color: #fff;
        }
        .menu-section .menu-icon.blue {
            background: linear-gradient(135deg, #6d8bff 0%, var(--blue) 100%);
            box-shadow: 0 4px 10px -2px rgba(67, 97, 238, .5);
        }
        .menu-section .menu-icon.green {
            background: linear-gradient(135deg, #34d399 0%, var(--green) 100%);
            box-shadow: 0 4px 10px -2px rgba(16, 185, 129, .45);
        }
        .menu-section .menu-icon.cyan {
            background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 100%);
            box-shadow: 0 4px 10px -2px rgba(6, 182, 212, .45);
        }
        .menu-section .menu-icon.purple {
            background: linear-gradient(135deg, #a78bfa 0%, var(--purple) 100%);
            box-shadow: 0 4px 10px -2px rgba(124, 58, 237, .5);
        }
        .menu-section .menu-text h4 {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 0;
        }
        .menu-section .menu-text p {
            font-size: 10px;
            color: var(--ink-3);
            font-weight: 500;
            line-height: 1.3;
            margin-top: 1px;
        }
        .menu-section .menu-arrow {
            color: var(--line);
            flex-shrink: 0;
            transition: all .2s;
            font-size: 14px;
            margin-left: auto;
        }
        @media (hover: hover) and (pointer: fine) {
            .menu-section .menu-card:hover .menu-arrow {
                transform: translateX(3px);
                color: var(--ink-3);
            }
        }

        /* ============================================
           MENU RESPONSIVE - 2x2 di mobile
           ============================================ */
        @media (max-width: 640px) {
            .menu-section .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
                padding: 10px 12px;
            }
            .menu-section .menu-card {
                padding: 12px 8px;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 4px;
                border-radius: var(--r-sm);
                min-height: 80px;
            }
            .menu-section .menu-icon {
                width: 30px;
                height: 30px;
                font-size: 14px;
                border-radius: var(--r-sm);
            }
            .menu-section .menu-text h4 {
                font-size: 11px;
                line-height: 1.2;
            }
            .menu-section .menu-text p {
                display: none;
            }
            .menu-section .menu-arrow {
                display: none;
            }
        }

        @media (max-width: 400px) {
            .menu-section .menu-grid {
                gap: 4px;
                padding: 8px 10px;
            }
            .menu-section .menu-card {
                padding: 10px 6px;
                min-height: 70px;
            }
            .menu-section .menu-icon {
                width: 26px;
                height: 26px;
                font-size: 12px;
            }
            .menu-section .menu-text h4 {
                font-size: 10px;
            }
        }

        /* ============================================
           TABLE - LAPORAN SISWA
           ============================================ */
        .table-wrap {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 16px;
            width: 100%;
            display: flex;
            flex-direction: column;
            max-height: 400px;
            height: 400px;
        }
        .table-scroll {
            overflow-x: auto;
            overflow-y: auto;
            flex: 1;
            -webkit-overflow-scrolling: touch;
        }
        .table-scroll::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .table-scroll::-webkit-scrollbar-thumb {
            background: var(--line);
            border-radius: 4px;
        }
        .table-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            flex-shrink: 0;
        }
        .table-header h3 {
            font-size: 14px;
            font-weight: 800;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .table-header h3 i {
            font-size: 16px;
        }
        .table-header .count {
            font-size: 11px;
            color: var(--ink-3);
            background: var(--base);
            padding: 2px 10px;
            border-radius: var(--r-full);
            font-weight: 700;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .table-data thead th {
            background: var(--base);
            padding: 10px 14px;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--ink-3);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 5;
        }
        .table-data thead th:last-child {
            text-align: right;
        }
        .table-data tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
            color: var(--ink-2);
            vertical-align: middle;
        }
        .table-data tbody tr:last-child td {
            border-bottom: none;
        }
        .table-data tbody tr:hover {
            background: var(--blue-light);
        }
        .table-data tbody td:first-child {
            width: 36px;
            font-weight: 700;
            color: var(--ink-3);
            font-size: 12px;
        }
        .table-data tbody td:nth-child(2) {
            width: auto;
        }
        .table-data tbody td:nth-child(3) {
            text-align: left;
        }
        .table-data tbody td:last-child {
            width: 90px;
            text-align: right;
            position: relative;
        }
        .student-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .student-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            flex-shrink: 0;
            font-family: var(--mono);
            box-shadow: 0 3px 8px -2px rgba(67, 97, 238, .4);
        }
        .student-name {
            font-weight: 600;
            color: var(--ink);
            font-size: 13px;
        }
        .student-email {
            font-size: 11px;
            color: var(--ink-3);
        }
        .materi-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--blue-light);
            color: var(--blue);
            border: 1px solid #c7d2fe;
            border-radius: var(--r-full);
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 700;
            font-family: var(--mono);
            min-width: 60px;
        }
        .empty-state {
            padding: 36px 18px;
            text-align: center;
            color: var(--ink-3);
        }
        .empty-state i {
            font-size: 32px;
            opacity: .4;
            margin-bottom: 8px;
            display: block;
        }
        .empty-state p {
            font-size: 13px;
            font-weight: 500;
        }

        /* ============================================
           DETAIL DROPDOWN
           ============================================ */
        .btn-detail-siswa {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--base);
            color: var(--ink-2);
            border: 1.5px solid var(--line);
            padding: 4px 12px;
            border-radius: var(--r-full);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            flex-shrink: 0;
            white-space: nowrap;
            margin-left: 4px;
            position: relative;
            z-index: 10;
            min-height: 30px;
        }
        @media (hover: hover) and (pointer: fine) {
            .btn-detail-siswa:hover {
                background: var(--blue-light);
                border-color: var(--blue);
                color: var(--blue);
            }
        }
        .btn-detail-siswa.active {
            background: var(--blue-light);
            border-color: var(--blue);
            color: var(--blue);
        }
        .detail-dropdown {
            position: fixed;
            z-index: 99999;
            min-width: 140px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            box-shadow: var(--shadow-lg);
            padding: 4px 0;
            display: none;
            animation: dropdownIn .15s ease;
        }
        .detail-dropdown.show {
            display: block;
        }
        @keyframes dropdownIn {
            0% {
                opacity: 0;
                transform: scale(.95) translateY(-4px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        .detail-dropdown-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .detail-chip {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
            color: var(--ink-2);
            transition: all .15s;
            width: 100%;
            border-radius: var(--r-sm);
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            cursor: pointer;
            min-height: 34px;
        }
        @media (hover: hover) and (pointer: fine) {
            .detail-chip:hover {
                background: var(--blue-light);
                color: var(--blue);
            }
        }
        .detail-chip:active {
            background: var(--blue-light);
            color: var(--blue);
        }

        /* ============================================
           RESPONSIVE TABLE
           ============================================ */
        @media (max-width: 640px) {
            .table-wrap {
                max-height: 420px;
                height: 420px;
                border-radius: var(--r-md);
                overflow: hidden;
            }
            .table-scroll {
                overflow-x: hidden;
                overflow-y: auto;
            }
            .table-scroll::-webkit-scrollbar {
                width: 3px;
                height: 3px;
            }
            .table-scroll::-webkit-scrollbar-thumb {
                background: var(--line);
                border-radius: 3px;
            }
            .table-data {
                font-size: 10px;
                width: 100%;
                min-width: unset;
                table-layout: fixed;
            }
            .table-data thead {
                display: table-header-group;
            }
            .table-data thead th {
                padding: 5px 6px;
                font-size: 8px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.2px;
                color: var(--ink-3);
                border-bottom: 1px solid var(--line);
                white-space: nowrap;
                position: sticky;
                top: 0;
                z-index: 5;
                background: var(--base);
            }
            .table-data thead th:last-child {
                text-align: right;
            }
            .table-data thead th:nth-child(1) {
                width: 8%;
            }
            .table-data thead th:nth-child(2) {
                width: 42%;
            }
            .table-data thead th:nth-child(3) {
                width: 25%;
            }
            .table-data thead th:nth-child(4) {
                width: 25%;
                text-align: right;
            }
            .table-data tbody tr {
                display: table-row;
            }
            .table-data tbody td {
                display: table-cell;
                padding: 5px 6px;
                border-bottom: 1px solid var(--line);
                vertical-align: middle;
                font-size: 10px;
                color: var(--ink-2);
            }
            .table-data tbody tr:last-child td {
                border-bottom: none;
            }
            .table-data tbody td:first-child {
                font-weight: 700;
                color: var(--ink-3);
                font-size: 9px;
                text-align: center;
                width: 8%;
            }
            .table-data tbody td:nth-child(2) {
                width: 42%;
            }
            .table-data tbody td:nth-child(3) {
                width: 25%;
                text-align: left;
            }
            .table-data tbody td:last-child {
                width: 25%;
                text-align: right;
                position: static;
            }
            .btn-detail-siswa {
                padding: 2px 6px;
                font-size: 8px;
                font-weight: 700;
                min-height: 20px;
                margin-left: 0;
                border: 1px solid var(--line);
                border-radius: var(--r-full);
                background: var(--base);
                color: var(--ink-2);
                cursor: pointer;
                transition: all .15s;
                display: inline-flex;
                align-items: center;
                gap: 2px;
                white-space: nowrap;
                position: relative;
                z-index: 10;
            }
            .btn-detail-siswa i {
                font-size: 10px;
            }
            .btn-detail-siswa.active {
                background: var(--blue-light);
                border-color: var(--blue);
                color: var(--blue);
            }
            .student-cell {
                display: flex;
                align-items: center;
                gap: 4px;
            }
            .student-avatar {
                width: 18px;
                height: 18px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-size: 8px;
                font-weight: 800;
                flex-shrink: 0;
                font-family: var(--mono);
                box-shadow: 0 2px 4px -1px rgba(67, 97, 238, .3);
            }
            .student-name {
                font-weight: 600;
                color: var(--ink);
                font-size: 10px;
                display: block;
                line-height: 1.2;
            }
            .student-email {
                font-size: 8px;
                color: var(--ink-3);
                display: block;
                line-height: 1.2;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                max-width: 80px;
            }
            .materi-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: var(--blue-light);
                color: var(--blue);
                border: 1px solid #c7d2fe;
                border-radius: var(--r-full);
                padding: 1px 4px;
                font-size: 8px;
                font-weight: 700;
                font-family: var(--mono);
                min-width: 32px;
                white-space: nowrap;
            }
            .detail-dropdown {
                min-width: 110px;
                padding: 4px 0;
            }
            .detail-dropdown .detail-chip {
                padding: 4px 8px;
                font-size: 9px;
                min-height: 26px;
            }
        }

        /* ============================================
           NAVBAR MOBILE
           ============================================ */
        @media (max-width: 640px) {
            .topnav {
                padding: 0 12px;
                height: 54px;
            }
            .brand {
                font-size: 14px;
            }
            .brand-mark {
                width: 26px;
                height: 26px;
                font-size: 8px;
            }
            .nav-greeting {
                font-size: 12px;
                max-width: 120px;
            }
            .logout-btn {
                padding: 4px 10px;
                font-size: 11px;
                min-height: 30px;
            }
            .logout-btn span {
                display: none;
            }
            .logout-btn i {
                font-size: 18px;
            }
        }
        @media (max-width: 400px) {
            .brand-name {
                display: none;
            }
            .nav-greeting {
                max-width: 80px;
                font-size: 11px;
            }
            .hero h1 {
                font-size: 1.2rem;
            }
            .page {
                padding: 12px 10px 32px;
            }
            .hero {
                padding: 16px 16px;
                border-radius: var(--r-md);
            }
        }

        /* ============================================
           MODAL UMUM - PERBAIKAN MOBILE
           ============================================ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
            padding: 16px;
        }
        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
        .modal-box {
            background: var(--surface);
            border-radius: var(--r-lg);
            width: 100%;
            max-width: 850px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
            transform: scale(.96) translateY(10px);
            transition: transform .2s cubic-bezier(.22, 1, .36, 1);
            overflow: hidden;
            border: 1px solid var(--line);
        }
        .modal-overlay.active .modal-box {
            transform: scale(1) translateY(0);
        }
        .modal-header {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
            padding: 14px 18px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            gap: 8px;
        }
        .modal-header h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }
        .modal-header h2 i {
            font-size: 18px;
        }
        .modal-close-btn {
            background: rgba(255, 255, 255, .15);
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
            flex-shrink: 0;
            font-size: 18px;
            line-height: 1;
        }
        @media (hover: hover) and (pointer: fine) {
            .modal-close-btn:hover {
                background: rgba(255, 255, 255, .3);
            }
        }
        .modal-body {
            padding: 16px 18px;
            overflow-y: auto;
            flex: 1;
            -webkit-overflow-scrolling: touch;
        }
        .modal-body::-webkit-scrollbar {
            width: 4px;
        }
        .modal-body::-webkit-scrollbar-thumb {
            background: var(--line);
            border-radius: 4px;
        }
        .modal-footer {
            padding: 10px 18px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: flex-end;
            flex-shrink: 0;
            background: var(--surface);
        }
        .btn-close-modal {
            background: var(--base);
            color: var(--ink-3);
            border: 1px solid var(--line);
            padding: 6px 18px;
            border-radius: var(--r-full);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            min-height: 36px;
        }
        @media (hover: hover) and (pointer: fine) {
            .btn-close-modal:hover {
                background: var(--line);
                color: var(--ink);
            }
        }

        /* ============================================
           MODAL RESPONSIVE - KHUSUS MOBILE
           ============================================ */
        @media (max-width: 640px) {
            .modal-overlay {
                padding: 0;
            }
            .modal-box {
                max-width: 100%;
                max-height: 100vh;
                border-radius: 0;
                border: none;
            }
            .modal-header {
                padding: 12px 14px;
            }
            .modal-header h2 {
                font-size: 13px;
            }
            .modal-header h2 i {
                font-size: 16px;
            }
            .modal-body {
                padding: 12px 14px;
            }
            .modal-footer {
                padding: 8px 14px;
            }
            .btn-close-modal {
                font-size: 11px;
                min-height: 32px;
                padding: 4px 14px;
            }
        }

        /* ============================================
           MODAL ITEM & DETAIL (tetap)
           ============================================ */
        .modal-item {
            background: var(--base);
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            padding: 12px 14px;
            margin-bottom: 8px;
        }
        .modal-item:last-child {
            margin-bottom: 0;
        }
        .modal-item .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .modal-item .item-title {
            font-weight: 700;
            color: var(--blue);
            font-size: 13px;
        }
        .modal-item .item-score {
            font-size: 16px;
            font-weight: 800;
            color: var(--green);
        }
        .modal-item .item-score.fail {
            color: var(--red);
        }
        .modal-item .item-meta {
            display: flex;
            gap: 12px;
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--ink-2);
        }
        .modal-item .item-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .modal-item .item-meta .benar {
            color: var(--green);
            font-weight: 700;
        }
        .modal-item .item-meta .salah {
            color: var(--red);
            font-weight: 700;
        }
        .modal-item .item-date {
            font-size: 11px;
            color: var(--ink-3);
            font-weight: 500;
            margin-left: auto;
        }
        .btn-detail {
            margin-top: 8px;
            padding: 6px 14px;
            background: var(--blue-light);
            color: var(--blue);
            border: 1.5px solid #c7d2fe;
            border-radius: var(--r-full);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            min-height: 30px;
        }
        @media (hover: hover) and (pointer: fine) {
            .btn-detail:hover {
                background: var(--blue);
                color: #fff;
                border-color: var(--blue);
            }
        }
        .btn-detail i {
            font-size: 13px;
        }
        .detail-code {
            background: #0f172a;
            border-radius: var(--r-md);
            padding: 12px;
            font-family: var(--mono);
            font-size: 12px;
            color: #e2e8f0;
            overflow-x: auto;
            white-space: pre-wrap;
            word-break: break-all;
            max-height: 300px;
            overflow-y: auto;
            margin: 6px 0;
        }
        .detail-feedback {
            background: var(--base);
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            padding: 14px 16px;
            max-height: 500px;
            overflow-y: auto;
            line-height: 1.8;
            font-size: 13px;
            margin: 8px 0;
            color: var(--ink);
            font-weight: 500;
        }
        .detail-feedback .heading {
            color: var(--blue) !important;
            font-size: 14px;
            font-weight: 900 !important;
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 6px;
        }
        .detail-feedback .heading-good {
            color: var(--green) !important;
            font-size: 14px;
            font-weight: 900 !important;
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 6px;
        }
        .detail-feedback .heading-warning {
            color: var(--amber) !important;
            font-size: 14px;
            font-weight: 900 !important;
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 6px;
        }
        .detail-feedback .heading-suggestion {
            color: #06b6d4 !important;
            font-size: 14px;
            font-weight: 900 !important;
            display: block;
            margin-top: 12px;
            margin-bottom: 6px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 6px;
        }
        .detail-feedback .rating-box {
            display: inline-block;
            background: var(--blue-light);
            padding: 6px 18px;
            border-radius: var(--r-md);
            margin: 6px 0;
        }
        .detail-feedback .rating-number {
            font-size: 28px;
            font-weight: 900 !important;
        }
        .detail-feedback .rating-number.good {
            color: var(--green) !important;
        }
        .detail-feedback .rating-number.mid {
            color: var(--amber) !important;
        }
        .detail-feedback .rating-number.bad {
            color: var(--red) !important;
        }
        .detail-feedback .rating-total {
            font-size: 15px;
            color: var(--ink-3) !important;
            font-weight: 600 !important;
        }
        .detail-feedback .list-item {
            padding: 4px 0 4px 24px;
            font-size: 13px;
            line-height: 1.7;
            color: var(--ink) !important;
            font-weight: 600 !important;
            position: relative;
        }
        .detail-feedback .list-item::before {
            content: '•';
            position: absolute;
            left: 6px;
            color: var(--blue) !important;
            font-size: 16px;
            font-weight: 900 !important;
        }
        .detail-output {
            background: var(--base);
            border-radius: var(--r-md);
            padding: 12px;
            font-family: var(--mono);
            font-size: 12px;
            color: var(--ink-2);
            overflow-x: auto;
            white-space: pre-wrap;
            margin: 6px 0;
            border: 1px solid var(--line);
            max-height: 200px;
            overflow-y: auto;
        }
        .detail-label {
            font-weight: 700;
            color: var(--ink);
            font-size: 12px;
            margin-top: 10px;
            margin-bottom: 4px;
            display: block;
        }
        .detail-rating {
            font-size: 18px;
            font-weight: 900;
            font-family: var(--mono);
            padding: 2px 14px;
            border-radius: var(--r-full);
            display: inline-block;
        }
        .detail-rating.pass {
            background: #d1fae5;
            color: #065f46;
        }
        .detail-rating.mid {
            background: #fef3c7;
            color: #92400e;
        }
        .detail-rating.fail {
            background: #fee2e2;
            color: #991b1b;
        }
        .jawaban-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 12px;
            margin-bottom: 4px;
            border-radius: var(--r-md);
            border: 1px solid var(--line);
            transition: all .15s;
        }
        .jawaban-item.benar {
            background: #d1fae5;
            border-color: #6ee7b7;
        }
        .jawaban-item.benar .jawaban-status {
            color: #065f46;
        }
        .jawaban-item.salah {
            background: #fee2e2;
            border-color: #fca5a5;
        }
        .jawaban-item.salah .jawaban-status {
            color: #991b1b;
        }
        .jawaban-item .jawaban-nomor {
            font-weight: 700;
            color: var(--ink-3);
            min-width: 24px;
            font-size: 12px;
            flex-shrink: 0;
        }
        .jawaban-item .jawaban-status {
            font-size: 14px;
            font-weight: 700;
            min-width: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        .jawaban-item .jawaban-detail {
            flex: 1;
            font-size: 12px;
            color: var(--ink-2);
            min-width: 0;
        }
        .jawaban-item .jawaban-detail .jawaban-user {
            font-weight: 700;
        }
        .jawaban-item .jawaban-detail .jawaban-kunci {
            font-weight: 700;
            color: var(--blue);
        }
        .jawaban-item .jawaban-detail .soal-text {
            font-size: 12px;
            color: var(--ink);
            margin-bottom: 4px;
        }

        /* ============================================
           REKAP MODAL – TAB & FILTER (diperbaiki untuk mobile)
           ============================================ */
        .rekap-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 8px;
            flex-wrap: wrap;
        }
        .rekap-tabs .tab-btn {
            padding: 6px 16px;
            border: none;
            background: var(--base);
            border-radius: var(--r-full);
            font-weight: 700;
            font-size: 12px;
            color: var(--ink-3);
            transition: all .15s;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .rekap-tabs .tab-btn.active {
            background: var(--blue-light);
            color: var(--blue);
            border-color: var(--blue);
        }
        .rekap-tabs .tab-btn:hover {
            background: var(--blue-light);
            color: var(--blue);
        }
        .tab-panel {
            display: none;
        }
        .tab-panel.active {
            display: block;
        }
        .rekap-table-wrap {
            overflow-x: auto;
            margin-bottom: 10px;
            border: 1px solid var(--line);
            border-radius: var(--r-md);
            background: var(--surface);
            -webkit-overflow-scrolling: touch;
        }
        .rekap-table-wrap table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 600px;
        }
        .rekap-table-wrap table th {
            background: var(--base);
            padding: 8px 12px;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--ink-3);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }
        .rekap-table-wrap table td {
            padding: 8px 12px;
            border-bottom: 1px solid var(--line);
            color: var(--ink-2);
        }
        .rekap-table-wrap table tr:last-child td {
            border-bottom: none;
        }
        .rekap-table-wrap .badge-success {
            background: #d1fae5;
            color: #065f46;
            padding: 2px 10px;
            border-radius: var(--r-full);
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
        }
        .rekap-table-wrap .badge-danger {
            background: #fee2e2;
            color: #991b1b;
            padding: 2px 10px;
            border-radius: var(--r-full);
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
        }
        .rekap-table-wrap .badge-info {
            background: var(--blue-light);
            color: var(--blue);
            padding: 2px 10px;
            border-radius: var(--r-full);
            font-weight: 700;
            font-size: 11px;
            display: inline-block;
            margin: 2px 4px 2px 0;
        }
        .rekap-table-wrap .text-success {
            color: var(--green);
            font-weight: 700;
        }
        .rekap-table-wrap .text-danger {
            color: var(--red);
            font-weight: 700;
        }

        .filter-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
            background: var(--base);
            padding: 8px 14px;
            border-radius: var(--r-md);
            border: 1px solid var(--line);
        }
        .filter-container label {
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-2);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .filter-container select {
            padding: 4px 12px;
            border: 1px solid var(--line);
            border-radius: var(--r-full);
            font-size: 12px;
            font-weight: 600;
            background: var(--surface);
            color: var(--ink);
            cursor: pointer;
            min-height: 30px;
            font-family: var(--font);
            flex: 1;
        }
        .filter-container select:focus {
            outline: 2px solid var(--blue);
            outline-offset: 2px;
        }
        .filter-container .filter-info {
            font-size: 11px;
            color: var(--ink-3);
            font-weight: 500;
            margin-left: auto;
            white-space: nowrap;
        }

        /* ============================================
           RESPONSIVE REKAP MODAL (KHUSUS MOBILE)
           ============================================ */
        @media (max-width: 640px) {
            .rekap-tabs .tab-btn {
                font-size: 10px;
                padding: 4px 12px;
                flex: 1;
                text-align: center;
            }
            .filter-container {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                padding: 10px 12px;
            }
            .filter-container .filter-info {
                margin-left: 0;
                text-align: center;
                white-space: normal;
                font-size: 10px;
            }
            .filter-container select {
                width: 100%;
                min-height: 36px;
                font-size: 13px;
                padding: 6px 12px;
            }
            .rekap-table-wrap table {
                font-size: 10px;
                min-width: 480px;
            }
            .rekap-table-wrap table th,
            .rekap-table-wrap table td {
                padding: 4px 6px;
                font-size: 9px;
            }
            .rekap-table-wrap .badge-success,
            .rekap-table-wrap .badge-danger,
            .rekap-table-wrap .badge-info {
                font-size: 8px;
                padding: 1px 6px;
            }
        }

        @media (max-width: 400px) {
            .rekap-table-wrap table {
                min-width: 360px;
            }
            .rekap-table-wrap table th,
            .rekap-table-wrap table td {
                font-size: 8px;
                padding: 3px 4px;
            }
            .rekap-tabs .tab-btn {
                font-size: 9px;
                padding: 3px 8px;
            }
            .filter-container label {
                font-size: 11px;
            }
            .filter-container select {
                font-size: 12px;
                min-height: 32px;
            }
        }

        /* ============================================
           MODAL ITEM & RESPONSIVE (perbaikan kecil)
           ============================================ */
        @media (max-width: 640px) {
            .modal-item {
                padding: 10px 12px;
            }
            .modal-item .item-title {
                font-size: 12px;
            }
            .modal-item .item-score {
                font-size: 14px;
            }
            .modal-item .item-meta {
                font-size: 10px;
                gap: 8px;
            }
            .btn-detail {
                font-size: 10px;
                padding: 4px 10px;
                min-height: 28px;
            }
            .detail-feedback {
                font-size: 12px;
                padding: 10px 12px;
            }
            .detail-feedback .heading,
            .detail-feedback .heading-good,
            .detail-feedback .heading-warning,
            .detail-feedback .heading-suggestion {
                font-size: 13px;
            }
            .detail-feedback .list-item {
                font-size: 12px;
                padding-left: 18px;
            }
            .detail-code {
                font-size: 11px;
                padding: 10px;
            }
            .jawaban-item {
                padding: 6px 10px;
                gap: 6px;
            }
            .jawaban-item .jawaban-detail {
                font-size: 11px;
            }
            .jawaban-item .jawaban-detail .soal-text {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- ============================================
    NAVBAR
    ============================================ -->
    <nav class="topnav">
        <a href="/guru/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>
        <div class="nav-spacer"></div>
        <div class="nav-greeting">
            <span class="dot"></span>
            {{ Auth::user() ? Auth::user()->name : 'Guru' }}
        </div>
        <form action="/logout" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="ti ti-logout"></i>
                <span>Keluar</span>
            </button>
        </form>
    </nav>

    <!-- ============================================
    PAGE
    ============================================ -->
    <main class="page">

        @php
        $user = Auth::user();
        $userName = $user ? $user->name : 'Guru';
        $totalMateri = \App\Models\Materi::count();
        $totalSiswa = \App\Models\User::where('role', 'siswa')->count();
        $totalLatihan = \App\Models\Tes::where('tipe', 'latihan')->count();
        $totalPraktik = \App\Models\HasilPraktik::count();
        $totalTes = \App\Models\Tes::where('tipe', 'tes')->count();
        @endphp

        <!-- HERO -->
        <div class="hero">
            <div class="hero-inner">
                <div class="hero-label">Dashboard Guru</div>
                <h1>Halo, {{ $userName }}!</h1>
                <p>Kelola latihan, praktik, dan pantau perkembangan siswa.</p>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-row">
            <div class="stat-card materi-card">
                <div class="stat-icon blue"><i class="ti ti-book"></i></div>
                <div class="stat-body">
                    <span class="num">{{ $totalMateri }}</span>
                    <span class="lbl">Materi</span>
                </div>
            </div>
            <div class="stat-card latihan-card">
                <div class="stat-icon amber"><i class="ti ti-notes"></i></div>
                <div class="stat-body">
                    <span class="num">{{ $totalLatihan }}</span>
                    <span class="lbl">Latihan</span>
                </div>
            </div>
            <div class="stat-card siswa-circle">
                <div class="stat-body">
                    <span class="num">{{ $totalSiswa }}</span>
                    <span class="lbl">Total Siswa</span>
                </div>
            </div>
            <div class="stat-card praktik-card">
                <div class="stat-icon cyan"><i class="ti ti-code"></i></div>
                <div class="stat-body">
                    <span class="num">{{ $totalPraktik }}</span>
                    <span class="lbl">Praktik</span>
                </div>
            </div>
            <div class="stat-card tes-card">
                <div class="stat-icon purple"><i class="ti ti-file-text"></i></div>
                <div class="stat-body">
                    <span class="num">{{ $totalTes }}</span>
                    <span class="lbl">Tes</span>
                </div>
            </div>
        </div>

        <!-- MENU GURU (2x2 di semua layar) -->
        <div class="menu-section">
            <div class="menu-section-header">
                <p class="section-head">Menu Guru</p>
            </div>
            <div class="menu-grid">
                <a href="{{ route('guru.materi.index') }}" class="menu-card">
                    <div class="menu-icon blue"><i class="ti ti-book"></i></div>
                    <div class="menu-text">
                        <h4>Kelola Materi</h4>
                        <p>Kelola materi pembelajaran</p>
                    </div>
                    <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
                </a>
                <a href="{{ route('guru.tes.index') }}" class="menu-card">
                    <div class="menu-icon green"><i class="ti ti-notes"></i></div>
                    <div class="menu-text">
                        <h4>Kelola Tes</h4>
                        <p>Kelola soal tes untuk siswa</p>
                    </div>
                    <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
                </a>
                <a href="{{ route('guru.latihan.index') }}" class="menu-card">
                    <div class="menu-icon cyan"><i class="ti ti-code"></i></div>
                    <div class="menu-text">
                        <h4>Kelola Latihan</h4>
                        <p>Kelola soal latihan untuk siswa</p>
                    </div>
                    <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
                </a>
                <a href="#" class="menu-card" onclick="showRekapModal(); return false;">
                    <div class="menu-icon purple"><i class="ti ti-chart-bar"></i></div>
                    <div class="menu-text">
                        <h4>Rekap Nilai &amp; Peringkat</h4>
                        <p>Lihat rekap nilai dan peringkat siswa per materi</p>
                    </div>
                    <span class="menu-arrow"><i class="ti ti-chevron-right"></i></span>
                </a>
            </div>
        </div>

        <!-- LAPORAN SISWA -->
        <p class="section-head">Laporan Perkembangan Siswa</p>
        <div class="table-wrap">
            <div class="table-header">
                <h3><i class="ti ti-users"></i> Daftar Siswa</h3>
                <span class="count">{{ isset($laporan) ? count($laporan) : 0 }} siswa</span>
            </div>
            <div class="table-scroll">
                <table class="table-data">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA SISWA</th>
                            <th>MATERI</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($laporan) && count($laporan) > 0)
                        @foreach($laporan as $index => $siswa)
                        <tr>
                            <td data-label="NO">{{ $index + 1 }}</td>
                            <td data-label="NAMA">
                                <div class="student-cell">
                                    <div class="student-avatar">{{ strtoupper(substr($siswa['name'] ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="student-name">{{ $siswa['name'] ?? 'Siswa' }}</span>
                                        <div class="student-email">{{ $siswa['email'] ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="MATERI">
                                <span class="materi-badge">Materi {{ $siswa['materi'] ?? 0 }}</span>
                            </td>
                            <td data-label="DETAIL">
                                <button class="btn-detail-siswa"
                                    onclick="toggleDetail(event, this, {{ $siswa['id'] }})">
                                    <i class="ti ti-chevron-down"></i> Detail
                                </button>
                                <div class="detail-dropdown" id="detail-{{ $siswa['id'] }}">
                                    <div class="detail-dropdown-content">
                                        <div class="detail-chip" onclick="showLatihanModal({{ $siswa['id'] }})">LATIHAN
                                        </div>
                                        <div class="detail-chip" onclick="showPraktikModal({{ $siswa['id'] }})">PRAKTIK
                                        </div>
                                        <div class="detail-chip" onclick="showTesModal({{ $siswa['id'] }})">TES</div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="ti ti-users"></i>
                                    <p>Belum ada data siswa yang tercatat.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- ============================================
    MODAL REKAP
    ============================================ -->
    <div id="rekapModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 1000px;">
            <div class="modal-header">
                <h2><i class="ti ti-chart-bar"></i> Rekap Nilai & Peringkat Siswa</h2>
                <button class="modal-close-btn" onclick="closeModal('rekapModal')">×</button>
            </div>
            <div class="modal-body" id="rekapContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('rekapModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    MODAL LATIHAN
    ============================================ -->
    <div id="latihanModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h2><i class="ti ti-notes"></i> Riwayat Latihan Siswa</h2>
                <button class="modal-close-btn" onclick="closeModal('latihanModal')">×</button>
            </div>
            <div class="modal-body" id="latihanContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('latihanModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    MODAL TES
    ============================================ -->
    <div id="tesModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h2><i class="ti ti-file-text"></i> Riwayat Tes Siswa</h2>
                <button class="modal-close-btn" onclick="closeModal('tesModal')">×</button>
            </div>
            <div class="modal-body" id="tesContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('tesModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    MODAL PRAKTIK
    ============================================ -->
    <div id="praktikModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 950px;">
            <div class="modal-header">
                <h2><i class="ti ti-code"></i> Riwayat Praktik Siswa</h2>
                <button class="modal-close-btn" onclick="closeModal('praktikModal')">×</button>
            </div>
            <div class="modal-body" id="praktikContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('praktikModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    MODAL DETAIL JAWABAN
    ============================================ -->
    <div id="detailModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 800px;">
            <div class="modal-header">
                <h2><i class="ti ti-list-details"></i> <span id="detailTitle">Detail Jawaban</span></h2>
                <button class="modal-close-btn" onclick="closeModal('detailModal')">×</button>
            </div>
            <div class="modal-body" id="detailContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('detailModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    MODAL DETAIL PRAKTIK
    ============================================ -->
    <div id="detailPraktikModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 850px;">
            <div class="modal-header">
                <h2><i class="ti ti-file-code"></i> <span id="detailPraktikTitle">Detail Praktik</span></h2>
                <button class="modal-close-btn" onclick="closeModal('detailPraktikModal')">×</button>
            </div>
            <div class="modal-body" id="detailPraktikContent"></div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="closeModal('detailPraktikModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ============================================
    JAVASCRIPT
    ============================================ -->
    <script>
        // ============================================
        // DATA DARI SERVER
        // ============================================
        var siswaData = @json($laporan ?? []);
        var nilaiPerMateri = @json($nilaiPerMateri ?? []);

        // ============================================
        // FUNGSI MODAL UMUM
        // ============================================
        function closeModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.remove('active');
        }

        function openModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.add('active');
        }

        document.querySelectorAll('.modal-overlay').forEach(function(el) {
            el.addEventListener('click', function(e) {
                if (e.target === this) this.classList.remove('active');
            });
        });

        // ============================================
        // DROPDOWN DETAIL
        // ============================================
        document.querySelectorAll('.detail-dropdown').forEach(function(el) {
            document.body.appendChild(el);
        });

        function closeAllDropdowns() {
            document.querySelectorAll('.detail-dropdown.show').forEach(function(el) {
                el.classList.remove('show');
                var btnId = el.dataset.ownerBtn;
                if (btnId) {
                    var btn = document.getElementById(btnId);
                    if (btn) {
                        btn.classList.remove('active');
                        btn.innerHTML = '<i class="ti ti-chevron-down"></i> Detail';
                    }
                }
            });
        }

        function toggleDetail(event, btn, siswaId) {
            event.stopPropagation();
            event.preventDefault();
            var dropdown = document.getElementById('detail-' + siswaId);
            if (!dropdown) return;
            var isOpen = dropdown.classList.contains('show');
            closeAllDropdowns();
            if (isOpen) return;
            if (!btn.id) btn.id = 'btn-detail-' + siswaId;
            dropdown.dataset.ownerBtn = btn.id;
            dropdown.style.top = '-9999px';
            dropdown.style.left = '-9999px';
            dropdown.classList.add('show');
            var rect = btn.getBoundingClientRect();
            var dropdownWidth = dropdown.offsetWidth || 150;
            var dropdownHeight = dropdown.offsetHeight || 120;
            var topPos = rect.bottom + 6;
            var leftPos = rect.right - dropdownWidth;
            if (leftPos < 8) leftPos = 8;
            if (leftPos + dropdownWidth > window.innerWidth - 8) {
                leftPos = window.innerWidth - dropdownWidth - 8;
            }
            if (topPos + dropdownHeight > window.innerHeight - 8) {
                topPos = rect.top - dropdownHeight - 6;
            }
            if (topPos < 8) topPos = 8;
            dropdown.style.top = topPos + 'px';
            dropdown.style.left = leftPos + 'px';
            btn.classList.add('active');
            btn.innerHTML = '<i class="ti ti-chevron-up"></i> Tutup';
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.btn-detail-siswa') && !e.target.closest('.detail-dropdown')) {
                closeAllDropdowns();
            }
        });
        document.addEventListener('scroll', function() { closeAllDropdowns(); }, true);
        window.addEventListener('resize', function() { closeAllDropdowns(); });

        // ============================================
        // SHOW LATIHAN
        // ============================================
        function showLatihanModal(siswaId) {
            closeAllDropdowns();
            var siswa = siswaData.find(function(s) { return s.id === siswaId; });
            if (!siswa) { alert('Data siswa tidak ditemukan'); return; }
            var content = document.getElementById('latihanContent');
            if (siswa.latihan_data && siswa.latihan_data.length > 0) {
                var html = '';
                siswa.latihan_data.forEach(function(item) {
                    var nilai = item.nilai || 0;
                    var isLulus = nilai >= 70;
                    html += `
                        <div class="modal-item">
                            <div class="item-top">
                                <span class="item-title">Materi ${item.materi}</span>
                                <span class="item-score ${isLulus ? '' : 'fail'}">${nilai}%</span>
                            </div>
                            <div style="margin-top:4px;">
                                <span style="display:inline-block;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;${isLulus ? 'background:#d1fae5;color:#065f46;' : 'background:#fee2e2;color:#991b1b;'}">
                                    ${isLulus ? 'Lulus' : 'Tidak Lulus'}
                                </span>
                            </div>
                            <div class="item-meta">
                                <span><span class="benar">+</span> ${item.benar || 0} benar</span>
                                <span><span class="salah">-</span> ${item.salah || 0} salah</span>
                                <span>${item.total || 0} soal</span>
                                <span class="item-date">${item.tanggal || ''}</span>
                            </div>
                            <button class="btn-detail" onclick='showDetailJawaban("${item.materi}", "latihan", ${JSON.stringify(item.detail_jawaban).replace(/"/g, '&quot;')})'>
                                <i class="ti ti-list"></i> Detail Jawaban
                            </button>
                        </div>
                    `;
                });
                content.innerHTML = html;
            } else {
                content.innerHTML =
                    `<div class="empty-state"><i class="ti ti-notes"></i><p>Belum ada data latihan untuk siswa ini.</p></div>`;
            }
            openModal('latihanModal');
        }

        // ============================================
        // SHOW TES
        // ============================================
        function showTesModal(siswaId) {
            closeAllDropdowns();
            var siswa = siswaData.find(function(s) { return s.id === siswaId; });
            if (!siswa) { alert('Data siswa tidak ditemukan'); return; }
            var content = document.getElementById('tesContent');
            if (siswa.tes_data && siswa.tes_data.length > 0) {
                var html = '';
                siswa.tes_data.forEach(function(item) {
                    var skor = item.skor || 0;
                    var isLulus = item.status === 'lulus';
                    html += `
                        <div class="modal-item">
                            <div class="item-top">
                                <span class="item-title">Materi ${item.materi}</span>
                                <span class="item-score ${isLulus ? '' : 'fail'}">${skor}%</span>
                            </div>
                            <div style="margin-top:4px;">
                                <span style="display:inline-block;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;${isLulus ? 'background:#d1fae5;color:#065f46;' : 'background:#fee2e2;color:#991b1b;'}">
                                    ${isLulus ? 'Lulus' : 'Tidak Lulus'}
                                </span>
                            </div>
                            <div class="item-meta">
                                <span><span class="benar">+</span> ${item.benar || 0} benar</span>
                                <span><span class="salah">-</span> ${item.salah || 0} salah</span>
                                <span>${item.total || 0} soal</span>
                                <span class="item-date">${item.tanggal || ''}</span>
                            </div>
                            <button class="btn-detail" onclick='showDetailJawaban("${item.materi}", "tes", ${JSON.stringify(item.detail_jawaban).replace(/"/g, '&quot;')})'>
                                <i class="ti ti-list"></i> Detail Jawaban
                            </button>
                        </div>
                    `;
                });
                content.innerHTML = html;
            } else {
                content.innerHTML =
                    `<div class="empty-state"><i class="ti ti-file-text"></i><p>Belum ada data tes untuk siswa ini.</p></div>`;
            }
            openModal('tesModal');
        }

        // ============================================
        // SHOW PRAKTIK
        // ============================================
        function showPraktikModal(siswaId) {
            closeAllDropdowns();
            var siswa = siswaData.find(function(s) { return s.id === siswaId; });
            if (!siswa) { alert('Data siswa tidak ditemukan'); return; }
            var content = document.getElementById('praktikContent');
            var totalPraktik = siswa.total_praktik || 0;
            var successCount = siswa.praktik_success || 0;
            var errorCount = siswa.praktik_error || 0;
            var rataRata = siswa.rata_praktik || 0;
            var chartData = siswa.chart_data || [];
            var errorFreq = siswa.error_frequency || {};

            var html = '';

            html += `
                <div class="chart-summary-grid">
                    <div class="chart-summary-item">
                        <div class="number">${totalPraktik}</div>
                        <div class="label">Total Praktik</div>
                    </div>
                    <div class="chart-summary-item success">
                        <div class="number">${successCount}</div>
                        <div class="label">Berhasil</div>
                    </div>
                    <div class="chart-summary-item error">
                        <div class="number">${errorCount}</div>
                        <div class="label">Error</div>
                    </div>
                    <div class="chart-summary-item rating">
                        <div class="number">${rataRata}</div>
                        <div class="label">Rata-rata</div>
                    </div>
                </div>
            `;

            if (chartData.length > 0) {
                var maxRating = 0;
                chartData.forEach(function(item) { if (item.rata_rata > maxRating) maxRating = item.rata_rata; });
                if (maxRating < 5) maxRating = 5;
                if (maxRating > 10) maxRating = 10;
                var barColors = ['#4361ee', '#7c3aed', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#8b5cf6', '#ec4899'];

                html += `
                    <div style="margin-bottom:16px;">
                        <div style="font-size:13px;font-weight:800;color:var(--ink);margin-bottom:8px;display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                            <i class="ti ti-chart-bar"></i> Perkembangan Praktik per Materi
                            <span style="font-size:10px;font-weight:600;color:var(--ink-3);margin-left:auto;">Rating / 10</span>
                        </div>
                        <div class="bar-container">
                `;
                chartData.forEach(function(item, index) {
                    var rating = item.rata_rata || 0;
                    var totalPraktik = item.total || 0;
                    var persen = Math.round((rating / 10) * 100);
                    var color = barColors[index % barColors.length];
                    var label = 'Materi ' + item.materi;
                    if (item.materi === 0 || item.materi === null) label = 'Latihan Bebas';
                    var ratingClass = rating >= 8 ? 'good' : (rating >= 6 ? 'mid' : 'bad');
                    var ratingLabel = rating >= 8 ? 'Sangat Baik' : (rating >= 6 ? 'Cukup' : 'Perlu Perbaikan');
                    html += `
                        <div class="bar-item">
                            <div class="bar-header">
                                <span class="bar-label">${label}</span>
                                <span class="bar-status ${ratingClass}">${ratingLabel}</span>
                                <span class="bar-count"><i class="ti ti-code" style="font-size:11px;"></i> ${totalPraktik}x</span>
                                <span class="bar-value">${rating} <span class="bar-max">/ 10</span></span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width:${persen}%;background:${color};">
                                    <span class="bar-percent">${persen}%</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += `
                            <div style="display:flex;justify-content:space-between;margin-top:4px;font-size:9px;color:var(--ink-3);font-weight:600;padding:0 4px;">
                                <span>0%</span><span>50%</span><span>100%</span>
                            </div>
                        </div>
                    </div>
                `;
            }

            var errorKeys = Object.keys(errorFreq);
            if (errorKeys.length > 0) {
                var sortedErrors = Object.entries(errorFreq).sort(function(a, b) { return b[1] - a[1]; });
                html += `
                    <div style="margin-bottom:14px;">
                        <div style="font-size:12px;font-weight:700;color:var(--ink);margin-bottom:6px;">Analisis Error - Sering Mengalami Masalah</div>
                        <div style="background:var(--base);border-radius:var(--r-md);padding:12px 14px;border:1px solid var(--line);">
                `;
                sortedErrors.forEach(function(err) {
                    var type = err[0];
                    var count = err[1];
                    html += `
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px;">
                            <div style="min-width:16px;font-size:13px;font-weight:700;color:var(--ink-3);">•</div>
                            <div style="flex:1;font-size:11px;color:var(--ink-2);">${type}</div>
                            <div style="min-width:28px;font-size:11px;font-weight:700;color:var(--red);text-align:right;">${count}x</div>
                        </div>
                    `;
                });
                html += `</div></div>`;
            }

            if (siswa.praktik_data && siswa.praktik_data.length > 0) {
                html +=
                    `<div style="font-size:12px;font-weight:700;color:var(--ink);margin-bottom:6px;">Daftar Praktik (${siswa.praktik_data.length} data)</div>`;
                siswa.praktik_data.forEach(function(item) {
                    var rating = item.rating || 0;
                    var isRated = rating > 0;
                    var statusText = item.status === 'success' ? 'Berhasil' : 'Error';
                    var statusColor = item.status === 'success' ? 'var(--green)' : 'var(--red)';
                    var ratingClass = rating >= 7 ? 'pass' : (rating >= 5 ? 'mid' : 'fail');
                    html += `
                        <div class="modal-item">
                            <div class="item-top">
                                <span class="item-title">
                                    ${item.judul || 'Praktik C++'}
                                    ${item.materi_urutan ? '<span style="font-size:10px;color:var(--ink-3);font-weight:500;">Materi ' + item.materi_urutan + '</span>' : ''}
                                </span>
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    ${isRated ? `<span class="detail-rating ${ratingClass}" style="font-size:14px;padding:2px 10px;">${rating}/10</span>` : '<span style="font-size:11px;color:var(--ink-3);">Belum dinilai</span>'}
                                    <span style="display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700;background:${statusColor}22;color:${statusColor};border:1px solid ${statusColor}44;">
                                        ${statusText}
                                    </span>
                                </div>
                            </div>
                            <div class="item-meta">
                                <span><i class="ti ti-calendar"></i> ${item.tanggal || ''}</span>
                                ${item.has_feedback ? '<span><i class="ti ti-message"></i> Ada feedback</span>' : ''}
                                ${item.output ? '<span><i class="ti ti-terminal"></i> Ada output</span>' : ''}
                            </div>
                            <button class="btn-detail" onclick='showDetailPraktik(${item.id})'>
                                <i class="ti ti-file-code"></i> Detail Praktik
                            </button>
                        </div>
                    `;
                });
            } else {
                html +=
                    `<div class="empty-state"><i class="ti ti-code"></i><p>Belum ada data praktik untuk siswa ini.</p></div>`;
            }

            content.innerHTML = html;
            openModal('praktikModal');
        }

        // ============================================
        // SHOW DETAIL PRAKTIK
        // ============================================
        function showDetailPraktik(praktikId) {
            var modal = document.getElementById('detailPraktikModal');
            var content = document.getElementById('detailPraktikContent');
            var title = document.getElementById('detailPraktikTitle');
            title.textContent = 'Detail Praktik';
            modal.classList.add('active');
            content.innerHTML = '<div class="empty-state"><i class="ti ti-loader"></i><p>Memuat data...</p></div>';

            fetch('/praktik/detail/' + praktikId)
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        var rating = data.rating || 0;
                        var isRated = rating > 0;
                        var statusText = data.status === 'success' ? 'Berhasil' : 'Error';
                        var statusColor = data.status === 'success' ? '#10b981' : '#ef4444';

                        var feedbackHtml = '';
                        if (data.feedback) {
                            var feedbackText = data.feedback;
                            if (typeof feedbackText === 'string' && feedbackText.trim().startsWith('{')) {
                                try {
                                    var parsed = JSON.parse(feedbackText);
                                    feedbackText = parsed.feedback || parsed.message || feedbackText;
                                } catch (e) {}
                            }
                            feedbackText = feedbackText
                                .replace(/\\n/g, '\n')
                                .replace(/\\"/g, '"')
                                .replace(/\\t/g, '\t')
                                .replace(/^"|"$/g, '');
                            var jsonMatch = feedbackText.match(/"feedback"\s*:\s*"([^"]+)"/);
                            if (jsonMatch) feedbackText = jsonMatch[1];

                            var headingMap = {
                                'ANALISIS SINGKAT': 'ANALISIS SINGKAT',
                                'RATING PENULISAN KODE': 'RATING PENULISAN KODE',
                                'KELEBIHAN': 'KELEBIHAN',
                                'YANG BISA DITINGKATKAN': 'YANG BISA DITINGKATKAN',
                                'SARAN PERBAIKAN': 'SARAN PERBAIKAN'
                            };
                            Object.keys(headingMap).forEach(function(h) {
                                var pattern = new RegExp(h + ':', 'gi');
                                feedbackText = feedbackText.replace(pattern, '|||' + headingMap[h] + '|||');
                            });
                            feedbackText = feedbackText.replace(/\|\|\|(.*?)\|\|\|/g, function(match, heading) {
                                var headingClass = 'heading';
                                if (heading.includes('KELEBIHAN')) headingClass = 'heading-good';
                                else if (heading.includes('DITINGKATKAN')) headingClass = 'heading-warning';
                                else if (heading.includes('SARAN')) headingClass = 'heading-suggestion';
                                return '<div class="' + headingClass + '">' + heading + '</div>';
                            });
                            feedbackText = feedbackText.replace(/(\d+\.?\d*)\s*\/?\s*10?/g, function(match, num) {
                                var ratingNum = parseFloat(num);
                                if (ratingNum >= 1 && ratingNum <= 10) {
                                    var colorClass = ratingNum >= 7 ? 'good' : (ratingNum >= 5 ? 'mid' :
                                        'bad');
                                    return '<div class="rating-box"><span class="rating-number ' + colorClass +
                                        '">' + ratingNum + '</span><span class="rating-total">/10</span></div>';
                                }
                                return match;
                            });
                            feedbackText = feedbackText.replace(/^-\s*/gm, '');
                            feedbackText = feedbackText.replace(/• /g, '');
                            var lines = feedbackText.split('\n');
                            var newLines = [];
                            for (var i = 0; i < lines.length; i++) {
                                var line = lines[i].trim();
                                if (!line) continue;
                                if (line.startsWith('-') || line.startsWith('•')) {
                                    var text = line.substring(1).trim();
                                    newLines.push('<div class="list-item">• ' + text + '</div>');
                                } else if (line.match(/^\d+\.?\d*\s*\/?\s*10?$/)) {
                                    continue;
                                } else {
                                    newLines.push('<div class="normal-text">' + line + '</div>');
                                }
                            }
                            feedbackText = newLines.join('');

                            feedbackHtml = `
                                <span class="detail-label" style="margin-top:14px;">Feedback AI</span>
                                <div class="detail-feedback">${feedbackText}</div>
                            `;
                        }

                        content.innerHTML = `
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:10px;">
                                <div>
                                    <span class="detail-label" style="margin-top:0;">Judul:</span>
                                    <span style="font-size:14px;font-weight:700;">${data.judul || 'Praktik C++'}</span>
                                    ${data.materi_urutan ? '<span style="font-size:11px;color:var(--ink-3);margin-left:6px;">Materi ' + data.materi_urutan + '</span>' : ''}
                                </div>
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    ${isRated ? `<span class="detail-rating ${rating >= 7 ? 'pass' : 'fail'}" style="font-size:18px;padding:2px 14px;">${rating}/10</span>` : ''}
                                    <span style="display:inline-block;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;background:${statusColor}22;color:${statusColor};border:1px solid ${statusColor}44;">
                                        ${statusText}
                                    </span>
                                </div>
                            </div>

                            ${data.nama_siswa ? `<div style="font-size:11px;color:var(--ink-3);margin-bottom:6px;"><i class="ti ti-user"></i> Siswa: ${data.nama_siswa}</div>` : ''}
                            ${data.created_at ? `<div style="font-size:11px;color:var(--ink-3);margin-bottom:10px;"><i class="ti ti-calendar"></i> ${data.created_at}</div>` : ''}

                            <span class="detail-label">Kode:</span>
                            <div class="detail-code">${escapeHtml(data.code)}</div>

                            ${data.output ? `
                                <span class="detail-label">Output:</span>
                                <div class="detail-output">${escapeHtml(data.output)}</div>
                            ` : ''}

                            ${data.error ? `
                                <span class="detail-label">Error:</span>
                                <div class="detail-output" style="color:var(--red);">${escapeHtml(data.error)}</div>
                            ` : ''}

                            ${feedbackHtml}
                        `;
                    } else {
                        content.innerHTML =
                            `<div class="empty-state"><i class="ti ti-alert-circle"></i><p>${data.message || 'Gagal memuat data.'}</p></div>`;
                    }
                })
                .catch(function() {
                    content.innerHTML =
                        `<div class="empty-state"><i class="ti ti-alert-circle"></i><p>Gagal memuat data. Silakan coba lagi.</p></div>`;
                });
        }

        // ============================================
        // SHOW DETAIL JAWABAN
        // ============================================
        function showDetailJawaban(materi, tipe, detailJawaban) {
            var detailData = detailJawaban;
            if (typeof detailJawaban === 'string') {
                try { detailData = JSON.parse(detailJawaban); } catch (e) { detailData = {}; }
            }
            var title = document.getElementById('detailTitle');
            title.textContent = (tipe === 'latihan' ? 'Latihan' : 'Tes') + ' Materi ' + materi + ' - Detail Jawaban';
            var content = document.getElementById('detailContent');

            if (detailData && Object.keys(detailData).length > 0) {
                var entries = Object.entries(detailData);
                var html = '';
                var no = 1;
                var totalBenar = 0,
                    totalSalah = 0;
                entries.forEach(function(j) {
                    if (j[1].is_benar === true) totalBenar++;
                    else if (j[1].is_benar === false) totalSalah++;
                });
                html += `
                    <div class="modal-subtitle" style="margin-bottom:10px;font-weight:700;color:var(--ink-2);font-size:13px;">
                        <span style="color:var(--green);">Benar: ${totalBenar}</span> |
                        <span style="color:var(--red);">Salah: ${totalSalah}</span> |
                        <span>Total: ${entries.length}</span>
                    </div>
                `;
                entries.forEach(function(jawaban) {
                    var isBenar = jawaban[1].is_benar;
                    var jawabanUser = jawaban[1].jawaban_user || '-';
                    var jawabanBenar = jawaban[1].jawaban_benar || '-';
                    var tipeSoal = jawaban[1].tipe || 'pg';
                    var soal = jawaban[1].soal || 'Soal tidak tersedia';

                    var statusClass = isBenar === true ? 'benar' : (isBenar === false ? 'salah' : '');
                    var statusText = isBenar === true ? '✓' : (isBenar === false ? '✗' : '?');

                    html += `
                        <div class="jawaban-item ${statusClass}">
                            <span class="jawaban-nomor">${no}.</span>
                            <span class="jawaban-status">${statusText}</span>
                            <div class="jawaban-detail">
                                <div style="font-size:11px;color:var(--ink-3);margin-bottom:3px;">${tipeSoal === 'pg' ? '[Pilihan Ganda]' : '[Esai]'}</div>
                                <div class="soal-text">${soal}</div>
                                <div style="font-size:11px;color:var(--ink-3);">
                                    Jawaban Siswa: <span class="jawaban-user" style="color:${isBenar === true ? 'var(--green)' : 'var(--red)'};">${jawabanUser}</span>
                                    ${tipeSoal === 'pg' ? `| Kunci: <span class="jawaban-kunci">${jawabanBenar}</span>` : ''}
                                </div>
                                ${tipeSoal === 'esai' ? `<div style="font-size:11px;color:var(--ink-3);margin-top:3px;">Kunci Jawaban: <span class="jawaban-kunci">${jawabanBenar}</span></div>` : ''}
                            </div>
                        </div>
                    `;
                    no++;
                });
                content.innerHTML = html;
            } else {
                content.innerHTML =
                    `<div class="empty-state"><i class="ti ti-list"></i><p>Tidak ada detail jawaban untuk data ini.</p></div>`;
            }
            openModal('detailModal');
        }

        // ============================================
        // FORMAT DURASI
        // ============================================
        function formatDurasi(detik) {
            if (!detik || detik <= 0) return '-';
            var m = Math.floor(detik / 60);
            var d = detik % 60;
            return m + 'm ' + d + 's';
        }

        // ============================================
        // SHOW REKAP MODAL
        // ============================================
        function showRekapModal() {
            var content = document.getElementById('rekapContent');

            // Ambil daftar materi unik dari nilaiPerMateri
            var materiOptions = [];
            if (nilaiPerMateri && nilaiPerMateri.length > 0) {
                materiOptions = nilaiPerMateri.map(function(item) {
                    return { value: item.materi, label: 'Materi ' + item.materi };
                });
            }

            var html = '';

            // Tab
            html += `
                <div class="rekap-tabs">
                    <button class="tab-btn active" data-tab="tab-rekap" onclick="switchTab('tab-rekap')">Rekap per Materi</button>
                    <button class="tab-btn" data-tab="tab-ranking" onclick="switchTab('tab-ranking')">Peringkat Siswa (Nilai Tertinggi)</button>
                </div>
            `;

            // Panel 1: Rekap per Materi
            html += `<div id="tab-rekap" class="tab-panel active">`;
            if (nilaiPerMateri && nilaiPerMateri.length > 0) {
                html += `
                    <div class="rekap-table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Materi</th>
                                    <th>Rata-rata</th>
                                    <th>Nilai Tertinggi</th>
                                    <th>Nilai Terendah</th>
                                    <th>Lulus</th>
                                    <th>Gagal</th>
                                    <th>Total Siswa</th>
                                    <th>Siswa dengan Nilai Tertinggi</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                nilaiPerMateri.forEach(function(item) {
                    html += `
                        <tr>
                            <td><strong>Materi ${item.materi}</strong></td>
                            <td>${item.rata_rata}</td>
                            <td class="text-success fw-bold">${item.tertinggi}</td>
                            <td class="text-danger">${item.terendah}</td>
                            <td><span class="badge-success">${item.lulus}</span></td>
                            <td><span class="badge-danger">${item.gagal}</span></td>
                            <td>${item.total_siswa}</td>
                            <td>
                                ${item.siswa_tertinggi && item.siswa_tertinggi.length > 0 ?
                                    item.siswa_tertinggi.map(function(st) {
                                        return '<span class="badge-info">' + st.nama + ' (' + st.skor + ')</span>';
                                    }).join('') :
                                    '<span class="text-muted">-</span>'
                                }
                            </td>
                        </tr>
                    `;
                });
                html += `</tbody></table></div>`;
            } else {
                html += `<div class="empty-state"><i class="ti ti-chart-bar"></i><p>Belum ada data tes.</p></div>`;
            }
            html += `</div>`;

            // Panel 2: Peringkat Siswa (Nilai Tertinggi)
            html += `<div id="tab-ranking" class="tab-panel">`;
            html += `
                <div class="filter-container">
                    <label><i class="ti ti-filter"></i> Filter Materi:</label>
                    <select id="materiFilter" onchange="renderRanking()">
                        <option value="all">Semua Materi</option>
            `;
            materiOptions.forEach(function(m) {
                html += `<option value="${m.value}">${m.label}</option>`;
            });
            html += `
                    </select>
                    <span class="filter-info" id="filterInfo">Menampilkan semua data</span>
                </div>
                <div id="rankingContainer"></div>
            `;
            html += `</div>`;

            content.innerHTML = html;
            openModal('rekapModal');

            // Panggil renderRanking pertama kali
            renderRanking();
        }

        // ============================================
        // RENDER RANKING (NILAI TERTINGGI + DURASI)
        // ============================================
        function renderRanking() {
            var filterValue = document.getElementById('materiFilter') ? document.getElementById('materiFilter').value : 'all';
            var container = document.getElementById('rankingContainer');
            if (!container) return;

            var filteredSiswa = siswaData;
            if (filterValue !== 'all') {
                var materiInt = parseInt(filterValue);
                filteredSiswa = siswaData.filter(function(siswa) {
                    if (siswa.tes_data && Array.isArray(siswa.tes_data)) {
                        return siswa.tes_data.some(function(t) {
                            return parseInt(t.materi) === materiInt;
                        });
                    }
                    return false;
                });
            }

            var ranking = [];
            filteredSiswa.forEach(function(siswa) {
                // Kumpulkan tes yang sesuai filter
                var tesRelevan = [];
                if (siswa.tes_data && Array.isArray(siswa.tes_data)) {
                    siswa.tes_data.forEach(function(t) {
                        if (filterValue !== 'all' && parseInt(t.materi) !== parseInt(filterValue)) {
                            return;
                        }
                        if (t.skor !== undefined && t.skor !== null) {
                            tesRelevan.push({
                                skor: parseFloat(t.skor) || 0,
                                durasi: t.durasi ? parseInt(t.durasi) : 0,
                                tanggal: t.tanggal || t.created_at || '',
                                materi: t.materi
                            });
                        }
                    });
                }

                if (tesRelevan.length === 0) {
                    ranking.push({
                        id: siswa.id,
                        name: siswa.name || 'Siswa',
                        email: siswa.email || '',
                        nilaiTertinggi: 0,
                        durasi: 0,
                        tanggal: '-',
                        jumlahTes: 0
                    });
                    return;
                }

                // Cari nilai tertinggi
                var terbaik = tesRelevan.reduce(function(a, b) {
                    if (a.skor > b.skor) return a;
                    if (b.skor > a.skor) return b;
                    // Jika skor sama, pilih yang tanggal terbaru
                    if (a.tanggal > b.tanggal) return a;
                    return b;
                });

                ranking.push({
                    id: siswa.id,
                    name: siswa.name || 'Siswa',
                    email: siswa.email || '',
                    nilaiTertinggi: terbaik.skor,
                    durasi: terbaik.durasi,
                    tanggal: terbaik.tanggal || '-',
                    jumlahTes: tesRelevan.length
                });
            });

            // Urutkan: nilai tertinggi desc, lalu tanggal desc
            ranking.sort(function(a, b) {
                if (b.nilaiTertinggi !== a.nilaiTertinggi) return b.nilaiTertinggi - a.nilaiTertinggi;
                if (a.tanggal && b.tanggal && a.tanggal !== '-' && b.tanggal !== '-') {
                    return b.tanggal.localeCompare(a.tanggal);
                }
                return 0;
            });

            var info = document.getElementById('filterInfo');
            if (info) {
                var label = filterValue === 'all' ? 'Semua Materi' : 'Materi ' + filterValue;
                info.textContent = 'Menampilkan ' + ranking.length + ' siswa untuk ' + label;
            }

            var html = '';
            if (ranking.length > 0) {
                html += `
                    <div class="rekap-table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nama Siswa</th>
                                    <th>Nilai Tertinggi</th>
                                    <th>Jumlah Tes</th>
                                    <th>Waktu Pengerjaan Terakhir</th>
                                    <th>Durasi Pengerjaan (Nilai Tertinggi)</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                ranking.forEach(function(siswa, idx) {
                    var peringkat = idx + 1;
                    html += `
                        <tr>
                            <td><strong>${peringkat}</strong></td>
                            <td>${siswa.name}</td>
                            <td>${siswa.nilaiTertinggi}</td>
                            <td>${siswa.jumlahTes}</td>
                            <td>${siswa.tanggal}</td>
                            <td>${formatDurasi(siswa.durasi)}</td>
                        </tr>
                    `;
                });
                html += `</tbody></table></div>`;
            } else {
                html += `<div class="empty-state"><i class="ti ti-users"></i><p>Tidak ada data tes untuk filter ini.</p></div>`;
            }

            container.innerHTML = html;
        }

        // ============================================
        // FUNGSI SWITCH TAB
        // ============================================
        function switchTab(tabId) {
            document.querySelectorAll('.tab-panel').forEach(function(p) {
                p.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(function(b) {
                b.classList.remove('active');
            });
            var panel = document.getElementById(tabId);
            if (panel) panel.classList.add('active');
            var btn = document.querySelector('.tab-btn[data-tab="' + tabId + '"]');
            if (btn) btn.classList.add('active');

            if (tabId === 'tab-ranking') {
                renderRanking();
            }
        }

        // ============================================
        // UTILITY ESCAPE HTML
        // ============================================
        function escapeHtml(text) {
            if (!text) return '';
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

</body>

</html>
