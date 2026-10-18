<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – EduCode</title>
    <link rel="icon" type="image/png" href="{{ asset('Educode.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    /* =============================================
       TOKENS — identik dengan login.blade.php
    ============================================= */
    :root {
        --blue:       #4361ee;
        --blue-dark:  #1A3270;
        --blue-mid:   #3D64B8;
        --blue-light: #eef0fd;
        --purple:     #7c3aed;
        --green:      #10b981;
        --red:        #ef4444;

        --ink:    #1a1a2e;
        --ink-2:  #3d3d5c;
        --ink-3:  #7b7b9e;
        --surface:#ffffff;
        --base:   #f4f5fb;
        --line:   #e8e9f5;

        --r-sm:   8px;
        --r-md:   14px;
        --r-lg:   20px;
        --r-xl:   28px;
        --r-full: 999px;

        --shadow-card: 0 8px 40px rgba(67,97,238,.12), 0 2px 8px rgba(67,97,238,.06);
        --shadow-btn:  0 4px 18px rgba(67,97,238,.32);

        --font: 'Nunito', sans-serif;
        --mono: 'JetBrains Mono', monospace;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            radial-gradient(ellipse 65% 55% at 10%  5%, rgba(67,97,238,.07) 0%, transparent 65%),
            radial-gradient(ellipse 50% 60% at 90% 95%, rgba(124,58,237,.05) 0%, transparent 65%);
    }

    /* =============================================
       LAYOUT — sama struktur dengan login
    ============================================= */
    .auth-wrap {
        display: flex;
        width: 100%;
        max-width: 920px;
        min-height: 580px;
        border-radius: var(--r-xl);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        animation: fadeUp .45s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* =============================================
       LEFT — BRAND PANEL (mirrored: kanan jadi kiri)
    ============================================= */
    .auth-brand {
        /* Urutan dibalik: brand di kanan untuk halaman register */
        order: 2;
        flex: 1;
        background: linear-gradient(150deg, var(--purple) 0%, var(--blue-mid) 55%, var(--blue-dark) 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 52px 40px;
        position: relative;
        overflow: hidden;
    }

    .auth-brand::before {
        content: '';
        position: absolute; left: -60px; top: -60px;
        width: 280px; height: 280px; border-radius: 50%;
        background: rgba(255,255,255,.055);
    }

    .auth-brand::after {
        content: '';
        position: absolute; right: -50px; bottom: -55px;
        width: 220px; height: 220px; border-radius: 50%;
        background: rgba(255,255,255,.045);
    }

    .brand-mark {
        position: relative; z-index: 1;
        width: 76px; height: 76px;
        background: rgba(255,255,255,.14);
        border: 1.5px solid rgba(255,255,255,.24);
        border-radius: var(--r-lg);
        display: flex; align-items: center; justify-content: center;
        font-family: var(--mono); font-weight: 700; font-size: 17px;
        color: #fff; letter-spacing: -0.5px;
        margin-bottom: 22px;
        backdrop-filter: blur(10px);
    }

    .brand-name {
        position: relative; z-index: 1;
        font-size: 27px; font-weight: 900;
        color: #fff; letter-spacing: -0.4px;
        margin-bottom: 10px;
    }

    .brand-name span { color: #C4B5FD; }

    .brand-tagline {
        position: relative; z-index: 1;
        font-size: 13.5px; color: rgba(255,255,255,.72);
        font-weight: 500; text-align: center;
        line-height: 1.65; max-width: 210px;
        margin-bottom: 36px;
    }

    .brand-features {
        position: relative; z-index: 1;
        display: flex; flex-direction: column; gap: 10px;
        width: 100%; max-width: 230px;
    }

    .brand-feat {
        display: flex; align-items: center; gap: 10px;
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.16);
        border-radius: var(--r-full);
        padding: 9px 16px;
        font-size: 13px; color: rgba(255,255,255,.92);
        font-weight: 700;
        backdrop-filter: blur(4px);
    }

    .brand-feat-dot {
        width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0;
    }

    /* =============================================
       LEFT — FORM PANEL
    ============================================= */
    .auth-form-panel {
        order: 1;
        width: 440px;
        flex-shrink: 0;
        background: var(--surface);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 48px 44px;
    }

    /* =============================================
       FORM ELEMENTS
    ============================================= */
    .form-eyebrow {
        font-size: 10.5px; font-weight: 800;
        letter-spacing: 2px; text-transform: uppercase;
        color: var(--purple); margin-bottom: 6px;
    }

    .form-title {
        font-size: 23px; font-weight: 900;
        color: var(--ink); letter-spacing: -0.4px;
        margin-bottom: 5px; line-height: 1.2;
    }

    .form-sub {
        font-size: 13px; color: var(--ink-3);
        font-weight: 500; margin-bottom: 26px; line-height: 1.5;
    }

    /* 2-col grid untuk nama + email di desktop */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .form-group { margin-bottom: 14px; }
    .form-group.full { grid-column: 1 / -1; }

    .form-label {
        display: block;
        font-size: 12px; font-weight: 800;
        color: var(--ink-2); margin-bottom: 6px;
        letter-spacing: 0.3px;
    }

    .input-wrap { position: relative; }

    .input-icon {
        position: absolute; left: 13px; top: 50%;
        transform: translateY(-50%);
        color: var(--ink-3); pointer-events: none;
        display: flex; align-items: center;
    }

    .input-icon svg { width: 15px; height: 15px; }

    .form-input {
        width: 100%;
        padding: 11px 42px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 14px; color: var(--ink);
        background: var(--base);
        outline: none;
        transition: border-color .16s, box-shadow .16s, background .16s;
        -webkit-appearance: none;
    }

    .form-input::placeholder { color: var(--ink-3); font-weight: 500; }

    .form-input:focus {
        border-color: var(--purple);
        box-shadow: 0 0 0 3px rgba(124,58,237,.11);
        background: #fff;
    }

    /* Select gaya belajar */
    .form-select {
        width: 100%;
        padding: 11px 42px 11px 42px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 14px; color: var(--ink);
        background: var(--base);
        outline: none;
        cursor: pointer;
        transition: border-color .16s, box-shadow .16s, background .16s;
        appearance: none; -webkit-appearance: none;
    }

    .form-select:focus {
        border-color: var(--purple);
        box-shadow: 0 0 0 3px rgba(124,58,237,.11);
        background: #fff;
    }

    /* chevron di kanan select */
    .select-chevron {
        position: absolute; right: 13px; top: 50%;
        transform: translateY(-50%);
        color: var(--ink-3); pointer-events: none;
        display: flex; align-items: center;
    }

    .select-chevron svg { width: 14px; height: 14px; }

    /* Toggle password */
    .toggle-pw {
        position: absolute; right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        cursor: pointer; padding: 4px;
        color: var(--ink-3); line-height: 1;
        transition: color .15s;
        display: flex; align-items: center;
    }

    .toggle-pw:hover { color: var(--purple); }
    .toggle-pw svg   { width: 16px; height: 16px; display: block; }

    /* Submit */
    .btn-submit {
        width: 100%; margin-top: 8px;
        padding: 13px;
        background: linear-gradient(135deg, var(--purple) 0%, var(--blue) 100%);
        color: #fff; border: none;
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 15px; font-weight: 900;
        cursor: pointer; letter-spacing: 0.3px;
        box-shadow: 0 4px 18px rgba(124,58,237,.32);
        transition: opacity .16s, transform .16s, box-shadow .16s;
    }

    .btn-submit:hover {
        opacity: .91; transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(124,58,237,.42);
    }

    .btn-submit:active { transform: translateY(0); }

    /* Divider */
    .form-divider {
        display: flex; align-items: center; gap: 12px;
        margin: 18px 0;
        font-size: 11.5px; font-weight: 700; color: var(--ink-3);
        letter-spacing: 0.5px; text-transform: uppercase;
    }

    .form-divider::before,
    .form-divider::after {
        content: ''; flex: 1; height: 1px; background: var(--line);
    }

    /* Footer */
    .form-footer {
        text-align: center;
        font-size: 13.5px; color: var(--ink-3); font-weight: 600;
    }

    .form-footer a {
        color: var(--blue); font-weight: 900;
        text-decoration: none; transition: color .14s;
    }

    .form-footer a:hover { color: var(--purple); }

    /* SweetAlert2 */
    .swal2-popup   { font-family: var(--font) !important; border-radius: 18px !important; }
    .swal2-confirm { border-radius: 10px !important; font-weight: 800 !important; font-family: var(--font) !important; }

    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 760px) {
        body { padding: 16px; align-items: flex-start; padding-top: 28px; }

        .auth-wrap {
            flex-direction: column;
            max-width: 460px;
            margin: 0 auto;
            border-radius: var(--r-lg);
        }

        /* Reset order di mobile */
        .auth-brand      { order: 1; }
        .auth-form-panel { order: 2; }

        /* Brand jadi strip horizontal kompak */
        .auth-brand {
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
            gap: 14px;
            padding: 24px 26px;
            min-height: unset;
        }

        .brand-mark     { width: 48px; height: 48px; font-size: 12px; margin: 0; flex-shrink: 0; }
        .brand-name     { font-size: 19px; margin-bottom: 2px; }
        .brand-tagline  { font-size: 12px; margin-bottom: 0; max-width: none; text-align: left; }
        .brand-features { display: none; }
        .brand-text-group { position: relative; z-index: 1; }

        .auth-form-panel { width: 100%; padding: 32px 26px 40px; }

        /* Form row jadi 1 kolom di mobile */
        .form-row { grid-template-columns: 1fr; }
    }

    @media (max-width: 380px) {
        .auth-form-panel { padding: 26px 18px 36px; }
        .form-title      { font-size: 20px; }
    }
    </style>
</head>
<body>

<div class="auth-wrap">

    {{-- ===== FORM PANEL (kiri di desktop) ===== --}}
    <div class="auth-form-panel">
        <div class="form-eyebrow">EduCode</div>
        <div class="form-title">Buat Akun Baru</div>
        <div class="form-sub">Daftar gratis dan mulai belajar C++ sekarang.</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Baris 1: Nama + Email --}}
            <div class="form-row">

                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="8" cy="5.5" r="3"/>
                                <path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            placeholder="Nama kamu"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name">
                    </div>
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="1.5" y="3.5" width="13" height="9" rx="2"/>
                                <path d="M1.5 5.5l6.5 4 6.5-4"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email">
                    </div>
                </div>

            </div>{{-- end .form-row --}}

            {{-- Gaya Belajar --}}
            <div class="form-group">
                <label class="form-label" for="gaya_belajar">Gaya Belajar</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 1l1.5 3 3.5.5-2.5 2.5.6 3.5L8 9l-3.1 1.5.6-3.5L3 4.5l3.5-.5z"/>
                        </svg>
                    </span>
                    <select id="gaya_belajar" name="gaya_belajar" class="form-select" required>
                        <option value="" disabled {{ old('gaya_belajar') ? '' : 'selected' }}>Pilih gaya belajar</option>
                        <option value="visual"     {{ old('gaya_belajar') == 'visual'     ? 'selected' : '' }}>Visual</option>
                        <option value="auditori"   {{ old('gaya_belajar') == 'auditori'   ? 'selected' : '' }}>Auditori</option>
                        <option value="kinestetik" {{ old('gaya_belajar') == 'kinestetik' ? 'selected' : '' }}>Kinestetik</option>
                    </select>
                    <span class="select-chevron">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6l4 4 4-4"/>
                        </svg>
                    </span>
                </div>
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="7" width="10" height="8" rx="1.5"/>
                            <path d="M5 7V5a3 3 0 016 0v2"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Min. 8 karakter"
                        required
                        autocomplete="new-password">
                    <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
                        <svg id="icon-eye" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z"/>
                            <circle cx="8" cy="8" r="2"/>
                        </svg>
                        <svg id="icon-eye-off" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" style="display:none">
                            <path d="M2 2l12 12M6.5 6.6A2 2 0 0010 10M4.5 4.6C3 5.7 1.5 8 1.5 8s2.5 5 6.5 5c1.4 0 2.7-.5 3.7-1.3M7 3.1c.3-.1.7-.1 1-.1 4 0 6.5 5 6.5 5s-.5 1.1-1.5 2.2"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="7" width="10" height="8" rx="1.5"/>
                            <path d="M5 7V5a3 3 0 016 0v2"/>
                            <path d="M6 11l1.5 1.5L10 9"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-input"
                        placeholder="Ulangi password"
                        required
                        autocomplete="new-password">
                    <button type="button" class="toggle-pw" id="togglePwConfirm" aria-label="Tampilkan konfirmasi password">
                        <svg id="icon-eye-c" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z"/>
                            <circle cx="8" cy="8" r="2"/>
                        </svg>
                        <svg id="icon-eye-off-c" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" style="display:none">
                            <path d="M2 2l12 12M6.5 6.6A2 2 0 0010 10M4.5 4.6C3 5.7 1.5 8 1.5 8s2.5 5 6.5 5c1.4 0 2.7-.5 3.7-1.3M7 3.1c.3-.1.7-.1 1-.1 4 0 6.5 5 6.5 5s-.5 1.1-1.5 2.2"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>

        <div class="form-divider">atau</div>

        <div class="form-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

    {{-- ===== BRAND PANEL (kanan di desktop) ===== --}}
    <div class="auth-brand">
        <div class="brand-mark">C++</div>

        <div class="brand-text-group" style="text-align:center;position:relative;z-index:1;">
            <div class="brand-name">Edu<span>Code</span></div>
            <div class="brand-tagline">Mulai perjalanan belajar C++ kamu bersama AI</div>
        </div>

        <div class="brand-features">
            <div class="brand-feat">
                <span class="brand-feat-dot" style="background:#C4B5FD;"></span>
                Belajar Sesuai Gaya Belajarmu
            </div>
            <div class="brand-feat">
                <span class="brand-feat-dot" style="background:#93C5FD;"></span>
                Compiler C++ Online
            </div>
            <div class="brand-feat">
                <span class="brand-feat-dot" style="background:#6EE7B7;"></span>
                Evaluasi & Umpan Balik AI
            </div>
        </div>
    </div>

</div>

{{-- ===== SWEETALERT POPUPS ===== --}}
@if($errors->any())
    @php $firstErr = $errors->first(); @endphp
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Registrasi Gagal',
        text: '{{ $firstErr }}',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Coba Lagi',
        customClass: { popup: 'swal2-popup', confirmButton: 'swal2-confirm' }
    });
    </script>
@endif

@if(session('success'))
    @php $successMsg = session('success'); @endphp
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ $successMsg }}',
        confirmButtonColor: '#4361ee',
        confirmButtonText: 'Lanjut',
        customClass: { popup: 'swal2-popup', confirmButton: 'swal2-confirm' }
    });
    </script>
@endif

<script>
/* ---- Toggle password: field password ---- */
(function () {
    function initToggle(btnId, inputId, eyeId, eyeOffId) {
        const btn    = document.getElementById(btnId);
        const input  = document.getElementById(inputId);
        const eye    = document.getElementById(eyeId);
        const eyeOff = document.getElementById(eyeOffId);
        let visible  = false;

        btn.addEventListener('click', function () {
            visible           = !visible;
            input.type        = visible ? 'text'  : 'password';
            eye.style.display     = visible ? 'none'  : 'block';
            eyeOff.style.display  = visible ? 'block' : 'none';
            this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
        });
    }

    initToggle('togglePw',        'password',              'icon-eye',   'icon-eye-off');
    initToggle('togglePwConfirm', 'password_confirmation', 'icon-eye-c', 'icon-eye-off-c');
})();
</script>

</body>
</html>
