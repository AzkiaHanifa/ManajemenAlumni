<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SMA Alumni</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: linear-gradient(135deg, #0f2238 0%, #1a3a5c 60%, #0f2238 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-card { background: white; border-radius: 16px; width: 100%; max-width: 420px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.35); }
        .auth-header { padding: 36px 36px 28px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: center; }
        .auth-logo { width: 52px; height: 52px; background: #0f2238; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 16px; }
        .auth-header h1 { font-size: 22px; font-weight: 800; color: #0f2238; margin-bottom: 6px; }
        .auth-header p { font-size: 13px; color: #64748b; }
        .auth-body { padding: 32px 36px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #1e293b; background: white; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,.1); }
        .error-text { font-size: 12px; color: #ef4444; margin-top: 4px; }
        .alert-error { background: #fee2e2; border-left: 4px solid #ef4444; color: #7f1d1d; padding: 12px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 20px; }
        .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
        .remember-row label { font-size: 13px; color: #475569; cursor: pointer; }
        .submit-btn { width: 100%; padding: 12px; background: #0f2238; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; transition: background .15s; }
        .submit-btn:hover { background: #1a3a5c; }
        .auth-footer { padding: 20px 36px 28px; text-align: center; border-top: 1px solid #e2e8f0; }
        .auth-footer p { font-size: 13px; color: #64748b; }
        .auth-footer a { color: #1a3a5c; font-weight: 600; text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }
        .role-note { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 10px 14px; margin-bottom: 20px; font-size: 12px; color: #1e40af; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">🎓</div>
        <h1>Masuk ke Portal</h1>
        <p>Sistem Informasi Alumni SMA</p>
    </div>
    <div class="auth-body">
        @if($errors->has('email') && str_contains($errors->first('email'), 'salah'))
            <div class="alert-error">{{ $errors->first('email') }}</div>
        @endif

        <div class="role-note">
            💡 Satu halaman login untuk semua peran — Alumni, Operator, Admin, dan Kepala Sekolah.
        </div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya selama 30 hari</label>
            </div>
            <button type="submit" class="submit-btn">Masuk →</button>
        </form>
    </div>
    <div class="auth-footer">
        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Alumni</a></p>
        <p style="margin-top:8px;"><a href="{{ route('landing') }}">← Kembali ke Beranda</a></p>
    </div>
</div>
</body>
</html>
