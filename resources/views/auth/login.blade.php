<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – EduCode</title>
    <link rel="icon" type="image/png" href="{{ asset('Educode.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    /* =============================================
       TOKENS
    ============================================= */
    :root {
        --blue: #4361ee;
        --blue-dark: #2B4C9B;
        --blue-light: #eef0fd;
        --purple: #7c3aed;
        --green: #10b981;
        --red: #ef4444;

        --ink: #1a1a2e;
        --ink-2: #3d3d5c;
        --ink-3: #7b7b9e;
        --surface: #ffffff;
        --base: #f4f5fb;
        --line: #e4e6f2;

        --r-sm: 8px;
        --r-md: 14px;
        --r-lg: 20px;
        --r-xl: 28px;
        --r-full: 999px;

        --shadow-card: 0 8px 40px rgba(67, 97, 238, .13), 0 2px 8px rgba(67, 97, 238, .07);
        --shadow-btn: 0 4px 18px rgba(67, 97, 238, .35);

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
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        -webkit-font-smoothing: antialiased;
        /* subtle mesh gradient background */
        background-image:
            radial-gradient(ellipse 60% 50% at 80% 10%, rgba(67, 97, 238, .08) 0%, transparent 70%),
            radial-gradient(ellipse 50% 60% at 10% 90%, rgba(124, 58, 237, .06) 0%, transparent 70%);
    }

    /* =============================================
       LAYOUT — split panel
    ============================================= */
    .auth-wrap {
        display: flex;
        width: 100%;
        max-width: 940px;
        min-height: 560px;
        border-radius: var(--r-xl);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        animation: wrapIn .5s cubic-bezier(.22, 1, .36, 1) both;
    }

    @keyframes wrapIn {
        from {
            opacity: 0;
            transform: translateY(24px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ---- Left panel — brand ---- */
    .auth-brand {
        flex: 1;
        background: linear-gradient(145deg, var(--blue-dark) 0%, #3D64B8 50%, var(--purple) 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 40px;
        position: relative;
        overflow: hidden;
    }

    /* decorative circles */
    .auth-brand::before {
        content: '';
        position: absolute;
        right: -60px;
        top: -60px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
    }

    .auth-brand::after {
        content: '';
        position: absolute;
        left: -40px;
        bottom: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
    }

    .brand-logo {
        position: relative;
        z-index: 1;
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, .15);
        border: 2px solid rgba(255, 255, 255, .25);
        border-radius: var(--r-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--mono);
        font-weight: 700;
        font-size: 18px;
        color: #fff;
        letter-spacing: -0.5px;
        margin-bottom: 24px;
        backdrop-filter: blur(8px);
    }

    .brand-name {
        position: relative;
        z-index: 1;
        font-size: 28px;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.5px;
        margin-bottom: 10px;
    }

    .brand-name span {
        color: #93C5FD;
    }

    .brand-tagline {
        position: relative;
        z-index: 1;
        font-size: 14px;
        color: rgba(255, 255, 255, .7);
        font-weight: 500;
        text-align: center;
        line-height: 1.6;
        max-width: 220px;
    }

    /* feature pills */
    .brand-features {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 36px;
        width: 100%;
        max-width: 240px;
    }

    .brand-feat {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: var(--r-full);
        padding: 8px 16px;
        font-size: 13px;
        color: rgba(255, 255, 255, .9);
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    .brand-feat-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ---- Right panel — form ---- */
    .auth-form-panel {
        width: 420px;
        flex-shrink: 0;
        background: var(--surface);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 52px 44px;
    }

    /* =============================================
       FORM CONTENT
    ============================================= */
    .form-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: var(--blue);
        margin-bottom: 6px;
    }

    .form-title {
        font-size: 24px;
        font-weight: 900;
        color: var(--ink);
        letter-spacing: -0.4px;
        margin-bottom: 6px;
        line-height: 1.2;
    }

    .form-sub {
        font-size: 13.5px;
        color: var(--ink-3);
        font-weight: 500;
        margin-bottom: 32px;
    }

    /* Input groups */
    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--ink-2);
        margin-bottom: 6px;
        letter-spacing: 0.2px;
    }

    .input-wrap {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: var(--ink-3);
        pointer-events: none;
    }

    .input-icon svg {
        width: 16px;
        height: 16px;
    }

    .form-input {
        width: 100%;
        padding: 11px 14px 11px 42px;
        border: 1.5px solid var(--line);
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 14px;
        color: var(--ink);
        background: var(--base);
        outline: none;
        transition: border-color .18s, box-shadow .18s, background .18s;
    }

    .form-input::placeholder {
        color: var(--ink-3);
    }

    .form-input:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, .12);
        background: #fff;
    }

    /* Password toggle */
    .toggle-pw {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px;
        color: var(--ink-3);
        line-height: 1;
        transition: color .15s;
    }

    .toggle-pw:hover {
        color: var(--blue);
    }

    .toggle-pw svg {
        width: 16px;
        height: 16px;
        display: block;
    }

    /* Submit button */
    .btn-submit {
        width: 100%;
        margin-top: 8px;
        padding: 13px;
        background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 100%);
        color: #fff;
        border: none;
        border-radius: var(--r-md);
        font-family: var(--font);
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        letter-spacing: 0.3px;
        box-shadow: var(--shadow-btn);
        transition: opacity .18s, box-shadow .18s, transform .18s;
        position: relative;
        overflow: hidden;
    }

    .btn-submit::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0);
        transition: background .18s;
    }

    .btn-submit:hover {
        opacity: .92;
        transform: translateY(-1px);
        box-shadow: 0 6px 24px rgba(67, 97, 238, .45);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    /* Divider */
    .form-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 22px 0;
        color: var(--ink-3);
        font-size: 12px;
        font-weight: 600;
    }

    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    /* Footer link */
    .form-footer {
        text-align: center;
        font-size: 13.5px;
        color: var(--ink-3);
        font-weight: 500;
        margin-top: 22px;
    }

    .form-footer a {
        color: var(--blue);
        font-weight: 800;
        text-decoration: none;
        transition: color .15s;
    }

    .form-footer a:hover {
        color: var(--purple);
    }

    /* =============================================
       SWEETALERT2 OVERRIDE
    ============================================= */
    .swal2-popup {
        font-family: var(--font) !important;
        border-radius: 18px !important;
    }

    .swal2-confirm {
        border-radius: 10px !important;
        font-weight: 700 !important;
    }

    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 700px) {
        body {
            padding: 16px;
            align-items: flex-start;
            padding-top: 32px;
        }

        .auth-wrap {
            flex-direction: column;
            max-width: 440px;
            margin: 0 auto;
            border-radius: var(--r-lg);
        }

        .auth-brand {
            padding: 32px 28px;
            flex-direction: row;
            justify-content: flex-start;
            gap: 16px;
            min-height: unset;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            font-size: 13px;
            margin-bottom: 0;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .brand-tagline {
            font-size: 12px;
        }

        .brand-features {
            display: none;
        }

        .brand-text-group {
            position: relative;
            z-index: 1;
        }

        .auth-form-panel {
            width: 100%;
            padding: 32px 28px 40px;
        }
    }

    @media (max-width: 400px) {
        .auth-form-panel {
            padding: 28px 20px 36px;
        }

        .form-title {
            font-size: 21px;
        }
    }
    </style>
</head>

<body>

    <div class="auth-wrap">

        <!-- ===== LEFT BRAND PANEL ===== -->
        <div class="auth-brand">
            <div class="brand-logo">C++</div>
            <div class="brand-text-group" style="text-align:center;position:relative;z-index:1;">
                <div class="brand-name">Edu<span>Code</span></div>
                <div class="brand-tagline">Platform belajar pemrograman C++ interaktif berbasis AI</div>
            </div>
            <div class="brand-features">
                <div class="brand-feat">
                    <span class="brand-feat-dot" style="background:#93C5FD;"></span>
                    Materi Adaptif
                </div>
                <div class="brand-feat">
                    <span class="brand-feat-dot" style="background:#6EE7B7;"></span>
                    Compiler Online
                </div>
                <div class="brand-feat">
                    <span class="brand-feat-dot" style="background:#FDE68A;"></span>
                    Umpan Balik AI
                </div>
            </div>
        </div>

        <!-- ===== RIGHT FORM PANEL ===== -->
        <div class="auth-form-panel">
            <div class="form-eyebrow">Masuk Akun</div>
            <div class="form-title">Selamat Datang Kembali</div>
            <div class="form-sub">Masukkan email dan password untuk melanjutkan.</div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="1.5" y="3.5" width="13" height="9" rx="2" />
                                <path d="M1.5 5.5l6.5 4 6.5-4" />
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" class="form-input" placeholder="nama@email.com"
                            value="{{ old('email') }}" required autocomplete="email">
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="7" width="10" height="8" rx="1.5" />
                                <path d="M5 7V5a3 3 0 016 0v2" />
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Password"
                            required autocomplete="current-password">
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
                            <!-- eye icon — shown when password hidden -->
                            <svg id="icon-eye" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M1.5 8s2.5-5 6.5-5 6.5 5 6.5 5-2.5 5-6.5 5-6.5-5-6.5-5z" />
                                <circle cx="8" cy="8" r="2" />
                            </svg>
                            <!-- eye-off icon — shown when password visible -->
                            <svg id="icon-eye-off" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.7" style="display:none">
                                <path
                                    d="M2 2l12 12M6.5 6.6A2 2 0 0010 10M4.5 4.6C3 5.7 1.5 8 1.5 8s2.5 5 6.5 5c1.4 0 2.7-.5 3.7-1.3M7 3.1c.3-.1.7-.1 1-.1 4 0 6.5 5 6.5 5s-.5 1.1-1.5 2.2" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>
            </form>

            <div class="form-divider">atau</div>

            <div class="form-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>

    </div>

    <!-- ===== SWEETALERT POPUPS ===== -->
    @if(session('login_error'))
    @php $loginErr = session('login_error'); @endphp
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: '{{ $loginErr }}',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Coba Lagi',
        customClass: {
            popup: 'swal2-popup',
            confirmButton: 'swal2-confirm'
        }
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
        customClass: {
            popup: 'swal2-popup',
            confirmButton: 'swal2-confirm'
        }
    });
    </script>
    @endif

    @if($errors->any())
    @php $firstErr = $errors->first(); @endphp
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: '{{ $firstErr }}',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Coba Lagi',
        customClass: {
            popup: 'swal2-popup',
            confirmButton: 'swal2-confirm'
        }
    });
    </script>
    @endif

    <script>
    /* Toggle password visibility — click, bukan hover */
    const togglePw = document.getElementById('togglePw');
    const pwInput = document.getElementById('password');
    const iconEye = document.getElementById('icon-eye');
    const iconEyeOff = document.getElementById('icon-eye-off');

    let pwVisible = false;

    togglePw.addEventListener('click', function() {
        pwVisible = !pwVisible;
        pwInput.type = pwVisible ? 'text' : 'password';
        iconEye.style.display = pwVisible ? 'none' : 'block';
        iconEyeOff.style.display = pwVisible ? 'block' : 'none';
        this.setAttribute('aria-label', pwVisible ? 'Sembunyikan password' : 'Tampilkan password');
    });
    </script>

</body>

</html>
