@extends('layouts.app')

@section('title', 'Dashboard Operator')
@section('page-title', 'Dashboard Operator')
@section('page-subtitle', 'Ringkasan aktivitas dan notifikasi masuk')

@section('content')
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Total Alumni</div>
        <div class="stat-value">{{ number_format($stats['total_alumni']) }}</div>
        <div class="stat-sub">Data alumni terdaftar</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Menunggu Verifikasi</div>
        <div class="stat-value">{{ $stats['menunggu_verifikasi'] }}</div>
        <div class="stat-sub">Pengajuan legalisir baru</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Alumni Baru Bulan Ini</div>
        <div class="stat-value">{{ $stats['alumni_baru_bulan_ini'] }}</div>
        <div class="stat-sub">{{ now()->translatedFormat('F Y') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Lowongan Aktif</div>
        <div class="stat-value">{{ $stats['total_lowongan_aktif'] }}</div>
        <div class="stat-sub">Info karir tayang</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 320px; gap: 20px;">
    <div class="card">
        <div class="card-header">
            <h3>🔔 Pengajuan Legalisir — Menunggu Tindakan</h3>
            <a href="{{ route('operator.verifikasi') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            @if($pengajuanTerbaru->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Alumni</th>
                        <th>Jenis Dokumen</th>
                        <th>Lembar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengajuanTerbaru as $p)
                    <tr>
                        <td><strong>{{ $p->nomor_pengajuan }}</strong></td>
                        <td>{{ $p->alumni?->nama ?? '—' }}</td>
                        <td>{{ $p->jenis_dokumen }}</td>
                        <td>{{ $p->jumlah_legalisir }}</td>
                        <td>{{ $p->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('operator.verifikasi', ['status' => 'menunggu']) }}" class="btn btn-xs btn-warning">Tinjau</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="padding:32px; text-align:center; color:var(--text-muted); font-size:14px;">
                ✅ Tidak ada pengajuan yang menunggu verifikasi.
            </div>
            @endif
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="card">
            <div class="card-header"><h3>⚡ Aksi Cepat</h3></div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
                <a href="{{ route('operator.alumni.create') }}" class="btn btn-primary">➕ Tambah Data Alumni</a>
                <a href="{{ route('operator.verifikasi') }}" class="btn btn-warning">📋 Kelola Legalisir</a>
                <a href="{{ route('operator.posting-karir') }}" class="btn btn-success">💼 Posting Info Karir</a>
                <a href="{{ route('operator.pengguna') }}" class="btn btn-outline">👥 Manajemen Pengguna</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>📅 Info Sistem</h3></div>
            <div class="card-body">
                <div style="display:flex; flex-direction:column; gap:10px; font-size:13px; color:var(--text-muted);">
                    <div>🕐 Server: <strong>{{ now()->format('d M Y, H:i') }}</strong></div>
                    <div>🔐 Login sebagai: <strong>{{ auth()->user()->role }}</strong></div>
                    <div>💾 Backup: <strong>Otomatis setiap 24 jam</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
