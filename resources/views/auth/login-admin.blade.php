<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SMA Alumni</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: linear-gradient(135deg, #0f2238 0%, #1a3a5c 60%, #0f2238 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-card { background: white; border-radius: 16px; width: 100%; max-width: 420px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.35); }
        .auth-header { padding: 32px 36px 24px; background: linear-gradient(135deg, #0f2238, #1a3a5c); border-bottom: 1px solid rgba(255,255,255,.1); text-align: center; }
        .auth-logo { width: 52px; height: 52px; background: rgba(255,255,255,.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 14px; }
        .auth-header h1 { font-size: 20px; font-weight: 800; color: white; margin-bottom: 4px; }
        .auth-header p { font-size: 13px; color: rgba(255,255,255,.65); }
        .auth-body { padding: 28px 36px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #1e293b; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,.1); }
        .alert-error { background: #fee2e2; border-left: 4px solid #ef4444; color: #7f1d1d; padding: 12px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 20px; }
        .security-badge { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 14px; margin-bottom: 18px; font-size: 12px; color: #166534; display: flex; align-items: center; gap: 8px; }
        .submit-btn { width: 100%; padding: 12px; background: #0f2238; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; transition: background .15s; }
        .submit-btn:hover { background: #1a3a5c; }
        .auth-footer { padding: 16px 36px 24px; text-align: center; border-top: 1px solid #e2e8f0; }
        .auth-footer a { color: #1a3a5c; font-weight: 600; text-decoration: none; font-size: 13px; }

        /* 2FA Step */
        .step-indicator { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
        .step { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; }
        .step-dot { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; }
        .step-dot.active { background: #0f2238; color: white; }
        .step-dot.done  { background: #10b981; color: white; }
        .step-dot.pending { background: #e2e8f0; color: #94a3b8; }
        .step-line { flex: 1; height: 2px; background: #e2e8f0; }
        .step-line.done { background: #10b981; }

        /* OTP input style */
        .otp-inputs { display: flex; gap: 10px; justify-content: center; margin: 20px 0; }
        .otp-digit { width: 48px; height: 52px; border: 2px solid #e2e8f0; border-radius: 8px; text-align: center; font-size: 22px; font-weight: 700; color: #0f2238; transition: border-color .15s; }
        .otp-digit:focus { outline: none; border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,.1); }
        .otp-hint { text-align: center; font-size: 13px; color: #64748b; margin-bottom: 20px; }
        .resend-link { color: #2563a8; cursor: pointer; font-weight: 600; }
        .resend-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">🛠</div>
        <h1>Login Admin / Operator</h1>
        <p>Panel Manajemen — Sistem Informasi Alumni</p>
    </div>
    <div class="auth-body">
        {{-- Step Indicator --}}
        <div class="step-indicator">
            <div class="step">
                <div class="step-dot {{ session('two_fa_pending') ? 'done' : 'active' }}">
                    {{ session('two_fa_pending') ? '✓' : '1' }}
                </div>
                <span style="color: {{ session('two_fa_pending') ? '#10b981' : '#0f2238' }};">Identitas</span>
            </div>
            <div class="step-line {{ session('two_fa_pending') ? 'done' : '' }}"></div>
            <div class="step">
                <div class="step-dot {{ session('two_fa_pending') ? 'active' : 'pending' }}">2</div>
                <span style="color: {{ session('two_fa_pending') ? '#0f2238' : '#94a3b8' }};">Verifikasi 2FA</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        @if(!session('two_fa_pending'))
        {{-- STEP 1: Login Email + Password --}}
        <div class="security-badge">
            🔐 Dilindungi autentikasi dua faktor (2FA)
        </div>
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Administrator</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@sekolah.sch.id">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="submit-btn">Lanjutkan →</button>
        </form>

        @else
        {{-- STEP 2: OTP / 2FA Code --}}
        <p class="otp-hint">
            Masukkan kode OTP 6 digit yang dikirim ke email<br>
            <strong>{{ session('two_fa_email') }}</strong>
        </p>
        <form method="POST" action="{{ route('admin.login.verify') }}" id="otpForm">
            @csrf
            <div class="otp-inputs">
                @for($i = 0; $i < 6; $i++)
                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp_{{ $i }}" name="otp_digits[]" autocomplete="off">
                @endfor
            </div>
            <input type="hidden" name="otp_code" id="otp_hidden">
            <button type="submit" class="submit-btn" id="verifyBtn" disabled>Verifikasi Kode</button>
        </form>
        <div style="text-align:center; margin-top: 16px; font-size: 13px; color: #64748b;">
            Kode tidak diterima?
            <form method="POST" action="{{ route('admin.login.resend') }}" style="display:inline;">
                @csrf
                <button type="submit" class="resend-link" style="background:none;border:none;cursor:pointer;font-size:13px;">Kirim ulang</button>
            </form>
        </div>
        <div style="text-align:center; margin-top: 10px;">
            <form method="POST" action="{{ route('admin.login.cancel') }}">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:12px;">← Ulangi dari awal</button>
            </form>
        </div>
        @endif
    </div>
    <div class="auth-footer">
        <a href="{{ route('login') }}">Login sebagai Alumni →</a>
        &nbsp;·&nbsp;
        <a href="{{ route('landing') }}">Beranda</a>
    </div>
</div>

<script>
@if(session('two_fa_pending'))
// OTP digit auto-advance
const digits = document.querySelectorAll('.otp-digit');
const hidden  = document.getElementById('otp_hidden');
const verifyBtn = document.getElementById('verifyBtn');

function updateHidden() {
    const code = Array.from(digits).map(d => d.value).join('');
    hidden.value = code;
    verifyBtn.disabled = code.length < 6;
}

digits.forEach((d, i) => {
    d.addEventListener('input', e => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '').slice(-1);
        updateHidden();
        if (e.target.value && i < digits.length - 1) digits[i+1].focus();
    });
    d.addEventListener('keydown', e => {
        if (e.key === 'Backspace' && !e.target.value && i > 0) digits[i-1].focus();
    });
    d.addEventListener('paste', e => {
        e.preventDefault();
        const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
        pasted.split('').forEach((ch, j) => { if (digits[j]) digits[j].value = ch; });
        updateHidden();
        const next = Math.min(pasted.length, 5);
        digits[next].focus();
    });
});
digits[0].focus();
@endif
</script>
</body>
</html>
