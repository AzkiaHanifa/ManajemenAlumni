@extends('layouts.app')

@section('title', 'Laporan Alumni')
@section('page-title', 'Laporan Data Alumni')
@section('page-subtitle', 'Cetak atau unduh laporan untuk keperluan akreditasi')

@section('styles')
<style>
    .filter-row { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; flex-wrap: wrap; }
    @media print {
        .no-print { display: none !important; }
        .main-wrapper { margin-left: 0 !important; }
        .sidebar { display: none !important; }
        .topbar { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
        body { background: white !important; }
        .page-content { padding: 0 !important; }
    }
    .print-header { display: none; }
    @media print { .print-header { display: block; text-align: center; padding-bottom: 20px; border-bottom: 2px solid #0f2238; margin-bottom: 20px; } }
    .print-header h1 { font-size: 20px; font-weight: 800; color: #0f2238; }
    .print-header p { font-size: 13px; color: #64748b; }
    .summary-row { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
    .summary-item { background: var(--surface-alt); padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); text-align: center; }
    .summary-item .val { font-size: 24px; font-weight: 800; color: var(--text-main); }
    .summary-item .lbl { font-size: 12px; color: var(--text-muted); }
</style>
@endsection

@section('content')
<div class="filter-row no-print">
    <form method="GET" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:8px;">
            <label style="font-size:13px; font-weight:600; white-space:nowrap;">Filter Tahun Lulus:</label>
            <select name="tahun" class="form-control" style="width:140px;" onchange="this.form.submit()">
                <option value="">Semua Tahun</option>
                @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
    </form>
    <div style="margin-left:auto; display:flex; gap:10px;">
        <a href="{{ route('pimpinan.laporan.export', ['tahun' => $tahun]) }}" class="btn btn-success">📥 Export CSV</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Laporan</button>
        <a href="{{ route('pimpinan.laporan', ['tahun' => $tahun]) }}" class="btn btn-outline">🔄 Refresh</a>
    </div>
</div>

<div class="print-header">
    <h1>LAPORAN DATA ALUMNI</h1>
    <p>Sistem Informasi Alumni · Tahun Lulus {{ $tahun ?: 'Semua' }} · Dicetak {{ now()->format('d F Y, H:i') }}</p>
</div>

@php
    $total = $alumnis->count();
    $bekerja = $alumnis->whereIn('status', ['bekerja','wirausaha'])->count();
    $kuliah  = $alumnis->where('status', 'kuliah')->count();
    $belum   = $alumnis->where('status', 'belum_bekerja')->count();
    $sudahTracer = $alumnis->filter(fn($a) => $a->tracerStudy !== null)->count();
@endphp

<div class="summary-row">
    <div class="summary-item">
        <div class="val">{{ $total }}</div>
        <div class="lbl">Total Alumni</div>
    </div>
    <div class="summary-item">
        <div class="val" style="color:#10b981;">{{ $bekerja }}</div>
        <div class="lbl">Bekerja / Wirausaha</div>
    </div>
    <div class="summary-item">
        <div class="val" style="color:#3b82f6;">{{ $kuliah }}</div>
        <div class="lbl">Kuliah</div>
    </div>
    <div class="summary-item">
        <div class="val" style="color:#ef4444;">{{ $belum }}</div>
        <div class="lbl">Belum Bekerja</div>
    </div>
    <div class="summary-item">
        <div class="val" style="color:#7c3aed;">{{ $sudahTracer }}</div>
        <div class="lbl">Sudah Tracer Study</div>
    </div>
    <div class="summary-item">
        <div class="val" style="color:#f59e0b;">{{ $total > 0 ? round($bekerja / $total * 100, 1) : 0 }}%</div>
        <div class="lbl">Tingkat Keterserapan</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Data Alumni {{ $tahun ? "Lulusan $tahun" : '' }} ({{ $total }} orang)</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Thn Lulus</th>
                    <th>Status</th>
                    <th>Instansi / Kampus</th>
                    <th>Pendapatan</th>
                    <th>Kesesuaian</th>
                    <th>Tracer</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumnis as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $a->nama }}</strong></td>
                    <td style="font-family:monospace; font-size:12px;">{{ $a->nisn }}</td>
                    <td>{{ $a->tahun_lulus }}</td>
                    <td><span class="{{ $a->label_status['class'] ?? '' }}">{{ $a->label_status['label'] ?? '-' }}</span></td>
                    <td style="font-size:13px;">{{ $a->tracerStudy?->nama_instansi ?? '—' }}</td>
                    <td style="font-size:12px; color:var(--text-muted);">{{ $a->tracerStudy?->label_pendapatan ?? '—' }}</td>
                    <td style="font-size:12px; color:var(--text-muted);">{{ $a->tracerStudy?->kesesuaian_jurusan ? ucfirst(str_replace('_', ' ', $a->tracerStudy->kesesuaian_jurusan)) : '—' }}</td>
                    <td style="text-align:center;">
                        @if($a->tracerStudy) <span style="color:#10b981; font-size:16px;">✓</span>
                        @else <span style="color:#ef4444; font-size:16px;">✗</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center; padding:32px; color:var(--text-muted);">Tidak ada data alumni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
