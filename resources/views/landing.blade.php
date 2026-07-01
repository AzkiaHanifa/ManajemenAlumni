<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMA — Portal Alumni & Tracer Study</title>
    <style>
        :root {
            --navy: #0f2238; --blue: #1a3a5c; --accent: #f59e0b;
            --white: #ffffff; --off-white: #f8fafc;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--white); color: #1e293b; }

        /* NAV */
        nav {
            position: sticky; top: 0; z-index: 100;
            background: rgba(255,255,255,.95); backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 40px; display: flex; align-items: center; justify-content: space-between;
        }
        .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-brand .logo { width: 36px; height: 36px; background: var(--navy); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .nav-brand .brand-text { font-size: 16px; font-weight: 800; color: var(--navy); }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-link { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; }
        .nav-link.ghost { color: #475569; }
        .nav-link.ghost:hover { background: #f1f5f9; }
        .nav-link.primary { background: var(--navy); color: white; }
        .nav-link.primary:hover { background: var(--blue); }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, #1e4080 50%, #0f2238 100%);
            padding: 90px 40px 80px; text-align: center; position: relative; overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle at 60% 40%, rgba(245,158,11,.08) 0%, transparent 60%);
        }
        .hero-eyebrow { display: inline-block; background: rgba(245,158,11,.15); color: var(--accent); padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 20px; border: 1px solid rgba(245,158,11,.3); }
        .hero h1 { font-size: clamp(32px, 5vw, 58px); font-weight: 900; color: white; line-height: 1.1; margin-bottom: 20px; position: relative; }
        .hero h1 em { font-style: normal; color: var(--accent); }
        .hero p { font-size: 18px; color: rgba(255,255,255,.75); max-width: 560px; margin: 0 auto 36px; line-height: 1.6; position: relative; }
        .hero-cta { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; position: relative; }
        .hero-btn { padding: 13px 28px; border-radius: 8px; font-size: 15px; font-weight: 700; text-decoration: none; transition: all .2s; }
        .hero-btn.filled { background: var(--accent); color: var(--navy); }
        .hero-btn.filled:hover { background: #fbbf24; transform: translateY(-1px); }
        .hero-btn.outline { background: transparent; color: white; border: 2px solid rgba(255,255,255,.35); }
        .hero-btn.outline:hover { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.6); }

        /* STATS BAR */
        .stats-bar {
            background: white; padding: 32px 40px;
            display: flex; justify-content: center; gap: 0;
            border-bottom: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }
        .stat-item { text-align: center; padding: 0 48px; }
        .stat-item:not(:last-child) { border-right: 1px solid #e2e8f0; }
        .stat-num { font-size: 40px; font-weight: 900; color: var(--navy); line-height: 1; }
        .stat-pct { color: var(--accent); }
        .stat-desc { font-size: 13px; color: #64748b; margin-top: 6px; font-weight: 500; }

        /* FEATURES */
        .section { padding: 72px 40px; }
        .section-alt { background: var(--off-white); }
        .section-header { text-align: center; margin-bottom: 52px; }
        .section-header h2 { font-size: 32px; font-weight: 800; color: var(--navy); margin-bottom: 12px; }
        .section-header p { color: #64748b; font-size: 16px; max-width: 520px; margin: 0 auto; }

        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; max-width: 1100px; margin: 0 auto; }
        .feature-card {
            background: white; padding: 28px; border-radius: 12px; border: 1px solid #e2e8f0;
            transition: all .2s; position: relative; overflow: hidden;
        }
        .feature-card:hover { box-shadow: 0 8px 30px rgba(0,0,0,.08); transform: translateY(-2px); }
        .feature-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--accent); }
        .feature-icon { font-size: 28px; margin-bottom: 16px; }
        .feature-card h3 { font-size: 17px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .feature-card p { font-size: 14px; color: #64748b; line-height: 1.6; }

        /* LOWONGAN */
        .lowongan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; max-width: 1000px; margin: 0 auto 32px; }
        .lowongan-card {
            background: white; padding: 24px; border-radius: 10px; border: 1px solid #e2e8f0;
            transition: box-shadow .2s; text-decoration: none; color: inherit;
        }
        .lowongan-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .lowongan-tipe { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; padding: 3px 9px; border-radius: 4px; background: #dbeafe; color: #1d4ed8; margin-bottom: 12px; display: inline-block; }
        .lowongan-card h4 { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        .lowongan-card .company { font-size: 13px; color: #64748b; margin-bottom: 4px; }
        .lowongan-card .deadline { font-size: 12px; color: #94a3b8; }

        /* CTA */
        .cta-section { background: var(--navy); padding: 72px 40px; text-align: center; }
        .cta-section h2 { font-size: 36px; font-weight: 900; color: white; margin-bottom: 16px; }
        .cta-section p { color: rgba(255,255,255,.7); font-size: 16px; margin-bottom: 32px; }

        /* FOOTER */
        footer { background: #0a1929; padding: 40px; text-align: center; color: rgba(255,255,255,.4); font-size: 13px; }

        @media (max-width: 640px) {
            nav { padding: 14px 20px; }
            .hero { padding: 60px 20px; }
            .stats-bar { flex-direction: column; gap: 24px; padding: 32px 20px; }
            .stat-item:not(:last-child) { border-right: none; border-bottom: 1px solid #e2e8f0; padding-bottom: 24px; }
            .section { padding: 48px 20px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('landing') }}" class="nav-brand">
        <div class="logo">🎓</div>
        <span class="brand-text">SMA Alumni</span>
    </a>
    <div class="nav-links">
        @auth
            @if(auth()->user()->role->value === 'alumni')
                <a href="{{ route('alumni.dashboard') }}" class="nav-link primary">Dashboard Alumni</a>
            @elseif(auth()->user()->role->value === 'kepala_sekolah')
                <a href="{{ route('pimpinan.dashboard') }}" class="nav-link primary">Dashboard Pimpinan</a>
            @else
                <a href="{{ route('operator.dashboard') }}" class="nav-link primary">Dashboard Operator</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="nav-link ghost">Masuk</a>
            <a href="{{ route('register') }}" class="nav-link primary">Daftar Alumni</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <div class="hero-eyebrow">🏫 Sistem Tracer Study Resmi</div>
    <h1>Portal Alumni<br><em>Terpadu & Modern</em></h1>
    <p>Lacak perjalanan karir, ajukan legalisir online, dan temukan peluang kerja — semua dalam satu platform.</p>
    <div class="hero-cta">
        <a href="{{ route('register') }}" class="hero-btn filled">Mulai Daftar</a>
        <a href="{{ route('alumni.portal-karir') }}" class="hero-btn outline">Lihat Portal Karir →</a>
    </div>
</section>

<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-num">{{ $stats['total_alumni'] ?? 0 }}</div>
        <div class="stat-desc">Total Alumni Terdaftar</div>
    </div>
    <div class="stat-item">
        <div class="stat-num stat-pct">{{ $stats['total_alumni'] > 0 ? round($stats['alumni_bekerja'] / $stats['total_alumni'] * 100) : 0 }}%</div>
        <div class="stat-desc">Terserap Dunia Kerja</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">{{ $stats['alumni_kuliah'] ?? 0 }}</div>
        <div class="stat-desc">Melanjutkan Pendidikan</div>
    </div>
</div>

<section class="section">
    <div class="section-header">
        <h2>Layanan untuk Alumni</h2>
        <p>Semua kebutuhan pasca-sekolah tersedia dalam satu portal yang mudah digunakan.</p>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>Tracer Study Mandiri</h3>
            <p>Isi kuesioner riwayat karir atau kuliah Anda secara online. Data Anda membantu sekolah meningkatkan kualitas pendidikan.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3>Legalisir Online</h3>
            <p>Ajukan legalisir ijazah dan dokumen sekolah tanpa harus datang langsung. Upload berkas, pantau status, terima hasilnya.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💼</div>
            <h3>Portal Karir & Beasiswa</h3>
            <p>Temukan lowongan kerja, magang, dan beasiswa yang dikurasi khusus untuk alumni sekolah kami.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Dashboard Statistik</h3>
            <p>Pimpinan sekolah dapat memantau data keterserapan alumni secara real-time untuk mendukung akreditasi.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔐</div>
            <h3>Keamanan Data</h3>
            <p>Data sensitif alumni dienkripsi dan dilindungi. Sistem dilengkapi autentikasi berlapis dan backup otomatis harian.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h3>Akses Dari Mana Saja</h3>
            <p>Tampilan responsif yang nyaman digunakan di smartphone maupun komputer kapan saja dan di mana saja.</p>
        </div>
    </div>
</section>

@if($lowonganTerbaru->count() > 0)
<section class="section section-alt">
    <div class="section-header">
        <h2>Info Karir & Beasiswa Terbaru</h2>
        <p>Peluang terkini yang dikurasi untuk alumni kami.</p>
    </div>
    <div class="lowongan-grid">
        @foreach($lowonganTerbaru as $lowongan)
        <a href="{{ route('alumni.portal-karir') }}" class="lowongan-card">
            <div class="lowongan-tipe">{{ ucwords(str_replace('_', ' ', $lowongan->tipe)) }}</div>
            <h4>{{ $lowongan->judul_posisi }}</h4>
            <div class="company">🏢 {{ $lowongan->nama_perusahaan }} · {{ $lowongan->lokasi }}</div>
            @if($lowongan->batas_pendaftaran)
                <div class="deadline">⏰ Batas: {{ $lowongan->batas_pendaftaran->format('d M Y') }}</div>
            @endif
        </a>
        @endforeach
    </div>
    <div style="text-align:center;">
        <a href="{{ route('alumni.portal-karir') }}" style="color:#1a3a5c;font-weight:600;text-decoration:none;font-size:14px;">Lihat semua info karir →</a>
    </div>
</section>
@endif

<section class="cta-section">
    <h2>Bergabunglah Sekarang</h2>
    <p>Daftarkan diri Anda menggunakan NISN untuk mengakses semua layanan alumni.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('register') }}" class="hero-btn filled">Daftar dengan NISN</a>
        <a href="{{ route('login') }}" style="padding:13px 28px;border-radius:8px;font-size:15px;font-weight:700;text-decoration:none;color:rgba(255,255,255,.8);border:2px solid rgba(255,255,255,.3);">Sudah Punya Akun?</a>
    </div>
</section>

<footer>
    <p>© {{ date('Y') }} Sistem Informasi Alumni SMA · Dibangun dengan Laravel 12</p>
</footer>

</body>
</html>
