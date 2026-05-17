<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CRMKita</title>
    <meta name="description" content="Login ke dashboard CRMKita">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .login-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2744 0%, #1e3a5f 40%, #1a4480 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 24px; position: relative; overflow: hidden;
        }
        /* Background pattern */
        .login-page::before {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(circle at 25% 25%, rgba(59,130,246,0.15) 0%, transparent 50%),
                              radial-gradient(circle at 75% 75%, rgba(59,130,246,0.1) 0%, transparent 50%);
        }
        .login-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .login-card {
            background: #fff;
            border-radius: 24px;
            width: 100%; max-width: 440px;
            padding: 48px 40px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
            position: relative; z-index: 1;
        }
        .login-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; }
        .login-logo img { width: 44px; height: 44px; }
        .login-logo-text { font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.4px; }
        .login-title { font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 6px; letter-spacing: -0.5px; }
        .login-subtitle { font-size: 14px; color: #64748b; margin-bottom: 32px; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-input {
            width: 100%; padding: 12px 16px;
            border: 1.5px solid #d1d5db; border-radius: 12px;
            font-size: 15px; font-family: inherit;
            color: #0f172a; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .form-input.error { border-color: #ef4444; }
        .form-error { font-size: 12px; color: #ef4444; margin-top: 5px; }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #1e3a5f 0%, #3b82f6 100%);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: inherit; margin-top: 8px;
            transition: opacity 0.2s, transform 0.2s;
            box-shadow: 0 6px 20px rgba(59,130,246,0.4);
        }
        .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }

        .btn-autofill {
            width: 100%; padding: 10px;
            background: #f0f9ff;
            color: #0369a1; border: 1.5px dashed #7dd3fc;
            border-radius: 10px; font-size: 13px; font-weight: 600;
            cursor: pointer; font-family: inherit; margin-bottom: 16px;
            transition: background 0.2s;
        }
        .btn-autofill:hover { background: #e0f2fe; }

        .form-check { display: flex; align-items: center; gap: 8px; margin: 14px 0; }
        .form-check input { width: 16px; height: 16px; accent-color: #3b82f6; cursor: pointer; }
        .form-check label { font-size: 14px; color: #374151; cursor: pointer; }

        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; }
        .divider hr { flex: 1; border: none; border-top: 1px solid #e2e8f0; }
        .divider span { font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-grid"></div>

        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('images/logo.svg') }}" alt="CRMKita">
                <div class="login-logo-text">CRMKita</div>
            </div>

            <h1 class="login-title">Selamat Datang! 👋</h1>
            <p class="login-subtitle">Masuk ke dashboard manajemen klien Anda</p>

            {{-- Error Message --}}
            @if($errors->has('email'))
                <div style="background:#fee2e2; border:1px solid #fecaca; border-radius:10px; padding:12px 16px; margin-bottom:16px; font-size:14px; color:#991b1b;">
                    ⚠️ {{ $errors->first('email') }}
                </div>
            @endif

            {{-- Auto Fill Button --}}
            <button type="button" class="btn-autofill" onclick="autoFillAdmin()">
                🔑 Isi Otomatis Akun Admin (Testing)
            </button>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email"
                           class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                           value="{{ old('email') }}"
                           placeholder="admin@crmkita.com"
                           autocomplete="email" required>
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                           placeholder="••••••••"
                           autocomplete="current-password" required>
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ingat saya selama 30 hari</label>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Dashboard →
                </button>
            </form>

            <div style="margin-top:28px; padding-top:20px; border-top:1px solid #f1f5f9; text-align:center;">
                <p style="font-size:13px; color:#94a3b8;">
                    Butuh akses? Hubungi admin sistem.
                </p>
                <a href="{{ route('landing') }}" style="font-size:13px; color:#3b82f6; text-decoration:none; font-weight:600;">
                    ← Kembali ke Landing Page
                </a>
            </div>
        </div>
    </div>

    <script>
        function autoFillAdmin() {
            document.getElementById('email').value = 'admin@crmkita.com';
            document.getElementById('password').value = 'admin123';

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Form terisi otomatis!',
                text: 'Klik tombol login untuk masuk.',
                showConfirmButton: false,
                timer: 2500,
            });
        }

        @if(session('success'))
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3000 });
        @endif
    </script>
</body>
</html>
