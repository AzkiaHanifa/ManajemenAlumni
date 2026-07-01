@extends('layouts.app')

@section('title', 'Dashboard Alumni')
@section('page-title', 'Dashboard Alumni')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('styles')
<style>
    .welcome-card { background: linear-gradient(135deg, #0f2238 0%, #1e4080 100%); color: white; border-radius: 12px; padding: 28px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
    .welcome-card h2 { font-size: 22px; font-weight: 800; margin-bottom: 8px; }
    .welcome-card p  { color: rgba(255,255,255,.75); font-size: 14px; }
    .nisn-badge { background: rgba(255,255,255,.12); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 10px; display: inline-block; }
    .action-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .action-card { background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; text-decoration: none; color: inherit; display: flex; flex-direction: column; gap: 10px; transition: all .2s; }
    .action-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .action-card .icon { font-size: 28px; }
    .action-card h3 { font-size: 15px; font-weight: 700; color: var(--text-main); }
    .action-card p  { font-size: 13px; color: var(--text-muted); }
    .action-card .status-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #dcfce7; color: #16a34a; margin-top: 4px; }
    .action-card .status-pill.pending { background: #fef3c7; color: #b45309; }
    .action-card .status-pill.empty { background: #f1f5f9; color: #64748b; }
    .legalisir-list .item { display: flex; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1px solid var(--border); }
    .legalisir-list .item:last-child { border-bottom: none; }
    .lowongan-mini { display: flex; flex-direction: column; gap: 12px; }
    .lowongan-mini a { text-decoration: none; color: inherit; display: block; padding: 14px; border: 1px solid var(--border); border-radius: 8px; transition: box-shadow .15s; }
    .lowongan-mini a:hover { box-shadow: var(--shadow-sm); }
    .lowongan-mini .title { font-size: 14px; font-weight: 600; color: var(--text-main); }
    .lowongan-mini .meta  { font-size: 12px; color: var(--text-muted); margin-top: 3px; }
</style>
@endsection

@section('content')
<div class="welcome-card">
    <div>
        <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
        <p>Lengkapi data tracer study Anda untuk membantu sekolah mengembangkan kurikulum.</p>
        @if($alumni)
            <span class="nisn-badge">NISN: {{ $alumni->nisn }} · Lulusan {{ $alumni->tahun_lulus }}</span>
        @endif
    </div>
    @if($alumni)
        <div style="text-align:right;">
            <div style="font-size:40px; margin-bottom:8px;">
                @switch($alumni->status)
                    @case('bekerja') 💼 @break
                    @case('kuliah') 📚 @break
                    @case('wirausaha') 🚀 @break
                    @default 🔍
                @endswitch
            </div>
            <span class="{{ $alumni->label_status['class'] ?? 'status-badge' }}">{{ $alumni->label_status['label'] ?? '-' }}</span>
        </div>
    @endif
</div>

<div class="action-grid">
    <a href="{{ route('alumni.tracer-study.form') }}" class="action-card">
        <div class="icon">📋</div>
        <h3>Tracer Study</h3>
        <p>Isi kuesioner riwayat karir atau kuliah Anda</p>
        @if($tracerStudy)
            <span class="status-pill">✓ Sudah Diisi</span>
        @else
            <span class="status-pill empty">Belum Diisi</span>
        @endif
    </a>
    <a href="{{ route('alumni.legalisir.form') }}" class="action-card">
        <div class="icon">📄</div>
        <h3>Pengajuan Legalisir</h3>
        <p>Upload berkas dan ajukan legalisir dokumen</p>
        @if($legalisirs->count() > 0)
            @php $lastStatus = $legalisirs->first()->status; @endphp
            <span class="status-pill {{ $lastStatus === 'disetujui' ? '' : 'pending' }}">{{ $legalisirs->count() }} pengajuan</span>
        @else
            <span class="status-pill empty">Belum Ada Pengajuan</span>
        @endif
    </a>
    <a href="{{ route('alumni.portal-karir') }}" class="action-card">
        <div class="icon">💼</div>
        <h3>Portal Karir</h3>
        <p>Temukan lowongan kerja dan beasiswa terkini</p>
        <span class="status-pill">{{ $lowonganTerbaru->count() }} info baru</span>
    </a>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
    <div class="card">
        <div class="card-header">
            <h3>📄 Riwayat Legalisir</h3>
            <a href="{{ route('alumni.legalisir.form') }}" class="btn btn-sm btn-outline">Ajukan Baru</a>
        </div>
        <div class="card-body">
            @if($legalisirs->count() > 0)
                <div class="legalisir-list">
                    @foreach($legalisirs as $l)
                    <div class="item">
                        <div>
                            <div style="font-size:13px;font-weight:600;">{{ $l->nomor_pengajuan }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $l->jenis_dokumen }} · {{ $l->jumlah_legalisir }} lembar</div>
                        </div>
                        <span class="badge {{ $l->status }}">{{ $l->label_status['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            @else
                <p style="color:var(--text-muted);font-size:14px;text-align:center;padding:20px 0;">Belum ada pengajuan legalisir.</p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>💼 Info Karir Terbaru</h3>
            <a href="{{ route('alumni.portal-karir') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body">
            @if($lowonganTerbaru->count() > 0)
                <div class="lowongan-mini">
                    @foreach($lowonganTerbaru as $l)
                    <a href="{{ route('alumni.portal-karir') }}">
                        <div class="title">{{ $l->judul_posisi }}</div>
                        <div class="meta">🏢 {{ $l->nama_perusahaan }} · {{ $l->lokasi }}</div>
                    </a>
                    @endforeach
                </div>
            @else
                <p style="color:var(--text-muted);font-size:14px;text-align:center;padding:20px 0;">Belum ada info karir.</p>
            @endif
        </div>
    </div>
</div>

@endsection
