<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Praktik C++ – EduCode</title>
    <link rel="stylesheet" href="/css/learning.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/lib/codemirror.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/theme/material.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        /* ============================================================
           ROOT VARIABLES & DARK MODE
           ============================================================ */
        :root {
            --blue: #3B82F6;
            --blue-deep: #2563EB;
            --blue-light: #EFF6FF;
            --blue-mid: #93C5FD;
            --purple: #8B5CF6;
            --purple-light: #F5F3FF;
            --teal: #14B8A6;
            --amber: #F59E0B;
            --red: #EF4444;
            --green: #10B981;
            --ink: #1E1B4B;
            --ink-2: #374151;
            --ink-3: #6B7280;
            --surface: #FAFBFF;
            --base: #F1F5FF;
            --base-2: #E8EDFB;
            --line: #DDE3F8;
            --r-xs: 6px;
            --r-sm: 8px;
            --r-md: 12px;
            --r-lg: 16px;
            --r-xl: 22px;
            --r-full: 999px;
            --shadow-sm: 0 2px 8px rgba(59,130,246,.09);
            --shadow-md: 0 6px 24px rgba(59,130,246,.13);
            --shadow-lg: 0 16px 48px rgba(59,130,246,.18);
            --font: 'Nunito', sans-serif;
            --mono: 'JetBrains Mono', monospace;
            --nav-h: 58px;
            --mobile-tab-bar-height: 62px;
            --bg-primary: #F1F5FF;
            --bg-secondary: #FAFBFF;
            --bg-tertiary: #EFF6FF;
            --bg-editor: #FAFBFF;
            --bg-output: #FAFBFF;
            --text-primary: #1E1B4B;
            --text-secondary: #374151;
            --text-muted: #6B7280;
            --border-primary: #DDE3F8;
            --border-secondary: #C7D2FE;
            --terminal-bg: #F8FAFF;
            --terminal-text: #1E1B4B;
            --terminal-prompt: #3B82F6;
            --gradient-blue: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
            --btn-run-bg: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
            --glow-blue: 0 0 20px rgba(59,130,246,.22);
            --glow-purple: 0 0 20px rgba(139,92,246,.22);
            --fb-bg-card: #F8FAFF;
            --fb-text-body: #1E1B4B;
            --fb-text-secondary: #374151;
            --fb-border: #DDE3F8;
            --fb-shadow: 0 2px 12px rgba(0,0,0,.06);
        }
        [data-theme="dark"] {
            --bg-primary: #0F0F1A;
            --bg-secondary: #16162A;
            --bg-tertiary: #1E1E35;
            --bg-editor: #12121F;
            --bg-output: #12121F;
            --text-primary: #E2E8FF;
            --text-secondary: #A5B4C8;
            --text-muted: #64748B;
            --border-primary: #2A2A45;
            --border-secondary: #3A3A5C;
            --terminal-bg: #0D0D1A;
            --terminal-text: #E2E8FF;
            --terminal-prompt: #60A5FA;
            --surface: #16162A;
            --base: #0F0F1A;
            --line: #2A2A45;
            --ink: #E2E8FF;
            --ink-2: #A5B4C8;
            --ink-3: #64748B;
            --glow-blue: 0 0 20px rgba(96,165,250,.35);
            --glow-purple: 0 0 20px rgba(167,139,250,.3);
            --blue-light: rgba(59,130,246,.12);
            --purple-light: rgba(139,92,246,.12);
            --base-2: #1E1E35;
            --fb-bg-card: #1A1A2E;
            --fb-text-body: #E2E8FF;
            --fb-text-secondary: #A5B4C8;
            --fb-border: #2A2A45;
            --fb-shadow: 0 2px 12px rgba(0,0,0,.3);
        }
        [data-theme="dark"] .CodeMirror {
            background: #12121F !important;
            color: #E2E8FF !important;
        }
        [data-theme="dark"] .CodeMirror-gutters {
            background-color: #16162A !important;
            border-right: 1px solid #2A2A45 !important;
        }
        [data-theme="dark"] .CodeMirror-linenumber {
            color: #4B5563 !important;
        }
        [data-theme="dark"] .CodeMirror-cursor {
            border-left-color: #60A5FA !important;
        }

        /* ============================================================
           POPUP INSTRUKSI
           ============================================================ */
        .popup-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .6);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 100000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .popup-overlay.show {
            display: flex;
        }

        .popup-box {
            background: var(--bg-secondary);
            border-radius: var(--r-xl);
            max-width: 480px;
            width: 100%;
            padding: 32px 36px 28px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .2);
            animation: popIn .4s cubic-bezier(.34, 1.56, .64, 1);
            position: relative;
            border: 1px solid var(--border-primary);
        }

        [data-theme="dark"] .popup-box {
            background: var(--bg-secondary);
            border-color: var(--border-primary);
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
            background: var(--gradient-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 8px 24px rgba(59, 130, 246, .3);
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
            color: var(--text-primary);
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .popup-box .subtitle {
            font-size: 13.5px;
            color: var(--text-secondary);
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
            color: var(--text-secondary);
            font-weight: 600;
            line-height: 1.5;
            padding: 10px 14px;
            background: var(--bg-primary);
            border-radius: var(--r-md);
            border-left: 3px solid var(--blue);
        }

        [data-theme="dark"] .popup-rule {
            background: var(--bg-tertiary);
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
            color: var(--text-primary);
        }

        .popup-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: var(--gradient-blue);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: var(--r-full);
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: opacity .15s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(59, 130, 246, .3);
            min-height: 48px;
        }

        .popup-btn:hover {
            opacity: .9;
            box-shadow: 0 6px 24px rgba(59, 130, 246, .4);
        }

        .popup-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 2.5;
            fill: none;
        }

        @media (max-width: 640px) {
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

            .popup-btn {
                font-size: 14px;
                padding: 10px;
                min-height: 44px;
            }
        }

        /* ============================================================
           LOADING OVERLAY
           ============================================================ */
        .loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999999 !important;
            backdrop-filter: blur(5px);
        }
        .loading-overlay.active { display: flex; }
        .loading-content {
            background: var(--bg-secondary);
            padding: 30px 40px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,.3);
            max-width: 90%;
            min-width: 280px;
            border: 1px solid var(--border-primary);
        }
        [data-theme="dark"] .loading-content {
            background: var(--bg-secondary);
            border-color: var(--border-primary);
        }
        .loading-spinner {
            width: 50px; height: 50px;
            border: 4px solid var(--border-primary);
            border-top: 4px solid var(--blue);
            border-radius: 50%;
            animation: spin .8s linear infinite;
            margin: 0 auto 15px;
        }
        @keyframes spin { 0% { transform: rotate(0); } 100% { transform: rotate(360deg); } }
        .loading-text { font-size:16px; font-weight:600; color:var(--text-primary); margin:0; }
        .loading-subtext { font-size:13px; color:var(--text-muted); margin:5px 0 0; }
        .loading-progress { width:100%; height:3px; background:var(--border-primary); border-radius:2px; margin-top:15px; overflow:hidden; display:none; }
        .loading-progress.active { display:block; }
        .loading-progress-bar { height:100%; background:var(--gradient-blue); border-radius:2px; width:0%; animation:progress 1.5s ease-in-out infinite; }
        @keyframes progress { 0% { width:0%; } 50% { width:70%; } 100% { width:100%; } }
        .btn-loading { position:relative; pointer-events:none; opacity:.7; }
        .btn-loading .btn-text { visibility:hidden; }
        .btn-loading .spinner-small {
            position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
            width:20px; height:20px;
            border:2px solid rgba(255,255,255,.3);
            border-top:2px solid #fff;
            border-radius:50%;
            animation:spin .8s linear infinite;
        }

        /* ============================================================
           INPUT POPUP
           ============================================================ */
        .input-popup-overlay {
            position:fixed; inset:0;
            background:rgba(0,0,0,.6);
            backdrop-filter:blur(8px);
            z-index:100000;
            display:none;
            align-items:center;
            justify-content:center;
        }
        .input-popup-overlay.active { display:flex; }
        .input-popup {
            background:var(--bg-secondary);
            border-radius:16px;
            max-width:440px;
            width:92%;
            box-shadow:0 24px 64px rgba(0,0,0,.3);
            border:1px solid var(--border-primary);
            animation:modalPop .3s cubic-bezier(.34,1.56,.64,1);
            overflow:hidden;
        }
        [data-theme="dark"] .input-popup { background:var(--bg-secondary); border-color:var(--border-primary); }
        .input-popup-header {
            background:var(--gradient-blue);
            padding:16px 22px;
            display:flex;
            align-items:center;
            gap:10px;
            color:#fff;
        }
        .input-popup-header .icon { font-size:20px; }
        .input-popup-header h3 { margin:0; font-size:15px; font-weight:800; flex:1; }
        .input-popup-header .step-badge { background:rgba(255,255,255,.2); padding:2px 12px; border-radius:999px; font-size:11px; font-weight:700; }
        .input-popup-body { padding:22px 22px 18px; }
        .input-popup-body .prompt-text {
            font-family:var(--mono);
            font-size:14px;
            color:var(--text-primary);
            background:var(--terminal-bg);
            padding:12px 16px;
            border-radius:10px;
            border-left:4px solid var(--blue);
            margin-bottom:16px;
            word-break:break-word;
            line-height:1.6;
        }
        [data-theme="dark"] .input-popup-body .prompt-text { background:var(--bg-tertiary); color:var(--text-primary); }
        .input-popup-body .prompt-text .prompt-label {
            color:var(--text-muted);
            font-size:11px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.5px;
            display:block;
            margin-bottom:4px;
            font-family:var(--font);
        }
        .input-popup-body .prompt-text .code-prompt { color:var(--terminal-prompt); }
        .input-popup-body label { display:block; font-size:13px; font-weight:700; color:var(--text-secondary); margin-bottom:6px; }
        .input-popup-body input {
            width:100%; padding:12px 16px;
            border:2px solid var(--border-primary);
            border-radius:10px;
            font-family:var(--mono);
            font-size:14px;
            background:var(--bg-primary);
            color:var(--text-primary);
            transition:border-color .2s, box-shadow .2s;
            outline:none;
        }
        .input-popup-body input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(59,130,246,.15); }
        .input-popup-body input.error { border-color:var(--red) !important; box-shadow:0 0 0 3px rgba(239,68,68,.15) !important; animation:shake .3s ease; }
        @keyframes shake { 0%,100% { transform:translateX(0); } 25% { transform:translateX(-8px); } 75% { transform:translateX(8px); } }
        [data-theme="dark"] .input-popup-body input { background:var(--bg-tertiary); border-color:var(--border-primary); color:var(--text-primary); }
        .input-popup-body input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(59,130,246,.2); }
        .input-popup-footer { padding:0 22px 22px; display:flex; gap:10px; justify-content:flex-end; }
        .input-popup-footer .btn-cancel {
            padding:10px 22px;
            border:2px solid var(--border-primary);
            border-radius:10px;
            background:transparent;
            color:var(--text-secondary);
            font-weight:700;
            font-size:13px;
            cursor:pointer;
            transition:all .15s;
            font-family:inherit;
            min-height:44px;
        }
        .input-popup-footer .btn-cancel:hover { background:var(--base-2); border-color:var(--border-secondary); }
        [data-theme="dark"] .input-popup-footer .btn-cancel:hover { background:var(--bg-tertiary); }
        .input-popup-footer .btn-submit {
            padding:10px 28px;
            border:none;
            border-radius:10px;
            background:var(--gradient-blue);
            color:#fff;
            font-weight:800;
            font-size:13px;
            cursor:pointer;
            transition:all .15s;
            font-family:inherit;
            box-shadow:0 4px 14px rgba(59,130,246,.3);
            min-height:44px;
        }
        .input-popup-footer .btn-submit:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(59,130,246,.4); }
        .input-popup-footer .btn-submit:active { transform:translateY(0); }
        .input-popup-footer .btn-submit:disabled { opacity:.5; cursor:not-allowed; transform:none; }
        .input-progress { display:flex; gap:6px; margin-top:14px; justify-content:center; }
        .input-progress .dot { width:8px; height:8px; border-radius:50%; background:var(--border-primary); transition:all .3s; }
        .input-progress .dot.active { background:var(--blue); transform:scale(1.3); }
        .input-progress .dot.done { background:var(--green); }
        @keyframes modalPop { from { opacity:0; transform:scale(.9) translateY(20px); } to { opacity:1; transform:scale(1) translateY(0); } }
        @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }

        /* ============================================================
           OUTPUT LINES
           ============================================================ */
        .output-line { display:block; padding:2px 0; font-family:var(--mono); font-size:13px; line-height:1.8; }
        .output-line.prompt { color:var(--terminal-prompt); }
        .output-line .input-highlight { color:#f9e2af; font-weight:bold; }
        .output-line.result { color:var(--terminal-text); }

        /* ============================================================
           GLOBAL RESET & BASE
           ============================================================ */
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        html, body {
            height:100%;
            height:100dvh;
            overflow:hidden !important;
            font-family:var(--font);
            background:var(--bg-primary);
            color:var(--text-primary);
            -webkit-font-smoothing:antialiased;
        }
        a { text-decoration:none; color:inherit; }
        button { font-family:inherit; cursor:pointer; }

        /* ============================================================
           TOP NAVIGATION
           ============================================================ */
        .topnav {
            position:sticky; top:0; z-index:300; height:var(--nav-h);
            background:var(--bg-secondary);
            border-bottom:1.5px solid var(--border-primary);
            display:flex; align-items:center; padding:0 20px; gap:10px;
            transition:background .3s, border-color .3s;
            box-shadow:0 1px 0 rgba(59,130,246,.06), var(--shadow-sm);
            flex-shrink:0;
        }
        [data-theme="dark"] .topnav { background:var(--bg-secondary); border-bottom-color:var(--border-primary); box-shadow:0 1px 0 rgba(96,165,250,.08),0 2px 12px rgba(0,0,0,.3); }
        .brand { display:flex; align-items:center; gap:9px; font-weight:900; font-size:16px; color:var(--ink); letter-spacing:-0.3px; flex-shrink:0; }
        [data-theme="dark"] .brand { color:var(--text-primary); }
        .brand-mark { width:34px; height:34px; border-radius:10px; background:var(--gradient-blue); display:flex; align-items:center; justify-content:center; font-family:var(--mono); font-weight:700; font-size:10px; color:#fff; letter-spacing:-0.5px; box-shadow:0 4px 12px rgba(59,130,246,.35); }
        .brand-name span { color:var(--blue); }
        .topnav-breadcrumb { display:flex; align-items:center; gap:5px; margin-left:12px; font-size:12.5px; color:var(--ink-3); }
        [data-theme="dark"] .topnav-breadcrumb { color:var(--text-muted); }
        .topnav-breadcrumb .sep { color:var(--line); font-size:13px; }
        .topnav-breadcrumb a { color:var(--ink-3); font-weight:700; transition:color .14s; padding:2px 4px; border-radius:4px; }
        .topnav-breadcrumb a:hover { color:var(--blue); background:var(--blue-light); }
        .topnav-breadcrumb .cur { color:var(--ink); font-weight:800; background:var(--base-2); padding:2px 8px; border-radius:var(--r-full); font-size:11.5px; }
        [data-theme="dark"] .topnav-breadcrumb .cur { color:var(--text-primary); background:var(--bg-tertiary); }
        .nav-spacer { flex:1; }
        .nav-back { display:flex; align-items:center; gap:5px; color:var(--ink-3); font-size:12.5px; font-weight:700; padding:7px 14px; border-radius:var(--r-full); border:1.5px solid var(--line); background:var(--bg-secondary); transition:all .15s; white-space:nowrap; cursor:pointer; text-decoration:none; font-family:inherit; min-height:36px; }
        [data-theme="dark"] .nav-back { color:var(--text-muted); border-color:var(--border-primary); background:var(--bg-tertiary); }
        .nav-back:hover { background:var(--blue-light); border-color:var(--blue-mid); color:var(--blue); transform:translateX(-2px); }
        [data-theme="dark"] .nav-back:hover { background:rgba(59,130,246,.15); border-color:var(--blue); color:var(--blue-mid); }
        .nav-back svg { width:13px; height:13px; flex-shrink:0; }
        .theme-toggle { background:var(--base-2); border:1.5px solid var(--line); color:var(--ink-3); width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:var(--r-full); cursor:pointer; font-size:15px; transition:all .15s; flex-shrink:0; }
        [data-theme="dark"] .theme-toggle { background:var(--bg-tertiary); border-color:var(--border-primary); color:var(--text-muted); }
        .theme-toggle:hover { background:var(--gradient-blue); color:#fff; border-color:transparent; box-shadow:var(--glow-blue); transform:rotate(15deg); }

        /* ============================================================
           COMPILER CONTAINER
           ============================================================ */
        .compiler-container {
            display:flex;
            height:calc(100dvh - var(--nav-h));
            background:var(--bg-primary);
            gap:0;
            transition:background .3s;
            overflow:hidden !important;
            position:relative;
        }
        @supports not (height: 100dvh) {
            .compiler-container { height: calc(100vh - var(--nav-h)); }
        }

        .editor-panel {
            flex:1; display:flex; flex-direction:column;
            background:var(--bg-editor);
            border-right:1.5px solid var(--border-primary);
            min-width:0;
            position:relative;
            transition:background .3s,border-color .3s;
            overflow:hidden;
        }
        .editor-header {
            background:var(--bg-secondary);
            padding:0 16px;
            border-bottom:1.5px solid var(--border-primary);
            display:flex;
            justify-content:space-between;
            align-items:center;
            height:44px;
            transition:background .3s,border-color .3s;
            gap:8px;
            flex-shrink:0;
        }
        .file-tabs { display:flex; align-items:flex-end; gap:2px; height:100%; }
        .file-tab {
            background:var(--bg-editor);
            color:var(--blue);
            padding:0 14px;
            height:calc(100% - 2px);
            border-radius:var(--r-sm) var(--r-sm) 0 0;
            font-size:12.5px;
            font-weight:800;
            display:flex;
            align-items:center;
            gap:6px;
            border:1.5px solid var(--border-primary);
            border-bottom:none;
            position:relative;
            transition:background .3s;
        }
        .file-tab::after { content:''; position:absolute; bottom:-1.5px; left:0; right:0; height:2.5px; background:var(--gradient-blue); border-radius:var(--r-full); }
        [data-theme="dark"] .file-tab { background:var(--bg-editor); color:var(--blue-mid); border-color:var(--border-primary); }
        .editor-actions { display:flex; gap:6px; }
        .editor-btn {
            background:var(--base-2); color:var(--ink-3);
            border:1.5px solid var(--line);
            padding:5px 12px;
            border-radius:var(--r-full);
            cursor:pointer;
            font-size:12px;
            font-weight:700;
            font-family:inherit;
            transition:all .14s;
            display:flex;
            align-items:center;
            gap:5px;
            min-height:32px;
        }
        [data-theme="dark"] .editor-btn { background:var(--bg-tertiary); color:var(--text-secondary); border-color:var(--border-primary); }
        .editor-btn:hover { background:var(--blue); color:#fff; border-color:var(--blue); transform:translateY(-1px); box-shadow:0 4px 12px rgba(59,130,246,.3); }
        .code-editor-container { flex:1; position:relative; overflow:hidden; }
        .code-editor-container .CodeMirror { height:100%; font-family:var(--mono); font-size:14px; line-height:1.75; background:var(--bg-editor) !important; color:var(--text-primary) !important; transition:background .3s,color .3s; }
        .code-editor-container .CodeMirror-gutters { background-color:var(--bg-secondary) !important; border-right:1.5px solid var(--border-primary) !important; transition:background .3s,border-color .3s; padding-right:4px; }
        .code-editor-container .CodeMirror-linenumber { color:var(--text-muted) !important; font-size:12px !important; padding:0 8px !important; }
        #fallback-editor { width:100%; height:100%; padding:20px; border:none; font-family:var(--mono); font-size:14px; line-height:1.75; background:var(--bg-editor); color:var(--text-primary); resize:none; outline:none; transition:background .3s,color .3s; }
        .editor-footer {
            background:var(--bg-secondary);
            padding:12px 16px;
            border-top:1.5px solid var(--border-primary);
            transition:background .3s,border-color .3s;
            display:flex;
            justify-content:center;
            flex-shrink:0;
        }
        .button-group { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
        .run-btn {
            border:none;
            padding:12px 32px;
            border-radius:var(--r-md);
            cursor:pointer;
            font-size:14px;
            font-weight:800;
            font-family:inherit;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            transition:all .15s;
            position:relative;
            overflow:hidden;
            color:#fff;
            letter-spacing:.2px;
            background:var(--btn-run-bg);
            box-shadow:0 4px 16px rgba(59,130,246,.35);
            min-width:160px;
            min-height:48px;
        }
        .run-btn:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(59,130,246,.45); }
        .run-btn:active { transform:translateY(0); }
        .run-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; box-shadow:none; }
        .run-btn::before { content:''; position:absolute; top:0; left:-100%; width:60%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent); transition:left .5s ease; }
        .run-btn:hover::before { left:150%; }

        /* ============================================================
           OUTPUT PANEL
           ============================================================ */
        .output-panel {
            flex:1; display:flex; flex-direction:column;
            background:var(--bg-output);
            min-width:0;
            transition:background .3s;
            overflow:hidden;
        }
        .output-header {
            background:var(--bg-secondary);
            padding:0 16px;
            border-bottom:1.5px solid var(--border-primary);
            display:flex;
            justify-content:space-between;
            align-items:center;
            height:44px;
            transition:background .3s,border-color .3s;
            flex-shrink:0;
        }
        .output-tabs { display:flex; gap:4px; }
        .output-tab {
            background:transparent;
            color:var(--text-muted);
            border:none;
            padding:5px 14px;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
            border-radius:var(--r-full);
            font-family:inherit;
            transition:all .14s;
            min-height:32px;
        }
        [data-theme="dark"] .output-tab { color:var(--text-muted); }
        .output-tab.active { background:var(--blue-light); color:var(--blue); }
        [data-theme="dark"] .output-tab.active { background:rgba(59,130,246,.18); color:var(--blue-mid); }
        .output-tab:hover { color:var(--text-primary); }
        .output-tip { font-size:11px; color:var(--text-muted); font-weight:600; display:flex; align-items:center; gap:5px; }
        .output-tip kbd { background:var(--base-2); color:var(--ink-3); padding:1px 6px; border-radius:5px; font-family:var(--mono); font-size:10px; border:1px solid var(--line); }
        [data-theme="dark"] .output-tip kbd { background:var(--bg-tertiary); border-color:var(--border-primary); color:var(--text-muted); }
        .output-content {
            flex:1;
            background:var(--terminal-bg);
            color:var(--terminal-text);
            padding:18px 20px;
            font-family:var(--mono);
            font-size:13px;
            line-height:1.75;
            overflow-y:auto;
            -webkit-overflow-scrolling:touch;
            position:relative;
            transition:background .3s,color .3s;
        }
        .output-content::-webkit-scrollbar { width:5px; }
        .output-content::-webkit-scrollbar-track { background:transparent; }
        .output-content::-webkit-scrollbar-thumb { background:var(--border-primary); border-radius:4px; }
        .terminal-output { white-space:pre-wrap; word-break:break-all; }
        .terminal-line { margin-bottom:4px; }
        .terminal-prompt { color:var(--terminal-prompt); font-weight:bold; }
        #terminal-placeholder { display:flex; align-items:center; gap:10px; padding:6px 0; color:var(--text-muted); }
        #terminal-placeholder .terminal-prompt { opacity:.7; }

        /* ============================================================
           STATUS & ERROR MESSAGES
           ============================================================ */
        .status-message { padding:10px 14px; border-radius:var(--r-md); margin-bottom:10px; font-size:12.5px; font-weight:700; display:flex; align-items:center; gap:8px; }
        .status-message.success { background:rgba(16,185,129,.08); color:var(--green); border:1.5px solid rgba(16,185,129,.3); border-radius:var(--r-md); }
        .status-message.error { background:rgba(239,68,68,.08); color:var(--red); border:1.5px solid rgba(239,68,68,.3); border-radius:var(--r-md); }
        .error-console { background:rgba(239,68,68,.05); border:1.5px solid rgba(239,68,68,.25); border-radius:var(--r-md); padding:12px 16px; margin-top:10px; }
        .error-title { color:var(--red); font-weight:800; margin-bottom:6px; font-size:11.5px; text-transform:uppercase; letter-spacing:.6px; display:flex; align-items:center; gap:6px; }
        .error-content { color:var(--red); font-size:12px; white-space:pre-wrap; }
        .error-item { background:rgba(239,68,68,.06); padding:8px 10px; margin-bottom:5px; font-size:11.5px; border-left:3px solid var(--red); border-radius:0 var(--r-sm) var(--r-sm) 0; }
        [data-theme="dark"] .error-item { background:rgba(239,68,68,.1); }
        .error-location { color:var(--amber); font-weight:bold; }

        /* ============================================================
           MOBILE TAB BAR
           ============================================================ */
        .mobile-tab-bar {
            display:none;
            position:fixed;
            bottom:0;
            left:0;
            right:0;
            height:var(--mobile-tab-bar-height);
            background:var(--bg-secondary);
            border-top:1.5px solid var(--border-primary);
            z-index:200;
            flex-direction:row;
            align-items:center;
            justify-content:center;
            box-shadow:0 -4px 24px rgba(59,130,246,.1);
            transition:background .3s,border-color .3s;
            padding:8px 14px;
        }
        [data-theme="dark"] .mobile-tab-bar { background:var(--bg-secondary); border-top-color:var(--border-primary); box-shadow:0 -4px 24px rgba(0,0,0,.5); }
        .mobile-tab-pill {
            display:flex;
            flex-direction:row;
            align-items:center;
            background:var(--base-2);
            border-radius:var(--r-full);
            padding:4px;
            gap:2px;
            width:100%;
            max-width:360px;
            border:1.5px solid var(--border-primary);
        }
        [data-theme="dark"] .mobile-tab-pill { background:var(--bg-tertiary); border-color:var(--border-primary); }
        .mobile-tab-btn {
            flex:1;
            background:none;
            border:none;
            color:var(--ink-3);
            font-family:inherit;
            font-size:10px;
            font-weight:800;
            cursor:pointer;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:2px;
            transition:all .2s cubic-bezier(.34,1.4,.64,1);
            letter-spacing:.2px;
            text-transform:uppercase;
            position:relative;
            padding:6px 4px;
            border-radius:var(--r-full);
            min-width:0;
            min-height:44px;
        }
        [data-theme="dark"] .mobile-tab-btn { color:var(--text-muted); }
        .mobile-tab-btn.active { color:var(--ink); background:var(--bg-secondary); box-shadow:0 2px 10px rgba(59,130,246,.15); }
        [data-theme="dark"] .mobile-tab-btn.active { color:var(--text-primary); background:var(--bg-secondary); box-shadow:0 2px 10px rgba(0,0,0,.4); }
        .mobile-tab-btn .tab-icon-wrap { font-size:18px; display:flex; align-items:center; justify-content:center; }
        .mobile-tab-btn.run-tab { background:var(--gradient-blue); color:#fff !important; flex:1.15; border-radius:var(--r-full); box-shadow:0 3px 14px rgba(59,130,246,.45); overflow:hidden; position:relative; transition:all .2s cubic-bezier(.34,1.4,.64,1); min-height:44px; }
        .mobile-tab-btn.run-tab::after { content:''; position:absolute; inset:0; background:linear-gradient(180deg,rgba(255,255,255,.18) 0%,transparent 55%); pointer-events:none; border-radius:inherit; }
        .mobile-tab-btn.run-tab:active { transform:scale(.93); box-shadow:0 2px 6px rgba(59,130,246,.3); }
        .mobile-tab-btn.run-tab .tab-icon-wrap { font-size:20px; }
        .mobile-tab-btn.run-tab #mobile-run-label { font-size:9px; font-weight:800; letter-spacing:.4px; }
        .mobile-tab-btn .tab-badge { display:none; position:absolute; top:3px; right:10px; background:var(--red); color:#fff; font-size:8px; font-weight:900; width:14px; height:14px; border-radius:50%; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(239,68,68,.5); border:1.5px solid var(--bg-secondary); }
        .tab-badge.visible { display:flex; }

        /* ============================================================
           FEEDBACK FLOATING BUTTON & PANEL — CENTERED POPUP
           ============================================================ */
        .feedback-float-btn {
            position:fixed;
            bottom:90px;
            right:22px;
            z-index:9999;
            width:52px;
            height:52px;
            border-radius:16px;
            background:var(--gradient-blue);
            color:#fff;
            border:none;
            box-shadow:0 6px 24px rgba(59,130,246,.45);
            cursor:pointer;
            display:none;
            align-items:center;
            justify-content:center;
            font-size:22px;
            transition:all .3s cubic-bezier(.34,1.56,.64,1);
            animation:floatIn .5s cubic-bezier(.34,1.56,.64,1);
        }
        .feedback-float-btn:hover { transform:scale(1.1) translateY(-2px); box-shadow:0 10px 32px rgba(59,130,246,.55); border-radius:20px; }
        .feedback-float-btn .badge { position:absolute; top:-6px; right:-6px; width:20px; height:20px; border-radius:50%; background:#EF4444; color:#fff; font-size:10px; font-weight:900; display:flex; align-items:center; justify-content:center; border:2px solid var(--bg-secondary); box-shadow:0 2px 8px rgba(239,68,68,.5); }
        .feedback-float-btn.show { display:flex; }
        @keyframes floatIn { from { opacity:0; transform:scale(.4) translateY(40px); } to { opacity:1; transform:scale(1) translateY(0); } }

        /* Overlay */
        .feedback-panel-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            animation: fadeIn .25s ease;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .feedback-panel-overlay.active {
            display: flex;
        }

        /* Panel — Centered */
        .feedback-panel {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.92);
            width: 94%;
            max-width: 720px;
            max-height: 88vh;
            z-index: 9999;
            background: var(--bg-primary);
            border-radius: var(--r-xl);
            box-shadow: 0 32px 96px rgba(0, 0, 0, 0.35);
            transition: transform .4s cubic-bezier(.34, 1.56, .64, 1), opacity .3s ease;
            opacity: 0;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border-primary);
            pointer-events: none;
            overflow: hidden;
        }
        [data-theme="dark"] .feedback-panel {
            background: var(--bg-secondary);
            border-color: var(--border-primary);
            box-shadow: 0 32px 96px rgba(0, 0, 0, 0.6);
        }
        .feedback-panel.open {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
            pointer-events: auto;
        }

        .feedback-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 26px;
            background: var(--gradient-blue);
            color: #fff;
            flex-shrink: 0;
            gap: 12px;
            min-height: 68px;
            position: relative;
            overflow: hidden;
        }
        .feedback-panel-header::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(180deg, rgba(255, 255, 255, .12) 0%, transparent 100%);
            pointer-events: none;
        }
        .feedback-panel-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.2px;
            position: relative;
            z-index: 1;
        }
        .feedback-panel-header h3 i {
            font-size: 24px;
        }
        .feedback-panel-header .close-btn {
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .2);
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .15s;
            font-weight: 700;
            min-height: 40px;
            position: relative;
            z-index: 1;
        }
        .feedback-panel-header .close-btn:hover {
            background: rgba(239, 68, 68, .85);
            border-color: transparent;
            transform: rotate(90deg);
        }

        .feedback-panel-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px 26px 28px;
            background: var(--bg-primary);
            color: var(--text-primary);
        }
        .feedback-panel-body::-webkit-scrollbar {
            width: 5px;
        }
        .feedback-panel-body::-webkit-scrollbar-track {
            background: transparent;
        }
        .feedback-panel-body::-webkit-scrollbar-thumb {
            background: var(--border-secondary);
            border-radius: 4px;
        }

        /* ============================================================
           FEEDBACK CONTENT — FONT LEBIH BESAR
           ============================================================ */
        .fb-container {
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding: 0;
            font-family: var(--font);
        }

        .fb-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 26px;
            background: var(--gradient-blue);
            border-radius: 16px;
            color: #fff;
            margin-bottom: 4px;
            box-shadow: 0 4px 20px rgba(59, 130, 246, .3);
            flex-shrink: 0;
        }
        .fb-header .fb-title {
            font-size: 20px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.2px;
        }
        .fb-header .fb-title i {
            font-size: 24px;
        }
        .fb-header .fb-score {
            background: rgba(255, 255, 255, .2);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 800;
            border: 1px solid rgba(255, 255, 255, .15);
            backdrop-filter: blur(4px);
            font-family: var(--mono);
            white-space: nowrap;
        }

        .fb-card {
            background: var(--bg-secondary) !important;
            border-radius: 16px !important;
            padding: 20px 24px !important;
            margin-bottom: 0 !important;
            border-left: 6px solid #3B82F6 !important;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .06) !important;
            border: 1px solid var(--border-primary, #DDE3F8) !important;
            transition: all .25s cubic-bezier(.34, 1.56, .64, 1) !important;
            animation: fbSlideIn .45s cubic-bezier(.34, 1.56, .64, 1) both !important;
            width: 100% !important;
        }
        .fb-card:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 32px rgba(59, 130, 246, .14) !important;
        }
        [data-theme="dark"] .fb-card {
            background: var(--bg-secondary, #16162A) !important;
            border-color: var(--border-primary, #2A2A45) !important;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .2) !important;
        }
        .fb-card.blue { border-left-color: #3B82F6 !important; }
        .fb-card.green { border-left-color: #10B981 !important; }
        .fb-card.orange { border-left-color: #F59E0B !important; }
        .fb-card.purple { border-left-color: #8B5CF6 !important; }
        .fb-card.red { border-left-color: #EF4444 !important; }
        .fb-card.teal { border-left-color: #14B8A6 !important; }

        .fb-card .fb-heading {
            font-size: 16px !important;
            font-weight: 900 !important;
            margin-bottom: 12px !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            letter-spacing: 0.3px !important;
            text-transform: uppercase !important;
            padding-bottom: 10px !important;
            border-bottom: 2px solid var(--border-primary, #f0f0f0) !important;
        }
        .fb-card .fb-heading .dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .fb-card.blue .fb-heading { color: #3B82F6 !important; }
        .fb-card.blue .fb-heading .dot { background: #3B82F6 !important; }
        .fb-card.green .fb-heading { color: #10B981 !important; }
        .fb-card.green .fb-heading .dot { background: #10B981 !important; }
        .fb-card.orange .fb-heading { color: #F59E0B !important; }
        .fb-card.orange .fb-heading .dot { background: #F59E0B !important; }
        .fb-card.purple .fb-heading { color: #8B5CF6 !important; }
        .fb-card.purple .fb-heading .dot { background: #8B5CF6 !important; }
        .fb-card.red .fb-heading { color: #EF4444 !important; }
        .fb-card.red .fb-heading .dot { background: #EF4444 !important; }
        .fb-card.teal .fb-heading { color: #14B8A6 !important; }
        .fb-card.teal .fb-heading .dot { background: #14B8A6 !important; }

        .fb-card .fb-body-text {
            color: var(--text-secondary) !important;
            font-size: 17px !important;
            line-height: 1.85 !important;
            padding-left: 2px !important;
        }
        [data-theme="dark"] .fb-card .fb-body-text {
            color: var(--text-secondary, #A5B4C8) !important;
        }

        .fb-card ul {
            list-style: none !important;
            padding: 0 !important;
            margin: 8px 0 0 0 !important;
        }
        .fb-card ul li {
            padding: 10px 0 10px 36px !important;
            position: relative !important;
            color: var(--text-primary, #1E1B4B) !important;
            font-size: 16px !important;
            line-height: 1.75 !important;
            border-bottom: 1px solid var(--border-primary, #f0f0f0) !important;
        }
        .fb-card ul li:last-child {
            border-bottom: none !important;
        }
        [data-theme="dark"] .fb-card ul li {
            color: var(--text-primary, #E2E8FF) !important;
            border-bottom-color: var(--border-primary, #2A2A45) !important;
        }
        .fb-card ul li .bullet {
            position: absolute !important;
            left: 4px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            width: 22px !important;
            text-align: center !important;
            flex-shrink: 0 !important;
        }
        .fb-card ul li .bullet.green { color: #10B981 !important; }
        .fb-card ul li .bullet.purple { color: #8B5CF6 !important; }
        .fb-card ul li .bullet.orange { color: #F59E0B !important; }
        .fb-card ul li .bullet.blue { color: #3B82F6 !important; }
        .fb-card ul li .bullet.red { color: #EF4444 !important; }

        .fb-empty {
            text-align: center;
            padding: 64px 24px;
            color: var(--text-muted);
        }
        .fb-empty .icon {
            font-size: 56px;
            opacity: .18;
            display: block;
            margin-bottom: 16px;
        }
        .fb-empty .icon i {
            font-size: 56px;
        }
        .fb-empty p {
            font-size: 16px;
            line-height: 1.8;
            color: var(--text-muted);
        }

        @keyframes fbSlideIn {
            from { opacity: 0; transform: translateX(-18px) scale(.97); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        .fb-card:nth-child(1) { animation-delay: .05s !important; }
        .fb-card:nth-child(2) { animation-delay: .10s !important; }
        .fb-card:nth-child(3) { animation-delay: .15s !important; }
        .fb-card:nth-child(4) { animation-delay: .20s !important; }
        .fb-card:nth-child(5) { animation-delay: .25s !important; }
        .fb-card:nth-child(6) { animation-delay: .30s !important; }
        .fb-card:nth-child(7) { animation-delay: .35s !important; }
        .fb-card:nth-child(8) { animation-delay: .40s !important; }
        .fb-card:nth-child(9) { animation-delay: .45s !important; }
        .fb-card:nth-child(10) { animation-delay: .50s !important; }

        /* ============================================================
           RESPONSIVE: MOBILE (≤768px)
           ============================================================ */
        @media (max-width:768px) {
            html, body {
                padding-right: 8px !important;
                overflow-x: hidden !important;
                box-sizing: border-box !important;
            }
            .compiler-container {
                width: calc(100% - 8px) !important;
                margin-right: 0 !important;
            }
            .topnav {
                padding-right: calc(16px + 8px) !important;
            }
            .mobile-tab-bar {
                padding-right: calc(14px + 8px) !important;
            }
            .feedback-panel-body {
                padding-right: 28px !important;
            }

            body { overflow:hidden !important; }
            .topnav { padding:0 12px; gap:6px; height:52px; }
            .brand { font-size:15px; }
            .brand-mark { width:30px; height:30px; font-size:9px; }
            .topnav-breadcrumb { font-size:11px; margin-left:6px; }
            .topnav-breadcrumb .sep { font-size:12px; }
            .nav-back { font-size:11px; padding:5px 10px; min-height:32px; }
            .nav-back span { display:none; }
            .nav-back svg { width:16px; height:16px; }

            .compiler-container {
                flex-direction:column;
                height:calc(100dvh - 52px);
                position:relative;
                gap:0;
                overflow:hidden !important;
            }
            @supports not (height: 100dvh) {
                .compiler-container { height: calc(100vh - 52px); }
            }

            .editor-panel,
            .output-panel {
                position:absolute;
                inset:0;
                bottom:var(--mobile-tab-bar-height);
                flex:none;
                border:none;
                transition:opacity .2s ease, transform .2s ease;
                overflow:hidden;
            }
            .editor-panel { z-index:10; }
            .output-panel { z-index:9; }
            .compiler-container.show-output .editor-panel {
                opacity:0;
                pointer-events:none;
                transform:translateX(-10px);
                z-index:9;
            }
            .compiler-container.show-output .output-panel {
                z-index:10;
                opacity:1;
                pointer-events:auto;
                transform:translateX(0);
            }
            .compiler-container:not(.show-output) .output-panel {
                opacity:0;
                pointer-events:none;
                transform:translateX(10px);
            }
            .compiler-container:not(.show-output) .editor-panel {
                opacity:1;
                pointer-events:auto;
                transform:translateX(0);
            }

            .mobile-tab-bar { display:flex; }
            .editor-footer { display:none; }
            .output-header>div:last-child { display:none; }
            .output-content { padding-bottom:calc(var(--mobile-tab-bar-height) + 16px); overflow-y:auto !important; -webkit-overflow-scrolling:touch !important; max-height:100%; }
            .code-editor-container .CodeMirror { font-size:13px; }

            .run-btn {
                min-width:auto;
                padding:12px 20px;
                font-size:13px;
                min-height:44px;
            }

            /* Feedback popup mobile */
            .feedback-panel {
                width: 96%;
                max-width: 100%;
                max-height: 92vh;
                border-radius: var(--r-lg);
            }
            .feedback-panel-header {
                padding: 14px 18px;
                min-height: 58px;
            }
            .feedback-panel-header h3 {
                font-size: 17px;
            }
            .feedback-panel-header h3 i {
                font-size: 20px;
            }
            .feedback-panel-header .close-btn {
                width: 36px;
                height: 36px;
                font-size: 17px;
                min-height: 36px;
            }
            .feedback-panel-body {
                padding: 16px 16px 20px;
            }

            .fb-header {
                padding: 14px 18px;
                border-radius: 14px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .fb-header .fb-title {
                font-size: 17px;
            }
            .fb-header .fb-title i {
                font-size: 20px;
            }
            .fb-header .fb-score {
                font-size: 13px;
                padding: 4px 16px;
            }

            .fb-card {
                padding: 14px 16px !important;
                border-radius: 14px !important;
                border-left-width: 5px !important;
            }
            .fb-card .fb-heading {
                font-size: 14px !important;
                margin-bottom: 10px !important;
                padding-bottom: 8px !important;
                gap: 8px !important;
            }
            .fb-card .fb-heading .dot {
                width: 10px;
                height: 10px;
            }
            .fb-card .fb-body-text {
                font-size: 15px !important;
                line-height: 1.75 !important;
            }
            .fb-card ul li {
                font-size: 14px !important;
                padding: 8px 0 8px 30px !important;
                line-height: 1.7 !important;
            }
            .fb-card ul li .bullet {
                font-size: 14px !important;
                width: 20px !important;
            }

            .fb-empty .icon {
                font-size: 44px;
            }
            .fb-empty .icon i {
                font-size: 44px;
            }
            .fb-empty p {
                font-size: 14px;
            }

            .feedback-float-btn {
                width: 46px;
                height: 46px;
                font-size: 19px;
                border-radius: 14px;
                bottom: 78px;
                right: 14px;
            }
            .feedback-float-btn .badge {
                width: 18px;
                height: 18px;
                font-size: 9px;
            }

            .loading-content { padding:20px !important; min-width:unset !important; width:85% !important; }
            .loading-spinner { width:40px !important; height:40px !important; }
            .loading-text { font-size:14px !important; }
            .loading-subtext { font-size:12px !important; }

            .input-popup { width:95%; border-radius:14px; }
            .input-popup-header { padding:14px 18px; }
            .input-popup-header h3 { font-size:13px; }
            .input-popup-body { padding:18px 18px 14px; }
            .input-popup-body .prompt-text { font-size:13px; padding:10px 14px; }
            .input-popup-footer { padding:0 18px 18px; flex-direction:column-reverse; }
            .input-popup-footer .btn-cancel,
            .input-popup-footer .btn-submit {
                width:100%;
                justify-content:center;
                text-align:center;
                min-height:44px;
            }
            .input-popup-body input {
                font-size:16px;
                min-height:44px;
            }

            .popup-box {
                padding: 24px 20px 20px;
                max-width: 100%;
                margin: 0 8px;
            }
            .popup-box h2 { font-size: 18px; }
            .popup-rule { font-size: 12px; padding: 8px 12px; }
            .popup-btn { font-size: 14px; padding: 10px; min-height: 44px; }
        }

        /* ============================================================
           RESPONSIVE: PHONE KECIL (≤400px)
           ============================================================ */
        @media (max-width:400px) {
            .code-editor-container .CodeMirror { font-size:12px; }
            .output-content { font-size:11.5px; }
            .mobile-tab-btn.run-tab { width:75px; }

            .feedback-panel {
                width: 98%;
                max-height: 94vh;
                border-radius: var(--r-md);
            }
            .feedback-panel-header {
                padding: 12px 14px;
                min-height: 50px;
            }
            .feedback-panel-header h3 {
                font-size: 15px;
            }
            .feedback-panel-header h3 i {
                font-size: 17px;
            }
            .feedback-panel-header .close-btn {
                width: 32px;
                height: 32px;
                font-size: 15px;
                min-height: 32px;
            }
            .feedback-panel-body {
                padding: 12px 12px 16px;
            }

            .fb-header {
                padding: 12px 14px;
                border-radius: 12px;
            }
            .fb-header .fb-title {
                font-size: 15px;
            }
            .fb-header .fb-title i {
                font-size: 17px;
            }
            .fb-header .fb-score {
                font-size: 11px;
                padding: 3px 12px;
            }

            .fb-card {
                padding: 12px 14px !important;
                border-radius: 12px !important;
            }
            .fb-card .fb-heading {
                font-size: 13px !important;
                margin-bottom: 8px !important;
                padding-bottom: 6px !important;
            }
            .fb-card .fb-heading .dot {
                width: 8px;
                height: 8px;
            }
            .fb-card .fb-body-text {
                font-size: 14px !important;
            }
            .fb-card ul li {
                font-size: 13px !important;
                padding: 6px 0 6px 26px !important;
            }
            .fb-card ul li .bullet {
                font-size: 13px !important;
                width: 18px !important;
            }

            .fb-empty .icon {
                font-size: 36px;
            }
            .fb-empty .icon i {
                font-size: 36px;
            }
            .fb-empty p {
                font-size: 13px;
            }

            .feedback-float-btn {
                width: 40px;
                height: 40px;
                font-size: 16px;
                border-radius: 12px;
                bottom: 72px;
                right: 10px;
            }
            .feedback-float-btn .badge {
                width: 16px;
                height: 16px;
                font-size: 8px;
            }

            .fb-card { padding:10px 12px !important; }
            .fb-card ul li { font-size:11px !important; padding:3px 0 3px 22px !important; }
            .fb-card .fb-heading { font-size:10px !important; }
            .fb-card .fb-body-text { font-size:12px !important; }
            .mobile-tab-bar { height:56px; padding:6px 10px; }
            .mobile-tab-pill { max-width:300px; }
            .mobile-tab-btn { font-size:9px; min-height:38px; padding:4px 2px; }
            .mobile-tab-btn .tab-icon-wrap { font-size:15px; }
            .mobile-tab-btn.run-tab { min-height:38px; }
            .mobile-tab-btn.run-tab .tab-icon-wrap { font-size:17px; }
            .topnav { padding:0 8px; gap:4px; height:48px; }
            .brand { font-size:13px; }
            .brand-mark { width:26px; height:26px; font-size:8px; }
            .nav-back { font-size:10px; padding:4px 8px; min-height:28px; }
            .topnav-breadcrumb { font-size:10px; margin-left:4px; }
            .theme-toggle { width:30px; height:30px; font-size:13px; }
            .compiler-container { height:calc(100dvh - 48px); }
            @supports not (height: 100dvh) {
                .compiler-container { height: calc(100vh - 48px); }
            }
            .editor-header { height:38px; padding:0 10px; }
            .file-tab { font-size:11px; padding:0 10px; }
            .editor-btn { font-size:10px; padding:4px 8px; min-height:28px; }
            .run-btn { font-size:12px; padding:10px 16px; min-height:38px; }
            .output-header { height:38px; padding:0 10px; }
            .output-tab { font-size:10px; padding:4px 10px; min-height:28px; }
            .output-content { padding:12px 14px; font-size:11px; }
            .input-popup-header { padding:12px 14px; }
            .input-popup-header h3 { font-size:12px; }
            .input-popup-body { padding:14px 14px 10px; }
            .input-popup-body .prompt-text { font-size:12px; padding:8px 12px; }
            .input-popup-footer { padding:0 14px 14px; }

            .popup-box {
                padding: 20px 16px 16px;
            }
            .popup-box h2 {
                font-size: 16px;
            }
            .popup-rule {
                font-size: 11px;
                padding: 6px 10px;
            }
            .popup-btn {
                font-size: 13px;
                padding: 8px;
                min-height: 38px;
            }
            .popup-icon {
                width: 44px;
                height: 44px;
            }
            .popup-icon svg {
                width: 22px;
                height: 22px;
            }
        }

        /* ============================================================
           RESPONSIVE: TABLET (769–1024px)
           ============================================================ */
        @media (min-width:769px) and (max-width:1024px) {
            .topnav { padding:0 16px; }
            .brand { font-size:15px; }
            .topnav-breadcrumb { font-size:12px; }
            .compiler-container { height:calc(100dvh - var(--nav-h)); }
            @supports not (height: 100dvh) {
                .compiler-container { height: calc(100vh - var(--nav-h)); }
            }
            .code-editor-container .CodeMirror { font-size:13px; }
            .output-content { font-size:12px; padding:14px 16px; }
            .run-btn { min-width:140px; padding:10px 24px; font-size:13px; min-height:44px; }

            .feedback-panel { max-width: 600px; }
            .fb-card .fb-heading { font-size: 15px !important; }
            .fb-card .fb-body-text { font-size: 16px !important; }
            .fb-card ul li { font-size: 15px !important; }
            .fb-header .fb-title { font-size: 18px; }
            .feedback-panel-header h3 { font-size: 18px; }

            .editor-header { height:40px; }
            .output-header { height:40px; }
            .input-popup { max-width:400px; }
        }

        /* ============================================================
           EMPTY CODE MODAL
           ============================================================ */
        #empty-code-modal {
            display:none;
            position:fixed;
            z-index:10000;
            inset:0;
            background:rgba(15,15,26,.6);
            backdrop-filter:blur(8px);
            align-items:center;
            justify-content:center;
            padding:20px;
        }
        #empty-code-modal .modal-box {
            background:var(--surface);
            border-radius:16px;
            width:100%;
            max-width:400px;
            overflow:hidden;
            animation:modalPop .3s cubic-bezier(.34,1.56,.64,1);
            box-shadow:0 24px 64px rgba(0,0,0,.2);
        }
        #empty-code-modal .modal-header {
            background:var(--gradient-blue);
            padding:14px 22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            color:#fff;
        }
        #empty-code-modal .modal-header h3 {
            margin:0;
            font-size:15px;
            font-weight:900;
            display:flex;
            align-items:center;
            gap:8px;
        }
        #empty-code-modal .modal-header .close-btn {
            background:rgba(255,255,255,.18);
            border:none;
            color:#fff;
            font-size:18px;
            cursor:pointer;
            padding:5px 12px;
            border-radius:999px;
            font-weight:700;
            min-height:32px;
        }
        #empty-code-modal .modal-body {
            padding:24px 22px;
            background:var(--surface);
        }
        #empty-code-modal .modal-body p {
            color:var(--text-secondary);
            font-size:13.5px;
            line-height:1.7;
            margin-bottom:18px;
        }
        #empty-code-modal .modal-body .btn-ok {
            background:var(--gradient-blue);
            color:#fff;
            border:none;
            padding:10px 22px;
            border-radius:999px;
            cursor:pointer;
            font-family:inherit;
            font-size:13px;
            font-weight:800;
            box-shadow:0 4px 14px rgba(59,130,246,.3);
            min-height:44px;
        }
        @media (max-width:400px) {
            #empty-code-modal .modal-header h3 { font-size:13px; }
            #empty-code-modal .modal-body p { font-size:12.5px; }
            #empty-code-modal .modal-body .btn-ok { font-size:12px; padding:8px 16px; min-height:38px; }
        }
    </style>
</head>
<body>
    @auth
    <div style="display:none;" id="debug-user" data-user-id="{{ auth()->id() }}" data-user-name="{{ auth()->user()->name }}" data-user-role="{{ auth()->user()->role }}"></div>
    <script>
        console.log('USER LOGIN:', { id: {{ auth()->id() }}, name: '{{ auth()->user()->name }}', role: '{{ auth()->user()->role }}' });
        window._debugUserLogin = true;
        window._debugUserId = {{ auth()->id() }};
        window._debugUserRole = '{{ auth()->user()->role }}';
        window.csrfToken = '{{ csrf_token() }}';
    </script>
    @else
    <script>
        console.log('USER TIDAK LOGIN!');
        window._debugUserLogin = false;
        window._debugUserId = null;
        alert('Anda harus login terlebih dahulu!');
        window.location.href = '/login';
    </script>
    @endauth

    <!-- ============================================================
    POPUP INSTRUKSI — muncul sekali
    ============================================================ -->
    <div class="popup-overlay" id="instructionPopup">
        <div class="popup-box">
            <div class="popup-icon">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
            </div>
            <h2>Panduan Praktik C++</h2>
            <p class="subtitle">Belajar menulis kode C++ langsung di compiler interaktif.</p>
            <div class="popup-rules">
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4M12 22v-4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M22 12h-4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                        </svg>
                    </span>
                    <span><strong>Tulis kode C++</strong> — Gunakan editor untuk menulis program C++ yang ingin dicoba.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <span><strong>Jalankan program</strong> — Klik tombol Jalankan atau tekan Ctrl+Enter untuk mengkompilasi dan menjalankan kode.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                    <span><strong>Dapatkan feedback AI</strong> — AI akan menganalisis kode dan memberikan saran perbaikan secara otomatis.</span>
                </div>
                <div class="popup-rule">
                    <span class="rule-icon">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="M10 8l6 4-6 4V8z" />
                        </svg>
                    </span>
                    <span><strong>Lihat hasil di konsol</strong> — Output program dan error ditampilkan di panel konsol.</span>
                </div>
            </div>
            <button class="popup-btn" id="closePopup">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                Saya Mengerti, Mulai
            </button>
        </div>
    </div>

    <!-- LOADING OVERLAY -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <p class="loading-text" id="loadingText">Sedang menjalankan kode...</p>
            <p class="loading-subtext" id="loadingSubtext">Mohon tunggu sebentar</p>
            <div class="loading-progress" id="loadingProgress"><div class="loading-progress-bar"></div></div>
        </div>
    </div>

    <!-- INPUT POPUP -->
    <div class="input-popup-overlay" id="inputPopupOverlay">
        <div class="input-popup">
            <div class="input-popup-header">
                <span class="icon">⌨</span>
                <h3 id="inputPopupTitle">Masukkan Input</h3>
                <span class="step-badge" id="inputStepBadge">1 / 1</span>
            </div>
            <div class="input-popup-body">
                <div class="prompt-text" id="inputPromptDisplay">
                    <span class="prompt-label">Prompt dari program:</span>
                    <span class="code-prompt" id="inputPromptCode">Masukkan nilai:</span>
                </div>
                <label for="inputPopupField">Input Anda:</label>
                <input type="text" id="inputPopupField" placeholder="Ketik input di sini..." autofocus>
                <div class="input-progress" id="inputProgress"></div>
            </div>
            <div class="input-popup-footer">
                <button class="btn-cancel" id="inputPopupCancel">Batal</button>
                <button class="btn-submit" id="inputPopupSubmit">Kirim</button>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="topnav">
        <a href="/dashboard" class="brand">
            <div class="brand-mark">C++</div>
            <span class="brand-name">Edu<span>Code</span></span>
        </a>
        <div class="topnav-breadcrumb">
            <a href="/dashboard">Dashboard</a>
            <span class="sep">›</span>
            <a href="{{ route('siswa.materi.index') }}">Materi</a>
            <span class="sep">›</span>
            <span class="cur">Praktik</span>
        </div>
        <div class="nav-spacer"></div>
        <button class="theme-toggle" onclick="toggleTheme()" aria-label="Ganti tema">
            <i class="ti ti-sun" id="theme-icon-dark"></i>
            <i class="ti ti-moon" id="theme-icon-light" style="display:none;"></i>
        </button>
        <a href="/dashboard" class="nav-back">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 3L5 8l5 5"/></svg>
            <span>Kembali</span>
        </a>
    </nav>

    <!-- COMPILER -->
    <main class="compiler-container" id="compiler-container">
        <section class="editor-panel">
            <header class="editor-header">
                <div class="file-tabs"><div class="file-tab active"><i class="ti ti-file-code"></i><span>main.cpp</span></div></div>
                <div class="editor-actions">
                    <button class="editor-btn" id="reset-btn" title="Reset Code"><i class="ti ti-refresh"></i> Reset</button>
                </div>
            </header>
            <div id="code-editor-container" class="code-editor-container">
                <div id="editor-loading" class="editor-loading"><div class="icon"><i class="ti ti-code"></i></div><p>Memuat Editor...</p></div>
                <textarea id="fallback-editor" style="display: none;">#include &lt;iostream&gt;
using namespace std;
int main() {
    cout &lt;&lt; "Hello, World!" &lt;&lt; endl;
    return 0;
}</textarea>
            </div>
            <footer class="editor-footer">
                <div class="button-group">
                    <button id="compile-btn" class="run-btn"><i class="ti ti-player-play"></i><span class="btn-text">Jalankan</span></button>
                </div>
            </footer>
        </section>

        <section class="output-panel">
            <header class="output-header">
                <div class="output-tabs"><button class="output-tab active">Konsol</button><button class="output-tab">Output</button></div>
                <div class="output-tip"><kbd>Ctrl</kbd>+<kbd>Enter</kbd> untuk run</div>
            </header>
            <div id="output-content" class="output-content">
                <div id="terminal-placeholder" class="terminal-line"><span class="terminal-prompt">$</span><span style="opacity:.5; margin-left:6px;">Klik "Jalankan" untuk mengkompilasi dan menjalankan kode</span></div>
                <div id="terminal-output-container"></div>
            </div>
        </section>
    </main>

    <!-- MOBILE TAB BAR -->
    <nav class="mobile-tab-bar" id="mobile-tab-bar">
        <div class="mobile-tab-pill">
            <button class="mobile-tab-btn active" id="tab-editor-btn" onclick="switchTab('editor')"><span class="tab-icon-wrap"><i class="ti ti-code"></i></span>Editor</button>
            <button class="mobile-tab-btn run-tab" id="tab-run-btn"><span class="tab-icon-wrap"><i class="ti ti-player-play-filled"></i></span><span id="mobile-run-label">Jalankan</span></button>
            <button class="mobile-tab-btn" id="tab-output-btn" onclick="switchTab('output')"><span class="tab-icon-wrap"><i class="ti ti-terminal-2"></i></span>Konsol<span class="tab-badge" id="output-badge">!</span></button>
        </div>
    </nav>

    <!-- MODAL KOSONG -->
    <div id="empty-code-modal" style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="ti ti-alert-triangle"></i> Kode Kosong</h3>
                <button class="close-btn" onclick="closeEmptyCodeModal()">✕</button>
            </div>
            <div class="modal-body">
                <p>Tulis kode C++ terlebih dahulu sebelum menjalankan.</p>
                <button class="btn-ok" onclick="closeEmptyCodeModal()">OK, Mengerti</button>
            </div>
        </div>
    </div>

    <!-- FEEDBACK FLOATING BUTTON & PANEL -->
    <button class="feedback-float-btn" id="feedbackFloatBtn" onclick="toggleFeedbackPanel()">
        <i class="ti ti-message-circle"></i>
        <span class="badge" id="feedbackBadge" style="display:none;">1</span>
    </button>
    <div class="feedback-panel-overlay" id="feedbackPanelOverlay" onclick="toggleFeedbackPanel()"></div>
    <div class="feedback-panel" id="feedbackPanel">
        <div class="feedback-panel-header">
            <h3><i class="ti ti-chart-bar"></i> AI Feedback</h3>
            <button class="close-btn" onclick="toggleFeedbackPanel()">✕</button>
        </div>
        <div class="feedback-panel-body" id="feedbackPanelBody">
            <div class="fb-empty"><span class="icon"><i class="ti ti-message-circle"></i></span><p>Belum ada feedback.<br>Jalankan program untuk mendapatkan analisis dari AI.</p></div>
        </div>
    </div>

    <!-- ============ JAVASCRIPT ============ -->
    <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/lib/codemirror.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/mode/clike/clike.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/addon/edit/closebrackets.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.17/addon/edit/matchbrackets.min.js"></script>

    <script>
        // ============================================================
        // POPUP INSTRUKSI
        // ============================================================
        (function() {
            var popup = document.getElementById('instructionPopup');
            var closeBtn = document.getElementById('closePopup');
            var storageKey = 'praktik_instruction_seen';

            if (localStorage.getItem(storageKey) !== 'true') {
                setTimeout(function() {
                    popup.classList.add('show');
                }, 800);
            }

            function closePopup() {
                popup.classList.remove('show');
                localStorage.setItem(storageKey, 'true');
            }

            closeBtn.addEventListener('click', closePopup);
            popup.addEventListener('click', function(e) {
                if (e.target === popup) {
                    closePopup();
                }
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && popup.classList.contains('show')) {
                    closePopup();
                }
            });
        })();

        // ============================================================
        // VARIABLES
        // ============================================================
        var codeMirrorEditor = null;
        var isCompiling = false;

        // ============================================================
        // LOADING MANAGER
        // ============================================================
        var LoadingManager = {
            overlay: null, text: null, subtext: null, progress: null, isLoading: false, timeoutId: null,
            init: function() {
                this.overlay = document.getElementById('loadingOverlay');
                this.text = document.getElementById('loadingText');
                this.subtext = document.getElementById('loadingSubtext');
                this.progress = document.getElementById('loadingProgress');
            },
            show: function(message, submessage, showProgress) {
                if (this.isLoading) return;
                this.isLoading = true;
                this.text.textContent = message || 'Sedang menjalankan kode...';
                this.subtext.textContent = submessage || 'Mohon tunggu sebentar';
                if (showProgress) this.progress.classList.add('active');
                else this.progress.classList.remove('active');
                this.overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                this.withTimeout(30000, 'Proses memakan waktu lama. Silahkan tunggu...');
                var label = document.getElementById('mobile-run-label');
                if (label) label.textContent = 'Menjalankan...';
            },
            update: function(message, submessage) {
                if (!this.isLoading) return;
                if (message) this.text.textContent = message;
                if (submessage !== null && submessage !== undefined) this.subtext.textContent = submessage;
            },
            hide: function() {
                if (!this.isLoading) return;
                this.isLoading = false;
                this.overlay.classList.remove('active');
                document.body.style.overflow = '';
                this.progress.classList.remove('active');
                if (this.timeoutId) { clearTimeout(this.timeoutId); this.timeoutId = null; }
                var label = document.getElementById('mobile-run-label');
                if (label) label.textContent = 'Jalankan';
            },
            withTimeout: function(timeout, message) {
                if (this.timeoutId) clearTimeout(this.timeoutId);
                this.timeoutId = setTimeout(function() {
                    if (LoadingManager.isLoading) LoadingManager.update(message, 'Silahkan tunggu atau refresh halaman');
                }, timeout);
            }
        };

        // ============================================================
        // INPUT POPUP
        // ============================================================
        var InputPopup = {
            overlay: null, field: null, submitBtn: null, cancelBtn: null,
            promptDisplay: null, titleEl: null, stepBadge: null, progressEl: null,
            inputs: [], currentIndex: 0, totalInputs: 0, onComplete: null, prompts: [], isActive: false,
            init: function() {
                this.overlay = document.getElementById('inputPopupOverlay');
                this.field = document.getElementById('inputPopupField');
                this.submitBtn = document.getElementById('inputPopupSubmit');
                this.cancelBtn = document.getElementById('inputPopupCancel');
                this.promptDisplay = document.getElementById('inputPromptCode');
                this.titleEl = document.getElementById('inputPopupTitle');
                this.stepBadge = document.getElementById('inputStepBadge');
                this.progressEl = document.getElementById('inputProgress');
                var self = this;
                this.submitBtn.addEventListener('click', function() { self.handleSubmit(); });
                this.cancelBtn.addEventListener('click', function() { self.handleCancel(); });
                this.field.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') { e.preventDefault(); self.handleSubmit(); }
                    if (e.key === 'Escape') { self.handleCancel(); }
                });
                this.overlay.addEventListener('click', function(e) { if (e.target === this) self.handleCancel(); });
            },
            show: function(prompts, onComplete) {
                this.prompts = prompts || [];
                this.totalInputs = this.prompts.length;
                this.currentIndex = 0;
                this.inputs = [];
                this.onComplete = onComplete;
                this.isActive = true;
                this.overlay.classList.add('active');
                this.field.value = '';
                this.field.disabled = false;
                this.submitBtn.disabled = false;
                this.submitBtn.textContent = 'Kirim';
                this.updateDisplay();
                setTimeout(function() { document.getElementById('inputPopupField').focus(); }, 100);
            },
            updateDisplay: function() {
                var idx = this.currentIndex, total = this.totalInputs;
                this.stepBadge.textContent = (idx + 1) + ' / ' + total;
                var promptText = this.prompts[idx] || 'Masukkan nilai:';
                this.promptDisplay.textContent = promptText;
                this.titleEl.textContent = total > 1 ? 'Masukkan Input (' + (idx + 1) + ' dari ' + total + ')' : 'Masukkan Input';
                this.updateProgress();
                this.field.value = '';
                this.field.focus();
                this.field.classList.remove('error');
            },
            updateProgress: function() {
                this.progressEl.innerHTML = '';
                for (var i = 0; i < this.totalInputs; i++) {
                    var dot = document.createElement('span');
                    dot.className = 'dot';
                    if (i < this.currentIndex) dot.classList.add('done');
                    else if (i === this.currentIndex) dot.classList.add('active');
                    this.progressEl.appendChild(dot);
                }
            },
            handleSubmit: function() {
                if (!this.isActive) return;
                var value = this.field.value.trim();
                if (value === '') {
                    this.field.classList.add('error');
                    setTimeout(function() { document.getElementById('inputPopupField').classList.remove('error'); }, 300);
                    return;
                }
                this.inputs.push(value);
                if (this.currentIndex < this.totalInputs - 1) {
                    this.currentIndex++;
                    this.updateDisplay();
                } else {
                    this.isActive = false;
                    this.overlay.classList.remove('active');
                    this.field.disabled = true;
                    if (this.onComplete) this.onComplete(this.inputs);
                }
            },
            handleCancel: function() {
                if (!this.isActive) return;
                this.isActive = false;
                this.overlay.classList.remove('active');
                if (this.onComplete) this.onComplete(null);
            },
            hide: function() { this.isActive = false; this.overlay.classList.remove('active'); }
        };

        // ============================================================
        // EKSTRAK PROMPT DARI KODE C++
        // ============================================================
        function extractPromptsFromCode(code) {
            var prompts = [];
            var cleanCode = code.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '');
            var lines = cleanCode.split('\n');
            var i = 0;
            while (i < lines.length) {
                var line = lines[i].trim();
                if (line === '') { i++; continue; }
                var coutMatch = line.match(/cout\s*<<\s*["']([^"']*)["']/);
                if (coutMatch) {
                    var prompt = coutMatch[1].trim();
                    if (prompt) {
                        var foundCin = false;
                        if (line.includes('cin')) foundCin = true;
                        else {
                            for (var j = i + 1; j < Math.min(i + 5, lines.length); j++) {
                                var nextLine = lines[j].trim();
                                if (nextLine.includes('cin')) { foundCin = true; break; }
                                if (nextLine === '') continue;
                                if (!nextLine.includes('cout') && !nextLine.includes('cin')) break;
                            }
                        }
                        if (foundCin) prompts.push(prompt);
                    }
                }
                i++;
            }
            if (prompts.length === 0 && /\bcin\s*>>/.test(code)) prompts.push('Masukkan nilai:');
            return prompts;
        }

        // ============================================================
        // BUTTON LOADING
        // ============================================================
        function setButtonLoading(button, isLoading) {
            if (!button) return;
            if (isLoading) {
                button.dataset.originalText = button.innerHTML;
                button.classList.add('btn-loading');
                button.innerHTML = '<span class="btn-text">' + (button.dataset.originalText || 'Loading...') + '</span><span class="spinner-small"></span>';
                button.disabled = true;
            } else {
                button.classList.remove('btn-loading');
                button.innerHTML = button.dataset.originalText || 'Jalankan';
                button.disabled = false;
            }
        }

        // ============================================================
        // COMPILE FUNCTIONS
        // ============================================================
        function compileCode(code, inputs, prompts) {
            if (isCompiling) return;
            isCompiling = true;
            var button = document.getElementById('compile-btn');
            setButtonLoading(button, true);
            LoadingManager.show('Mengkompilasi kode...', 'Memeriksa sintaks dan struktur program', true);

            var requestData = { code: code };
            if (inputs && inputs.length > 0) requestData.inputs = inputs;
            var endpoint = (inputs && inputs.length > 0) ? '/praktik/compile-interactive' : '/praktik/compile';

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                credentials: 'include',
                body: JSON.stringify(requestData)
            })
            .then(function(res) {
                if (!res.ok) throw new Error('Network error: ' + res.status);
                return res.json();
            })
            .then(function(data) {
                isCompiling = false;
                LoadingManager.hide();
                setButtonLoading(button, false);
                if (data.success) showCompilationResults(data.compilation, data.output, data.input_info, data.feedback, null, inputs, prompts);
                else showCompilationResults(data.compilation, data.output, data.input_info, data.feedback, data.error_details, inputs, prompts);

                if (data.feedback) {
                    console.log('Feedback dari server:', data.feedback);
                    setTimeout(function() { displayFeedback(data.feedback); }, 300);
                } else console.warn('Tidak ada feedback dalam response.');
                if (window.innerWidth <= 768) switchTab('output');
            })
            .catch(function(error) {
                isCompiling = false;
                LoadingManager.hide();
                setButtonLoading(button, false);
                console.error('Compile error:', error);
                showCompilationResults({ success: false, message: 'Network Error: ' + error.message, error: error.message }, '', null, null, null, [], []);
            });
        }

        function handleCompile() {
            if (isCompiling) return;
            var code = codeMirrorEditor ? codeMirrorEditor.getValue().trim() : '';
            if (!code) {
                var modal = document.getElementById('empty-code-modal');
                if (modal) modal.style.display = 'flex';
                return;
            }
            var hasCin = /\bcin\s*>>/.test(code);
            if (hasCin) {
                var prompts = extractPromptsFromCode(code);
                InputPopup.show(prompts, function(inputs) {
                    if (inputs === null) return;
                    compileCode(code, inputs, prompts);
                });
            } else compileCode(code, [], []);
        }

        // ============================================================
        // SHOW COMPILATION RESULTS
        // ============================================================
        function showCompilationResults(compilation, output, inputInfo, feedback, errorDetails, inputs, prompts) {
            var placeholder = document.getElementById('terminal-placeholder');
            var container = document.getElementById('terminal-output-container');
            if (placeholder) placeholder.style.display = 'none';
            if (!container) return;
            var html = '';
            if (compilation && compilation.success) {
                html += '<div class="status-message success">OK <span>' + escapeHtml(compilation.message || '') + '</span></div>';
            } else {
                var errMsg = compilation ? compilation.message : 'Error tidak diketahui';
                html += '<div class="status-message error">ERROR <span>' + escapeHtml(errMsg) + '</span></div>';
            }
            if (inputInfo) html += '<div style="margin-top:8px;color:#74c7ec;font-family:monospace;font-size:12px;">[Input] ' + escapeHtml(inputInfo) + '</div>';
            if (output && compilation && compilation.success) {
                html += '<div style="margin-top:12px;"><span style="font-weight:bold;font-family:monospace;color:#aaa;">Output:</span></div>';
                html += '<div style="margin-top:8px;font-family:monospace;font-size:13px;line-height:1.8;white-space:pre-wrap;">' + escapeHtml(output) + '</div>';
            }
            if (!compilation || !compilation.success) {
                if (compilation && compilation.error) {
                    html += '<div class="error-console" style="margin-top:16px;"><div class="error-title">Error Details</div><div class="error-content">' + escapeHtml(compilation.error) + '</div></div>';
                }
                if (errorDetails && errorDetails.length > 0) {
                    errorDetails.forEach(function(error) {
                        if (error.line && error.line > 0) {
                            html += '<div class="error-item" style="cursor:pointer;margin-bottom:8px;padding:10px;background:rgba(243,139,168,0.1);border-left:3px solid #f38ba8;border-radius:4px;">';
                            html += '<div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">';
                            html += '<span style="display:inline-block;padding:2px 8px;border-radius:3px;font-size:10px;text-transform:uppercase;background:#f38ba8;color:#000;font-weight:bold;">' + (error.type || 'error') + '</span>';
                            html += '<span style="color:#f9e2af;font-weight:bold;">Line ' + error.line + '</span></div>';
                            html += '<div style="color:#f38ba8;font-size:12px;">' + escapeHtml(error.message) + '</div></div>';
                        }
                    });
                }
            }
            container.innerHTML = html;
            container.scrollTop = container.scrollHeight;
            if (container.parentElement) container.parentElement.scrollTop = container.parentElement.scrollHeight;
        }

        // ============================================================
        // FEEDBACK FUNCTIONS — dengan popup center & font besar
        // ============================================================
        function displayFeedback(feedbackData) {
            console.log('displayFeedback dipanggil dengan:', feedbackData);
            var panelBody = document.getElementById('feedbackPanelBody');
            if (!panelBody) { console.error('feedbackPanelBody tidak ditemukan!'); return; }

            var content = null;
            if (feedbackData && feedbackData.feedback) content = feedbackData.feedback;
            else if (feedbackData && feedbackData.message) content = feedbackData.message;
            else if (typeof feedbackData === 'string') content = feedbackData;
            else if (feedbackData && feedbackData.data && feedbackData.data.feedback) content = feedbackData.data.feedback;

            if (!content) {
                try { content = JSON.stringify(feedbackData, null, 2); } catch(e) { content = 'Tidak ada feedback.'; }
            }

            content = content.replace(/##\s*/g, '');
            content = content.replace(/\*\*/g, '');
            content = content.replace(/^-\s*/gm, '');
            content = content.replace(/\u2022\s*/g, '');
            content = content.replace(/Catatan:.*$/s, '');
            content = content.replace(/Kesimpulan:.*$/s, '');
            content = content.replace(/^Catatan:.*$/gm, '');
            content = content.replace(/^Kesimpulan:.*$/gm, '');
            content = content.replace(/\n{3,}/g, '\n\n');

            console.log('Konten feedback setelah dibersihkan:', content);

            var html = '<div class="fb-container">';

            html += '<div class="fb-header">';
            html += '<span class="fb-title"><i class="ti ti-chart-bar"></i> AI Feedback</span>';
            var ratingMatch = content.match(/(\d+\.?\d*)\s*\/\s*10/);
            if (ratingMatch) {
                var score = parseFloat(ratingMatch[1]);
                var label = score >= 8 ? 'Sangat Baik' : (score >= 6 ? 'Cukup' : 'Perlu Perbaikan');
                html += '<span class="fb-score">' + label + ' ' + ratingMatch[1] + '/10</span>';
            }
            html += '</div>';

            var sections = {
                'ANALISIS SINGKAT': 'blue',
                'KELEBIHAN': 'green',
                'YANG BISA DITINGKATKAN': 'orange',
                'SARAN PERBAIKAN': 'purple',
                'SARAN BELAJAR': 'teal'
            };
            var found = false;

            for (var key in sections) {
                var regex = new RegExp(key + '[\\s]*[:\\-]?\\s*([\\s\\S]*?)(?=' + Object.keys(sections).join('|') + '|$)', 'i');
                var match = content.match(regex);
                if (match && match[1] && match[1].trim()) {
                    found = true;
                    var text = match[1].trim();
                    var color = sections[key];
                    var label = key.replace(/_/g, ' ');
                    text = text.replace(/\d+\.?\d*\s*\/\s*10/g, '').trim();

                    html += '<div class="fb-card ' + color + '">';
                    html += '<div class="fb-heading"><span class="dot"></span> ' + label + '</div>';

                    var lines = text.split('\n');
                    var items = [];
                    lines.forEach(function(line) {
                        line = line.trim();
                        if (line && !line.match(/^[\d\s]*$/)) {
                            var clean = line.replace(/^[-•*]\s*/, '').trim();
                            if (clean) items.push(clean);
                        }
                    });

                    if (items.length > 1) {
                        html += '<ul>';
                        var bulletColor = (color === 'orange' || color === 'red') ? 'purple' : 'green';
                        items.forEach(function(item) {
                            html += '<li><span class="bullet ' + bulletColor + '">●</span>' + escapeHtml(item) + '</li>';
                        });
                        html += '</ul>';
                    } else if (items.length === 1) {
                        html += '<div class="fb-body-text">' + escapeHtml(items[0]) + '</div>';
                    } else {
                        html += '<div class="fb-body-text">' + escapeHtml(text) + '</div>';
                    }

                    html += '</div>';
                }
            }

            if (!found) {
                html += '<div class="fb-card blue"><div class="fb-heading"><span class="dot"></span> Feedback</div><div class="fb-body-text">' + escapeHtml(content) + '</div></div>';
            }

            html += '</div>';
            panelBody.innerHTML = html;

            // Tampilkan floating button & badge
            var btn = document.getElementById('feedbackFloatBtn');
            if (btn) {
                btn.classList.add('show');
                var badge = document.getElementById('feedbackBadge');
                if (badge) { badge.style.display = 'flex'; badge.textContent = '1'; }
            }

            // Buka panel popup (center)
            var panel = document.getElementById('feedbackPanel');
            var overlay = document.getElementById('feedbackPanelOverlay');
            if (panel) {
                console.log('Membuka panel feedback (centered popup)...');
                panel.classList.add('open');
                if (overlay) overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else console.error('feedbackPanel tidak ditemukan!');
        }

        function toggleFeedbackPanel() {
            var panel = document.getElementById('feedbackPanel');
            var overlay = document.getElementById('feedbackPanelOverlay');
            var isOpen = panel.classList.contains('open');
            if (isOpen) {
                panel.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                panel.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeEmptyCodeModal() {
            var modal = document.getElementById('empty-code-modal');
            if (modal) modal.style.display = 'none';
        }

        // ============================================================
        // UTILITY FUNCTIONS
        // ============================================================
        function escapeHtml(text) {
            if (!text) return '';
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function toggleTheme() {
            var html = document.documentElement;
            var current = html.getAttribute('data-theme');
            var newTheme = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcons(newTheme);
            if (codeMirrorEditor) codeMirrorEditor.setOption('theme', newTheme === 'light' ? 'default' : 'material');
        }

        function updateThemeIcons(theme) {
            var darkIcon = document.getElementById('theme-icon-dark');
            var lightIcon = document.getElementById('theme-icon-light');
            if (theme === 'dark') {
                if (darkIcon) darkIcon.style.display = 'inline';
                if (lightIcon) lightIcon.style.display = 'none';
            } else {
                if (darkIcon) darkIcon.style.display = 'none';
                if (lightIcon) lightIcon.style.display = 'inline';
            }
        }

        function isMobile() { return window.innerWidth <= 768; }

        function switchTab(tab) {
            var container = document.getElementById('compiler-container');
            var editorBtn = document.getElementById('tab-editor-btn');
            var outputBtn = document.getElementById('tab-output-btn');
            if (tab === 'output') {
                container.classList.add('show-output');
                if (outputBtn) outputBtn.classList.add('active');
                if (editorBtn) editorBtn.classList.remove('active');
                var badge = document.getElementById('output-badge');
                if (badge) badge.classList.remove('visible');
            } else {
                container.classList.remove('show-output');
                if (editorBtn) editorBtn.classList.add('active');
                if (outputBtn) outputBtn.classList.remove('active');
            }
        }

        // ============================================================
        // FIX MOBILE RUN BUTTON
        // ============================================================
        function fixMobileRunButton() {
            var mobileBtn = document.getElementById('tab-run-btn');
            if (!mobileBtn) return;
            var newBtn = mobileBtn.cloneNode(true);
            mobileBtn.parentNode.replaceChild(newBtn, mobileBtn);
            newBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Mobile run clicked');
                var label = document.getElementById('mobile-run-label');
                if (label) label.textContent = 'Menjalankan...';
                if (typeof handleCompile === 'function') handleCompile();
            });
        }

        // ============================================================
        // INIT CODE MIRROR
        // ============================================================
        function initCodeMirror() {
            var container = document.getElementById('code-editor-container');
            var loading = document.getElementById('editor-loading');
            var textarea = document.getElementById('fallback-editor');
            if (!container || !textarea) return;
            try {
                var savedTheme = localStorage.getItem('theme') || 'dark';
                codeMirrorEditor = CodeMirror.fromTextArea(textarea, {
                    mode: 'text/x-c++src',
                    theme: savedTheme === 'light' ? 'default' : 'material',
                    lineNumbers: true,
                    autoCloseBrackets: true,
                    matchBrackets: true,
                    indentUnit: 4,
                    tabSize: 4,
                    indentWithTabs: false,
                    lineWrapping: false,
                    extraKeys: {
                        'Ctrl-Enter': function() { handleCompile(); },
                        'Cmd-Enter': function() { handleCompile(); }
                    }
                });
                if (loading) loading.style.display = 'none';
                textarea.style.display = 'none';
                var defaultCode = '#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << "Hello, World!" << endl;\n    return 0;\n}';
                codeMirrorEditor.setValue(defaultCode);
                setTimeout(function() { codeMirrorEditor.refresh(); }, 100);
                console.log('CodeMirror initialized successfully');
            } catch (e) {
                console.error('CodeMirror init error:', e);
                textarea.style.display = 'block';
                if (loading) loading.style.display = 'none';
            }
        }

        // ============================================================
        // EVENT LISTENERS
        // ============================================================
        document.addEventListener('DOMContentLoaded', function() {
            LoadingManager.init();
            InputPopup.init();
            setTimeout(initCodeMirror, 200);
            setTimeout(fixMobileRunButton, 300);
            var compileBtn = document.getElementById('compile-btn');
            if (compileBtn) compileBtn.addEventListener('click', handleCompile);

            var resetBtn = document.getElementById('reset-btn');
            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    if (codeMirrorEditor) {
                        var defaultCode = '#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << "Hello, World!" << endl;\n    return 0;\n}';
                        codeMirrorEditor.setValue(defaultCode);
                    }
                    var container = document.getElementById('terminal-output-container');
                    if (container) container.innerHTML = '';
                    var placeholder = document.getElementById('terminal-placeholder');
                    if (placeholder) placeholder.style.display = 'flex';
                    var panel = document.getElementById('feedbackPanel');
                    var overlay = document.getElementById('feedbackPanelOverlay');
                    if (panel) panel.classList.remove('open');
                    if (overlay) overlay.classList.remove('active');
                    document.body.style.overflow = '';
                    var btn = document.getElementById('feedbackFloatBtn');
                    if (btn) btn.classList.remove('show');
                    var badge = document.getElementById('feedbackBadge');
                    if (badge) badge.style.display = 'none';
                    var panelBody = document.getElementById('feedbackPanelBody');
                    if (panelBody) panelBody.innerHTML = '<div class="fb-empty"><span class="icon"><i class="ti ti-message-circle"></i></span><p>Belum ada feedback.<br>Jalankan program untuk mendapatkan analisis dari AI.</p></div>';
                });
            }

            var modal = document.getElementById('empty-code-modal');
            if (modal) modal.addEventListener('click', function(e) { if (e.target === this) this.style.display = 'none'; });

            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') { e.preventDefault(); handleCompile(); }
            });

            var savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcons(savedTheme);
            console.log('Praktik page initialized');
        });

        // ============================================================
        // CLEANUP FEEDBACK DARI CONSOLE
        // ============================================================
        setInterval(function() {
            var container = document.getElementById('terminal-output-container');
            if (!container) return;
            var elements = container.querySelectorAll('.feedback-console, .fb-container, [class*="feedback"]');
            elements.forEach(function(el) {
                var text = el.textContent || '';
                if (text.includes('ANALISIS') || text.includes('RATING') || text.includes('KELEBIHAN') ||
                    text.includes('Rating') || text.includes('Analisis') || text.includes('Kelebihan')) {
                    if (!el.classList.contains('error-console') && !el.classList.contains('error-item')) {
                        el.remove();
                    }
                }
            });
        }, 500);

        console.log('Praktik page loaded successfully!');
    </script>
</body>
</html>
