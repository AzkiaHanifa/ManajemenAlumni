@extends('layouts.app')

@section('title', 'Dashboard Eksekutif')
@section('page-title', 'Dashboard Eksekutif')
@section('page-subtitle', 'Statistik real-time keterserapan alumni — Read Only')

@section('styles')
<style>
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .kpi-card { background: white; border-radius: 10px; border: 1px solid var(--border); padding: 20px 22px; border-top: 4px solid; }
    .kpi-card.navy  { border-top-color: #0f2238; }
    .kpi-card.green { border-top-color: #10b981; }
    .kpi-card.cyan  { border-top-color: #06b6d4; }
    .kpi-card.amber { border-top-color: #f59e0b; }
    .kpi-card.red   { border-top-color: #ef4444; }
    .kpi-num { font-size: 36px; font-weight: 900; color: var(--text-main); line-height: 1; margin-bottom: 6px; }
    .kpi-label { font-size: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: .5px; color: var(--text-muted); }
    .kpi-persen { font-size: 14px; color: #10b981; font-weight: 700; }
    .chart-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .readonly-banner { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px; padding: 10px 16px; margin-bottom: 20px; font-size: 13px; color: #92400e; display: flex; align-items: center; gap: 8px; }
    canvas { width: 100% !important; }
    .progress-bar-wrap { margin-bottom: 12px; }
    .progress-label { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
    .progress-track { height: 10px; background: #e2e8f0; border-radius: 99px; overflow: hidden; }
    .progress-fill  { height: 100%; border-radius: 99px; transition: width .6s ease; }
</style>
@endsection

@section('content')
<div class="readonly-banner">
    🔒 Halaman ini bersifat <strong>read-only</strong>. Data diperbarui secara real-time dari sistem.
</div>

<div class="kpi-grid">
    <div class="kpi-card navy">
        <div class="kpi-label">Total Alumni</div>
        <div class="kpi-num">{{ $totalAlumni }}</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-label">Terserap Kerja</div>
        <div class="kpi-num">{{ $distribusiStatus['Bekerja'] + $distribusiStatus['Wirausaha'] }}</div>
        <div class="kpi-persen">{{ $persenBekerja }}% dari total</div>
    </div>
    <div class="kpi-card cyan">
        <div class="kpi-label">Melanjutkan Kuliah</div>
        <div class="kpi-num">{{ $distribusiStatus['Kuliah'] }}</div>
    </div>
    <div class="kpi-card amber">
        <div class="kpi-label">Wirausaha</div>
        <div class="kpi-num">{{ $distribusiStatus['Wirausaha'] }}</div>
    </div>
    <div class="kpi-card red">
        <div class="kpi-label">Belum Bekerja</div>
        <div class="kpi-num">{{ $distribusiStatus['Belum Bekerja'] }}</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Legalisir Proses</div>
        <div class="kpi-num">{{ $legalisirStats['menunggu'] }}</div>
        <div class="kpi-persen" style="color:#f59e0b;">menunggu</div>
    </div>
</div>

<div class="chart-grid">
    <div class="card">
        <div class="card-header"><h3>📊 Distribusi Status Alumni</h3></div>
        <div class="card-body">
            <canvas id="chartStatus" height="240"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>💰 Distribusi Pendapatan Alumni</h3></div>
        <div class="card-body">
            <canvas id="chartPendapatan" height="240"></canvas>
        </div>
    </div>
</div>

<div class="chart-grid">
    <div class="card">
        <div class="card-header"><h3>📅 Keterserapan per Tahun Lulus</h3></div>
        <div class="card-body">
            <canvas id="chartTahun" height="220"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>🎯 Kesesuaian Jurusan vs Karir</h3></div>
        <div class="card-body" style="padding-top:16px;">
            @php $totalKesesuaian = array_sum($kesesuaian); @endphp
            @foreach($kesesuaian as $label => $val)
            @php
                $pct = $totalKesesuaian > 0 ? round($val / $totalKesesuaian * 100) : 0;
                $colors = ['Sangat Sesuai' => '#10b981', 'Sesuai' => '#3b82f6', 'Kurang Sesuai' => '#f59e0b', 'Tidak Sesuai' => '#ef4444'];
            @endphp
            <div class="progress-bar-wrap">
                <div class="progress-label">
                    <span>{{ $label }}</span>
                    <span style="font-weight:700;">{{ $val }} ({{ $pct }}%)</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width:{{ $pct }}%; background:{{ $colors[$label] ?? '#94a3b8' }};"></div>
                </div>
            </div>
            @endforeach
            <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border); font-size:13px; color:var(--text-muted);">
                Total responden tracer study: <strong>{{ $totalKesesuaian }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-top:4px;">
    <div class="card-header">
        <h3>📄 Ringkasan Legalisir</h3>
    </div>
    <div class="card-body">
        <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:20px; text-align:center;">
            @foreach([['Total Pengajuan', $legalisirStats['total'], '#0f2238'], ['Menunggu Proses', $legalisirStats['menunggu'], '#f59e0b'], ['Sudah Disetujui', $legalisirStats['disetujui'], '#10b981']] as [$lbl, $val, $clr])
            <div style="padding:16px; background:var(--surface-alt); border-radius:8px;">
                <div style="font-size:28px; font-weight:900; color:{{ $clr }};">{{ $val }}</div>
                <div style="font-size:12px; color:var(--text-muted); margin-top:4px; font-weight:600;">{{ $lbl }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const statusData = @json($distribusiStatus);
const pendapatanData = @json($distribusiPendapatan);
const perTahunData = @json($perTahun);

// Chart 1: Status Donut
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(statusData),
        datasets: [{
            data: Object.values(statusData),
            backgroundColor: ['#10b981','#3b82f6','#f59e0b','#ef4444'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } } },
        cutout: '62%',
    }
});

// Chart 2: Pendapatan Bar
new Chart(document.getElementById('chartPendapatan'), {
    type: 'bar',
    data: {
        labels: Object.keys(pendapatanData),
        datasets: [{
            label: 'Jumlah Alumni',
            data: Object.values(pendapatanData),
            backgroundColor: '#1a3a5c',
            borderRadius: 5,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { ticks: { font: { size: 11 } } } }
    }
});

// Chart 3: Keterserapan per Tahun
const tahunLabels = Object.keys(perTahunData);
const totalData = tahunLabels.map(t => perTahunData[t].total);
const bekerjaData = tahunLabels.map(t => perTahunData[t].bekerja);

new Chart(document.getElementById('chartTahun'), {
    type: 'bar',
    data: {
        labels: tahunLabels,
        datasets: [
            { label: 'Total Alumni', data: totalData, backgroundColor: '#e2e8f0', borderRadius: 4 },
            { label: 'Bekerja/Wirausaha', data: bekerjaData, backgroundColor: '#10b981', borderRadius: 4 },
        ]
    },
    options: {
        plugins: { legend: { position: 'bottom', labels: { font: { size: 12 }, padding: 14 } } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endsection
