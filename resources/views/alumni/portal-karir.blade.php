@extends('layouts.app')

@section('title', 'Portal Karir')
@section('page-title', 'Portal Karir & Beasiswa')
@section('page-subtitle', 'Peluang kerja dan beasiswa yang dikurasi untuk alumni')

@section('styles')
<style>
    .filter-bar { background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 16px 20px; margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
    .filter-bar form { display: flex; gap: 10px; flex-wrap: wrap; width: 100%; }
    .filter-bar .search-input { flex: 1; min-width: 200px; }
    .tipe-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .tipe-tab { padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; text-decoration: none; color: var(--text-muted); border: 1px solid var(--border); transition: all .15s; }
    .tipe-tab:hover, .tipe-tab.active { background: var(--primary-light); color: white; border-color: var(--primary-light); }
    .lowongan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }
    .lowongan-card { background: white; border: 1px solid var(--border); border-radius: 10px; padding: 22px; display: flex; flex-direction: column; gap: 12px; transition: all .2s; }
    .lowongan-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .card-tipe { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; padding: 3px 10px; border-radius: 4px; display: inline-block; }
    .tipe-lowongan_kerja { background: #dbeafe; color: #1d4ed8; }
    .tipe-beasiswa  { background: #ede9fe; color: #7c3aed; }
    .tipe-magang    { background: #fef3c7; color: #b45309; }
    .tipe-info_lainnya { background: #dcfce7; color: #15803d; }
    .lowongan-card h3 { font-size: 16px; font-weight: 700; color: var(--text-main); line-height: 1.3; }
    .lowongan-meta { font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 4px; }
    .lowongan-desc { font-size: 13px; color: var(--text-muted); line-height: 1.6; flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .lowongan-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid var(--border); }
    .deadline-tag { font-size: 11px; color: var(--text-muted); }
    .deadline-tag.expired { color: var(--danger); }
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
    .empty-state .icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--text-main); }
</style>
@endsection

@section('content')
<div class="filter-bar">
    <form method="GET" action="{{ route('alumni.portal-karir') }}">
        <input type="text" name="cari" class="form-control search-input" placeholder="🔍 Cari posisi, perusahaan, atau lokasi..." value="{{ $cari }}">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if($cari || $tipe)
            <a href="{{ route('alumni.portal-karir') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>
    <div class="tipe-tabs" style="width:100%;">
        <a href="{{ route('alumni.portal-karir', array_filter(['cari' => $cari])) }}" class="tipe-tab {{ !$tipe ? 'active' : '' }}">Semua</a>
        <a href="{{ route('alumni.portal-karir', array_filter(['tipe' => 'lowongan_kerja', 'cari' => $cari])) }}" class="tipe-tab {{ $tipe === 'lowongan_kerja' ? 'active' : '' }}">💼 Lowongan Kerja</a>
        <a href="{{ route('alumni.portal-karir', array_filter(['tipe' => 'beasiswa', 'cari' => $cari])) }}" class="tipe-tab {{ $tipe === 'beasiswa' ? 'active' : '' }}">🎓 Beasiswa</a>
        <a href="{{ route('alumni.portal-karir', array_filter(['tipe' => 'magang', 'cari' => $cari])) }}" class="tipe-tab {{ $tipe === 'magang' ? 'active' : '' }}">🔬 Magang</a>
        <a href="{{ route('alumni.portal-karir', array_filter(['tipe' => 'info_lainnya', 'cari' => $cari])) }}" class="tipe-tab {{ $tipe === 'info_lainnya' ? 'active' : '' }}">📢 Info Lainnya</a>
    </div>
</div>

@if($lowongans->count() > 0)
    <div class="lowongan-grid">
        @foreach($lowongans as $l)
        <div class="lowongan-card">
            <span class="card-tipe tipe-{{ $l->tipe }}">{{ $l->label_tipe['label'] }}</span>
            <h3>{{ $l->judul_posisi }}</h3>
            <div class="lowongan-meta">
                <span>🏢 {{ $l->nama_perusahaan }}</span>
                <span>📍 {{ $l->lokasi }}</span>
            </div>
            <p class="lowongan-desc">{{ $l->deskripsi }}</p>
            @if($l->persyaratan)
                <div style="font-size:12px; color:var(--text-muted); background:var(--surface-alt); padding:10px; border-radius:6px;">
                    <strong>Persyaratan:</strong><br>{{ Str::limit($l->persyaratan, 120) }}
                </div>
            @endif
            <div class="lowongan-footer">
                <div>
                    @if($l->batas_pendaftaran)
                        <span class="deadline-tag {{ $l->batas_pendaftaran->isPast() ? 'expired' : '' }}">
                            ⏰ Batas: {{ $l->batas_pendaftaran->format('d M Y') }}
                            {{ $l->batas_pendaftaran->isPast() ? '(Berakhir)' : '' }}
                        </span>
                    @else
                        <span class="deadline-tag">⏰ Tidak ada batas</span>
                    @endif
                </div>
                @if($l->kontak_pendaftaran)
                <div style="font-size:12px; color:var(--primary-light); font-weight:600;">
                    📬 {{ $l->kontak_pendaftaran }}
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination-wrap" style="margin-top:24px; background:white; border:1px solid var(--border); border-radius:var(--radius);">
        {{ $lowongans->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="icon">🔍</div>
        <h3>Belum Ada Info Karir</h3>
        <p>{{ $cari ? "Tidak ada hasil untuk \"$cari\"." : 'Info karir dan beasiswa akan segera ditampilkan di sini.' }}</p>
    </div>
@endif
@endsection
