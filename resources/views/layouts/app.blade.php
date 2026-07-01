<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMA Alumni') — Sistem Informasi Alumni</title>
    <style>
        :root {
            --primary: #1a3a5c;
            --primary-light: #2563a8;
            --primary-dark: #0f2238;
            --accent: #f59e0b;
            --accent-light: #fcd34d;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --sidebar-width: 256px;
            --header-height: 64px;
            --radius: 8px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,.10);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--surface-alt); color: var(--text-main); min-height: 100vh; }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            width: var(--sidebar-width); background: var(--primary-dark);
            display: flex; flex-direction: column; z-index: 100;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 20px 24px; background: var(--primary);
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand h1 { color: white; font-size: 18px; font-weight: 700; letter-spacing: -.3px; }
        .sidebar-brand p  { color: rgba(255,255,255,.6); font-size: 11px; margin-top: 2px; }

        .sidebar-role {
            padding: 12px 24px; background: rgba(255,255,255,.05);
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-role span { color: var(--accent-light); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }

        .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }
        .nav-group-label { padding: 8px 24px 4px; color: rgba(255,255,255,.35); font-size: 10px; text-transform: uppercase; letter-spacing: 1.2px; font-weight: 600; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 24px; color: rgba(255,255,255,.75); text-decoration: none; font-size: 14px; transition: all .15s; border-left: 3px solid transparent; }
        .nav-item:hover { color: white; background: rgba(255,255,255,.07); }
        .nav-item.active { color: white; background: rgba(255,255,255,.1); border-left-color: var(--accent); }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; opacity: .8; }
        .nav-item.active svg { opacity: 1; }

        .sidebar-footer { padding: 16px 24px; border-top: 1px solid rgba(255,255,255,.1); }
        .user-info { margin-bottom: 12px; }
        .user-info .name { color: white; font-size: 14px; font-weight: 600; }
        .user-info .email { color: rgba(255,255,255,.5); font-size: 12px; }
        .logout-btn {
            display: flex; align-items: center; gap: 8px; width: 100%; padding: 8px 12px;
            background: rgba(239,68,68,.15); color: #fca5a5; border: 1px solid rgba(239,68,68,.2);
            border-radius: 6px; cursor: pointer; font-size: 13px; text-decoration: none;
            transition: all .15s;
        }
        .logout-btn:hover { background: rgba(239,68,68,.25); color: #f87171; }

        /* ─── Main Content ─── */
        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            height: var(--header-height); background: white;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; padding: 0 28px;
            justify-content: space-between; position: sticky; top: 0; z-index: 50;
            box-shadow: var(--shadow-sm);
        }
        .topbar-left h2 { font-size: 18px; font-weight: 700; color: var(--text-main); }
        .topbar-left p  { font-size: 13px; color: var(--text-muted); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; background: var(--surface-alt); border: 1px solid var(--border);
            border-radius: 20px; font-size: 12px; color: var(--text-muted);
        }

        .page-content { flex: 1; padding: 28px; }

        /* ─── Cards ─── */
        .card { background: white; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border); overflow: hidden; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 15px; font-weight: 700; color: var(--text-main); }
        .card-body { padding: 24px; }

        /* ─── Stat Cards ─── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: white; padding: 20px 24px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-sm); border-top: 4px solid var(--primary-light); }
        .stat-card.green { border-top-color: var(--success); }
        .stat-card.amber { border-top-color: var(--accent); }
        .stat-card.red   { border-top-color: var(--danger); }
        .stat-card.blue  { border-top-color: var(--info); }
        .stat-label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; font-weight: 600; margin-bottom: 8px; }
        .stat-value { font-size: 32px; font-weight: 800; color: var(--text-main); line-height: 1; }
        .stat-sub { font-size: 12px; color: var(--text-muted); margin-top: 6px; }

        /* ─── Buttons ─── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary { background: var(--primary-light); color: white; }
        .btn-primary:hover { background: var(--primary); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger  { background: var(--danger); color: white; }
        .btn-danger:hover  { background: #dc2626; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-outline { background: transparent; color: var(--text-muted); border: 1px solid var(--border); }
        .btn-outline:hover { background: var(--surface-alt); color: var(--text-main); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-xs { padding: 3px 8px; font-size: 11px; }

        /* ─── Forms ─── */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 6px; font-size: 14px; color: var(--text-main); background: white; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(37,99,168,.1); }
        .form-control.error { border-color: var(--danger); }
        .form-error { font-size: 12px; color: var(--danger); margin-top: 4px; }
        .form-hint { font-size: 12px; color: var(--text-muted); margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* ─── Table ─── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th { padding: 12px 16px; background: var(--surface-alt); color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: .5px; font-weight: 700; text-align: left; border-bottom: 2px solid var(--border); white-space: nowrap; }
        tbody td { padding: 13px 16px; border-bottom: 1px solid var(--border); color: var(--text-main); vertical-align: middle; }
        tbody tr:hover td { background: var(--surface-alt); }
        tbody tr:last-child td { border-bottom: none; }

        /* ─── Badges ─── */
        .badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .status-badge.bekerja, .badge.bekerja { background: #dcfce7; color: #16a34a; }
        .status-badge.kuliah,  .badge.kuliah  { background: #dbeafe; color: #1d4ed8; }
        .status-badge.wirausaha, .badge.wirausaha { background: #fef9c3; color: #a16207; }
        .status-badge.belum_bekerja, .badge.belum { background: #fee2e2; color: #dc2626; }
        .badge.menunggu  { background: #fef9c3; color: #a16207; }
        .badge.diproses  { background: #dbeafe; color: #1d4ed8; }
        .badge.disetujui { background: #dcfce7; color: #16a34a; }
        .badge.ditolak   { background: #fee2e2; color: #dc2626; }
        .badge.kerja     { background: #dbeafe; color: #1d4ed8; }
        .badge.beasiswa  { background: #ede9fe; color: #7c3aed; }
        .badge.magang    { background: #fef3c7; color: #b45309; }
        .badge.info      { background: #f0fdf4; color: #15803d; }

        /* ─── Alerts ─── */
        .alert { padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px; }
        .alert-success { background: #dcfce7; border-left: 4px solid #16a34a; color: #14532d; }
        .alert-danger  { background: #fee2e2; border-left: 4px solid #dc2626; color: #7f1d1d; }
        .alert-info    { background: #dbeafe; border-left: 4px solid #3b82f6; color: #1e3a5f; }
        .alert-warning { background: #fef3c7; border-left: 4px solid #f59e0b; color: #78350f; }

        /* ─── Pagination ─── */
        .pagination-wrap { padding: 16px 24px; border-top: 1px solid var(--border); }

        /* ─── Responsive ─── */
        .hamburger { display: none; background: none; border: none; cursor: pointer; padding: 8px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .hamburger { display: flex; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h1>🎓 SMA Alumni</h1>
        <p>Sistem Informasi Alumni</p>
    </div>
    <div class="sidebar-role">
        <span>
            @auth
                @if(auth()->user()->role->value === 'alumni') 👤 Portal Alumni
                @elseif(auth()->user()->role->value === 'kepala_sekolah') 🏫 Kepala Sekolah
                @else 🛠 Administrator
                @endif
            @endauth
        </span>
    </div>

    <nav class="sidebar-nav">
        @auth
        @if(auth()->user()->role->value === 'alumni')
            <div class="nav-group-label">Menu Alumni</div>
            <a href="{{ route('alumni.dashboard') }}" class="nav-item {{ request()->routeIs('alumni.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="{{ route('alumni.tracer-study.form') }}" class="nav-item {{ request()->routeIs('alumni.tracer-study*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                Tracer Study
            </a>
            <a href="{{ route('alumni.legalisir.form') }}" class="nav-item {{ request()->routeIs('alumni.legalisir*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                Pengajuan Legalisir
            </a>
            <a href="{{ route('alumni.portal-karir') }}" class="nav-item {{ request()->routeIs('alumni.portal-karir') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                Portal Karir
            </a>
            <a href="{{ route('alumni.profil') }}" class="nav-item {{ request()->routeIs('alumni.profil') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 10-16 0"/></svg>
                Profil Saya
            </a>

        @elseif(auth()->user()->role->value === 'kepala_sekolah')
            <div class="nav-group-label">Pimpinan</div>
            <a href="{{ route('pimpinan.dashboard') }}" class="nav-item {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Dashboard Eksekutif
            </a>
            <a href="{{ route('pimpinan.laporan') }}" class="nav-item {{ request()->routeIs('pimpinan.laporan') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Unduh Laporan
            </a>

        @else
            <div class="nav-group-label">Administrator</div>
            <a href="{{ route('operator.dashboard') }}" class="nav-item {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="{{ route('operator.verifikasi') }}" class="nav-item {{ request()->routeIs('operator.verifikasi') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Verifikasi Berkas
            </a>
            <a href="{{ route('operator.alumni') }}" class="nav-item {{ request()->routeIs('operator.alumni*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                Data Alumni
            </a>
            <a href="{{ route('operator.pengguna') }}" class="nav-item {{ request()->routeIs('operator.pengguna*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 10-16 0"/></svg>
                Manajemen Pengguna
            </a>
            <a href="{{ route('operator.posting-karir') }}" class="nav-item {{ request()->routeIs('operator.posting-karir') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                Posting Karir
            </a>
        @endif
        @endauth
    </nav>

    <div class="sidebar-footer">
        @auth
        <div class="user-info">
            <div class="name">{{ auth()->user()->name }}</div>
            <div class="email">{{ auth()->user()->email }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </button>
        </form>
        @endauth
    </div>
</aside>

<!-- Main -->
<div class="main-wrapper">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:16px;">
            <button class="hamburger" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Toggle menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="topbar-left">
                <h2>@yield('page-title', 'Dashboard')</h2>
                @hasSection('page-subtitle')
                <p>@yield('page-subtitle')</p>
                @endif
            </div>
        </div>
        <div class="topbar-right">
            <span class="topbar-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ now()->locale('id')->translatedFormat('d F Y') }}
            </span>
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">❌ {{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
// Close sidebar on outside click (mobile)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth < 768 && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !e.target.closest('.hamburger')) {
            sidebar.classList.remove('open');
        }
    }
});
</script>
@yield('scripts')
</body>
</html>
