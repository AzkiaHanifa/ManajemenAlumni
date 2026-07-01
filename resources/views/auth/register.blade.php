<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alumni — SMA Alumni</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: linear-gradient(135deg, #0f2238 0%, #1a3a5c 60%, #0f2238 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-card { background: white; border-radius: 16px; width: 100%; max-width: 460px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,.35); }
        .auth-header { padding: 32px 36px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: center; }
        .auth-logo { width: 52px; height: 52px; background: #0f2238; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 14px; }
        .auth-header h1 { font-size: 22px; font-weight: 800; color: #0f2238; margin-bottom: 6px; }
        .auth-header p { font-size: 13px; color: #64748b; }
        .auth-body { padding: 28px 36px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 5px; }
        .req { color: #ef4444; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #1e293b; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,.1); }
        .form-control.is-error { border-color: #ef4444; }
        .form-hint { font-size: 12px; color: #94a3b8; margin-top: 4px; }
        .error-text { font-size: 12px; color: #ef4444; margin-top: 4px; display: block; }
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px 14px; margin-bottom: 20px; font-size: 13px; color: #1e40af; line-height: 1.6; }
        .submit-btn { width: 100%; padding: 12px; background: #0f2238; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; transition: background .15s; margin-top: 4px; }
        .submit-btn:hover { background: #1a3a5c; }
        .auth-footer { padding: 18px 36px 26px; text-align: center; border-top: 1px solid #e2e8f0; }
        .auth-footer p { font-size: 13px; color: #64748b; }
        .auth-footer a { color: #1a3a5c; font-weight: 600; text-decoration: none; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 4px 0 16px; }
        /* Hilangkan spinner number input */
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        .nisn-wrap { position: relative; }
        .nisn-counter { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 11px; color: #94a3b8; pointer-events: none; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">🎓</div>
        <h1>Daftar sebagai Alumni</h1>
        <p>Verifikasi identitas dengan NISN</p>
    </div>
    <div class="auth-body">
        <div class="info-box">
            📌 Masukkan <strong>NISN</strong> (angka) yang tertera di ijazah Anda. Data harus sudah terdaftar di sistem sekolah.
        </div>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            {{-- NISN --}}
            <div class="form-group">
                <label class="form-label" for="nisn">NISN <span class="req">*</span></label>
                <div class="nisn-wrap">
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        id="nisn"
                        name="nisn"
                        class="form-control {{ $errors->has('nisn') ? 'is-error' : '' }}"
                        value="{{ old('nisn') }}"
                        required
                        autocomplete="off"
                        placeholder="Masukkan NISN Anda"
                        oninput="this.value=this.value.replace(/[^0-9]/g,''); updateCounter(this)"
                    >
                    <span class="nisn-counter" id="nisnCounter">0</span>
                </div>
                <span class="form-hint">Angka saja, contoh: <strong>1011223344</strong></span>
                @error('nisn')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <hr class="divider">

            {{-- Nama --}}
            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap <span class="req">*</span></label>
                <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-error' : '' }}"
                    value="{{ old('name') }}" required placeholder="Sesuai ijazah">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-error' : '' }}"
                    value="{{ old('email') }}" required placeholder="email@contoh.com">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label" for="password">Password <span class="req">*</span></label>
                <input type="password" id="password" name="password"
                    class="form-control {{ $errors->has('password') ? 'is-error' : '' }}"
                    required placeholder="Minimal 8 karakter">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Password <span class="req">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="form-control" required placeholder="Ulangi password">
            </div>

            <button type="submit" class="submit-btn">Buat Akun →</button>
        </form>
    </div>
    <div class="auth-footer">
        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        <p style="margin-top:8px;"><a href="{{ route('landing') }}">← Kembali ke Beranda</a></p>
    </div>
</div>
<script>
function updateCounter(el) {
    document.getElementById('nisnCounter').textContent = el.value.length;
}
// Init counter jika ada old value
window.addEventListener('load', function() {
    const el = document.getElementById('nisn');
    if (el && el.value) updateCounter(el);
});
</script>
</body>
</html>
