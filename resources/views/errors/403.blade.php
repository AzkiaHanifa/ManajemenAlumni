<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .error-card { text-align: center; max-width: 460px; }
        .error-icon { font-size: 72px; margin-bottom: 20px; display: block; }
        h1 { font-size: 80px; font-weight: 900; color: #1a3a5c; line-height: 1; margin-bottom: 8px; }
        h2 { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
        p  { color: #64748b; font-size: 15px; line-height: 1.6; margin-bottom: 28px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; background: #1a3a5c; color: white; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 700; transition: background .15s; }
        .btn:hover { background: #0f2238; }
        .btn-outline { background: transparent; color: #475569; border: 1.5px solid #e2e8f0; margin-left: 10px; }
        .btn-outline:hover { background: #f1f5f9; color: #1e293b; }
    </style>
</head>
<body>
<div class="error-card">
    <span class="error-icon">🚫</span>
    <h1>403</h1>
    <h2>Akses Ditolak</h2>
    <p>{{ $exception->getMessage() ?? 'Anda tidak memiliki izin untuk mengakses halaman ini. Pastikan Anda sudah login dengan akun yang sesuai.' }}</p>
    <a href="{{ url('/dashboard') }}" class="btn">← Kembali ke Dashboard</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Beranda</a>
</div>
</body>
</html>
