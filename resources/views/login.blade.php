<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — SMKN 1 Seputih Agung</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style/assets/icon/font-awesome/css/font-awesome.min.css') }}">
    <style>
        :root {
            --bg-dark: #0b1324;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: rgba(37, 99, 235, 0.12);
            --accent: #38bdf8;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text);
            background: var(--bg-dark);
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            background: #f8fafc;
        }

        /* ===== Left Showcase Panel ===== */
        .auth-showcase {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px 52px;
            color: #fff;
            background-color: var(--bg-dark);
            background-image:
                linear-gradient(145deg, rgba(11, 19, 36, 0.88) 0%, rgba(23, 55, 118, 0.82) 55%, rgba(15, 23, 42, 0.94) 100%),
                url('{{ asset('images/slider/gerbang.jpg') }}');
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .auth-showcase::before,
        .auth-showcase::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(60px);
        }

        .auth-showcase::before {
            width: 360px;
            height: 360px;
            top: -120px;
            right: -100px;
            background: rgba(56, 189, 248, 0.24);
        }

        .auth-showcase::after {
            width: 320px;
            height: 320px;
            bottom: -100px;
            left: -80px;
            background: rgba(37, 99, 235, 0.30);
        }

        .showcase-top,
        .showcase-body,
        .showcase-foot {
            position: relative;
            z-index: 2;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 10px 18px 10px 12px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 16px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .brand-pill img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #fff;
            border-radius: 11px;
            padding: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .brand-pill-text strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #fff;
        }

        .brand-pill-text span {
            display: block;
            font-size: 12px;
            color: rgba(226, 232, 240, 0.82);
        }

        .showcase-body {
            max-width: 520px;
            margin: 40px 0;
        }

        .showcase-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #bae6fd;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .showcase-body h1 {
            margin: 0 0 16px;
            font-size: clamp(28px, 3vw, 40px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #fff;
        }

        .showcase-body h1 span {
            background: linear-gradient(90deg, #93c5fd, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-body p {
            margin: 0 0 28px;
            font-size: 15px;
            line-height: 1.7;
            color: rgba(226, 232, 240, 0.86);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .feature-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .feature-card i {
            width: 32px;
            height: 32px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: rgba(56, 189, 248, 0.2);
            color: #7dd3fc;
            font-size: 14px;
        }

        .feature-card strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
        }

        .feature-card small {
            display: block;
            font-size: 11.5px;
            color: rgba(203, 213, 225, 0.8);
            line-height: 1.4;
        }

        .showcase-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 12.5px;
            color: rgba(203, 213, 225, 0.78);
        }

        /* ===== Right Form Panel ===== */
        .auth-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 36px 28px;
            background:
                radial-gradient(circle at 90% 10%, rgba(37, 99, 235, 0.06), transparent 45%),
                radial-gradient(circle at 10% 90%, rgba(56, 189, 248, 0.07), transparent 45%),
                #f8fafc;
        }

        .auth-box {
            width: 100%;
            max-width: 430px;
            background: var(--surface);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 22px;
            padding: 38px 36px 32px;
            box-shadow:
                0 24px 50px -12px rgba(15, 23, 42, 0.10),
                0 4px 16px rgba(15, 23, 42, 0.04);
            animation: cardIn 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .mobile-brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .mobile-brand strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
        }

        .mobile-brand span {
            display: block;
            font-size: 12px;
            color: var(--muted);
        }

        .auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .auth-header h2 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .auth-header p {
            margin: 0 0 26px;
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
        }

        .alert-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 12px;
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1.45;
        }

        .alert-error i {
            margin-top: 2px;
            font-size: 15px;
            flex: none;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap .field-icon {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s;
        }

        .input-wrap input {
            width: 100%;
            height: 48px;
            padding: 0 44px 0 42px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            background: #f8fafc;
            color: var(--text);
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s, background-color 0.2s, box-shadow 0.2s;
        }

        .input-wrap input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .input-wrap input:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .input-wrap:focus-within .field-icon {
            color: var(--primary);
        }

        .input-wrap input.is-invalid {
            border-color: #ef4444;
            background: #fffafa;
        }

        .toggle-pass {
            position: absolute;
            right: 8px;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s, color 0.15s;
        }

        .toggle-pass:hover {
            background: #e2e8f0;
            color: var(--text);
        }

        .field-error {
            margin-top: 6px;
            font-size: 12.5px;
            color: var(--danger-text);
            font-weight: 500;
        }

        .auth-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 6px 0 22px;
            font-size: 13.5px;
        }

        .remember-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        .remember-check input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.01em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 24px -6px rgba(37, 99, 235, 0.50);
            transition: transform 0.18s, box-shadow 0.18s, filter 0.18s;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -6px rgba(37, 99, 235, 0.58);
            filter: brightness(1.04);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.78;
            cursor: wait;
            transform: none;
        }

        .auth-footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.15s;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .secure-note {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 991.98px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .auth-showcase {
                display: none;
            }
            .auth-panel {
                min-height: 100vh;
                padding: 24px 18px;
                background:
                    linear-gradient(155deg, rgba(11, 19, 36, 0.90), rgba(29, 78, 216, 0.85)),
                    url('{{ asset('images/slider/gerbang.jpg') }}') center/cover no-repeat;
            }
            .mobile-brand {
                display: flex;
            }
        }

        @media (max-width: 480px) {
            .auth-box {
                padding: 28px 22px 24px;
                border-radius: 18px;
            }
            .auth-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-showcase">
            <div class="showcase-top">
                <div class="brand-pill">
                    <img src="{{ asset('images/LOGO_SMK.png') }}" alt="Logo SMKN 1 Seputih Agung">
                    <div class="brand-pill-text">
                        <strong>SMKN 1 Seputih Agung</strong>
                        <span>Kabupaten Lampung Tengah</span>
                    </div>
                </div>
            </div>

            <div class="showcase-body">
                <div class="showcase-eyebrow">
                    <i class="fa fa-shield"></i> Portal Manajemen Resmi
                </div>
                <h1>Kelola Informasi Sekolah <span>Lebih Cepat &amp; Terstruktur</span></h1>
                <p>
                    Satu tempat untuk memperbarui berita kegiatan, program jurusan, jadwal event, ekstrakurikuler,
                    hingga pesan dari masyarakat.
                </p>

                <div class="feature-grid">
                    <div class="feature-card">
                        <i class="fa fa-newspaper-o"></i>
                        <div>
                            <strong>Berita &amp; Event</strong>
                            <small>Publikasi artikel, agenda, dan pop-up informasi.</small>
                        </div>
                    </div>
                    <div class="feature-card">
                        <i class="fa fa-graduation-cap"></i>
                        <div>
                            <strong>Data Jurusan</strong>
                            <small>Akses khusus tiap program keahlian sekolah.</small>
                        </div>
                    </div>
                    <div class="feature-card">
                        <i class="fa fa-users"></i>
                        <div>
                            <strong>Kesiswaan</strong>
                            <small>Kelola ekstrakurikuler &amp; testimoni alumni.</small>
                        </div>
                    </div>
                    <div class="feature-card">
                        <i class="fa fa-lock"></i>
                        <div>
                            <strong>Hak Akses Dinamis</strong>
                            <small>Kontrol halaman per level user secara fleksibel.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="showcase-foot">
                <span>&copy; {{ date('Y') }} SMKN 1 Seputih Agung</span>
                <span>smkn1seputihagung.sch.id</span>
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-box">
                <div class="mobile-brand">
                    <img src="{{ asset('images/LOGO_SMK.png') }}" alt="Logo SMKN 1 Seputih Agung">
                    <div>
                        <strong>SMKN 1 Seputih Agung</strong>
                        <span>Portal Manajemen Sekolah</span>
                    </div>
                </div>

                <div class="auth-header">
                    <span class="auth-badge"><i class="fa fa-lock"></i> Area Terbatas</span>
                    <h2>Selamat Datang</h2>
                    <p>Silakan masuk menggunakan akun admin atau operator jurusan Anda.</p>
                </div>

                @if(session('error') || session('failed'))
                    <div class="alert-error" role="alert">
                        <i class="fa fa-exclamation-circle"></i>
                        <span>{{ session('failed') ?? session('error') }}</span>
                    </div>
                @endif

                <form id="loginForm" action="{{ route('proses_login') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <i class="fa fa-user field-icon"></i>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="@error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                required
                                autocomplete="username"
                                autofocus
                            >
                        </div>
                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock field-icon"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="@error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="toggle-pass" id="togglePassword" aria-label="Tampilkan atau sembunyikan password" title="Tampilkan password">
                                <i class="fa fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="auth-options">
                        <label class="remember-check">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-login" id="submitBtn">
                        <span id="submitText">Masuk ke Dashboard</span>
                        <i class="fa fa-arrow-right" id="submitIcon"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    <a href="{{ url('/') }}" class="back-link">
                        <i class="fa fa-arrow-left"></i> Kembali ke Website
                    </a>
                    <span class="secure-note"><i class="fa fa-shield"></i> Akses Terautentikasi</span>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var passInput = document.getElementById('password');
            var toggleBtn = document.getElementById('togglePassword');
            var toggleIcon = document.getElementById('togglePasswordIcon');

            if (passInput && toggleBtn && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    var hidden = passInput.type === 'password';
                    passInput.type = hidden ? 'text' : 'password';
                    toggleIcon.className = hidden ? 'fa fa-eye-slash' : 'fa fa-eye';
                    toggleBtn.title = hidden ? 'Sembunyikan password' : 'Tampilkan password';
                });
            }

            var form = document.getElementById('loginForm');
            var btn = document.getElementById('submitBtn');
            var text = document.getElementById('submitText');
            var icon = document.getElementById('submitIcon');

            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    if (text) text.textContent = 'Memproses...';
                    if (icon) icon.className = 'fa fa-spinner fa-spin';
                });
            }
        })();
    </script>
</body>
</html>
