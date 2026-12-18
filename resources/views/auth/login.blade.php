<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SSO Login · SkillPath</title>
    <link rel="icon" href="/assets/images/favicon-32.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sso-bg: #174454;
            --sso-bg-deep: #113542;
            --sso-header: #d8dadc;
            --sso-body: #f1f2f3;
            --sso-navy: #243b72;
            --sso-btn: #95c690;
            --sso-btn-hover: #7fb87a;
            --sso-link: #1c6ca1;
            --sso-text: #2c343a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top center, #1d5163 0%, var(--sso-bg) 52%, var(--sso-bg-deep) 100%);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--sso-text);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .sso-brand-top {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            text-decoration: none;
        }
        .sso-brand-badge {
            background: #ffffff;
            border-radius: 14px;
            padding: 10px 20px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .22);
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        .sso-brand-badge img {
            height: 36px;
            width: auto;
            display: block;
        }
        .sso-sim-pill {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .04em;
            color: #d6edf5;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 999px;
            padding: 4px 12px;
        }
        .sso-card {
            width: 100%;
            max-width: 440px;
            background: var(--sso-body);
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 18px 46px rgba(0, 0, 0, .34);
        }
        .sso-card-header {
            background: var(--sso-header);
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            border-bottom: 1px solid #c9cccf;
        }
        .sso-keyhole-ring {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid #9baec4;
            background: #eef2f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sso-navy);
            font-size: 24px;
            flex-shrink: 0;
        }
        .sso-title-wrap {
            line-height: 1.05;
        }
        .sso-title-main {
            font-family: 'Poppins', 'Inter', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--sso-navy);
            letter-spacing: .02em;
            margin: 0;
        }
        .sso-title-sub {
            font-size: 11px;
            font-weight: 600;
            color: #516178;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .sso-card-body {
            padding: 26px 28px 28px;
        }
        .sso-label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #2b3238;
            margin-bottom: 6px;
        }
        .sso-input {
            width: 100%;
            height: 42px;
            padding: 8px 12px;
            background: #ffffff;
            border: 1px solid #d0d4d9;
            border-radius: 3px;
            font-size: 14px;
            color: #1f252b;
            transition: border-color .15s, box-shadow .15s;
        }
        .sso-input:focus {
            outline: none;
            border-color: #2c6d82;
            box-shadow: 0 0 0 3px rgba(44, 109, 130, .18);
        }
        .sso-input.is-invalid {
            border-color: #dc3545;
        }
        .sso-pass-wrap {
            position: relative;
        }
        .sso-pass-wrap .sso-input {
            padding-right: 42px;
        }
        .sso-pass-toggle {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #64748b;
            padding: 4px 6px;
            cursor: pointer;
            font-size: 16px;
        }
        .sso-pass-toggle:hover {
            color: #1e293b;
        }
        .sso-login-btn {
            width: 100%;
            height: 44px;
            margin-top: 10px;
            border: 0;
            border-radius: 3px;
            background: var(--sso-btn);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color .15s ease, transform .08s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .sso-login-btn:hover:not(:disabled) {
            background: var(--sso-btn-hover);
        }
        .sso-login-btn:disabled {
            opacity: .78;
            cursor: wait;
        }
        .sso-help-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
            font-size: 13px;
            color: var(--sso-link);
            text-decoration: none;
        }
        .sso-help-link:hover {
            text-decoration: underline;
        }
        .sso-security-note {
            margin-top: 16px;
            font-size: 12.5px;
            line-height: 1.55;
            color: #3f474e;
        }
        .sso-security-note strong {
            color: var(--sso-link);
            font-weight: 600;
        }
        .sso-disclaimer {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #d9dce0;
            font-size: 11.5px;
            line-height: 1.5;
            color: #5d6770;
        }
        .sso-back-link {
            margin-top: 18px;
            font-size: 13px;
            color: #c8e3ec;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .sso-back-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="sso-brand-top" aria-label="SkillPath, kembali ke beranda">
        <span class="sso-brand-badge">
            <img src="/assets/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath">
        </span>
        <span class="sso-sim-pill"><i class="bi bi-shield-check me-1"></i>Simulasi Portal SSO · Mahasiswa Sistem Informasi</span>
    </a>

    <main class="sso-card" aria-labelledby="ssoHeading">
        <header class="sso-card-header">
            <div class="sso-keyhole-ring" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="12" cy="9.5" r="3.4"/>
                    <path d="M10.1 11.8L9.2 18.5h5.6l-.9-6.7h-3.8z"/>
                </svg>
            </div>
            <div class="sso-title-wrap">
                <h1 id="ssoHeading" class="sso-title-main">SSO</h1>
                <div class="sso-title-sub">Single Sign-On · SkillPath</div>
            </div>
        </header>

        <div class="sso-card-body">
            @if (session('status'))
                <div class="alert alert-info py-2 px-3 small mb-3" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="ssoLoginForm">
                @csrf

                <div class="mb-3">
                    <label for="email" class="sso-label">Username (E-Mail Address):</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="sso-input @error('email') is-invalid @enderror"
                           placeholder="nama.mahasiswa@student.ac.id"
                           required autofocus autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="sso-label">Password:</label>
                    <div class="sso-pass-wrap">
                        <input id="password" type="password" name="password"
                               class="sso-input @error('password') is-invalid @enderror"
                               required autocomplete="current-password">
                        <button type="button" class="sso-pass-toggle" id="ssoTogglePass" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="sso-login-btn" id="ssoLoginBtn">
                    <span class="spinner-border spinner-border-sm d-none" id="ssoSpinner" role="status" aria-hidden="true"></span>
                    <span id="ssoBtnText">LOGIN</span>
                </button>
            </form>

            <div>
                <a class="sso-help-link" href="{{ route('password.request') }}">
                    <i class="bi bi-question-circle-fill text-dark"></i>
                    <span>Change or Forgot your password?</span>
                </a>
            </div>

            <p class="sso-security-note mb-0">
                For security reasons, please <strong>log out</strong> and exit your web browser when you are done accessing services that require authentication!
            </p>

            <p class="sso-disclaimer mb-0">
                <i class="bi bi-info-circle me-1"></i>Ini adalah antarmuka <strong>simulasi SSO</strong> untuk proyek SkillPath (tidak terhubung ke server SSO resmi kampus). Gunakan akun mahasiswa/admin SkillPath yang telah disediakan.
            </p>
        </div>
    </main>

    <a href="{{ url('/') }}" class="sso-back-link">
        <i class="bi bi-arrow-left"></i><span>Kembali ke Beranda SkillPath</span>
    </a>

    <script>
        (function () {
            var toggle = document.getElementById('ssoTogglePass');
            var pass = document.getElementById('password');
            if (toggle && pass) {
                toggle.addEventListener('click', function () {
                    var hidden = pass.type === 'password';
                    pass.type = hidden ? 'text' : 'password';
                    toggle.innerHTML = hidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                    toggle.setAttribute('aria-label', hidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }
            var form = document.getElementById('ssoLoginForm');
            var btn = document.getElementById('ssoLoginBtn');
            var spin = document.getElementById('ssoSpinner');
            var txt = document.getElementById('ssoBtnText');
            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    if (spin) spin.classList.remove('d-none');
                    if (txt) txt.textContent = 'MEMVERIFIKASI...';
                });
                window.addEventListener('pageshow', function () {
                    btn.disabled = false;
                    if (spin) spin.classList.add('d-none');
                    if (txt) txt.textContent = 'LOGIN';
                });
            }
        })();
    </script>
</body>
</html>
